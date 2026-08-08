<x-app-layout>
    <x-slot name="header">
        <div style="font-family: 'Courier New', Courier, monospace;">
            <h1 class="page-title">Audit Trail</h1>
            <p class="text-sm text-slate-500 mt-0.5">Rekam jejak seluruh aktivitas user untuk keamanan dan akuntabilitas</p>
        </div>
    </x-slot>

    @php
        $actionBadges = [
            'login' => 'badge-green',
            'logout' => 'badge-slate',
            'login_failed' => 'badge-red',
            'create' => 'badge-green',
            'update' => 'badge-yellow',
            'delete' => 'badge-red',
            'upload' => 'badge-blue',
            'review' => 'badge-purple',
            'import' => 'badge-indigo',
            'compile' => 'badge-indigo',
        ];
    @endphp

    <div class="p-6" style="font-family: 'Courier New', Courier, monospace;">
        <!-- Filter -->
        <div class="card p-4 mb-5">
            <form action="{{ route('audit-trail.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="relative lg:col-span-2">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari deskripsi, nama, atau email..."
                        class="form-input !pl-10 w-full">
                </div>
                <select name="module" class="form-select w-full">
                    <option value="">Semua Modul</option>
                    @foreach ($moduleLabels as $key => $label)
                        <option value="{{ $key }}" {{ $moduleFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="action" class="form-select w-full">
                    <option value="">Semua Aksi</option>
                    @foreach ($actionLabels as $key => $label)
                        <option value="{{ $key }}" {{ $actionFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="user_id" class="form-select w-full">
                    <option value="">Semua User</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ (string) $userFilter === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-input w-full" title="Dari tanggal">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-input w-full" title="Sampai tanggal">
                </div>
                <div class="lg:col-span-6 flex gap-2">
                    <button type="submit" class="btn-secondary">Terapkan Filter</button>
                    @if ($search !== '' || $moduleFilter !== '' || $actionFilter !== '' || $userFilter !== '' || $dateFrom !== '' || $dateTo !== '')
                        <a href="{{ route('audit-trail.index') }}" class="btn-secondary text-slate-500">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card overflow-hidden">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap text-sm text-slate-600">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td>
                                <p class="font-medium text-slate-900">{{ $log->user_name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $log->user_email ?? ($log->user_id ? 'Akun telah dihapus' : 'Tamu') }}</p>
                            </td>
                            <td>
                                <span class="{{ $actionBadges[$log->action] ?? 'badge-slate' }}">{{ $actionLabels[$log->action] ?? ucfirst($log->action) }}</span>
                            </td>
                            <td class="text-sm text-slate-600">{{ $moduleLabels[$log->module] ?? ucfirst($log->module) }}</td>
                            <td class="text-sm text-slate-700 max-w-md">{{ $log->description }}</td>
                            <td class="text-sm text-slate-500 whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                <p class="font-medium text-slate-500">
                                    @if ($search !== '' || $moduleFilter !== '' || $actionFilter !== '' || $userFilter !== '' || $dateFrom !== '' || $dateTo !== '')
                                        Tidak ada aktivitas yang cocok dengan filter
                                    @else
                                        Belum ada aktivitas tercatat
                                    @endif
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
