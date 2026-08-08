<?php

namespace App\Http\Controllers\AuditTrail;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /**
     * Modul yang tersedia untuk filter, dipetakan ke label yang lebih mudah
     * dibaca di halaman audit trail.
     */
    private array $moduleLabels = [
        'auth' => 'Autentikasi',
        'user' => 'Kelola User',
        'opd' => 'OPD',
        'sp2d' => 'SP2D',
        'spj' => 'SPJ',
        'review_guide' => 'Panduan Reviu',
        'spj_compile' => 'Compile SPJ',
    ];

    private array $actionLabels = [
        'login' => 'Login',
        'logout' => 'Logout',
        'login_failed' => 'Login Gagal',
        'create' => 'Tambah',
        'update' => 'Ubah',
        'delete' => 'Hapus',
        'upload' => 'Upload',
        'review' => 'Reviu',
        'import' => 'Import',
        'compile' => 'Compile',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $moduleFilter = $request->query('module', '');
        $actionFilter = $request->query('action', '');
        $userFilter = $request->query('user_id', '');
        $dateFrom = $request->query('date_from', '');
        $dateTo = $request->query('date_to', '');

        $query = ActivityLog::query()->orderByDesc('created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('user_email', 'like', "%{$search}%");
            });
        }

        if ($moduleFilter !== '' && array_key_exists($moduleFilter, $this->moduleLabels)) {
            $query->where('module', $moduleFilter);
        }

        if ($actionFilter !== '' && array_key_exists($actionFilter, $this->actionLabels)) {
            $query->where('action', $actionFilter);
        }

        if ($userFilter !== '') {
            $query->where('user_id', $userFilter);
        }

        if ($dateFrom !== '') {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo !== '') {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->paginate(25)->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('audit-trail.index', [
            'logs' => $logs,
            'users' => $users,
            'moduleLabels' => $this->moduleLabels,
            'actionLabels' => $this->actionLabels,
            'search' => $search,
            'moduleFilter' => $moduleFilter,
            'actionFilter' => $actionFilter,
            'userFilter' => $userFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }
}
