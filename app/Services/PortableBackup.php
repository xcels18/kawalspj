<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;
use ZipArchive;

final class PortableBackup
{
    public function create(): string
    {
        $dir = storage_path('framework/backup-'.bin2hex(random_bytes(16)));
        mkdir($dir, 0700);
        $output = $dir.'.zip';
        try {
            $driver = DB::getDriverName();
            $database = $driver === 'sqlite' ? 'database.sqlite' : 'restore.sql';
            $this->snapshot($dir.'/'.$database, $driver);
            $zip = new ZipArchive;
            if ($zip->open("$dir/app.zip", ZipArchive::CREATE) !== true) {
                throw new RuntimeException;
            }
            $this->add($zip, "$dir/$database", "database/$database");
            // Pertahankan kunci verifikasi surat tanpa menyalin kredensial server.
            $key = config('app.key');
            if (! $key || ! $zip->addFromString('.env', "APP_NAME=KawalSPJ\nAPP_ENV=production\nAPP_KEY=".$key."\n")) {
                throw new RuntimeException('Konfigurasi tidak lengkap.');
            }
            foreach (['artisan', 'composer.json', 'composer.lock', 'package.json', 'package-lock.json', 'vite.config.js', 'tailwind.config.js', 'postcss.config.js', 'public/build/manifest.json'] as $name) {
                $this->add($zip, base_path($name), $name);
            }
            foreach (['app', 'bootstrap', 'config', 'database/migrations', 'database/seeders', 'database/factories', 'public', 'resources', 'routes', 'storage/app', 'vendor', 'recovery'] as $root) {
                $this->tree($zip, $root);
            }
            foreach (DB::table('spj_documents')->select('file_path')->cursor() as $doc) {
                if ($zip->locateName('storage/app/private/'.$doc->file_path) === false &&
                    $zip->locateName('storage/app/public/'.$doc->file_path) === false) {
                    throw new \DomainException('Ada dokumen SPJ yang tidak ditemukan. Periksa penyimpanan privat dan publik.');
                }
            }
            if (! $zip->close()) {
                throw new RuntimeException;
            }
            $outer = new ZipArchive;
            if ($outer->open($output, ZipArchive::CREATE) !== true) {
                throw new RuntimeException;
            }
            $this->add($outer, "$dir/app.zip", 'KawalSPJ.zip');
            $outer->setCompressionName('KawalSPJ.zip', ZipArchive::CM_STORE);
            $this->add($outer, base_path('recovery/PETUNJUK.txt'), 'PETUNJUK.txt');
            $checksum = hash_file('sha256', "$dir/app.zip");
            if (! $checksum || ! $outer->addFromString('pulihkan.php', str_replace(
                '__BACKUP_DIGEST__', $checksum, File::get(base_path('recovery/pulihkan.php'))
            ))) {
                throw new RuntimeException;
            }
            if (! $outer->close()) {
                throw new RuntimeException;
            }
            chmod($output, 0600);

            return $output;
        } catch (\Throwable $e) {
            File::delete($output);
            throw $e;
        } finally {
            File::deleteDirectory($dir);
        }
    }

    private function tree(ZipArchive $zip, string $root): void
    {
        foreach (new \FilesystemIterator(base_path($root)) as $entry) {
            $name = $entry->getFilename();
            $path = "$root/$name";
            if (str_starts_with($name, '._') || in_array($name, ['.DS_Store', '.git']) ||
                in_array($path, ['bootstrap/cache', 'storage/app/certs', 'vendor/php', 'public/hot', 'public/build/manifest.json']) ||
                ($path === 'public/storage' && $entry->isLink())) {
                continue;
            }
            if ($entry->isLink()) {
                throw new \DomainException('Ada tautan berkas eksternal. Periksa penyimpanan sebelum mencadangkan.');
            }
            if ($entry->isDir()) {
                $this->tree($zip, $path);
            } else {
                $this->add($zip, $entry->getPathname(), $path);
            }
        }
    }

    private function add(ZipArchive $zip, string $file, string $name): void
    {
        if (! is_file($file) || ! is_readable($file) || ! $zip->addFile($file, $name)) {
            throw new RuntimeException('Berkas tidak dapat dibaca.');
        }
    }

    private function snapshot(string $file, string $driver): void
    {
        if ($driver === 'sqlite') {
            DB::connection()->getPdo()->exec('VACUUM INTO '.DB::connection()->getPdo()->quote($file));
            $copy = new \PDO('sqlite:'.$file);
            if ($copy->query('PRAGMA integrity_check')->fetchColumn() !== 'ok') {
                throw new RuntimeException;
            }
            $copy->exec('DELETE FROM sessions; DELETE FROM password_reset_tokens; DELETE FROM cache; DELETE FROM cache_locks; VACUUM;');

            return;
        }
        if (! in_array($driver, ['mysql', 'mariadb'])) {
            throw new \DomainException('Database ini belum didukung.');
        }
        $db = DB::connection()->getConfig();
        $cmd = [$driver === 'mysql' ? 'mysqldump' : 'mariadb-dump', '--no-defaults', '--single-transaction', '--quick', '--skip-lock-tables',
            '--host='.$db['host'], '--port='.$db['port'], '--user='.$db['username'], '--result-file='.$file];
        if (! empty($db['unix_socket'])) {
            $cmd[] = '--socket='.$db['unix_socket'];
        }
        $cmd[] = $db['database'];
        $process = new Process($cmd, null, ['MYSQL_PWD' => $db['password']]);
        $process->setTimeout(1800);
        if ($process->run() !== 0 || ! filesize($file)) {
            throw new \DomainException('Ekspor database gagal. Periksa utilitas dump, koneksi, dan hak akses database.');
        }
    }
}
