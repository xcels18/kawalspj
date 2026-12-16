<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title !text-xl">Kelola SP2D</h1>
                <p class="text-[13px] text-slate-500 mt-0.5">Surat Perintah Pencairan Dana</p>
            </div>
            <a href="{{ route('sp2d.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah SP2D
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <style>
                .sp2d-hero {
                    position: relative;
                    overflow: hidden;
                    background: linear-gradient(135deg, #101a29 0%, #1b2b42 55%, #243957 100%);
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    box-shadow: 0 20px 40px -15px rgba(16, 26, 41, 0.28);
                    border-radius: 1.25rem;
                    padding: 1.5rem 1.75rem;
                }
                .sp2d-hero::before {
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
                .sp2d-hero-inner {
                    position: relative;
                    z-index: 2;
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1.25rem;
                }
                .sp2d-hero-icon {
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
                .sp2d-hero-cta {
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
                .sp2d-hero-cta:hover {
                    transform: translateY(-1px);
                    filter: brightness(1.05);
                }
                .sp2d-kpi-grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }
                .sp2d-kpi-card {
                    position: relative;
                    overflow: hidden;
                    background: #ffffff;
                    border: 1px solid #e6ecf5;
                    border-radius: 1.125rem;
                    padding: 1.25rem;
                    box-shadow: 0 2px 6px rgba(16, 26, 41, 0.04);
                    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
                }
                .sp2d-kpi-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 24px -8px rgba(16, 26, 41, 0.1);
                    border-color: #c9d7e9;
                }
                .sp2d-kpi-accent {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                }
                .sp2d-kpi-val {
                    font-size: 1.625rem;
                    line-height: 1.2;
                    font-weight: 800;
                    margin-top: 0.35rem;
                    font-variant-numeric: tabular-nums;
                }
                .sp2d-pill {
                    display: inline-flex;
                    align-items: center;
                    padding: 0.4rem 0.875rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 600;
                    transition: all 0.15s ease;
                    white-space: nowrap;
                }
                .sp2d-pill-active {
                    background: #1b2b42;
                    color: #ffffff;
                    box-shadow: 0 4px 10px -2px rgba(27, 43, 66, 0.3);
                }
                .sp2d-pill-idle {
                    background: #ffffff;
                    color: #475569;
                    border: 1px solid #e2e8f0;
                }
                .sp2d-pill-idle:hover {
                    background: #f4f7fb;
                    color: #1b2b42;
                    border-color: #c9d7e9;
                }
                .sp2d-toolbar {
                    background: #f4f7fb;
                    border-bottom: 1px solid #e2e8f0;
                    padding: 1rem 1.25rem;
                    display: flex;
                    flex-direction: column;
                    gap: 1rem;
                }
                .sp2d-filter-row {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 0.75rem;
                    align-items: end;
                }
                .sp2d-filter-label {
                    display: block;
                    font-size: 0.6875rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    color: #64748b;
                    margin-bottom: 0.35rem;
                }
                .sp2d-select {
                    width: 100%;
                    padding: 0.5rem 2rem 0.5rem 0.75rem !important;
                    font-size: 0.8125rem;
                    background-color: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #334155;
                }
                .sp2d-import-box {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.625rem 0.875rem;
                    background: #ffffff;
                    border: 1px dashed #cbd5e1;
                    border-radius: 0.75rem;
                }
                @media (min-width: 768px) {
                    .sp2d-kpi-grid {
                        grid-template-columns: repeat(3, minmax(0, 1fr));
                    }
                    .sp2d-filter-row {
                        grid-template-columns: minmax(200px, 2fr) minmax(120px, 1fr) auto;
                    }
                }
                @media (min-width: 1024px) {
                    .sp2d-toolbar {
                        flex-direction: row;
                        align-items: flex-end;
                        justify-content: space-between;
                    }
                    .sp2d-filter-row {
                        flex: 1;
                        max-width: 34rem;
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

            @if (session('sp2d_import_issues'))
                <div class="card p-4" role="alert">
                    <h2 class="font-semibold mb-3">Detail baris import SP2D yang gagal atau dilewati</h2>
                    <div class="table-container max-h-96 overflow-auto">
                        <table class="table">
                            <thead><tr><th>Baris Excel</th><th>Nomor SP2D</th><th>Penyebab</th></tr></thead>
                            <tbody>
                                @foreach (session('sp2d_import_issues') as $issue)
                                    <tr>
                                        <td>{{ implode(', ', $issue['rows']) ?: '—' }}</td>
                                        <td>{{ $issue['nomor'] }}</td>
                                        <td class="whitespace-normal">{{ $issue['reason'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Hero Banner --}}
            <div class="sp2d-hero">
                <div class="sp2d-hero-inner">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="sp2d-hero-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #9fb6d5;">Manajemen Dokumen Keuangan</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight mt-0.5">Kelola Data SP2D</h2>
                            <p class="text-xs mt-1" style="color: #c9d7e9;">Kelola, filter, dan impor data Surat Perintah Pencairan Dana seluruh OPD.</p>
                        </div>
                    </div>
                    <a href="{{ route('sp2d.create') }}" class="sp2d-hero-cta">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah SP2D
                    </a>
                </div>
            </div>

            {{-- 3 Bento KPI Cards --}}
            <div class="sp2d-kpi-grid">
                <div class="sp2d-kpi-card">
                    <div class="sp2d-kpi-accent" style="background: linear-gradient(90deg, #1b2b42, #496fa0);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total SP2D</p>
                            <p class="sp2d-kpi-val text-brand-900">{{ number_format($totalCount, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">Dokumen SP2D sesuai filter</div>
                </div>

                <div class="sp2d-kpi-card">
                    <div class="sp2d-kpi-accent" style="background: linear-gradient(90deg, #0d9488, #14b8a6);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Nilai SP2D</p>
                            <p class="sp2d-kpi-val text-teal-700 truncate" title="Rp {{ number_format($totalNilai, 0, ',', '.') }}">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">Akumulasi realisasi pencairan</div>
                </div>

                <div class="sp2d-kpi-card">
                    <div class="sp2d-kpi-accent" style="background: linear-gradient(90deg, #c6963b, #dfb45f);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">OPD Terdaftar</p>
                            <p class="sp2d-kpi-val text-slate-800">{{ number_format($opds->count(), 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m8-18h.01M11 8h.01M11 12h.01M15 8h.01M15 12h.01M7 8h.01M7 12h.01M7 16h.01M11 16h.01M15 16h.01"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">Unit kerja aktif pada sistem</div>
                </div>
            </div>

            {{-- Workspace Card: Quick Triwulan Pills + Filter & Import + Table --}}
            @php
                $activeTw = (string) request('triwulan', '');
                $baseTwQuery = request()->except(['page', 'triwulan']);
                $hasSp2dFilter = request()->filled('opd_id') || request()->filled('tahun') || request()->filled('triwulan');
            @endphp
            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                {{-- Quick Triwulan Pills --}}
                <div class="px-5 py-4 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <a href="{{ route('sp2d.index', $baseTwQuery) }}" class="sp2d-pill {{ $activeTw === '' ? 'sp2d-pill-active' : 'sp2d-pill-idle' }}">Semua Triwulan</a>
                        @foreach ([1, 2, 3, 4] as $tw)
                            <a href="{{ route('sp2d.index', array_merge($baseTwQuery, ['triwulan' => $tw])) }}"
                                class="sp2d-pill {{ $activeTw === (string) $tw ? 'sp2d-pill-active' : 'sp2d-pill-idle' }}">
                                Triwulan {{ $tw }}
                            </a>
                        @endforeach
                    </div>
                    @if ($hasSp2dFilter)
                        <a href="{{ route('sp2d.index') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Reset Filter
                        </a>
                    @endif
                </div>

                {{-- Filter & Import Toolbar --}}
                <div class="sp2d-toolbar">
                    <form method="GET" class="sp2d-filter-row">
                        @if ($activeTw !== '')
                            <input type="hidden" name="triwulan" value="{{ $activeTw }}">
                        @endif
                        <div>
                            <label class="sp2d-filter-label">Organisasi Perangkat Daerah</label>
                            <select name="opd_id" class="sp2d-select" onchange="this.form.submit()">
                                <option value="">Semua OPD</option>
                                @foreach ($opds as $opd)
                                <option value="{{ $opd->id }}" {{ request('opd_id') == $opd->id ? 'selected' : '' }}>{{ $opd->nama_opd }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="sp2d-filter-label">Tahun</label>
                            <select name="tahun" class="sp2d-select" onchange="this.form.submit()">
                                <option value="">Semua Tahun</option>
                                @foreach ($availableYears as $tahun)
                                <option value="{{ $tahun }}" {{ (string) request('tahun') === (string) $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn-primary py-2.5 px-4 text-xs shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                            Filter
                        </button>
                    </form>

                    <form action="{{ route('sp2d.import') }}" method="POST" enctype="multipart/form-data" class="sp2d-import-box">
                        @csrf
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" class="text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100">
                        <button type="submit" class="btn-success btn-sm">Import</button>
                        <a href="{{ route('sp2d.template') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800 whitespace-nowrap px-1">Template</a>
                    </form>
                </div>

                {{-- Tabel --}}
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="!py-3">No SP2D</th>
                                <th class="!py-3">OPD</th>
                                <th class="!py-3">Tanggal</th>
                                <th class="!py-3 text-center">TW</th>
                                <th class="!py-3 text-right">Jumlah</th>
                                <th class="!py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sp2ds as $sp2d)
                            <tr>
                                <td class="!py-2.5 font-mono text-[12.5px] font-medium text-slate-900">{{ $sp2d->nomor_sp2d }}</td>
                                <td class="!py-2.5 text-[13px] text-slate-700">{{ $sp2d->opd->nama_opd }}</td>
                                <td class="!py-2.5 text-[13px] text-slate-500 whitespace-nowrap">{{ $sp2d->tanggal->format('d/m/Y') }}</td>
                                <td class="!py-2.5 text-center">
                                    <span class="badge-blue">TW {{ $sp2d->triwulan }}</span>
                                </td>
                                <td class="!py-2.5 text-right text-[13px] font-semibold text-slate-900 tabular-nums whitespace-nowrap">Rp {{ number_format($sp2d->jumlah_total, 0, ',', '.') }}</td>
                                <td class="!py-2.5 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('sp2d.show', $sp2d) }}" class="btn-secondary btn-sm !px-2.5">Detail</a>
                                        <a href="{{ route('sp2d.edit', $sp2d) }}" class="btn btn-sm !px-2.5 bg-amber-50 text-amber-700 border border-amber-100 hover:bg-amber-100">Edit</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Belum ada data SP2D
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($sp2ds->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100 text-[13px]">
                    {{ $sp2ds->withQueryString()->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
