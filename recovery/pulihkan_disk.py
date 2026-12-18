"""Standalone offline recovery. Requires only Python 3.9+ and the backup disk."""
import argparse
import gzip
import hashlib
import json
import os
from pathlib import Path, PureWindowsPath
import re
import shutil
import sqlite3
import sys
import tempfile
import zipfile

REPO = Path(__file__).resolve().parent


def require(ok, message='Salinan rusak atau tidak lengkap. Pilih titik lain.'):
    if not ok:
        raise ValueError(message)


def digest(file):
    h = hashlib.sha256()
    with file.open('rb') as stream:
        for data in iter(lambda:stream.read(1024*1024),b''):
            h.update(data)
    return h.hexdigest()


def obj(key):
    require(re.fullmatch('[a-f0-9]{64}', key))
    path = REPO/'objects'/key[:2]/key
    require(path.resolve()==path and path.is_file() and digest(path)==key)
    return path


def safe(name):
    require(name and not PureWindowsPath(name).drive and not name.startswith('/')
            and '\\' not in name and ':' not in name and '..' not in name.split('/'),
            'Jalur berkas tidak aman.')


def load(path):
    require(path.resolve()==path and path.stem.endswith('-'+digest(path)))
    data = json.loads(path.read_bytes())
    require(data['version']==1 and data['point']==path.stem[:-65])
    return data


def restore(data, target):
    target = target.absolute()
    require(not target.exists() and not target.is_symlink(), 'Folder tujuan sudah ada. Pilih nama baru.')
    require(REPO not in target.resolve().parents, 'Pilih folder pada komputer tujuan di luar folder backup.')
    with tempfile.TemporaryDirectory(dir=target.parent) as folder:
        work = Path(folder)/'KawalSPJ'
        work.mkdir(mode=0o700)
        with zipfile.ZipFile(obj(data['app'])) as z:
            for item in z.namelist():
                safe(item)
            z.extractall(work)
        for folder_name in ['bootstrap/cache','storage/framework/cache/data','storage/framework/sessions',
                            'storage/framework/views','storage/logs','storage/app/private','storage/app/public']:
            (work/folder_name).mkdir(parents=True,exist_ok=True)
        db = work/'database/database.sqlite'
        with db.open('xb') as out:
            for key in data['db']:
                out.write(gzip.decompress(obj(key).read_bytes()))
        require(digest(db)==data['databaseHash'])
        docs = json.loads(gzip.decompress(obj(data['inventory']).read_bytes()))
        for name,key in docs.items():
            safe(name)
            require(name.startswith(('storage/app/private/','storage/app/public/')))
            dest = work/name
            dest.parent.mkdir(parents=True,exist_ok=True)
            shutil.copyfile(obj(key),dest)
            require(digest(dest)==key)
        con = sqlite3.connect(db)
        try:
            require(con.execute('pragma integrity_check').fetchone()[0]=='ok')
            for name, in con.execute('SELECT file_path FROM spj_documents'):
                require(any('storage/app/'+disk+'/'+name in docs for disk in ('private','public')))
        finally:
            con.close()
        require(not target.exists() and not target.is_symlink())
        work.rename(target)


def main():
    os.umask(0o077)
    parser = argparse.ArgumentParser(description='Pemulihan KawalSPJ. Waktu dalam WIT.')
    parser.add_argument('--titik',help='ID titik pemulihan. Bawaan terbaru.')
    parser.add_argument('--tujuan',type=Path,help='Folder baru untuk hasil pemulihan.')
    parser.add_argument('--versi',help='Ambil satu versi lama berdasarkan ID ke file baru.')
    args = parser.parse_args()
    points = sorted((REPO/'points').glob('*.json'),reverse=True)
    require(points,'Belum ada titik pemulihan.')
    if args.titik:
        points = [p for p in points if p.stem[:-65]==args.titik]
        require(points,'Titik tidak ditemukan.')
    if not args.tujuan:
        for p in points[:30]:
            print(p.stem[:-65], 'WIT')
        if args.titik:
            for uid,meta in load(points[0])['history'].items():
                print(uid,meta['name'])
        return
    data = load(points[0])
    if args.versi:
        source = obj(data['history'][args.versi]['object'])
        with args.tujuan.open('xb') as out, source.open('rb') as inp:
            shutil.copyfileobj(inp,out)
    else:
        restore(data,args.tujuan)
    print('Pemulihan berhasil:',args.tujuan)


if __name__=='__main__':
    try:
        main()
    except Exception as exc:
        sys.exit('Pemulihan gagal: '+str(exc))
