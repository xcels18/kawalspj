"""Run with python3 -B tests/external_backup_test.py. No real disk or live DB used."""
import json
import sqlite3
import sys
import tempfile
import unittest
from pathlib import Path
from unittest.mock import patch

sys.path.insert(0,str(Path(__file__).resolve().parents[1]/'recovery'))
import external as backup
import pulihkan_disk as recovery


class VolumeTest(unittest.TestCase):
    def test_readonly_mac_disk_is_reported_but_never_selectable(self):
        mount = Path('/Volumes/test')
        info = dict(VolumeUUID='abc', MountPoint=str(mount), Internal=False,
                    BusProtocol='USB', FilesystemType='ntfs', WritableVolume=False)
        with patch.object(sys,'platform','darwin'), patch.object(Path,'iterdir',return_value=[mount]), \
                patch.object(Path,'is_mount',return_value=True), patch.object(Path,'is_symlink',return_value=False), \
                patch.object(backup.subprocess,'run') as run, patch.object(backup.os,'access',return_value=True):
            run.return_value.returncode = 0
            run.return_value.stdout = backup.plistlib.dumps(info)
            blocked = {}
            self.assertEqual(backup.volumes(blocked),{})
            self.assertTrue(blocked['abc']['readonly'])
            self.assertEqual(blocked['abc']['format'],'NTFS')
            self.assertEqual(backup.volumes(),{})
            info.update(WritableVolume=True, FilesystemType='exfat')
            run.return_value.stdout = backup.plistlib.dumps(info)
            self.assertEqual(backup.volumes(),{'abc':str(mount)})


class BackupTest(unittest.TestCase):
    def setUp(self):
        temp = tempfile.TemporaryDirectory()
        self.addCleanup(temp.cleanup)
        self.directory = Path(temp.name).resolve()
        root = self.directory/'app'
        self.state = root/'storage/backup-state'
        self.state.mkdir(parents=True)
        for folder in ['app','bootstrap','config','database/migrations','database/seeders','database/factories',
                       'public/build','resources','routes','vendor','recovery','storage/app/private','storage/app/public']:
            (root/folder).mkdir(exist_ok=True,parents=True)
        for name in ['artisan','composer.json','composer.lock','package.json','package-lock.json','vite.config.js',
                     'tailwind.config.js','postcss.config.js','public/build/manifest.json','database/migrations/fixture',
                     'recovery/pulihkan_disk.py','recovery/PANDUAN-HDD.txt']:
            (root/name).write_text('example')
        disk = self.directory/'disk'
        disk.mkdir()
        self.repo = disk/'KawalSPJ-Backup'
        self.disks = {'uuid-test':str(disk)}
        for module,key,value in [(backup,'ROOT',root),(backup,'STATE',self.state),(backup,'volumes',lambda:self.disks),
                                 (recovery,'REPO',self.repo)]:
            swap = patch.object(module,key,value)
            swap.start()
            self.addCleanup(swap.stop)
        backup.register('uuid-test',self.disks)
        self.database = root/'database/test.sqlite'
        self.con = sqlite3.connect(self.database)
        self.addCleanup(self.con.close)
        self.con.executescript("""
        CREATE TABLE sessions(id); CREATE TABLE cache(id); CREATE TABLE cache_locks(id);
        CREATE TABLE password_reset_tokens(id); INSERT INTO sessions VALUES (1);
        CREATE TABLE spj_documents(file_path,size); CREATE TABLE review(note);
        INSERT INTO review VALUES ('awal');
        INSERT INTO spj_documents VALUES ('bukti.pdf',5);
        """)
        self.doc = root/'storage/app/private/bukti.pdf'
        self.doc.write_bytes(b'first')

    def run_backup(self):
        return backup.run({'action':'run','database':str(self.database),'key':'test'})

    def restore(self,result,name):
        data = recovery.load(next((self.repo/'points').glob(result['point']+'-*.json')))
        dest = self.directory/name
        recovery.restore(data,dest)
        return dest

    def test_incremental_and_recovery(self):
        a = self.run_backup()
        self.assertEqual(a['newDocuments'],1)
        self.con.execute("UPDATE review SET note='reviu kedua'")
        self.con.commit()
        b = self.run_backup()
        self.assertEqual(b['newDocuments'],0)
        self.assertEqual(self.run_backup()['bytes'],0)
        self.doc.write_bytes(b'other')
        c = self.run_backup()
        self.assertEqual(c['newDocuments'],1)
        self.assertEqual((self.restore(c,'baru')/'storage/app/private/bukti.pdf').read_bytes(),b'other')
        self.doc.unlink()
        self.con.execute('DELETE FROM spj_documents')
        self.con.commit()
        d = self.run_backup()
        dest = self.restore(b,'sebelum')
        self.assertEqual((dest/'storage/app/private/bukti.pdf').read_bytes(),b'first')
        self.assertFalse((self.restore(d,'sesudah')/'storage/app/private/bukti.pdf').exists())
        db = sqlite3.connect(dest/'database/database.sqlite')
        self.addCleanup(db.close)
        self.assertEqual(db.execute('SELECT note FROM review').fetchone()[0],'reviu kedua')
        self.assertEqual(db.execute('SELECT count(*) FROM sessions').fetchone()[0],0)
        with self.assertRaises(ValueError):
            self.restore(b,'sebelum')

    def test_disconnect_and_corruption(self):
        disks = self.disks
        self.disks = {}
        self.run_backup()
        self.assertEqual(backup.read(self.state/'status.json')['state'],'waiting')
        self.disks = disks
        queue = self.state/'versions'
        queue.mkdir()
        (queue/'old.bin').write_bytes(b'old')
        (queue/'old.json').write_text('{"name":"old.pdf"}')
        result = self.run_backup()
        self.assertFalse((queue/'old.bin').exists())
        self.assertEqual(backup.read(self.state/'status.json')['state'],'ready')
        self.assertEqual(recovery.obj(backup.sha(b'old')).read_bytes(),b'old')
        recovery.obj(backup.sha(b'first')).write_bytes(b'fault')
        with self.assertRaises(ValueError):
            self.restore(result,'invalid')
        self.assertFalse((self.directory/'invalid').exists())
        self.assertEqual(self.run_backup()['newDocuments'],1)
        (self.repo/'identity').write_text('wrong')
        self.run_backup()
        self.assertEqual(backup.read(self.state/'status.json')['state'],'waiting')

    def test_missing_document_and_full_disk(self):
        self.doc.unlink()
        self.run_backup()
        self.assertFalse(list((self.repo/'points').glob('*')))
        self.doc.write_bytes(b'first')
        with patch.object(backup.shutil,'disk_usage') as usage:
            usage.return_value.free = 0
            self.run_backup()
        self.assertFalse(list((self.repo/'points').glob('*')))
        self.assertEqual(backup.read(self.state/'status.json')['state'],'waiting')


if __name__ == '__main__':
    unittest.main()
