<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

final class ExternalBackup
{
    public static function folder(): string
    {
        return storage_path('backup-state');
    }

    private function read(string $name): array
    {
        $file = self::folder().'/'.$name.'.json';

        return is_file($file) ? json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR) : [];
    }

    private function invoke(string $action, array $options = []): array
    {
        $python = PHP_OS_FAMILY === 'Windows' ? ['py', '-3'] : ['python3'];
        $process = new Process([...$python, '-B', base_path('recovery/external.py')], base_path());
        $process->setInput(json_encode(['action' => $action] + $options, JSON_THROW_ON_ERROR));
        $process->setTimeout(30);
        try {
            $exit = $process->run();
        } catch (\Symfony\Component\Process\Exception\ExceptionInterface $e) {
            throw new \DomainException('Harddisk tidak merespons. Periksa koneksi dan izin server.');
        }
        if ($exit !== 0) {
            throw new \DomainException('Periksa Python 3.9+, akses harddisk dan ruang kosong server.');
        }
        $data = json_decode($process->getOutput(), true, flags: JSON_THROW_ON_ERROR);
        if (isset($data['error'])) {
            throw new \DomainException($data['error']);
        }

        return $data;
    }

    private function exclusive(callable $work): array
    {
        File::ensureDirectoryExists(self::folder(), 0700);
        $lock = fopen(self::folder().'/worker.lock', 'c');
        try {
            if (! flock($lock, LOCK_EX | LOCK_NB)) {
                throw new \DomainException('Proses backup sedang berjalan.');
            }

            return $work();
        } finally {
            fclose($lock);
        }
    }

    public function register(string $uid): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            throw new \DomainException('Backup harddisk memerlukan database SQLite.');
        }
        if ($this->busy($this->read('status'))) {
            throw new \DomainException('Tunggu hingga backup selesai.');
        }
        $this->exclusive(fn () => $this->invoke('register', ['uid' => $uid]));
    }

    public function start(): void
    {
        $this->exclusive(function () {
            if (DB::getDriverName() !== 'sqlite') {
                throw new \DomainException('Backup harddisk memerlukan SQLite.');
            }
            $state = $this->read('status');
            if ($this->busy($state)) {
                throw new \DomainException('Backup masih berjalan.');
            }

            return $this->invoke('start', ['database' => DB::connection()->getDatabaseName(), 'key' => config('app.key')]);
        });
    }

    private function busy(array $state): bool
    {
        return in_array($state['state'] ?? '', ['starting', 'running'], true)
            && time() - $state['updated'] < 180;
    }

    public function info(): array
    {
        $disk = $this->read('disk');
        $status = $this->read('status');
        if (($status['uid'] ?? null) !== ($disk['uid'] ?? null)) {
            $status = [];
        }
        $error = null;
        try {
            ['disks' => $disks, 'blocked' => $blocked] = $this->invoke('list');
        } catch (\Throwable $e) {
            $disks = $blocked = [];
            $error = 'Daftar harddisk tidak tersedia. Periksa Python dan izin akses server.';
        }
        $connected = isset($disks[$disk['uid'] ?? '']);
        $running = $this->busy($status);

        return compact('disk', 'disks', 'blocked', 'status', 'connected', 'running', 'error');
    }

    // Simpan bukti sebelum dipotong/dihapus, juga ketika harddisk sedang dilepas.
    public static function changing(string $path, string $name, callable $change): void
    {
        $dir = self::folder();
        if (! is_file($dir.'/disk.json')) {
            $change();

            return;
        }
        File::ensureDirectoryExists($dir.'/versions', 0700);
        $id = bin2hex(random_bytes(12));
        $base = $dir.'/versions/'.$id;
        $marker = $dir.'/editing-'.$id;
        File::replace($marker, $id);
        try {
            if (! copy($path, $base.'.bin') || hash_file('sha256', $path) !== hash_file('sha256', $base.'.bin')) {
                throw new \RuntimeException('Salinan versi lama gagal.');
            }
            File::replace($base.'.json', json_encode(['name' => $name, 'at' => time()], JSON_THROW_ON_ERROR));
            $change();
        } finally {
            File::replace($dir.'/changes', $id);
            File::delete($marker);
        }
    }
}
