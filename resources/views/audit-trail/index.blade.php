<x-app-layout>
    <x-slot name="header">
        <div>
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
        $hasAuditFilter = $search !== '' || $moduleFilter !== '' || $actionFilter !== '' || $userFilter !== '' || $dateFrom !== '' || $dateTo !== '';
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <style>
                .at-hero {
                    position: relative;
                    overflow: hidden;
                    background: linear-gradient(135deg, #101a29 0%, #1b2b42 55%, #243957 100%);
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    box-shadow: 0 20px 40px -15px rgba(16, 26, 41, 0.28);
                    border-radius: 1.25rem;
                    padding: 1.5rem 1.75rem;
                }
                .at-hero::before {
                    content: '';
                    position: absolute;
                    top: -90px;
                    right: -60px;
                    width: 300px;
                    height: 300px;
                    border-radius: 9999px;
                    background: radial-gradient(circle, rgba(223, 180, 95, 0.16) 0%, rgba(223, 180, 95, 0) 70%);
                    pointer-events: none;
                }
                .at-hero-inner {
                    position: relative;
                    z-index: 2;
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1.25rem;
                }
                .at-hero-icon {
                    width: 3.25rem;
                    height: 3.25rem;
                    border-radius: 0.95rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #dfb45f;
                    flex-shrink: 0;
                    background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.05));
                    border: 1px solid rgba(223,180,95,0.38);
                }
                .at-count-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.45rem 0.9rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 700;
                    color: #dfb45f;
                    background: rgba(223, 180, 95, 0.14);
                    border: 1px solid rgba(223, 180, 95, 0.3);
                }
                .at-online-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.45rem 0.9rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 700;
                    color: #6ee7b7;
                    background: rgba(16, 185, 129, 0.16);
                    border: 1px solid rgba(52, 211, 153, 0.35);
                }
                .at-online-dot {
                    width: 0.5rem;
                    height: 0.5rem;
                    border-radius: 9999px;
                    background: #10b981;
                    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
                    flex-shrink: 0;
                }
                .at-filter-bar {
                    background: #f4f7fb;
                    border-bottom: 1px solid #e2e8f0;
                    padding: 1.1rem 1.25rem;
                }
                .at-filter-grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 0.75rem;
                    align-items: end;
                }
                .at-filter-label {
                    display: block;
                    font-size: 0.6875rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    color: #64748b;
                    margin-bottom: 0.35rem;
                }
                .at-search-wrap {
                    position: relative;
                }
                .at-search-icon {
                    position: absolute;
                    top: 50%;
                    left: 0.75rem;
                    transform: translateY(-50%);
                    color: #94a3b8;
                    pointer-events: none;
                    display: flex;
                    align-items: center;
                }
                .at-search-input {
                    width: 100%;
                    padding: 0.5rem 0.75rem 0.5rem 2.35rem !important;
                    font-size: 0.875rem;
                    background: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #1e293b;
                }
                .at-select, .at-date {
                    width: 100%;
                    padding: 0.5rem 0.75rem !important;
                    font-size: 0.8125rem;
                    background-color: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #334155;
                }
                .at-select {
                    padding-right: 2rem !important;
                }
                @media (min-width: 640px) {
                    .at-filter-grid {
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                    }
                    .at-search-col {
                        grid-column: span 2 / span 2;
                    }
                }
                @media (min-width: 1024px) {
                    .at-filter-grid {
                        grid-template-columns: minmax(200px, 1.8fr) repeat(3, minmax(120px, 1fr)) minmax(125px, 0.95fr) minmax(125px, 0.95fr) auto;
                    }
                    .at-search-col {
                        grid-column: auto;
                    }
                }
            </style>

            {{-- Hero Banner --}}
            <div class="at-hero">
                <div class="at-hero-inner">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="at-hero-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #9fb6d5;">Keamanan &amp; Akuntabilitas</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight mt-0.5">Audit Trail Aktivitas Sistem</h2>
                            <p class="text-xs mt-1" style="color: #c9d7e9;">Pantau riwayat login, perubahan data, unggahan SPJ, dan aktivitas reviu seluruh pengguna.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="at-online-pill">
                            <span class="at-online-dot animate-pulse"></span>
                            {{ $onlineUsers->count() }} User Online
                        </span>
                        <span class="at-count-pill">
                            {{ number_format($logs->total(), 0, ',', '.') }} Log Tercatat
                        </span>
                    </div>
                </div>
            </div>

            {{-- Panel User Sedang Online --}}
            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-2" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <div class="flex items-center gap-2.5">
                        <span class="at-online-dot animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-800">User Sedang Online</h3>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $onlineUsers->count() }} aktif
                        </span>
                    </div>
                    <span class="text-xs text-slate-500">Aktif dalam {{ $onlineThresholdMinutes }} menit terakhir</span>
                </div>

                <div class="p-4">
                    @if ($onlineUsers->isEmpty())
                        <p class="text-xs text-slate-500 text-center py-2">Belum ada user yang terdeteksi aktif.</p>
                    @else
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($onlineUsers as $onlineUser)
                                @php
                                    $roleName = $onlineUser->roles->first()?->name ?? $onlineUser->role ?? 'user';
                                    $roleLabel = ucwords(str_replace('_', ' ', $roleName));
                                    $isCurrentUser = auth()->id() === $onlineUser->id;
                                    $isFilteredUser = (string) $userFilter === (string) $onlineUser->id;
                                @endphp
                                <a href="{{ route('audit-trail.index', array_merge(request()->except('page'), ['user_id' => $onlineUser->id])) }}"
                                    title="Klik untuk filter log aktivitas {{ $onlineUser->name }}"
                                    class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl border transition {{ $isFilteredUser ? 'bg-emerald-50 border-emerald-300 ring-1 ring-emerald-200' : 'bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/40' }}">
                                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-xs font-bold text-slate-800 truncate">{{ $onlineUser->name }}</span>
                                            @if ($isCurrentUser)
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600">Anda</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 truncate">
                                            {{ $roleLabel }}@if ($onlineUser->opd) &middot; {{ $onlineUser->opd->nama }}@endif
                                            &middot; <span class="text-emerald-600 font-medium">{{ $onlineUser->last_seen_at?->locale('id')->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Workspace Card: Horizontal Filter + Table --}}
            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                <form action="{{ route('audit-trail.index') }}" method="GET" class="at-filter-bar">
                    <div class="at-filter-grid">
                        <div class="at-search-col">
                            <label class="at-filter-label">Cari Aktivitas</label>
                            <div class="at-search-wrap">
                                <span class="at-search-icon">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                                </span>
                                <input type="text" name="search" value="{{ $search }}" placeholder="Deskripsi, nama, email..."
                                    class="at-search-input">
                            </div>
                        </div>

                        <div>
                            <label class="at-filter-label">Modul</label>
                            <select name="module" class="at-select" onchange="this.form.submit()">
                                <option value="">Semua Modul</option>
                                @foreach ($moduleLabels as $key => $label)
                                    <option value="{{ $key }}" {{ $moduleFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="at-filter-label">Aksi</label>
                            <select name="action" class="at-select" onchange="this.form.submit()">
                                <option value="">Semua Aksi</option>
                                @foreach ($actionLabels as $key => $label)
                                    <option value="{{ $key }}" {{ $actionFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="at-filter-label">User</label>
                            <select name="user_id" class="at-select" onchange="this.form.submit()">
                                <option value="">Semua User</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" {{ (string) $userFilter === (string) $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="at-filter-label">Dari</label>
                            <input type="date" name="date_from" value="{{ $dateFrom }}" class="at-date" title="Dari tanggal">
                        </div>

                        <div>
                            <label class="at-filter-label">Sampai</label>
                            <input type="date" name="date_to" value="{{ $dateTo }}" class="at-date" title="Sampai tanggal">
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit" class="btn-primary py-2.5 px-4 text-xs shrink-0">Filter</button>
                            @if ($hasAuditFilter)
                                <a href="{{ route('audit-trail.index') }}"
                                    class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition whitespace-nowrap">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>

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
                                <td class="whitespace-nowrap font-mono text-xs text-slate-600">
                                    {{ $log->created_at->format('d/m/Y H:i:s') }}
                                </td>
                                <td>
                                    <p class="font-semibold text-slate-900">{{ $log->user_name ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $log->user_email ?? ($log->user_id ? 'Akun telah dihapus' : 'Tamu') }}</p>
                                </td>
                                <td>
                                    <span class="{{ $actionBadges[$log->action] ?? 'badge-slate' }}">{{ $actionLabels[$log->action] ?? ucfirst($log->action) }}</span>
                                </td>
                                <td class="text-sm font-medium text-slate-700">{{ $moduleLabels[$log->module] ?? ucfirst($log->module) }}</td>
                                <td class="text-sm text-slate-600 max-w-md">{{ $log->description }}</td>
                                <td class="font-mono text-xs text-slate-500 whitespace-nowrap">{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-16 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <p class="font-medium text-slate-500">
                                        @if ($hasAuditFilter)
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
    </div>
</x-app-layout>
