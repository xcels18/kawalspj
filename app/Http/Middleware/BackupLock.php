<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BackupLock
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }
        $lock = fopen(storage_path('framework/backup.lock'), 'c');
        $backup = $request->routeIs('backup.store');
        try {
            if (! flock($lock, ($backup ? LOCK_EX : LOCK_SH) | LOCK_NB)) {
                if ($backup) {
                    return back()->withErrors(['backup' => 'Ada proses penyimpanan aktif. Coba lagi sebentar.']);
                }
                abort(503, 'Backup sedang berlangsung. Coba simpan kembali sebentar lagi.');
            }

            return $next($request);
        } finally {
            fclose($lock);
        }
    }
}
