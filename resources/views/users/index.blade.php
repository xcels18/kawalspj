<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Kelola User</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola akun admin, irban, inspektur, dan sekretaris beserta wilayah kerjanya</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah User
            </a>
        </div>
    </x-slot>

    @php
        $roleBadges = [
            'admin' => 'badge-purple',
            'irban' => 'badge-blue',
            'operator_irban' => 'badge-indigo',
            'inspektur' => 'badge-green',
            'sekretaris' => 'badge-blue',
            'aklap' => 'badge-amber',
        ];
        $roleLabels = [
            'admin' => 'Admin',
            'irban' => 'Irban',
            'operator_irban' => 'Operator Irban',
            'inspektur' => 'Inspektur',
            'sekretaris' => 'Sekretaris',
            'aklap' => 'AKLAP BPKAD',
        ];
        $roleAvatarColors = [
            'admin' => 'bg-purple-100 text-purple-700',
            'irban' => 'bg-blue-100 text-blue-700',
            'operator_irban' => 'bg-indigo-100 text-indigo-700',
            'inspektur' => 'bg-emerald-100 text-emerald-700',
            'sekretaris' => 'bg-blue-100 text-blue-700',
            'aklap' => 'bg-amber-100 text-amber-700',
        ];
    @endphp

    @php
        $totalUsers = $roleCounts->sum();
        $adminCount = $roleCounts['admin'] ?? 0;
        $irbanCount = $roleCounts['irban'] ?? 0;
        $inspekturCount = $roleCounts['inspektur'] ?? 0;
        $adminPct = $totalUsers > 0 ? round(($adminCount / $totalUsers) * 100) : 0;
        $irbanPct = $totalUsers > 0 ? round(($irbanCount / $totalUsers) * 100) : 0;
        $inspekturPct = $totalUsers > 0 ? round(($inspekturCount / $totalUsers) * 100) : 0;
    @endphp

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <style>
                .usr-hero {
                    position: relative;
                    overflow: hidden;
                    background: linear-gradient(135deg, #101a29 0%, #1b2b42 55%, #243957 100%);
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    box-shadow: 0 20px 40px -15px rgba(16, 26, 41, 0.28);
                    border-radius: 1.25rem;
                    padding: 1.5rem 1.75rem;
                }
                .usr-hero::before {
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
                .usr-hero-inner {
                    position: relative;
                    z-index: 2;
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1.25rem;
                }
                .usr-hero-icon {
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
                .usr-hero-cta {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.625rem 1.125rem;
                    border-radius: 0.75rem;
                    font-size: 0.8125rem;
                    font-weight: 700;
                    color: #101a29;
                    background: linear-gradient(135deg, #ecc574 0%, #dfb45f 100%);
                    box-shadow: 0 6px 16px -4px rgba(223, 180, 95, 0.45);
                    transition: transform 0.15s ease, filter 0.15s ease;
                }
                .usr-hero-cta:hover {
                    transform: translateY(-1px);
                    filter: brightness(1.05);
                }
                .usr-kpi-grid {
                    display: grid;
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 1rem;
                }
                .usr-kpi-card {
                    position: relative;
                    overflow: hidden;
                    background: #ffffff;
                    border: 1px solid #e6ecf5;
                    border-radius: 1.125rem;
                    padding: 1.25rem;
                    box-shadow: 0 2px 6px rgba(16, 26, 41, 0.04);
                    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
                }
                .usr-kpi-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 24px -8px rgba(16, 26, 41, 0.1);
                    border-color: #c9d7e9;
                }
                .usr-kpi-accent {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                }
                .usr-kpi-val {
                    font-size: 1.875rem;
                    line-height: 1.15;
                    font-weight: 800;
                    margin-top: 0.35rem;
                    font-variant-numeric: tabular-nums;
                }
                .usr-pill {
                    display: inline-flex;
                    align-items: center;
                    padding: 0.4rem 0.875rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 600;
                    transition: all 0.15s ease;
                    white-space: nowrap;
                }
                .usr-pill-active {
                    background: #1b2b42;
                    color: #ffffff;
                    box-shadow: 0 4px 10px -2px rgba(27, 43, 66, 0.3);
                }
                .usr-pill-idle {
                    background: #ffffff;
                    color: #475569;
                    border: 1px solid #e2e8f0;
                }
                .usr-pill-idle:hover {
                    background: #f4f7fb;
                    color: #1b2b42;
                    border-color: #c9d7e9;
                }
                .usr-filter-bar {
                    background: #f4f7fb;
                    border-bottom: 1px solid #e2e8f0;
                    padding: 1rem 1.25rem;
                }
                .usr-search-row {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 0.75rem;
                }
                .usr-search-wrap {
                    position: relative;
                    flex: 1;
                    min-width: 220px;
                }
                .usr-search-icon {
                    position: absolute;
                    top: 50%;
                    left: 0.75rem;
                    transform: translateY(-50%);
                    color: #94a3b8;
                    pointer-events: none;
                    display: flex;
                    align-items: center;
                }
                .usr-search-input {
                    width: 100%;
                    padding: 0.55rem 0.75rem 0.55rem 2.35rem !important;
                    font-size: 0.875rem;
                    background: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #1e293b;
                }
                @media (min-width: 1024px) {
                    .usr-kpi-grid {
                        grid-template-columns: repeat(4, minmax(0, 1fr));
                    }
                }
            </style>

            @if (session('success'))
                <div class="alert-success !mb-0">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert-error !mb-0">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Hero Banner --}}
            <div class="usr-hero">
                <div class="usr-hero-inner">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="usr-hero-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a4 4 0 10-4-4"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #9fb6d5;">Manajemen Akses &amp; Peran</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight mt-0.5">Kelola Akun Pengguna</h2>
                            <p class="text-xs mt-1" style="color: #c9d7e9;">Atur akun admin, irban, operator irban, inspektur, dan sekretaris beserta penugasan wilayah OPD.</p>
                        </div>
                    </div>
                    <a href="{{ route('users.create') }}" class="usr-hero-cta">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah User
                    </a>
                </div>
            </div>

            {{-- 4 Bento KPI Cards --}}
            <div class="usr-kpi-grid">
                <div class="usr-kpi-card">
                    <div class="usr-kpi-accent" style="background: linear-gradient(90deg, #1b2b42, #496fa0);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total User</p>
                            <p class="usr-kpi-val text-brand-900">{{ $totalUsers }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-5.13a4 4 0 11-8 0 4 4 0 018 0zm6 2a4 4 0 10-4-4"/></svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-500">Seluruh akun aktif</span>
                        <span class="font-semibold text-brand-700 bg-brand-50 px-2 py-0.5 rounded-md">100%</span>
                    </div>
                </div>

                <div class="usr-kpi-card">
                    <div class="usr-kpi-accent" style="background: linear-gradient(90deg, #7c3aed, #a78bfa);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Admin</p>
                            <p class="usr-kpi-val text-purple-700">{{ $adminCount }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-slate-500">Administrator sistem</span>
                            <span class="font-semibold text-purple-700">{{ $adminPct }}%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-purple-100 overflow-hidden">
                            <div class="h-full rounded-full bg-purple-500" style="width: {{ $adminPct }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="usr-kpi-card">
                    <div class="usr-kpi-accent" style="background: linear-gradient(90deg, #2563eb, #60a5fa);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Irban</p>
                            <p class="usr-kpi-val text-blue-700">{{ $irbanCount }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-slate-500">Inspektur pembantu</span>
                            <span class="font-semibold text-blue-700">{{ $irbanPct }}%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-blue-100 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-500" style="width: {{ $irbanPct }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="usr-kpi-card">
                    <div class="usr-kpi-accent" style="background: linear-gradient(90deg, #059669, #10b981);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Inspektur</p>
                            <p class="usr-kpi-val text-emerald-600">{{ $inspekturCount }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-slate-500">Pimpinan inspektorat</span>
                            <span class="font-semibold text-emerald-700">{{ $inspekturPct }}%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-emerald-100 overflow-hidden">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $inspekturPct }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Workspace Card: Quick Role Pills + Search + Table --}}
            @php
                $baseRoleQuery = $search !== '' ? ['search' => $search] : [];
            @endphp
            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                {{-- Quick Role Filter Pills --}}
                <div class="px-5 py-4 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('users.index', $baseRoleQuery) }}" class="usr-pill {{ $roleFilter === '' ? 'usr-pill-active' : 'usr-pill-idle' }}">Semua Role</a>
                        @foreach ($roleLabels as $rKey => $rLabel)
                            <a href="{{ route('users.index', array_merge($baseRoleQuery, ['role' => $rKey])) }}"
                                class="usr-pill {{ $roleFilter === $rKey ? 'usr-pill-active' : 'usr-pill-idle' }}">
                                {{ $rLabel }}
                            </a>
                        @endforeach
                    </div>
                    @if ($search !== '' || $roleFilter !== '')
                        <a href="{{ route('users.index') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Reset Filter
                        </a>
                    @endif
                </div>

                {{-- Horizontal Search Bar --}}
                <form action="{{ route('users.index') }}" method="GET" class="usr-filter-bar">
                    @if ($roleFilter !== '')
                        <input type="hidden" name="role" value="{{ $roleFilter }}">
                    @endif
                    <div class="usr-search-row">
                        <div class="usr-search-wrap">
                            <span class="usr-search-icon">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                            </span>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau alamat email pengguna..."
                                class="usr-search-input">
                        </div>
                        <button type="submit" class="btn-primary py-2.5 px-4 text-xs shrink-0">Cari</button>
                    </div>
                </form>

                <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Wilayah Kerja</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0 font-semibold text-sm {{ $roleAvatarColors[$user->role] ?? 'bg-slate-100 text-slate-600' }}">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900 truncate">{{ $user->name }}</p>
                                        @if ($user->jabatan)
                                            <p class="text-xs font-medium text-indigo-700 truncate">{{ $user->jabatan }}</p>
                                        @endif
                                        <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="{{ $roleBadges[$user->role] ?? 'badge-slate' }}">{{ $roleLabels[$user->role] ?? ucfirst($user->role) }}</span>
                            </td>
                            <td>
                                @if ($user->role === 'irban')
                                    @if ($user->auditorOpdAssignments->count() > 0)
                                        <div class="flex flex-wrap gap-1.5 max-w-xs">
                                            @foreach ($user->auditorOpdAssignments as $assignment)
                                                <span class="badge-slate">{{ $assignment->opd->singkatan ?? $assignment->opd->nama_opd }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-amber-600 text-xs font-medium">Belum ada wilayah kerja</span>
                                    @endif
                                @elseif ($user->role === 'operator_irban')
                                    @if ($user->parentIrban)
                                        <span class="text-slate-600 text-xs">Menginduk ke <span class="font-medium text-slate-800">{{ $user->parentIrban->name }}</span></span>
                                    @else
                                        <span class="text-amber-600 text-xs font-medium">Belum ada Irban induk</span>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-sm">Semua OPD</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('users.edit', $user) }}"
                                        title="Edit user"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-amber-50 text-amber-600 border border-amber-100 hover:bg-amber-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Hapus user"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 transition-colors">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-16 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <p class="font-medium text-slate-500">
                                    @if ($search !== '' || $roleFilter !== '')
                                        Tidak ada user yang cocok dengan pencarian
                                    @else
                                        Belum ada data user
                                    @endif
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
            @endif
        </div>
        </div>
    </div>
</x-app-layout>
