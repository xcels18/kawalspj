"""KawalSPJ external disk worker. No third-party Python packages."""
import datetime as dt
import gzip
import hashlib
import json
import os
from pathlib import Path
import plistlib
import secrets
import shutil
import sqlite3
import subprocess
import sys
import tempfile
import time
import zipfile

ROOT = Path(__file__).resolve().parents[1]
STATE = ROOT / 'storage/backup-state'
WIT = dt.timezone(dt.timedelta(hours=9))
CHUNK = 1024 * 1024


class Problem(Exception):
    pass


def volumes(blocked=None):
    result = {}
    if sys.platform == 'darwin':
        for mount in Path('/Volumes').iterdir():
            if mount.is_symlink() or not mount.is_mount():
                continue
            proc = subprocess.run(['/usr/sbin/diskutil', 'info', '-plist', str(mount)],
                                  capture_output=True, timeout=8)
            if proc.returncode:
                continue
            info = plistlib.loads(proc.stdout)
            uid = info.get('VolumeUUID')
            if (not uid or info.get('BusProtocol') == 'Disk Image' or info.get('Internal') is not False
                    or info.get('MountPoint') != str(mount)):
                continue
            readonly = not info.get('WritableVolume', True) or bool(info.get('ReadOnlyVolume'))
            if readonly or not os.access(mount, os.W_OK):
                if blocked is not None:
                    blocked[uid] = dict(name=mount.name, format=info.get('FilesystemType','').upper(),
                                        readonly=readonly)
                continue
            result[uid] = str(mount)
    elif sys.platform.startswith('linux'):
        data = subprocess.check_output(['lsblk','-J','-o','TRAN,UUID,MOUNTPOINT,RO'],timeout=8)
        def visit(node, usb=False):
            usb = usb or node.get('tran') == 'usb'
            if usb and node.get('uuid') and not node['ro'] and node.get('mountpoint'):
                mount = Path(node['mountpoint'])
                if mount.is_mount() and str(mount) != '/':
                    result[node['uuid']] = str(mount)
            for child in node.get('children', []):
                visit(child, usb)
        for item in json.loads(data)['blockdevices']:
            visit(item)
    elif sys.platform == 'win32':
        command = """Get-Disk | Where-Object {$_.BusType -eq 'USB'} | Get-Partition |
        Where-Object DriveLetter | Get-Volume | Select-Object UniqueId,DriveLetter | ConvertTo-Json -Compress"""
        data = subprocess.check_output(['powershell.exe','-NoProfile','-NonInteractive','-Command',command],timeout=20)
        if data.strip():
            rows = json.loads(data)
            for row in rows if isinstance(rows, list) else [rows]:
                if row.get('UniqueId') and row.get('DriveLetter'):
                    result[row['UniqueId']] = str(row['DriveLetter']) + ':/'
    return {uid: path for uid, path in result.items() if os.access(path, os.W_OK)}


def sha(data):
    return hashlib.sha256(data).hexdigest()


def digest(path):
    h = hashlib.sha256()
    with path.open('rb') as stream:
        for block in iter(lambda: stream.read(CHUNK), b''):
            h.update(block)
    return h.hexdigest()


def atomic(path, data, check=None):
    # Only write inside an existing directory. Never recreate a missing mount.
    tmp = path.with_name('.'+path.name+'.'+secrets.token_hex(5)+'.part')
    try:
        with tmp.open('xb') as out:
            if isinstance(data, Path):
                with data.open('rb') as inp:
                    shutil.copyfileobj(inp, out, CHUNK)
            else:
                out.write(data)
            out.flush()
            os.fsync(out.fileno())
        if check and digest(tmp) != check:
            raise Problem('Verifikasi salinan gagal. Periksa kesehatan harddisk.')
        tmp.replace(path)
    finally:
        tmp.unlink(missing_ok=True)


def encode(value):
    return json.dumps(value, ensure_ascii=False, separators=(',',':')).encode()


def read(path):
    return json.loads(path.read_bytes()) if path.is_file() else {}


def fingerprint(path):
    st = path.stat()
    return [st.st_dev, st.st_ino, st.st_size, st.st_mtime_ns, st.st_ctime_ns]


def files(folder):
    if folder.is_symlink():
        raise Problem('Tautan simbolik tidak didukung di folder sumber.')
    for f in sorted(folder.iterdir()):
        if f.name.startswith('._') or f.name in ('.DS_Store','.git','__pycache__'):
            continue
        if f in [ROOT/'vendor/php',ROOT/'bootstrap/cache',ROOT/'public/hot'] or (f == ROOT/'public/storage' and f.is_symlink()):
            continue
        if f.is_symlink():
            raise Problem('Ditemukan tautan eksternal di sumber backup.')
        if f.is_dir():
            yield from files(f)
        elif f.is_file():
            yield f


def register(uid, disks):
    if uid not in disks:
        raise Problem('Harddisk belum terhubung atau tidak dapat ditulis.')
    volume = Path(disks[uid])
    repo = volume / 'KawalSPJ-Backup'
    if repo.is_symlink():
        raise Problem('Folder backup tidak boleh berupa tautan.')
    config = read(STATE/'disk.json')
    if repo.exists():
        if config.get('uid') == uid and (repo/'identity').is_file() and (repo/'identity').read_text() == config['token']:
            return
        raise Problem('Folder KawalSPJ-Backup sudah ada. Gunakan disk kosong atau amankan folder lama terlebih dahulu.')
    token = secrets.token_hex(32)
    repo.mkdir(mode=0o700)
    for name in ['objects','points']:
        (repo/name).mkdir(mode=0o700)
    atomic(repo/'identity',token.encode())
    atomic(STATE/'disk.json',encode(dict(uid=uid,token=token,label=volume.name or str(volume))))
    atomic(STATE/'status.json',encode(dict(uid=uid,state='idle',recent=[])))


def destination(config, disks):
    if config.get('uid') not in disks:
        raise Problem('Harddisk terputus. Sambungkan kembali disk terdaftar lalu pilih Backup sekarang.')
    repo = Path(disks[config['uid']]) / 'KawalSPJ-Backup'
    for child in [repo,repo/'identity',repo/'objects',repo/'points']:
        if child.is_symlink() or not child.exists():
            raise Problem('Struktur harddisk tidak sesuai. Periksa folder KawalSPJ-Backup.')
    if (repo/'identity').read_text() != config['token']:
        raise Problem('Identitas harddisk tidak cocok. Backup dihentikan.')
    return repo


class Store:
    def __init__(self, repo, cache, audit):
        self.repo, self.cache, self.audit = repo, cache, audit
        self.written = self.documents = 0

    def put(self, source, key=None, document=False):
        key = key or (digest(source) if isinstance(source,Path) else sha(source))
        folder = self.repo/'objects'/key[:2]
        if folder.is_symlink():
            raise Problem('Folder objek tidak valid.')
        folder.mkdir(exist_ok=True)
        obj = folder/key
        if obj.is_symlink():
            raise Problem('Objek harddisk tidak valid.')
        if obj.exists() and not self.audit and self.cache.get(key) == fingerprint(obj):
            return key
        if not obj.exists() or digest(obj) != key:
            size = source.stat().st_size if isinstance(source,Path) else len(source)
            if shutil.disk_usage(folder).free < size + 64*CHUNK:
                raise Problem('Ruang harddisk hampir habis. Sediakan ruang tambahan lalu coba lagi.')
            atomic(obj,source,key)
            self.written += size
            self.documents += int(document)
        self.cache[key] = fingerprint(obj)
        return key


def application(store, cache, temp, app_key):
    paths = [ROOT/name for name in ['artisan','composer.json','composer.lock','package.json','package-lock.json',
                                    'vite.config.js','tailwind.config.js','postcss.config.js']]
    for folder in ['app','bootstrap','config','database/migrations','database/seeders','database/factories',
                   'public','resources','routes','vendor','recovery']:
        paths.extend(files(ROOT/folder))
    if ROOT/'public/build/manifest.json' not in paths or not app_key:
        raise Problem('Aset aplikasi atau kunci aplikasi belum tersedia.')
    stamp = sha(encode([app_key,[(str(p.relative_to(ROOT)),fingerprint(p)) for p in paths]]))
    bundle = STATE/'application.zip'
    if cache.get('release') != stamp or not bundle.exists() or digest(bundle) != cache.get('app'):
        work = temp/'application.zip'
        with zipfile.ZipFile(work,'w',zipfile.ZIP_DEFLATED,compresslevel=3) as z:
            for path in paths:
                z.write(path,path.relative_to(ROOT).as_posix())
            z.writestr('.env','APP_NAME=KawalSPJ\nAPP_ENV=production\nAPP_DEBUG=false\nAPP_KEY='+app_key+
                       '\nAPP_URL=http://127.0.0.1:8877\nDB_CONNECTION=sqlite\nSESSION_DRIVER=database\nCACHE_STORE=file\nMAIL_MAILER=log\nQUEUE_CONNECTION=database\n')
        work.replace(bundle)
        cache.update(release=stamp,app=digest(bundle))
    return store.put(bundle,cache['app'])


def snapshot(database, target):
    # WAL may need writable shared-memory sidecars. Never create a missing source.
    source = sqlite3.connect(database.resolve().as_uri()+'?mode=rw',uri=True,timeout=10)
    source.execute('PRAGMA query_only=ON')
    copy = sqlite3.connect(target)
    try:
        source.backup(copy,pages=256,sleep=.05)
        copy.execute('PRAGMA journal_mode=DELETE')
        for table in ['sessions','password_reset_tokens','cache','cache_locks']:
            copy.execute('DELETE FROM '+table)
        copy.commit()
        copy.execute('VACUUM')
        if copy.execute('PRAGMA integrity_check').fetchone()[0] != 'ok':
            raise Problem('Database tidak lolos pemeriksaan integritas.')
        return list(copy.execute('SELECT file_path,size FROM spj_documents'))
    finally:
        copy.close()
        source.close()


def capture(repo, database, app_key, status, full=False):
    cache = read(STATE/'catalog.json')
    audit = full
    store = Store(repo,cache.setdefault('objects',{}),audit)
    with tempfile.TemporaryDirectory(dir=STATE) as tmp:
        temp = Path(tmp)
        app = application(store,cache,temp,app_key)
        stamp = dt.datetime.now(WIT)
        point = stamp.strftime('%Y%m%d-%H%M%S-%f')+'-'+secrets.token_hex(3)
        db = temp/'point.sqlite'
        marker = STATE/'changes'
        before = fingerprint(marker) if marker.exists() else None
        refs = snapshot(database,db)
        referenced = {name for name,_ in refs}
        chunks = []
        with db.open('rb') as stream:
            for block in iter(lambda: stream.read(CHUNK),b''):
                chunks.append(store.put(gzip.compress(block,compresslevel=3,mtime=0)))
        docs, index, history = {}, {}, {}
        pending = STATE/'versions'
        queued = list(pending.glob('*.json'))
        for record in queued:
            meta = read(record)
            old = record.with_suffix('.bin')
            meta['object'] = store.put(old,document=True)
            history[record.stem] = meta
        last_update = time.monotonic()
        for disk in ('private','public'):
            directory = ROOT/'storage/app'/disk
            if not directory.exists():
                continue
            for file in files(directory):
                if file.name == '.gitignore':
                    continue
                relative = file.relative_to(directory).as_posix()
                if relative.startswith('spj/') and relative not in referenced:
                    continue
                name = file.relative_to(ROOT).as_posix()
                stat = fingerprint(file)
                entry = cache.get('files',{}).get(name)
                key = entry[1] if not audit and entry and entry[0] == stat else digest(file)
                docs[name] = store.put(file,key,True)
                if stat != fingerprint(file):
                    raise Problem('Dokumen sedang berubah. Silakan coba lagi.')
                index[name] = [stat,key]
                if time.monotonic()-last_update > 5:
                    status('running',progress=len(docs),total=len(refs))
                    last_update = time.monotonic()
        for name,size in refs:
            choices = ['storage/app/'+disk+'/'+name for disk in ('private','public')]
            match = next((n for n in choices if n in docs),None)
            if not match or (size is not None and index[match][0][2] != size):
                raise Problem('Ada bukti SPJ hilang atau ukurannya berbeda. Periksa dokumen sumber.')
        if before != (fingerprint(marker) if marker.exists() else None) or list(STATE.glob('editing-*')):
            raise Problem('PDF sedang diubah. Coba lagi setelah selesai.')
        inventory = store.put(gzip.compress(encode(docs),mtime=0))
        for name in ['pulihkan_disk.py','PANDUAN-HDD.txt']:
            src = ROOT/'recovery'/name
            dest = repo/name
            if dest.is_symlink():
                raise Problem('Lokasi alat pemulihan tidak valid.')
            if not dest.exists() or digest(src) != digest(dest):
                atomic(dest,src,digest(src))
        record = dict(version=1,point=point,at=int(stamp.timestamp()),app=app,db=chunks,
                      databaseHash=digest(db),inventory=inventory,history=history,
                      documents=len(refs),newDocuments=store.documents,bytes=store.written)
        body = encode(record)
        atomic(repo/'points'/(point+'-'+sha(body)+'.json'),body,sha(body))
        cache.update(files=index)
        atomic(STATE/'catalog.json',encode(cache))
        for item in queued:
            item.unlink()
            item.with_suffix('.bin').unlink(missing_ok=True)
        return {k:record[k] for k in ['point','at','documents','newDocuments','bytes']}


def run(payload):
    os.umask(0o077)
    STATE.mkdir(mode=0o700,exist_ok=True)
    action = payload['action']
    if action == 'list':
        blocked = {}
        return dict(disks=volumes(blocked), blocked=blocked)
    if action == 'register':
        register(payload['uid'],volumes())
        return dict(registered=True)
    config = read(STATE/'disk.json')
    if not config:
        raise Problem('Daftarkan harddisk terlebih dahulu.')
    file = STATE/'status.json'
    old = read(file)
    recent = old.get('recent',[]) if old.get('uid') == config['uid'] else []
    def status(state, **extra):
        atomic(file,encode(dict(state=state,uid=config['uid'],recent=recent,updated=int(time.time()),**extra)))
    try:
        repo = destination(config,volumes())
        if action == 'start':
            status('starting')
            payload['action'] = 'run'
            options = {'creationflags':subprocess.CREATE_NO_WINDOW} if os.name=='nt' else {'start_new_session':True}
            child = subprocess.Popen([sys.executable,'-B',str(Path(__file__).resolve())],
                                     stdin=subprocess.PIPE,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL,
                                     close_fds=True,**options)
            child.stdin.write(encode(payload))
            child.stdin.close()
            return {'started':True}
        if action != 'run':
            raise Problem('Permintaan backup tidak dikenal.')
        status('running')
        result = capture(repo,Path(payload['database']),payload['key'],status)
        recent.insert(0,result)
        del recent[5:]
        status('ready',free=shutil.disk_usage(repo).free)
        return result
    except Problem as exc:
        status('waiting',message=str(exc))
        return {'error':str(exc)}
    except Exception:
        status('waiting',message='Pencadangan tertunda. Periksa disk, ruang kosong dan izin baca/tulis.')
        raise


if __name__ == '__main__':
    try:
        payload = json.load(sys.stdin)
        if payload['action'] == 'list':
            print(json.dumps(run(payload)))
        else:
            os.umask(0o077)
            STATE.mkdir(mode=0o700,exist_ok=True)
            with (STATE/'capture.lock').open('a+b') as lock:
                if os.name == 'nt':
                    import msvcrt
                    lock.seek(0)
                    msvcrt.locking(lock.fileno(),msvcrt.LK_LOCK,1)
                else:
                    import fcntl
                    fcntl.flock(lock,fcntl.LOCK_EX | (0 if payload['action']=='run' else fcntl.LOCK_NB))
                print(json.dumps(run(payload)))
    except Problem as error:
        print(json.dumps({'error':str(error)}))
