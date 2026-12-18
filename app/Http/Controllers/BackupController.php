<?php

namespace App\Http\Controllers;

use App\Models\SpjDocument;
use App\Services\ActivityLogger;
use App\Services\ExternalBackup;
use App\Services\PortableBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index(ExternalBackup $external)
    {
        return view('backup', [
            'driver' => DB::getDriverName(),
            'count' => SpjDocument::count(),
            'external' => $external->info(),
        ]);
    }

    public function disk(Request $request, ExternalBackup $external)
    {
        $data = $request->validate(['volume' => ['sometimes', 'required', 'string', 'max:256']]);
        try {
            if (isset($data['volume'])) {
                $external->register($data['volume']);
                ActivityLogger::log('update', 'backup', 'Harddisk eksternal didaftarkan.');
            } else {
                $external->start();
                ActivityLogger::log('create', 'backup', 'Admin memulai backup harddisk.');
            }

            return redirect()->route('backup.index')->with('disk_notice', isset($data['volume']) ? 'Harddisk terdaftar. Klik Backup sekarang saat Anda siap.' : 'Backup dimulai. Anda boleh melanjutkan pekerjaan.');
        } catch (\DomainException $e) {
            return back()->withErrors(['backup' => $e->getMessage()]);
        }
    }

    public function store(PortableBackup $backup)
    {
        try {
            set_time_limit(1800);
            $path = $backup->create();
            $name = 'KawalSPJ-'.now('Asia/Jayapura')->format('Ymd-His').'-WIT.zip';
            ActivityLogger::log('create', 'backup', $name.' · SHA-256 '.hash_file('sha256', $path));

            return response()->download($path, $name, ['Cache-Control' => 'private, no-store'])->deleteFileAfterSend();
        } catch (\Throwable $e) {
            if (isset($path)) {
                @unlink($path);
            }
            ActivityLogger::log('failed', 'backup', 'Pembuatan backup gagal.');

            return back()->withErrors(['backup' => $e instanceof \DomainException ? $e->getMessage() : 'Backup gagal. Periksa ruang disk, ekstensi PHP, dan hak baca berkas.']);
        }
    }
}
