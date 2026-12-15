<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Upload &amp; Reviu SPJ</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    @if (($mode ?? 'sp2d_list') === 'opd_list')
                        Pilih OPD untuk melihat detail SP2D
                    @else
                        Upload Surat Pertanggungjawaban &amp; catatan reviu per SP2D
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-5">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="alert-success">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert-error">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert-error">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (($mode ?? 'sp2d_list') === 'opd_list')
                {{-- ================= TAHAP 1: RINGKASAN PER OPD ================= --}}
                <style>
                    .opdlist-hero {
                        background: #ffffff;
                        border: 1px solid #dadce0;
                        border-radius: 0.75rem;
                        padding: 1.25rem 1.5rem;
                        margin-bottom: 1.5rem;
                        box-shadow: 0 1px 2px rgba(60, 64, 67, 0.08);
                        color: #0f172a;
                    }
                    .opdlist-hero-title-block {
                        border-left: 3px solid #1d4ed8;
                        padding-left: 1rem;
                    }
                    .opdlist-hero-row {
                        display: flex;
                        flex-direction: column;
                        gap: 1.25rem;
                    }
                    .opdlist-hero-stats {
                        display: grid;
                        grid-template-columns: repeat(2, minmax(0, 1fr));
                        gap: 0.75rem 1.25rem;
                        flex-shrink: 0;
                        font-variant-numeric: tabular-nums;
                    }
                    @media (min-width: 640px) {
                        .opdlist-hero-stats {
                            grid-template-columns: repeat(4, auto);
                            gap: 0.5rem 1.5rem;
                        }
                    }
                    @media (min-width: 1024px) {
                        .opdlist-hero-row {
                            flex-direction: row;
                            align-items: center;
                            justify-content: space-between;
                        }
                        .opdlist-hero-stats {
                            border-left: 1px solid #e2e8f0;
                            padding-left: 1.5rem;
                        }
                    }
                    .opdlist-hero-inner {
                        position: relative;
                        z-index: 2;
                        display: flex;
                        flex-wrap: wrap;
                        align-items: center;
                        justify-content: space-between;
                        gap: 1.25rem;
                    }
                    .opdlist-hero-icon {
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
                    .opdlist-kpi-grid {
                        display: grid;
                        grid-template-columns: 1fr;
                        gap: 1rem;
                        margin-bottom: 1.5rem;
                    }
                    .opdlist-kpi-card {
                        position: relative;
                        overflow: hidden;
                        background: #ffffff;
                        border: 1px solid #e6ecf5;
                        border-radius: 1.125rem;
                        padding: 1.25rem;
                        box-shadow: 0 2px 6px rgba(16, 26, 41, 0.04);
                        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
                    }
                    .opdlist-kpi-card:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 12px 24px -8px rgba(16, 26, 41, 0.1);
                        border-color: #c9d7e9;
                    }
                    .opdlist-kpi-accent {
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        height: 3px;
                    }
                    .opdlist-kpi-val {
                        font-size: 1.625rem;
                        line-height: 1.2;
                        font-weight: 800;
                        margin-top: 0.35rem;
                        font-variant-numeric: tabular-nums;
                    }
                    .opdlist-table th,
                    .opdlist-table td {
                        padding: 0.75rem 0.625rem !important;
                        vertical-align: middle;
                    }
                    .opdlist-table thead th {
                        white-space: nowrap;
                        font-size: 10.5px;
                        letter-spacing: 0.04em;
                    }
                    .opdlist-table tbody td {
                        font-size: 0.8125rem;
                        font-variant-numeric: tabular-nums;
                    }
                    .opdlist-table .opd-name-col {
                        min-width: 230px;
                        max-width: 320px;
                        white-space: normal;
                    }
                    .opdlist-filter-bar {
                        background: #f4f7fb;
                        border-bottom: 1px solid #e2e8f0;
                        padding: 1rem 1.25rem;
                    }
                    .opdlist-filter-row {
                        display: grid;
                        grid-template-columns: 1fr;
                        gap: 0.75rem;
                        align-items: end;
                    }
                    .opdlist-filter-label {
                        display: block;
                        font-size: 0.6875rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #64748b;
                        margin-bottom: 0.35rem;
                    }
                    .opdlist-search-wrap {
                        position: relative;
                    }
                    .opdlist-search-icon {
                        position: absolute;
                        top: 50%;
                        left: 0.75rem;
                        transform: translateY(-50%);
                        color: #94a3b8;
                        pointer-events: none;
                        display: flex;
                        align-items: center;
                    }
                    .opdlist-search-input {
                        width: 100%;
                        padding: 0.5rem 0.75rem 0.5rem 2.35rem !important;
                        font-size: 0.875rem;
                        background: #ffffff;
                        border: 1px solid #cbd5e1;
                        border-radius: 0.65rem;
                        color: #1e293b;
                    }
                    .opdlist-select {
                        width: 100%;
                        padding: 0.5rem 2rem 0.5rem 0.75rem !important;
                        font-size: 0.875rem;
                        background-color: #ffffff;
                        border: 1px solid #cbd5e1;
                        border-radius: 0.65rem;
                        color: #334155;
                    }
                    @media (min-width: 768px) {
                        .opdlist-kpi-grid {
                            grid-template-columns: repeat(3, minmax(0, 1fr));
                        }
                        .opdlist-filter-row {
                            grid-template-columns: minmax(220px, 2fr) auto;
                        }
                        .opdlist-filter-row.has-irban {
                            grid-template-columns: minmax(200px, 1.5fr) minmax(220px, 2fr) auto;
                        }
                    }
                </style>

                {{-- Hero Banner (Seragam dengan Dashboard & Rekap Capaian) --}}
                @php
                    $ulTotalAkun = $opdSummaries->sum('total_akun');
                    $ulAkunDenganBukti = $opdSummaries->sum('akun_dengan_bukti');
                    $ulCapaianAktual = $ulTotalAkun > 0 ? round(($ulAkunDenganBukti / $ulTotalAkun) * 100, 1) : 0;
                    $ulAngLengkap = $opdSummaries->sum('anggaran_lengkap');
                    $ulAngPerbaikan = $opdSummaries->sum('anggaran_perlu_perbaikan');
                    $ulAngBlmDinilai = $opdSummaries->sum('anggaran_belum_dinilai');
                    $ulAngBlmBukti = $opdSummaries->sum('anggaran_tidak_ada_bukti');
                    $ulTotalNilaiAkun = $ulAngLengkap + $ulAngPerbaikan + $ulAngBlmDinilai + $ulAngBlmBukti;
                    $ulPctLengkap = $ulTotalNilaiAkun > 0 ? round(($ulAngLengkap / $ulTotalNilaiAkun) * 100, 1) : 0;
                    $ulPctPerbaikan = $ulTotalNilaiAkun > 0 ? round(($ulAngPerbaikan / $ulTotalNilaiAkun) * 100, 1) : 0;
                    $ulPctBlmDinilai = $ulTotalNilaiAkun > 0 ? round(($ulAngBlmDinilai / $ulTotalNilaiAkun) * 100, 1) : 0;
                    $ulPctBlmBukti = $ulTotalNilaiAkun > 0 ? round(($ulAngBlmBukti / $ulTotalNilaiAkun) * 100, 1) : 0;
                @endphp
                <div class="opdlist-hero">
                    <div class="opdlist-hero-row">
                        <div class="min-w-0 opdlist-hero-title-block">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold"
                                style="background: #eff6ff; color: #1d4ed8;">
                                Monitoring &amp; Reviu SPJ
                            </span>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight mt-2" style="color: #0f172a;">
                                Ringkasan Kelengkapan SPJ per OPD
                            </h2>
                            <div class="flex flex-wrap items-center gap-1.5 mt-2 text-xs" style="font-variant-numeric: tabular-nums;">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-slate-600"><strong class="text-slate-900">{{ number_format($opdSummaries->count(), 0, ',', '.') }}</strong> OPD</span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-slate-600"><strong class="text-slate-900">{{ number_format($totalSp2dSemua, 0, ',', '.') }}</strong> SP2D</span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-slate-600"><strong class="text-slate-900">{{ number_format($ulTotalAkun, 0, ',', '.') }}</strong> Akun Belanja</span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800">Capaian Bukti <strong class="text-emerald-700">{{ number_format($ulCapaianAktual, 1) }}%</strong></span>
                            </div>
                        </div>

                        <div class="opdlist-hero-stats">
                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Lengkap</div>
                                <div class="text-lg font-bold leading-tight mt-0.5" style="color: #047857;">{{ $ulPctLengkap }}%</div>
                                <div class="text-[11px] text-slate-700 whitespace-nowrap">Rp {{ number_format($opdSummaries->sum('anggaran_lengkap'), 0, ',', '.') }}</div>
                            </div>

                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Tdk Lengkap</div>
                                <div class="text-lg font-bold leading-tight mt-0.5" style="color: #b45309;">{{ $ulPctPerbaikan }}%</div>
                                <div class="text-[11px] text-slate-700 whitespace-nowrap">Rp {{ number_format($opdSummaries->sum('anggaran_perlu_perbaikan'), 0, ',', '.') }}</div>
                            </div>

                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Blm Dinilai</div>
                                <div class="text-lg font-bold leading-tight mt-0.5 text-slate-600">{{ $ulPctBlmDinilai }}%</div>
                                <div class="text-[11px] text-slate-700 whitespace-nowrap">Rp {{ number_format($opdSummaries->sum('anggaran_belum_dinilai'), 0, ',', '.') }}</div>
                            </div>

                            <div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-500">Tdk Ada Bukti</div>
                                <div class="text-lg font-bold leading-tight mt-0.5" style="color: #be123c;">{{ $ulPctBlmBukti }}%</div>
                                <div class="text-[11px] text-slate-700 whitespace-nowrap">Rp {{ number_format($opdSummaries->sum('anggaran_tidak_ada_bukti'), 0, ',', '.') }}</div>
                            </div>

                            <div style="grid-column: 1 / -1; text-align: right; font-size: 10px; color: #64748b; margin-top: 2px;">
                                * Persentase dihitung berdasarkan nilai anggaran
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3 Bento KPI Cards --}}
                <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                    {{-- Filter Toolbar --}}
                    <form method="GET" action="{{ route('spj.upload') }}" class="opdlist-filter-bar">
                        @if ($sortDirection)
                            <input type="hidden" name="sort_kelengkapan" value="{{ $sortDirection }}">
                        @endif
                        <div class="opdlist-filter-row {{ $showIrbanFilter ? 'has-irban' : '' }}">
                            @if ($showIrbanFilter)
                                <div>
                                    <label class="opdlist-filter-label">Wilayah Irban</label>
                                    <select name="irban_id" aria-label="Filter Irban" class="opdlist-select" onchange="this.form.submit()">
                                        <option value="">Semua Irban</option>
                                        @foreach ($irbanUsers as $irban)
                                            <option value="{{ $irban->id }}" {{ (string) request('irban_id') === (string) $irban->id ? 'selected' : '' }}>{{ $irban->jabatan ?: $irban->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div>
                                <label class="opdlist-filter-label">Cari Nama OPD</label>
                                <div class="opdlist-search-wrap">
                                    <span class="opdlist-search-icon">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                    </span>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama OPD..."
                                        class="opdlist-search-input">
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="btn-primary py-2.5 px-4 text-xs shrink-0">Cari</button>
                                @if (request()->filled('search') || ($showIrbanFilter && request()->filled('irban_id')))
                                    <a href="{{ route('spj.upload') }}"
                                        class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition whitespace-nowrap">
                                        Reset
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>

                    @php
                        $canInspectAccounts = auth()->user()->can('export_reports');
                    @endphp
                    <div x-data="rekapCapaianModal()">
                    <div class="table-container">
                        <table class="table opdlist-table">
                            <thead>
                                <tr>
                                    <th class="w-10 text-center">No</th>
                                    <th class="opd-name-col">Nama OPD</th>
                                    <th class="text-center">SP2D</th>
                                    <th class="text-right">Total Anggaran</th>
                                    <th class="text-center" title="Total Akun Belanja">Akun</th>
                                    <th class="text-center" title="Bukti Lengkap">Lengkap</th>
                                    <th class="text-center" title="Perlu Perbaikan">Perbaikan</th>
                                    <th class="text-center" title="Belum Dinilai">Blm Dinilai</th>
                                    <th class="text-center" title="Tidak Ada Bukti">Tdk Ada Bukti</th>
                                    <th class="w-36" aria-sort="{{ $sortDirection === 'desc' ? 'descending' : ($sortDirection === 'asc' ? 'ascending' : 'none') }}">
                                        <a href="{{ route('spj.upload', array_merge(request()->except('page'), ['sort_kelengkapan' => $sortDirection === 'desc' ? 'asc' : 'desc'])) }}"
                                            class="inline-flex items-center gap-1.5 hover:text-brand-700"
                                            title="{{ $sortDirection === 'desc' ? 'Urutkan dari terkecil ke terbesar' : 'Urutkan dari terbesar ke terkecil' }}">
                                            Capaian
                                            <span aria-hidden="true">{{ $sortDirection === 'desc' ? '↓' : ($sortDirection === 'asc' ? '↑' : '↕') }}</span>
                                        </a>
                                    </th>
                                    <th class="text-center w-24">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($opdSummaries as $index => $item)
                                    @php
                                        $pct = $item->persentase;
                                        $barGradient = $pct >= 80 ? 'from-emerald-400 to-emerald-600' : ($pct >= 40 ? 'from-amber-400 to-amber-600' : 'from-red-400 to-red-500');
                                        $pctText = $pct >= 80 ? 'text-emerald-700' : ($pct >= 40 ? 'text-amber-700' : 'text-red-600');
                                        $initial = mb_strtoupper(mb_substr($item->opd->nama_opd, 0, 1));
                                    @endphp
                                    <tr>
                                        <td class="text-center font-medium text-slate-500">{{ $index + 1 }}</td>
                                        <td class="opd-name-col">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-700 to-brand-900 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                                    {{ $initial }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-900 leading-snug">{{ $item->opd->nama_opd }}</p>
                                                    @if ($item->opd->singkatan)
                                                        <p class="text-[11px] text-slate-400 leading-tight mt-0.5">{{ $item->opd->singkatan }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center text-slate-600">{{ $item->total_sp2d }}</td>
                                        <td class="text-right font-medium text-slate-900 whitespace-nowrap">Rp {{ number_format($item->total_anggaran, 0, ',', '.') }}</td>
                                        <td class="text-center font-semibold text-slate-700">{{ $item->total_akun }}</td>
                                        <td class="text-center">
                                            <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                                {{ $item->akun_lengkap }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($canInspectAccounts && $item->akun_perlu_perbaikan > 0)
                                                <button type="button"
                                                    @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'perlu_perbaikan']) }}')"
                                                    class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100 hover:ring-2 hover:ring-amber-300 transition cursor-pointer"
                                                    title="Klik untuk melihat rincian akun Perlu Perbaikan">
                                                    {{ $item->akun_perlu_perbaikan }}
                                                </button>
                                            @else
                                                <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                                    {{ $item->akun_perlu_perbaikan }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($canInspectAccounts && $item->akun_belum_dinilai > 0)
                                                <button type="button"
                                                    @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'belum_dinilai']) }}')"
                                                    class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 hover:ring-2 hover:ring-slate-300 transition cursor-pointer"
                                                    title="Klik untuk melihat rincian akun Belum Dinilai">
                                                    {{ $item->akun_belum_dinilai }}
                                                </button>
                                            @else
                                                <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                                    {{ $item->akun_belum_dinilai }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($canInspectAccounts && $item->akun_tidak_ada_bukti > 0)
                                                <button type="button"
                                                    @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'tidak_ada_bukti']) }}')"
                                                    class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 hover:bg-red-100 hover:ring-2 hover:ring-red-300 transition cursor-pointer"
                                                    title="Klik untuk melihat rincian akun Tidak Ada Bukti">
                                                    {{ $item->akun_tidak_ada_bukti }}
                                                </button>
                                            @else
                                                <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                                    {{ $item->akun_tidak_ada_bukti }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden shadow-inner">
                                                    <div class="h-full rounded-full bg-gradient-to-r {{ $barGradient }}" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold {{ $pctText }} w-12 text-right">{{ $pct }}%</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('spj.upload', array_merge(['opd_id' => $item->opd->id], $showIrbanFilter && request()->filled('irban_id') ? ['irban_id' => request('irban_id')] : [])) }}" class="btn-primary btn-sm whitespace-nowrap">
                                                Detail
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            Tidak ada OPD yang sesuai
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($canInspectAccounts)
                        {{-- Modal Rincian Akun Belanja --}}
                        <div x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            @keydown.escape.window="closeModal()"
                            class="fixed inset-0 z-50 flex items-center justify-center p-4"
                            style="display: none; background-color: rgba(15, 23, 42, 0.65); backdrop-filter: blur(3px);">
                            <div @click.outside="closeModal()"
                                class="bg-white rounded-2xl shadow-2xl w-full max-w-5xl flex flex-col overflow-hidden"
                                style="max-height: 86vh; border: 1px solid rgba(15, 45, 52, 0.15);">

                                <div class="px-6 py-5 flex items-start justify-between gap-4 shrink-0"
                                    style="background: linear-gradient(135deg, #101a29 0%, #1b2b42 60%, #243957 100%); border-bottom: 3px solid #dfb45f;">
                                    <div class="flex items-start gap-3.5 min-w-0">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 mt-0.5"
                                            style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18);">
                                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-[10px] font-bold uppercase tracking-widest" style="color: #9dd4d8;">Rincian Akun Belanja</span>
                                                <span style="color: rgba(255,255,255,0.35);">&bull;</span>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                                    :style="statusHeaderBadgeStyle(data?.status)"
                                                    x-text="data?.status_label || 'Memuat...'"></span>
                                            </div>
                                            <h3 class="text-lg font-bold text-white mt-1 leading-snug" x-text="data?.opd_nama || 'Memuat data OPD...'"></h3>
                                            <p class="text-xs mt-0.5" style="color: #c2dfe2;">Dikelompokkan per nomor SP2D untuk memisahkan Nilai Akun dan Nilai SP2D secara jelas.</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="closeModal()"
                                        class="w-8 h-8 rounded-lg flex items-center justify-center text-white transition shrink-0"
                                        style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18);"
                                        onmouseover="this.style.background='rgba(255,255,255,0.22)'"
                                        onmouseout="this.style.background='rgba(255,255,255,0.12)'"
                                        title="Tutup">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>

                                <div class="p-6 flex-1 min-h-0 space-y-5 bg-slate-50" style="overflow-y: auto; -webkit-overflow-scrolling: touch;">
                                    <template x-if="loading">
                                        <div class="py-16 text-center text-slate-500">
                                            <svg class="w-8 h-8 animate-spin mx-auto mb-3 text-brand-600" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                            </svg>
                                            <p class="text-sm font-medium">Memuat rincian akun belanja...</p>
                                        </div>
                                    </template>

                                    <template x-if="!loading && error">
                                        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" x-text="error"></div>
                                    </template>

                                    <template x-if="!loading && !error && data">
                                        <div class="space-y-5">
                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                                <div class="bg-white rounded-xl p-4 shadow-sm" style="border: 1px solid #e2e8f0; border-left: 4px solid #1e5e68;">
                                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jumlah Akun / SP2D</p>
                                                    <p class="text-xl font-extrabold text-slate-900 mt-1">
                                                        <span x-text="data.total_akun"></span> <span class="text-sm font-semibold text-slate-600">Akun</span>
                                                    </p>
                                                    <p class="text-xs text-slate-400 mt-0.5">Tersebar pada <span class="font-semibold text-slate-600" x-text="data.total_sp2d"></span> dokumen SP2D</p>
                                                </div>
                                                <div class="bg-white rounded-xl p-4 shadow-sm" style="border: 1px solid #e2e8f0; border-left: 4px solid #d4a017;">
                                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Nilai Akun (<span x-text="data.status_label"></span>)</p>
                                                    <p class="text-xl font-extrabold text-slate-900 mt-1" style="font-variant-numeric: tabular-nums;" x-text="formatRupiah(data.total_nilai_akun)"></p>
                                                    <p class="text-xs text-slate-400 mt-0.5">Akumulasi nilai akun pada kategori ini</p>
                                                </div>
                                                <div class="bg-white rounded-xl p-4 shadow-sm" style="border: 1px solid #e2e8f0; border-left: 4px solid #64748b;">
                                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Nilai SP2D Terkait</p>
                                                    <p class="text-xl font-extrabold text-slate-800 mt-1" style="font-variant-numeric: tabular-nums;" x-text="formatRupiah(data.total_nilai_sp2d)"></p>
                                                    <p class="text-xs text-slate-400 mt-0.5">Nilai total SP2D yang memuat akun di bawah</p>
                                                </div>
                                            </div>

                                            <template x-if="data.groups.length === 0">
                                                <div class="bg-white rounded-xl border border-slate-200 py-12 text-center text-slate-400 text-sm">
                                                    Tidak ada akun belanja pada kategori ini.
                                                </div>
                                            </template>

                                            <template x-for="(group, gIdx) in data.groups" :key="gIdx">
                                                <div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border: 1px solid #dde5ec;">
                                                    <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3"
                                                        style="background: linear-gradient(90deg, #f1f6f8 0%, #f8fafc 100%); border-bottom: 1px solid #e2e8f0;">
                                                        <div class="flex items-center gap-3 flex-wrap">
                                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-white text-xs font-bold shrink-0"
                                                                style="background-color: #164650;" x-text="gIdx + 1"></span>
                                                            <div>
                                                                <a :href="group.review_url"
                                                                    class="text-sm font-bold text-brand-700 hover:text-brand-900 hover:underline leading-tight inline-flex items-center gap-1.5"
                                                                    title="Klik untuk langsung membuka modal Reviu SP2D ini">
                                                                    <span x-text="group.nomor_sp2d"></span>
                                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                                                </a>
                                                                <p class="text-[11px] text-slate-500 mt-0.5">Tanggal SP2D: <span class="font-medium text-slate-700" x-text="group.tanggal"></span></p>
                                                            </div>
                                                        </div>
                                                        <div class="px-3 py-1.5 rounded-lg bg-white text-right" style="border: 1px solid #dde5ec;">
                                                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 leading-none">Nilai SP2D</p>
                                                            <p class="text-sm font-extrabold text-slate-900 mt-1 leading-none" style="font-variant-numeric: tabular-nums;" x-text="formatRupiah(group.nilai_sp2d)"></p>
                                                        </div>
                                                    </div>

                                                    <div class="overflow-x-auto">
                                                        <table class="w-full text-sm">
                                                            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                                                <tr>
                                                                    <th class="px-4 py-2.5 text-center w-10">No</th>
                                                                    <th class="px-4 py-2.5 text-left w-40">Kode Belanja</th>
                                                                    <th class="px-4 py-2.5 text-left">Uraian Akun Belanja</th>
                                                                    <th class="px-4 py-2.5 text-right w-40">Nilai Akun</th>
                                                                    <th class="px-4 py-2.5 text-left w-52" x-show="data.status === 'perlu_perbaikan'">Catatan Reviu</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="divide-y divide-slate-100">
                                                                <template x-for="(item, iIdx) in group.items" :key="iIdx">
                                                                    <tr class="hover:bg-slate-50">
                                                                        <td class="px-4 py-2.5 text-center text-slate-400 text-xs font-medium" x-text="iIdx + 1"></td>
                                                                        <td class="px-4 py-2.5 font-mono text-xs text-slate-700 whitespace-nowrap" x-text="item.kode_belanja"></td>
                                                                        <td class="px-4 py-2.5 text-slate-800 text-xs leading-relaxed" x-text="item.uraian"></td>
                                                                        <td class="px-4 py-2.5 text-right font-semibold text-slate-900 text-xs whitespace-nowrap" style="font-variant-numeric: tabular-nums;" x-text="formatRupiah(item.nilai)"></td>
                                                                        <td class="px-4 py-2.5 text-xs text-amber-800 leading-relaxed" x-show="data.status === 'perlu_perbaikan'" x-text="item.catatan_reviu || '-'"></td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                            <tfoot style="background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                                                                <tr>
                                                                    <td colspan="3" class="px-4 py-2.5 text-right text-xs font-semibold text-slate-600">
                                                                        Subtotal Nilai Akun pada SP2D ini
                                                                    </td>
                                                                    <td class="px-4 py-2.5 text-right text-xs font-extrabold whitespace-nowrap" style="color: #164650; font-variant-numeric: tabular-nums;" x-text="formatRupiah(group.subtotal_akun)"></td>
                                                                    <td x-show="data.status === 'perlu_perbaikan'"></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                <div class="px-6 py-3.5 border-t border-slate-200 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
                                    <p class="text-[11px] text-slate-400">* Nilai Akun adalah nilai rincian akun pada kategori ini; Nilai SP2D adalah nilai keseluruhan dokumen SP2D.</p>
                                    <button type="button" @click="closeModal()" class="btn-secondary btn-sm px-4">Tutup</button>
                                </div>
                            </div>
                        </div>
                    @endif
                    </div>

                    @push('scripts')
                    <script>
                        function rekapCapaianModal() {
                            return {
                                open: false,
                                loading: false,
                                error: null,
                                data: null,
                                async openModal(url) {
                                    this.open = true;
                                    this.loading = true;
                                    this.error = null;
                                    this.data = null;

                                    try {
                                        const response = await fetch(url, {
                                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                                        });
                                        if (!response.ok) {
                                            throw new Error('Gagal memuat rincian akun belanja.');
                                        }
                                        this.data = await response.json();
                                    } catch (e) {
                                        this.error = e.message || 'Terjadi kesalahan saat memuat data.';
                                    } finally {
                                        this.loading = false;
                                    }
                                },
                                closeModal() {
                                    this.open = false;
                                },
                                formatRupiah(value) {
                                    const num = Number(value || 0);
                                    return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(num);
                                },
                                statusHeaderBadgeStyle(status) {
                                    if (status === 'perlu_perbaikan') return 'background: #fef3c7; color: #92400e;';
                                    if (status === 'belum_dinilai') return 'background: #e2e8f0; color: #334155;';
                                    if (status === 'tidak_ada_bukti') return 'background: #fee2e2; color: #991b1b;';
                                    return 'background: #d1fae5; color: #065f46;';
                                }
                            };
                        }
                    </script>
                    @endpush
                </div>
            @else
                {{-- ================= TAHAP 2: DAFTAR SP2D PER OPD ================= --}}
                @php
                    $completionPct = $totalSp2dCount > 0 ? round(($reviewedCount / $totalSp2dCount) * 100) : 0;
                    $belumPct = $totalSp2dCount > 0 ? round(($belumCount / $totalSp2dCount) * 100) : 0;
                    $prosesPct = $totalSp2dCount > 0 ? round(($prosesCount / $totalSp2dCount) * 100) : 0;
                    $activeStatus = (string) request('status', '');
                    $hasActiveFilters = request()->filled('search') || request()->filled('tahun') || request()->filled('bulan') || request()->filled('triwulan') || request()->filled('status') || request()->filled('irban_id');
                @endphp

                <style>
                    .spj-hero-card {
                        background: #ffffff;
                        border: 1px solid #dadce0;
                        border-radius: 0.75rem;
                        box-shadow: 0 1px 2px rgba(60, 64, 67, 0.08);
                    }
                    .spj-kpi-card {
                        position: relative;
                        overflow: hidden;
                        background: #ffffff;
                        border: 1px solid #e2e8f0;
                        border-radius: 0.875rem;
                        padding: 1.25rem;
                        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
                        transition: box-shadow 0.2s ease, border-color 0.2s ease;
                    }
                    .spj-kpi-card:hover {
                        box-shadow: 0 6px 18px -6px rgba(16, 24, 40, 0.08);
                        border-color: #cbd5e1;
                    }
                    .spj-kpi-accent {
                        display: none;
                    }
                    .spj-status-pill {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.375rem;
                        padding: 0.4375rem 0.875rem;
                        border-radius: 9999px;
                        font-size: 0.75rem;
                        font-weight: 600;
                        transition: all 0.15s ease;
                        white-space: nowrap;
                    }
                    .spj-status-pill-active {
                        background: #1d4ed8;
                        color: #ffffff;
                        box-shadow: 0 2px 6px rgba(29, 78, 216, 0.25);
                    }
                    .spj-status-pill-idle {
                        background: #ffffff;
                        color: #475569;
                        border: 1px solid #e2e8f0;
                    }
                    .spj-status-pill-idle:hover {
                        background: #f8fafc;
                        color: #0f172a;
                        border-color: #cbd5e1;
                    }
                    .spj-hero-back {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.45rem;
                        padding: 0.45rem 0.85rem;
                        border-radius: 0.5rem;
                        font-size: 0.75rem;
                        font-weight: 600;
                        color: #334155;
                        background: #f8fafc;
                        border: 1px solid #cbd5e1;
                        transition: background 0.15s ease, color 0.15s ease;
                    }
                    .spj-hero-back:hover {
                        background: #f1f5f9;
                        color: #0f172a;
                    }
                    .spj-hero-badge {
                        display: inline-flex;
                        align-items: center;
                        gap: 0.45rem;
                        padding: 0.35rem 0.8rem;
                        border-radius: 9999px;
                        font-size: 0.75rem;
                        font-weight: 600;
                        background: #ecfdf5;
                        border: 1px solid #a7f3d0;
                        color: #047857;
                    }
                    .spj-hero-singkatan {
                        padding: 0.125rem 0.5rem;
                        border-radius: 0.375rem;
                        font-size: 0.625rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        background: #eff6ff;
                        color: #1d4ed8;
                        border: 1px solid #bfdbfe;
                    }
                    .spj-hero-progress {
                        width: 100%;
                        border-radius: 0.75rem;
                        padding: 0.95rem 1.1rem;
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                    }
                    .spj-hero-main {
                        display: flex;
                        flex-direction: column;
                        gap: 1.25rem;
                    }
                    .spj-hero-avatar {
                        width: 3.25rem;
                        height: 3.25rem;
                        border-radius: 0.95rem;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 800;
                        font-size: 1.25rem;
                        color: #dfb45f;
                        flex-shrink: 0;
                        background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.05));
                        border: 1px solid rgba(223,180,95,0.38);
                    }
                    .spj-kpi-value {
                        font-size: 1.875rem;
                        line-height: 1.15;
                        font-weight: 800;
                        margin-top: 0.35rem;
                        font-variant-numeric: tabular-nums;
                    }
                    .spj-filter-bar {
                        background: #f4f7fb;
                        border-bottom: 1px solid #e2e8f0;
                        padding: 1rem 1.25rem;
                    }
                    .spj-filter-grid {
                        display: grid;
                        grid-template-columns: 1fr;
                        gap: 0.75rem;
                        align-items: end;
                    }
                    .spj-filter-label {
                        display: block;
                        font-size: 0.6875rem;
                        font-weight: 700;
                        text-transform: uppercase;
                        letter-spacing: 0.05em;
                        color: #64748b;
                        margin-bottom: 0.375rem;
                    }
                    .spj-search-wrap {
                        position: relative;
                    }
                    .spj-search-icon {
                        position: absolute;
                        top: 50%;
                        left: 0.75rem;
                        transform: translateY(-50%);
                        color: #94a3b8;
                        pointer-events: none;
                        display: flex;
                        align-items: center;
                    }
                    .spj-search-input {
                        width: 100%;
                        padding: 0.5rem 0.75rem 0.5rem 2.35rem !important;
                        font-size: 0.875rem;
                        background: #ffffff;
                        border: 1px solid #cbd5e1;
                        border-radius: 0.65rem;
                        color: #1e293b;
                    }
                    .spj-filter-select {
                        width: 100%;
                        padding: 0.5rem 2rem 0.5rem 0.75rem !important;
                        font-size: 0.875rem;
                        background-color: #ffffff;
                        border: 1px solid #cbd5e1;
                        border-radius: 0.65rem;
                        color: #334155;
                    }
                    .spj-filter-actions {
                        display: flex;
                        align-items: flex-end;
                        gap: 0.5rem;
                    }
                    .spj-tabular {
                        font-variant-numeric: tabular-nums;
                    }
                    @media (min-width: 640px) {
                        .spj-filter-grid {
                            grid-template-columns: repeat(2, minmax(0, 1fr));
                        }
                        .spj-filter-search-col {
                            grid-column: span 2 / span 2;
                        }
                    }
                    @media (min-width: 1024px) {
                        .spj-hero-main {
                            flex-direction: row;
                            align-items: center;
                            justify-content: space-between;
                        }
                        .spj-hero-progress {
                            width: 18.5rem;
                            flex-shrink: 0;
                        }
                        .spj-filter-grid {
                            grid-template-columns: minmax(190px, 1.8fr) repeat(3, minmax(110px, 1fr)) minmax(150px, 1.15fr);
                        }
                        .spj-filter-grid.has-irban {
                            grid-template-columns: minmax(180px, 1.7fr) minmax(135px, 1.15fr) repeat(3, minmax(105px, 0.9fr)) minmax(150px, 1.1fr);
                        }
                        .spj-filter-search-col {
                            grid-column: auto;
                        }
                    }
                </style>

                {{-- Hero Header OPD (Enterprise Pro Google Style) --}}
                <div class="spj-hero-card mb-6">
                    <div class="p-5 sm:p-6">
                        {{-- Top Action Bar --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-200">
                            @if ($showOpdFilter)
                                <a href="{{ route('spj.upload', $showIrbanFilter && request()->filled('irban_id') ? ['irban_id' => request('irban_id')] : []) }}"
                                    class="spj-hero-back">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                    Kembali ke Daftar OPD
                                </a>
                            @else
                                <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider uppercase" style="color: #1d4ed8;">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background: #1d4ed8;"></span>
                                    Portal SPJ OPD
                                </span>
                            @endif

                            @if ($uploadSchedule)
                                <div class="spj-hero-badge">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Periode Aktif: {{ $uploadSchedule->start_date->format('d/m/Y') }} &ndash; {{ $uploadSchedule->end_date->format('d/m/Y') }}
                                </div>
                            @endif
                        </div>

                        {{-- Main Hero Content --}}
                        <div class="spj-hero-main">
                            <div class="flex items-center gap-4 min-w-0" style="border-left: 3px solid #1d4ed8; padding-left: 1rem;">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Detail SP2D &amp; Reviu SPJ</span>
                                        @if ($selectedOpd && $selectedOpd->singkatan)
                                            <span class="spj-hero-singkatan">
                                                {{ $selectedOpd->singkatan }}
                                            </span>
                                        @endif
                                    </div>
                                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight leading-snug">
                                        {{ $selectedOpd ? $selectedOpd->nama_opd : 'Daftar SP2D' }}
                                    </h2>
                                    @if ($selectedOpd)
                                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                            @forelse ($selectedOpdIrbans ?? [] as $irbanJabatan)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                    <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    {{ $irbanJabatan }}
                                                </span>
                                            @empty
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Belum ditetapkan wilayah Irban
                                                </span>
                                            @endforelse
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Mini Progress Summary Box --}}
                            <div class="spj-hero-progress">
                                <div class="flex items-center justify-between gap-3 text-xs mb-2">
                                    <span class="font-medium text-slate-600">Progres Penyelesaian Reviu</span>
                                    <span class="font-bold spj-tabular" style="color: #1d4ed8; font-size: 0.875rem;">{{ $completionPct }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full overflow-hidden flex bg-slate-200">
                                    @if ($totalSp2dCount > 0)
                                        <div class="h-full bg-emerald-500" style="width: {{ $completionPct }}%"></div>
                                        <div class="h-full bg-amber-500" style="width: {{ $prosesPct }}%"></div>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between gap-2 text-[11px] mt-2 text-slate-500">
                                    <span>{{ $reviewedCount }} dari {{ $totalSp2dCount }} SP2D selesai</span>
                                    <span class="font-semibold text-amber-700">{{ $prosesCount }} proses</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!$uploadSchedule && !auth()->user()->can('manage_sp2d') && !$showOpdFilter)
                <div class="alert-warning">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Periode upload SPJ saat ini tidak aktif. Mohon tunggu jadwal yang ditentukan oleh Inspektorat.
                </div>
                @else
                    {{-- 4 KPI Bento Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        {{-- Card 1: Total SP2D --}}
                        <div class="spj-kpi-card">
                            <div class="spj-kpi-accent" style="background: linear-gradient(90deg, #1b2b42, #496fa0);"></div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total SP2D</p>
                                    <p class="spj-kpi-value text-brand-900">{{ $totalSp2dCount }}</p>
                                </div>
                                <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500">Sesuai filter aktif</span>
                                <span class="font-semibold text-brand-700 bg-brand-50 px-2 py-0.5 rounded-md">100%</span>
                            </div>
                        </div>

                        {{-- Card 2: Belum Ada SPJ --}}
                        <div class="spj-kpi-card">
                            <div class="spj-kpi-accent" style="background: linear-gradient(90deg, #64748b, #94a3b8);"></div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Belum Ada SPJ</p>
                                    <p class="spj-kpi-value text-slate-800">{{ $belumCount }}</p>
                                </div>
                                <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-600 border border-slate-200/80 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500">Menunggu unggahan</span>
                                    <span class="font-semibold text-slate-600 tabular-nums">{{ $belumPct }}%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-slate-400" style="width: {{ $belumPct }}%"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Card 3: Dalam Proses Reviu --}}
                        <div class="spj-kpi-card">
                            <div class="spj-kpi-accent" style="background: linear-gradient(90deg, #d97706, #f59e0b);"></div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Proses Reviu</p>
                                    <p class="spj-kpi-value text-amber-600">{{ $prosesCount }}</p>
                                </div>
                                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500">Menunggu / direviu</span>
                                    <span class="font-semibold text-amber-700 tabular-nums">{{ $prosesPct }}%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-amber-100/70 overflow-hidden">
                                    <div class="h-full rounded-full bg-amber-500" style="width: {{ $prosesPct }}%"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Card 4: Selesai Direviu --}}
                        <div class="spj-kpi-card">
                            <div class="spj-kpi-accent" style="background: linear-gradient(90deg, #059669, #10b981);"></div>
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Selesai Direviu</p>
                                    <p class="spj-kpi-value text-emerald-600">{{ $reviewedCount }}</p>
                                </div>
                                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-slate-500">Pemeriksaan tuntas</span>
                                    <span class="font-semibold text-emerald-700 tabular-nums">{{ $completionPct }}%</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-emerald-100/70 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $completionPct }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Main Workspace Card: Quick Status Tabs + Filter Toolbar + Table --}}
                    <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                        {{-- Quick Status Filter Bar --}}
                        @php
                            $statusFilterList = [
                                '' => 'Semua Status',
                                'belum' => 'Belum Ada SPJ',
                                'draft' => 'Draft',
                                'submitted' => 'Menunggu Reviu',
                                'in_review' => 'Dalam Proses Reviu',
                                'reviewed' => 'Selesai Direviu',
                            ];
                            $baseFilterQuery = request()->except(['page', 'status']);
                            if ($selectedOpd) {
                                $baseFilterQuery['opd_id'] = $selectedOpd->id;
                            }
                        @endphp
                        <div class="px-5 py-4 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @foreach ($statusFilterList as $val => $lbl)
                                    @php
                                        $pillQuery = $val === '' ? $baseFilterQuery : array_merge($baseFilterQuery, ['status' => $val]);
                                        $isActivePill = $activeStatus === (string) $val;
                                    @endphp
                                    <a href="{{ route('spj.upload', $pillQuery) }}"
                                        class="spj-status-pill {{ $isActivePill ? 'spj-status-pill-active' : 'spj-status-pill-idle' }}">
                                        {{ $lbl }}
                                    </a>
                                @endforeach
                            </div>

                            @if ($hasActiveFilters)
                                <a href="{{ route('spj.upload', $selectedOpd ? ['opd_id' => $selectedOpd->id] : []) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    Reset Filter
                                </a>
                            @endif
                        </div>

                        {{-- Filter Toolbar --}}
                        <form method="GET" action="{{ route('spj.upload') }}" class="spj-filter-bar">
                            @if ($selectedOpd)
                                <input type="hidden" name="opd_id" value="{{ $selectedOpd->id }}">
                            @endif
                            @if ($activeStatus !== '')
                                <input type="hidden" name="status" value="{{ $activeStatus }}">
                            @endif

                            <div class="spj-filter-grid {{ $showIrbanFilter ? 'has-irban' : '' }}">
                                <div class="spj-filter-search-col">
                                    <label class="spj-filter-label">Cari Nomor SP2D</label>
                                    <div class="spj-search-wrap">
                                        <span class="spj-search-icon">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                        </span>
                                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nomor SP2D..."
                                            class="spj-search-input">
                                    </div>
                                </div>

                                @if ($showIrbanFilter)
                                    <div>
                                        <label for="detail_irban_filter" class="spj-filter-label">Wilayah Irban</label>
                                        <select id="detail_irban_filter" name="irban_id" class="spj-filter-select" onchange="this.form.submit()">
                                            <option value="">Semua Irban</option>
                                            @foreach ($irbanUsers as $irban)
                                                <option value="{{ $irban->id }}" {{ (string) request('irban_id') === (string) $irban->id ? 'selected' : '' }}>{{ $irban->jabatan ?: $irban->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div>
                                    <label class="spj-filter-label">Tahun</label>
                                    <select name="tahun" class="spj-filter-select" onchange="this.form.submit()">
                                        <option value="">Semua Tahun</option>
                                        @foreach ($availableYears as $year)
                                            <option value="{{ $year }}" {{ (string) request('tahun') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="spj-filter-label">Bulan</label>
                                    <select name="bulan" class="spj-filter-select" onchange="this.form.submit()">
                                        <option value="">Semua Bulan</option>
                                        @php
                                            $bulanList = [
                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                                            ];
                                        @endphp
                                        @foreach ($bulanList as $num => $label)
                                            <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="spj-filter-label">Triwulan</label>
                                    <select name="triwulan" class="spj-filter-select" onchange="this.form.submit()">
                                        <option value="">Semua</option>
                                        @foreach ([1, 2, 3, 4] as $tw)
                                            <option value="{{ $tw }}" {{ (string) request('triwulan') === (string) $tw ? 'selected' : '' }}>TW {{ $tw }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="spj-filter-actions">
                                    <div style="flex: 1; min-width: 72px;">
                                        <label class="spj-filter-label">Tampil</label>
                                        <select name="per_page" class="spj-filter-select" onchange="this.form.submit()">
                                            @foreach ([10, 20, 50, 100] as $opt)
                                                <option value="{{ $opt }}" {{ (string) $perPage === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                            <option value="all" {{ $perPage === 'all' ? 'selected' : '' }}>Semua</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-primary py-2.5 px-3.5 text-xs shrink-0">
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No SP2D</th>
                                        <th>Tanggal</th>
                                        <th class="text-right">Nilai Total</th>
                                        <th class="text-center">Status SPJ</th>
                                        <th class="text-center">Kelengkapan Akun Belanja</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentUser = auth()->user();
                                        $currentUserIsAdmin = $currentUser->hasRole('admin') || $currentUser->hasRole('inspektur');
                                        $currentUserIsIrban = $currentUser->hasRole('irban');
                                        $currentUserAssignedOpdIds = $currentUserIsIrban
                                            ? \App\Models\AuditorOpdAssignment::where('user_id', $currentUser->id)->pluck('opd_id')->all()
                                            : [];
                                    @endphp
                                    @forelse ($sp2ds as $sp2d)
                                        @php
                                            $existingSpj = $sp2d->spj->first();
                                            $sp2dJson = [
                                                'id' => $sp2d->id,
                                                'nomor_sp2d' => $sp2d->nomor_sp2d,
                                                'tanggal' => $sp2d->tanggal->format('d/m/Y'),
                                                'jumlah_total' => $sp2d->jumlah_total,
                                                'budget_codes' => $sp2d->budgetCodes->map(function ($c) {
                                                    return [
                                                        'id' => $c->id,
                                                        'kode_belanja' => $c->kode_belanja,
                                                        'uraian' => $c->uraian,
                                                        'jumlah' => $c->jumlah,
                                                    ];
                                                }),
                                            ];

                                            $statusBadge = [
                                                'draft' => 'badge-slate',
                                                'submitted' => 'badge-blue',
                                                'in_review' => 'badge-yellow',
                                                'reviewed' => 'badge-green',
                                            ];
                                            $statusDot = [
                                                'draft' => 'bg-slate-400',
                                                'submitted' => 'bg-blue-500',
                                                'in_review' => 'bg-amber-500',
                                                'reviewed' => 'bg-emerald-500',
                                            ];
                                            $statusLabel = [
                                                'draft' => 'Draft',
                                                'submitted' => 'Menunggu Reviu',
                                                'in_review' => 'Dalam Proses Reviu',
                                                'reviewed' => 'Selesai Direviu',
                                            ];

                                            $reviewJson = null;
                                            if ($existingSpj) {
                                                $documents = $existingSpj->documents;
                                                $findings = $existingSpj->findings;

                                                $allowManage = $existingSpj->status !== 'reviewed' && (
                                                    $currentUserIsAdmin
                                                    || ($currentUserIsIrban && in_array($sp2d->opd_id, $currentUserAssignedOpdIds, true))
                                                    || $currentUser->opd_id === $sp2d->opd_id
                                                );

                                                $reviewJson = [
                                                    'id' => $existingSpj->id,
                                                    'nomor_sp2d' => $sp2d->nomor_sp2d,
                                                    'tanggal' => $sp2d->tanggal->format('d/m/Y'),
                                                    'jumlah_total' => $sp2d->jumlah_total,
                                                    'status' => $existingSpj->status,
                                                    'allow_manage' => $allowManage,
                                                    'sp2d_scan' => $documents->where('document_type', 'sp2d_scan')->values()->map(fn ($d) => [
                                                        'id' => $d->id,
                                                        'name' => $d->file_name,
                                                        'url' => route('spj.documents.download', $d->id),
                                                    ]),
                                                    'bukti_gabungan' => $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->values()->map(fn ($d) => [
                                                        'id' => $d->id,
                                                        'name' => $d->file_name,
                                                        'url' => route('spj.documents.download', $d->id),
                                                    ]),
                                                    'catatan_gabungan' => optional($findings->firstWhere('sp2d_budget_code_id', null))->description ?? '',
                                                    'status_bukti_gabungan' => optional($findings->firstWhere('sp2d_budget_code_id', null))->status_bukti,
                                                    'budget_codes' => $sp2d->budgetCodes->map(function ($c) use ($documents, $findings) {
                                                        return [
                                                            'id' => $c->id,
                                                            'kode_belanja' => $c->kode_belanja,
                                                            'uraian' => $c->uraian,
                                                            'jumlah' => $c->jumlah,
                                                            'bukti' => $documents->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $c->id)->values()->map(fn ($d) => [
                                                                'id' => $d->id,
                                                                'name' => $d->file_name,
                                                                'url' => route('spj.documents.download', $d->id),
                                                            ]),
                                                            'catatan' => optional($findings->firstWhere('sp2d_budget_code_id', $c->id))->description ?? '',
                                                            'status_bukti' => optional($findings->firstWhere('sp2d_budget_code_id', $c->id))->status_bukti,
                                                        ];
                                                    }),
                                                ];
                                            }

                                            // Rincian status kelengkapan bukti per akun belanja (untuk kolom ringkasan di daftar SP2D).
                                            // Diselaraskan menjadi 4 status yang sama seperti pada cetakan laporan:
                                            // Lengkap, Tidak Lengkap, Belum Ada Bukti, Belum Dibelanjakan.
                                            $documentsForCount = $existingSpj ? $existingSpj->documents : collect();
                                            $findingsForCount = $existingSpj ? $existingSpj->findings : collect();
                                            $hasGabunganBukti = $documentsForCount->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->isNotEmpty();
                                            $findingGabungan = $findingsForCount->firstWhere('sp2d_budget_code_id', null);

                                            $countLengkap = 0;
                                            $countTidakLengkap = 0;
                                            $countBelumAdaBukti = 0;
                                            $countBelumDibelanjakan = 0;

                                            // SP2D tanpa rincian akun belanja tetap dihitung 1 baris berdasarkan
                                            // hasil reviu gabungan, agar konsisten dengan cetakan laporan.
                                            $kodeUntukDihitung = $sp2d->budgetCodes->isNotEmpty() ? $sp2d->budgetCodes : collect([null]);

                                            foreach ($kodeUntukDihitung as $code) {
                                                $finding = ($code ? $findingsForCount->firstWhere('sp2d_budget_code_id', $code->id) : null) ?? $findingGabungan;
                                                $statusBuktiCode = $finding->status_bukti ?? null;

                                                // Dana belum dibelanjakan: tidak perlu bukti, dianggap tuntas.
                                                if ($statusBuktiCode === 'belum_dibelanjakan') {
                                                    $countBelumDibelanjakan++;
                                                    continue;
                                                }

                                                $hasBuktiPerKode = $code ? $documentsForCount->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $code->id)->isNotEmpty() : false;
                                                $hasBukti = $hasBuktiPerKode || $hasGabunganBukti;

                                                if (!$hasBukti) {
                                                    $countBelumAdaBukti++;
                                                    continue;
                                                }

                                                if ($statusBuktiCode === 'lengkap') {
                                                    $countLengkap++;
                                                } elseif ($statusBuktiCode === 'tidak_lengkap') {
                                                    $countTidakLengkap++;
                                                } else {
                                                    // Bukti sudah ada tapi reviewer belum memberi status pasti
                                                    // -> dianggap belum ada bukti yang terkonfirmasi lengkap.
                                                    $countBelumAdaBukti++;
                                                }
                                            }

                                            $totalAkun = $countLengkap + $countTidakLengkap + $countBelumAdaBukti + $countBelumDibelanjakan;
                                        @endphp
                                        <tr>
                                            <td class="font-mono text-xs text-slate-600">{{ $sp2d->nomor_sp2d }}</td>
                                            <td class="text-slate-600">{{ $sp2d->tanggal->format('d/m/Y') }}</td>
                                            <td class="text-right font-medium text-slate-900">Rp {{ number_format($sp2d->jumlah_total, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                @if ($existingSpj)
                                                    <span class="{{ $statusBadge[$existingSpj->status] ?? 'badge-slate' }}">
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDot[$existingSpj->status] ?? 'bg-slate-400' }} mr-1.5"></span>
                                                        {{ $statusLabel[$existingSpj->status] ?? ucfirst(str_replace('_', ' ', $existingSpj->status)) }}
                                                    </span>
                                                @else
                                                    <span class="badge-slate">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                                        Belum ada SPJ
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="inline-flex flex-col items-center gap-1.5 w-36">
                                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden flex">
                                                        @if ($totalAkun > 0)
                                                            @if ($countLengkap > 0)
                                                                <span class="h-full bg-emerald-500" style="width: {{ $countLengkap / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countTidakLengkap > 0)
                                                                <span class="h-full bg-amber-500" style="width: {{ $countTidakLengkap / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countBelumAdaBukti > 0)
                                                                <span class="h-full bg-red-500" style="width: {{ $countBelumAdaBukti / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countBelumDibelanjakan > 0)
                                                                <span class="h-full bg-slate-400" style="width: {{ $countBelumDibelanjakan / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center justify-center gap-2 text-[11px] text-slate-500 leading-none">
                                                        <span class="inline-flex items-center gap-1" title="Lengkap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>{{ $countLengkap }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Tidak Lengkap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>{{ $countTidakLengkap }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Belum Ada Bukti">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>{{ $countBelumAdaBukti }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Belum Dibelanjakan">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>{{ $countBelumDibelanjakan }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    @if (!$existingSpj)
                                                        <button type="button"
                                                            onclick='showUploadForm(@json($sp2dJson))'
                                                            data-open-review-sp2d="{{ $sp2d->id }}"
                                                            class="btn-primary btn-sm">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                            Upload
                                                        </button>
                                                    @else
                                                        @can('review_spj')
                                                            <button type="button"
                                                                data-open-review-sp2d="{{ $sp2d->id }}"
                                                                onclick='showReviewForm(@json($reviewJson), false)'
                                                                class="btn-secondary btn-sm">
                                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                                Reviu
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                data-open-review-sp2d="{{ $sp2d->id }}"
                                                                onclick='showReviewForm(@json($reviewJson), true)'
                                                                class="btn-secondary btn-sm">
                                                                Lihat
                                                            </button>
                                                        @endcan
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Tidak ada SP2D yang sesuai dengan filter
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($sp2dsPaginator && $sp2dsPaginator->hasPages())
                            <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                                <p class="text-xs text-slate-500">
                                    Menampilkan {{ $sp2dsPaginator->firstItem() }}&ndash;{{ $sp2dsPaginator->lastItem() }} dari {{ $sp2dsPaginator->total() }} data
                                </p>
                                <div>{{ $sp2dsPaginator->links() }}</div>
                            </div>
                        @elseif ($sp2dsPaginator)
                            <div class="px-6 py-4 border-t border-slate-100">
                                <p class="text-xs text-slate-500">Menampilkan seluruh {{ $sp2dsPaginator->total() }} data</p>
                            </div>
                        @else
                            <div class="px-6 py-4 border-t border-slate-100">
                                <p class="text-xs text-slate-500">Menampilkan seluruh {{ $sp2ds->count() }} data</p>
                            </div>
                        @endif
                    </div>
                @endif
            @endif

            <!-- Upload Modal -->
            <div id="uploadModal" class="fixed inset-0 bg-slate-900/55 backdrop-blur-sm hidden z-50 flex items-start justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-6xl my-8 max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 bg-white border-b border-slate-200 shrink-0">
                        <div class="flex items-center gap-3 min-w-0" style="border-left: 3px solid #1d4ed8; padding-left: 0.875rem;">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #eff6ff; color: #1d4ed8;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-slate-900 tracking-tight">Upload SPJ</h3>
                                <p id="modal_subtitle" class="text-xs text-slate-500 mt-0.5 font-mono"></p>
                            </div>
                        </div>
                        <button type="button" onclick="hideUploadForm()" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form id="uploadForm" action="{{ route('spj.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                        @csrf
                        <input type="hidden" name="sp2d_id" id="modal_sp2d_id">

        <div class="p-6 space-y-6 overflow-y-auto flex-1 min-h-0">
                            <!-- a. Data Detail SP2D + upload scan SP2D (multi kolom) -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-6 h-6 rounded-full bg-brand-700 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                                    <p class="text-sm font-semibold text-slate-800">Data Detail SP2D</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-8 gap-y-3 bg-gradient-to-r from-brand-50 to-white border border-brand-100 rounded-xl px-5 py-3.5 mb-4">
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nomor SP2D</p>
                                        <p id="modal_nomor_sp2d" class="text-sm font-mono font-semibold text-slate-800 break-all"></p>
                                    </div>
                                    <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Tanggal SP2D</p>
                                        <p id="modal_tanggal_sp2d" class="text-sm font-semibold text-slate-800"></p>
                                    </div>
                                    <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nilai Total</p>
                                        <p id="modal_nilai_total" class="text-base font-bold text-brand-700"></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="form-label">Upload File Scan SP2D</label>
                                        <label for="sp2d_scan_input" class="flex items-center gap-3 border-2 border-dashed border-brand-200 bg-slate-50/50 rounded-xl px-4 py-3.5 cursor-pointer hover:border-brand-500 hover:bg-brand-50 transition-colors">
                                            <div class="w-9 h-9 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-xs">
                                                <span class="font-semibold text-brand-700">Pilih file</span>
                                                <span class="text-slate-500"> atau seret &mdash; PDF/JPG/PNG, maks 100MB/file</span>
                                            </span>
                                        </label>
                                        <input type="file" name="sp2d_scan[]" id="sp2d_scan_input" multiple required accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                        <div id="sp2d_scan_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>

                                    <div>
                                        <label class="form-label">Upload File Lainnya <span class="text-slate-400 font-normal normal-case">(Opsional)</span></label>
                                        <label for="dokumen_lainnya_input" class="flex items-center gap-3 border-2 border-dashed border-brand-200 bg-slate-50/50 rounded-xl px-4 py-3.5 cursor-pointer hover:border-brand-500 hover:bg-brand-50 transition-colors">
                                            <div class="w-9 h-9 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-xs">
                                                <span class="font-semibold text-brand-700">Pilih file</span>
                                                <span class="text-slate-500"> atau seret &mdash; PDF/JPG/PNG/XLS, maks 100MB/file</span>
                                            </span>
                                        </label>
                                        <input type="file" name="dokumen_lainnya[]" id="dokumen_lainnya_input" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx" class="hidden">
                                        <div id="dokumen_lainnya_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- b. Kode, nama, nilai akun belanja + upload bukti belanja -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-6 h-6 rounded-full bg-brand-700 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                                    <p class="text-sm font-semibold text-slate-800">Akun Belanja &amp; Bukti Belanja</p>
                                </div>

                                <label class="flex items-start gap-2.5 mb-4 border border-slate-200 rounded-xl px-4 py-3 bg-slate-50/60 cursor-pointer hover:bg-slate-100/60 transition-colors">
                                    <input type="checkbox" id="modal_gabungan_toggle" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                    <span class="text-sm text-slate-700">
                                        Gunakan <strong>1 bukti belanja untuk seluruh akun belanja</strong>
                                        <span class="block text-xs text-slate-400 font-normal mt-0.5">Aktifkan jika bukti belanjanya berupa 1 dokumen gabungan untuk semua akun (misalnya SP2D Gaji/UP). Otomatis aktif untuk SP2D Gaji/UP, namun dapat diubah manual.</span>
                                    </span>
                                </label>

                                <div id="gabunganSection" class="mb-4 hidden grid grid-cols-1 gap-4 items-stretch">
                                    <div id="buktiGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col justify-center">
                                        <label class="form-label">Upload Bukti Belanja <span class="text-slate-400 font-normal normal-case">(Digabung untuk seluruh akun belanja)</span></label>
                                        <label for="bukti_belanja_gabungan_input" class="flex items-center gap-3 border-2 border-dashed border-gold-400 bg-gold-50/60 rounded-xl px-4 py-3.5 cursor-pointer hover:border-gold-500 hover:bg-gold-100/60 transition-colors">
                                            <div class="w-9 h-9 bg-gold-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-sm">
                                                <span class="font-semibold text-gold-600">Pilih file</span>
                                                <span class="text-slate-500"> atau seret ke sini &mdash; berlaku untuk seluruh akun belanja</span>
                                            </span>
                                        </label>
                                        <input type="file" name="bukti_belanja_gabungan[]" id="bukti_belanja_gabungan_input" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx" class="hidden">
                                        <div id="bukti_belanja_gabungan_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>
                                </div>

                                <div class="border border-slate-200 rounded-xl overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-brand-50/60 border-b border-brand-100">
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider">Kode &amp; Nama Akun</th>
                                                <th class="px-4 py-2.5 text-right text-xs font-semibold text-brand-700 uppercase tracking-wider w-40">Nilai</th>
                                                <th id="buktiBelanjaColHeader" class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-72">Bukti Belanja</th>
                                            </tr>
                                        </thead>
                                        <tbody id="budgetCodesContainer" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 px-6 py-4 bg-slate-50/60 border-t border-slate-100 shrink-0">
                            <button type="button" onclick="hideUploadForm()" class="btn-secondary">Batal</button>
                            <button type="submit" class="btn-primary shadow-card-md">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                Upload SPJ
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Upload Progress Overlay -->
            <div id="uploadProgressOverlay" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm hidden z-[60] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-card-lg ring-1 ring-black/5 w-full max-w-sm p-6">
                    <p class="text-sm font-semibold text-slate-800 mb-3 text-center">Mengunggah file&hellip;</p>
                    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                        <div id="uploadProgressBar" class="h-full bg-brand-600 transition-all duration-150" style="width: 0%"></div>
                    </div>
                    <p id="uploadProgressPercent" class="text-xs text-slate-500 mt-2 text-center font-mono">0%</p>
                </div>
            </div>

            <!-- Review Modal -->
            <div id="reviewModal" class="fixed inset-0 bg-slate-900/55 backdrop-blur-sm hidden z-50 flex items-start justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl my-8 max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 bg-white border-b border-slate-200 shrink-0">
                        <div class="flex items-center gap-3 min-w-0" style="border-left: 3px solid #1d4ed8; padding-left: 0.875rem;">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #eff6ff; color: #1d4ed8;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <h3 id="review_modal_title" class="text-base font-bold text-slate-900 tracking-tight">Reviu SPJ</h3>
                                <p id="review_modal_subtitle" class="text-xs text-slate-500 mt-0.5 font-mono"></p>
                            </div>
                        </div>
                        <button type="button" onclick="hideReviewForm()" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form id="reviewForm" method="POST" class="flex flex-col min-h-0 flex-1">
                        @csrf
                        <input type="hidden" name="mode_gabungan" id="review_mode_gabungan_input" value="0">

                        <div class="p-6 space-y-6 overflow-y-auto flex-1 min-h-0">
                            <div class="flex flex-wrap items-center gap-x-8 gap-y-3 bg-slate-50 border border-slate-200 rounded-xl px-5 py-3.5">
                                <div>
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Nomor SP2D</p>
                                    <p id="review_nomor_sp2d" class="text-sm font-mono font-semibold text-slate-900 break-all"></p>
                                </div>
                                <div class="w-px h-9 bg-slate-200 hidden sm:block"></div>
                                <div>
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal SP2D</p>
                                    <p id="review_tanggal_sp2d" class="text-sm font-semibold text-slate-900"></p>
                                </div>
                                <div class="w-px h-9 bg-slate-200 hidden sm:block"></div>
                                <div>
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Nilai Total</p>
                                    <p id="review_nilai_total" class="text-base font-bold" style="color: #1d4ed8;"></p>
                                </div>
                                <div class="w-px h-9 bg-slate-200 hidden sm:block"></div>
                                <div id="review_scan_wrapper" class="min-w-[10rem]">
                                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">File Scan SP2D</p>
                                    <div id="review_scan_files" class="flex flex-wrap gap-2"></div>
                                </div>
                            </div>

                            <label id="review_gabungan_toggle_wrapper" class="flex items-start gap-2.5 border border-slate-200 rounded-xl px-4 py-3 bg-slate-50/60 cursor-pointer hover:bg-slate-100/60 transition-colors">
                                <input type="checkbox" id="review_gabungan_toggle" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                <span class="text-sm text-slate-700">
                                    Gunakan <strong>1 bukti &amp; status/catatan gabungan</strong> untuk seluruh akun belanja
                                    <span class="block text-xs text-slate-400 font-normal mt-0.5">Aktifkan jika bukti belanjanya berupa 1 dokumen gabungan untuk semua akun (misalnya SP2D Gaji/UP).</span>
                                </span>
                            </label>

                            <div id="reviewGabunganSection" class="hidden grid grid-cols-1 gap-4 items-stretch">
                                <div id="reviewBuktiGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col justify-center">
                                    <label class="form-label">Bukti Belanja <span class="text-slate-400 font-normal normal-case">(Digabung untuk seluruh akun belanja)</span></label>
                                    <div id="review_bukti_gabungan_files" class="flex flex-wrap gap-2"></div>
                                </div>
                                <div id="reviewStatusCatatanGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col">
                                    <label class="form-label">Status Kelengkapan Bukti</label>
                                    <div id="review_status_bukti_gabungan_wrapper" class="mb-3"></div>
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <label for="review_catatan_gabungan" class="form-label mb-0">Catatan Reviu <span class="text-slate-400 font-normal normal-case">(Sekali untuk seluruh akun belanja)</span></label>
                                        <button type="button" id="review_catatan_gabungan_focus_btn" onclick="openCatatanEditorModal('review_catatan_gabungan', 'Catatan Reviu Gabungan', 'Berlaku untuk seluruh akun belanja pada SP2D ini')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-brand-50 text-brand-700 border border-brand-100 hover:bg-brand-100 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                            Mode Fokus
                                        </button>
                                    </div>
                                    <textarea name="catatan_reviu_gabungan" id="review_catatan_gabungan" rows="3" placeholder="Catatan reviu untuk SPJ ini"
                                        class="form-input text-sm w-full resize-none flex-1"></textarea>
                                </div>
                            </div>

                            <div>
                                <div class="border border-slate-200 rounded-xl overflow-x-auto">
                                    <table class="w-full text-sm min-w-[760px]">
                                        <thead>
                                            <tr class="bg-brand-50/60 border-b border-brand-100">
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider">Kode &amp; Nama Akun</th>
                                                <th class="px-4 py-2.5 text-right text-xs font-semibold text-brand-700 uppercase tracking-wider w-28">Nilai</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-40">Bukti Belanja</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-48">Status</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-56">Catatan Reviu</th>
                                            </tr>
                                        </thead>
                                        <tbody id="reviewBudgetCodesContainer" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>
                            </div>

                            <input type="hidden" name="status" id="review_status" value="">
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 bg-slate-50/80 border-t border-slate-200 shrink-0">
                            <div id="review_status_wrapper" class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-slate-500 mr-1">Status Reviu <span class="text-red-500">*</span>:</span>
                                <div class="inline-flex items-center gap-1.5" id="review_status_cards">
                                    <button type="button" data-review-status="in_review" onclick="selectReviewStatus('in_review')"
                                        class="review-status-card inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition-all hover:border-amber-400 hover:bg-amber-50 focus:outline-none">
                                        <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Dalam Proses Reviu
                                    </button>
                                    <button type="button" data-review-status="reviewed" onclick="selectReviewStatus('reviewed')"
                                        class="review-status-card inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition-all hover:border-emerald-400 hover:bg-emerald-50 focus:outline-none">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Selesai Direviu
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 ml-auto">
                                <button type="button" onclick="hideReviewForm()" class="btn-secondary">Tutup</button>
                                <div id="review_submit_wrap" class="relative inline-flex"
                                    onmouseenter="showReviewSubmitTooltip()"
                                    onmouseleave="hideReviewSubmitTooltip()">
                                    <div id="review_submit_tooltip"
                                        style="display: none; position: absolute; bottom: calc(100% + 10px); right: 0; z-index: 50; white-space: nowrap; background: #1e293b; color: #ffffff; font-size: 11.5px; font-weight: 500; padding: 7px 11px; border-radius: 8px; box-shadow: 0 8px 20px rgba(15,23,42,0.25); pointer-events: none;">
                                        Tentukan status reviu dulu baru bisa simpan
                                        <span style="position: absolute; top: 100%; right: 20px; border-width: 5px; border-style: solid; border-color: #1e293b transparent transparent transparent;"></span>
                                    </div>
                                    <button type="submit" id="review_submit_btn" disabled
                                        class="btn-primary shadow-card-md transition-opacity"
                                        style="opacity: 0.5; cursor: not-allowed;">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Simpan Reviu
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Fokus Editor Catatan Reviu -->
            <div id="catatanEditorModal" class="fixed inset-0 bg-slate-900/65 backdrop-blur-sm hidden flex items-center justify-center p-4" style="z-index: 9999;">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col" style="border: 1px solid rgba(16, 26, 41, 0.15); max-height: 90vh;">
                    <div class="px-6 py-4 flex items-start justify-between gap-4 shrink-0"
                        style="background: linear-gradient(135deg, #101a29 0%, #1b2b42 60%, #243957 100%); border-bottom: 3px solid #dfb45f;">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #dfb45f;">Catatan Reviu</p>
                            <h3 id="catatan_editor_title" class="text-base font-extrabold text-white tracking-tight mt-0.5 truncate">Tulis Catatan Reviu</h3>
                            <p id="catatan_editor_subtitle" class="text-xs mt-0.5 line-clamp-2" style="color: #c9d7e9;"></p>
                        </div>
                        <button type="button" onclick="closeCatatanEditorModal()"
                            class="w-8 h-8 rounded-lg flex items-center justify-center text-white/80 hover:text-white shrink-0 transition"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.18);"
                            aria-label="Tutup editor catatan">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-3 overflow-y-auto">
                        <div class="flex items-center justify-between gap-2">
                            <label for="catatan_editor_textarea" class="text-xs font-bold uppercase tracking-wider text-slate-500">Isi Catatan Pemeriksaan</label>
                            <span id="catatan_editor_counter" class="text-xs text-slate-400">0 karakter</span>
                        </div>
                        <textarea id="catatan_editor_textarea" rows="8"
                            placeholder="Tuliskan catatan reviu, temuan, atau dokumen yang perlu dilengkapi secara jelas..."
                            class="form-input w-full text-sm leading-relaxed"
                            style="min-height: 200px; resize: vertical;"
                            oninput="updateCatatanEditorCounter()"></textarea>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                        <button type="button" id="catatan_editor_clear_btn" onclick="clearCatatanEditor()"
                            class="text-xs font-semibold text-red-600 hover:text-red-700">
                            Kosongkan
                        </button>
                        <div class="flex items-center gap-2 ml-auto">
                            <button type="button" onclick="closeCatatanEditorModal()" class="btn-secondary btn-sm">Batal</button>
                            <button type="button" id="catatan_editor_save_btn" onclick="saveCatatanEditor()" class="btn-primary btn-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Simpan Catatan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peringatan: status reviu belum diberikan. Memakai inline style z-index (bukan hanya class z-[60])
                 agar tetap tampil di atas modal Reviu meski aset CSS belum di-build ulang. -->
            <div id="statusRequiredModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4" style="z-index: 9999;">
                <div class="bg-white rounded-2xl shadow-card-lg ring-1 ring-black/5 w-full max-w-sm overflow-hidden">
                    <div class="px-6 pt-6 pb-4 text-center">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-amber-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Status Belum Diberikan</h3>
                        <p class="text-sm text-slate-500 mt-1.5">Mohon pilih status kelengkapan bukti untuk setiap akun belanja sebelum menyimpan reviu.</p>
                    </div>
                    <div class="flex justify-center px-6 pb-6">
                        <button type="button" onclick="document.getElementById('statusRequiredModal').classList.add('hidden')" class="btn-primary shadow-card-md">Mengerti</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <style>
        #uploadModal, #reviewModal {
            align-items: center;
            padding: 16px;
        }
        #uploadModal > div, #reviewModal > div {
            width: 100%;
            max-width: 1280px;
            max-height: calc(100dvh - 32px);
            margin: 0;
        }
        #modal_subtitle, #review_modal_subtitle {
            overflow-wrap: anywhere;
        }
        #reviewModal table {
            table-layout: fixed;
            min-width: 1120px;
        }
        #reviewModal table th:nth-child(1) { width: 240px; }
        #reviewModal table th:nth-child(2) { width: 160px; }
        #reviewModal table th:nth-child(3) { width: 200px; }
        #reviewModal table th:nth-child(4) { width: 260px; }
        #reviewModal table th:nth-child(5) { width: 260px; }
        #reviewModal table td { overflow-wrap: anywhere; }
        #reviewModal .status-picker {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            align-items: stretch;
        }
        #reviewModal .status-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            min-height: 48px;
            padding: 8px;
            white-space: normal;
            overflow-wrap: normal;
            line-height: 1.35;
        }
        #reviewModal .catatan-cell-wrap {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }
        #reviewModal .catatan-cell-preview {
            margin: 0;
            width: 100%;
            font-size: 0.75rem;
            line-height: 1.4;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
        }
        #reviewModal .catatan-cell-preview:hover {
            color: #1b2b42;
            text-decoration: underline;
        }
        #reviewModal .catatan-cell-preview.is-empty {
            color: #94a3b8;
            font-style: italic;
        }
        #reviewModal .catatan-cell-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.25rem 0.6rem;
            border-radius: 0.45rem;
            font-size: 0.6875rem;
            font-weight: 600;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        #reviewModal .catatan-cell-btn:hover {
            background: #dbeafe;
            color: #1e40af;
        }
        #uploadModal table { min-width: 720px; }
        #uploadModal table td { overflow-wrap: anywhere; }
        #uploadModal table { width: 100%; }
        @media (max-width: 640px) {
            #uploadModal, #reviewModal { padding: 8px; }
            #uploadModal > div, #reviewModal > div {
                max-height: calc(100dvh - 16px);
                border-radius: 16px;
            }
            #uploadForm > div, #reviewForm > div { padding: 16px; }
        }
    </style>

    <script>
    function statusPickerHtml(inputName, hasBukti, currentStatus, readonly) {
        const isLengkap = currentStatus === 'lengkap';
        const isTidak = currentStatus === 'tidak_lengkap';
        const isBelumBelanja = currentStatus === 'belum_dibelanjakan';
        const isBelumAdaBukti = currentStatus === 'belum_ada_bukti';
        // Aturan status reviu:
        // - "Lengkap"/"Tidak Lengkap" hanya bisa dipilih jika bukti SUDAH terupload.
        // - "Belum Dibelanjakan"/"Belum Ada Bukti" hanya bisa dipilih jika bukti BELUM terupload.
        const buktiDisabled = readonly || !hasBukti;
        const buktiExtraClass = !hasBukti ? 'opacity-40 cursor-not-allowed' : '';
        const buktiTitle = !hasBukti ? 'title="Perlu bukti terupload untuk memilih status ini"' : '';
        const belumDisabled = readonly || hasBukti;
        const belumExtraClass = hasBukti ? 'opacity-40 cursor-not-allowed' : '';
        const belumTitle = hasBukti ? 'title="Hanya bisa dipilih jika belum ada bukti terupload"' : '';
        return `<div class="grid grid-cols-2 gap-1.5 status-picker" data-has-bukti="${hasBukti ? '1' : '0'}" data-readonly="${readonly ? '1' : '0'}">
            <button type="button" ${buktiDisabled ? 'disabled' : ''} data-value="lengkap" ${buktiTitle} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${buktiExtraClass} ${isLengkap ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Lengkap</button>
            <button type="button" ${buktiDisabled ? 'disabled' : ''} data-value="tidak_lengkap" ${buktiTitle} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${buktiExtraClass} ${isTidak ? 'bg-red-50 text-red-700 border-red-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Tidak Lengkap</button>
            <button type="button" ${belumDisabled ? 'disabled' : ''} data-value="belum_dibelanjakan" ${belumTitle || 'title="Dana akun ini belum dibelanjakan, tidak perlu bukti"'} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${belumExtraClass} ${isBelumBelanja ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Belum Dibelanjakan</button>
            <button type="button" ${belumDisabled ? 'disabled' : ''} data-value="belum_ada_bukti" ${belumTitle || 'title="Bukti belanja untuk akun ini belum diunggah"'} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${belumExtraClass} ${isBelumAdaBukti ? 'bg-slate-200 text-slate-700 border-slate-400' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Belum Ada Bukti</button>
            <input type="hidden" name="${inputName}" value="${currentStatus || ''}">
        </div>`;
    }

    function syncBottomReviewStatusLock() {
        const form = document.getElementById('reviewForm');
        if (!form) return;
        const isGabungan = document.getElementById('review_mode_gabungan_input')?.value === '1';
        let unratedCount = 0;

        if (isGabungan) {
            const gPicker = document.querySelector('#review_status_bukti_gabungan_wrapper .status-picker');
            if (gPicker && gPicker.dataset.hasBukti === '1') {
                const val = gPicker.querySelector('input[type=hidden]')?.value || '';
                if (val !== 'lengkap' && val !== 'tidak_lengkap') {
                    unratedCount++;
                }
            }
        }

        document.querySelectorAll('#reviewBudgetCodesContainer .status-picker').forEach(function (picker) {
            if (picker.dataset.hasBukti === '1') {
                const val = picker.querySelector('input[type=hidden]')?.value || '';
                if (val !== 'lengkap' && val !== 'tidak_lengkap') {
                    unratedCount++;
                }
            }
        });

        const locked = unratedCount > 0;
        const lockMsg = 'Tentukan status (Lengkap / Tidak Lengkap) pada seluruh bukti yang telah diupload terlebih dahulu (' + unratedCount + ' bukti belum dinilai)';

        document.querySelectorAll('#review_status_cards .review-status-card').forEach(function (card) {
            card.disabled = locked;
            card.classList.toggle('opacity-40', locked);
            card.classList.toggle('cursor-not-allowed', locked);
            if (locked) {
                card.title = lockMsg;
            } else {
                card.removeAttribute('title');
            }
        });

        if (locked) {
            selectReviewStatus('');
        }
    }

    function bindStatusPicker(container) {
        const picker = container.querySelector('.status-picker');
        if (!picker) return;
        const hiddenInput = picker.querySelector('input[type=hidden]');
        const buttons = picker.querySelectorAll('.status-btn');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.disabled) return;
                hiddenInput.value = btn.dataset.value;
                buttons.forEach(function (b) {
                    b.classList.remove('bg-emerald-50', 'text-emerald-700', 'border-emerald-300', 'bg-red-50', 'text-red-700', 'border-red-300', 'bg-indigo-50', 'text-indigo-700', 'border-indigo-300', 'bg-slate-200', 'text-slate-700', 'border-slate-400', 'bg-white', 'text-slate-500', 'border-slate-200', 'hover:bg-slate-50');
                    if (b === btn && b.dataset.value === 'lengkap') {
                        b.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-300');
                    } else if (b === btn && b.dataset.value === 'tidak_lengkap') {
                        b.classList.add('bg-red-50', 'text-red-700', 'border-red-300');
                    } else if (b === btn && b.dataset.value === 'belum_dibelanjakan') {
                        b.classList.add('bg-indigo-50', 'text-indigo-700', 'border-indigo-300');
                    } else if (b === btn && b.dataset.value === 'belum_ada_bukti') {
                        b.classList.add('bg-slate-200', 'text-slate-700', 'border-slate-400');
                    } else {
                        b.classList.add('bg-white', 'text-slate-500', 'border-slate-200', 'hover:bg-slate-50');
                    }
                });
                syncBottomReviewStatusLock();
            });
        });
    }

    // Render daftar nama file terpilih sebagai chip dengan tanda silang di pojok
    // kanan atas untuk menghapus file tersebut sebelum diupload (antisipasi
    // salah pilih file atau perubahan dokumen sebelum submit).
    function renderFileChips(inputEl, containerEl) {
        const files = Array.from(inputEl.files || []);
        if (!files.length) {
            containerEl.innerHTML = '';
            return;
        }
        containerEl.innerHTML = files.map(function (file, idx) {
            return `<span class="relative inline-flex items-center bg-white border border-slate-200 rounded-lg pl-2.5 pr-2 py-1.5 mt-2 mr-1.5 shadow-sm max-w-[12rem]">
                <span class="text-xs text-slate-700 truncate">${file.name}</span>
                <button type="button" data-idx="${idx}" title="Hapus file" class="remove-file-btn absolute -top-2 -right-2 w-5 h-5 flex items-center justify-center rounded-full bg-red-500 border-2 border-white text-white shadow hover:bg-red-600 transition-colors z-10">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </span>`;
        }).join('');

        containerEl.querySelectorAll('.remove-file-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const idx = parseInt(btn.dataset.idx, 10);
                const dt = new DataTransfer();
                Array.from(inputEl.files).forEach(function (file, i) {
                    if (i !== idx) dt.items.add(file);
                });
                inputEl.files = dt.files;
                renderFileChips(inputEl, containerEl);
            });
        });
    }

    let currentUploadSp2d = null;

    function showUploadForm(sp2d) {
        currentUploadSp2d = sp2d;

        document.getElementById('modal_sp2d_id').value = sp2d.id;
        document.getElementById('modal_nomor_sp2d').textContent = sp2d.nomor_sp2d;
        document.getElementById('modal_tanggal_sp2d').textContent = sp2d.tanggal;
        document.getElementById('modal_nilai_total').textContent = 'Rp ' + Number(sp2d.jumlah_total).toLocaleString('id-ID');
        document.getElementById('modal_subtitle').textContent = sp2d.nomor_sp2d;

        const scanInput = document.getElementById('sp2d_scan_input');
        scanInput.value = '';
        const scanFilenamesEl = document.getElementById('sp2d_scan_filenames');
        scanFilenamesEl.innerHTML = '';
        scanInput.onchange = function () {
            renderFileChips(scanInput, scanFilenamesEl);
        };

        const lainnyaInput = document.getElementById('dokumen_lainnya_input');
        lainnyaInput.value = '';
        const lainnyaFilenamesEl = document.getElementById('dokumen_lainnya_filenames');
        lainnyaFilenamesEl.innerHTML = '';
        lainnyaInput.onchange = function () {
            renderFileChips(lainnyaInput, lainnyaFilenamesEl);
        };

        // SP2D dengan LS-GAJI/UP secara default diupload sebagai satu bukti belanja
        // gabungan, namun petugas OPD tetap dapat mengubah pilihan ini secara manual
        // melalui toggle "Gunakan 1 bukti belanja untuk seluruh akun belanja" — ada
        // kasus lain (mis. TU) yang buktinya juga hanya 1 dokumen untuk semua akun.
        const nomorSp2d = sp2d.nomor_sp2d || '';
        const isBuktiGabunganDefault = nomorSp2d.includes('SP2D/LS-GAJI') || nomorSp2d.includes('SP2D/UP');

        const gabunganToggle = document.getElementById('modal_gabungan_toggle');
        gabunganToggle.checked = isBuktiGabunganDefault;
        gabunganToggle.onchange = function () {
            renderBuktiBelanjaSection(currentUploadSp2d, gabunganToggle.checked);
        };

        renderBuktiBelanjaSection(sp2d, isBuktiGabunganDefault);

        document.getElementById('uploadModal').classList.remove('hidden');
    }

    // Menampilkan/menyusun ulang bagian upload bukti belanja sesuai mode yang
    // dipilih: 1 bukti gabungan untuk seluruh akun belanja, atau bukti per akun
    // belanja. Dipanggil saat modal dibuka maupun saat toggle diubah manual.
    function renderBuktiBelanjaSection(sp2d, isBuktiGabungan) {
        const gabunganSection = document.getElementById('gabunganSection');
        const buktiGabunganCol = document.getElementById('buktiGabunganCol');
        const gabunganInput = document.getElementById('bukti_belanja_gabungan_input');
        const gabunganFilenamesEl = document.getElementById('bukti_belanja_gabungan_filenames');

        // Kosongkan pilihan file sebelumnya setiap kali mode berganti agar tidak
        // ada file "tersembunyi" yang ikut terkirim dari mode yang tidak aktif.
        gabunganInput.value = '';
        gabunganFilenamesEl.innerHTML = '';
        gabunganInput.required = false;

        gabunganSection.classList.toggle('hidden', !isBuktiGabungan);
        buktiGabunganCol.classList.toggle('hidden', !isBuktiGabungan);

        if (isBuktiGabungan) {
            gabunganInput.onchange = function () {
                renderFileChips(gabunganInput, gabunganFilenamesEl);
            };
        }

        const container = document.getElementById('budgetCodesContainer');
        container.innerHTML = '';

        (sp2d.budget_codes || []).forEach(function (code) {
            const row = document.createElement('tr');
            const buktiCell = isBuktiGabungan
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top">
                    <label class="btn-secondary btn-sm cursor-pointer inline-flex">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        Pilih File
                        <input type="file" name="bukti_belanja[${code.id}][]" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx" class="hidden">
                    </label>
                    <div class="flex flex-wrap gap-2.5 mt-2 file-names"></div>
                </td>`;
            row.innerHTML = `
                <td class="px-4 py-3 align-top">
                    <p class="font-semibold text-slate-900 font-mono text-xs">${code.kode_belanja}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${code.uraian}</p>
                </td>
                <td class="px-4 py-3 align-top text-right font-medium text-slate-900 whitespace-nowrap">
                    Rp ${Number(code.jumlah).toLocaleString('id-ID')}
                </td>
                ${buktiCell}
            `;
            if (!isBuktiGabungan) {
                const fileInput = row.querySelector('input[type=file]');
                const nameLabel = row.querySelector('.file-names');
                fileInput.addEventListener('change', function () {
                    renderFileChips(fileInput, nameLabel);
                });
            }
            container.appendChild(row);
        });
    }

    function hideUploadForm() {
        document.getElementById('uploadModal').classList.add('hidden');
    }

    // Upload SPJ dikirim lewat XMLHttpRequest (bukan submit form biasa) supaya
    // progres unggah file dapat dipantau & ditampilkan di tengah layar, lalu
    // otomatis hilang setelah proses upload selesai.
    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const overlay = document.getElementById('uploadProgressOverlay');
        const bar = document.getElementById('uploadProgressBar');
        const percentText = document.getElementById('uploadProgressPercent');

        bar.style.width = '0%';
        percentText.textContent = '0%';
        overlay.classList.remove('hidden');

        const xhr = new XMLHttpRequest();
        xhr.open(form.method, form.action, true);

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                bar.style.width = percent + '%';
                percentText.textContent = percent + '%';
            }
        };

        xhr.onload = function () {
            overlay.classList.add('hidden');

            if (xhr.responseURL) {
                history.replaceState(null, '', xhr.responseURL);
            }

            document.open();
            document.write(xhr.responseText);
            document.close();
        };

        xhr.onerror = function () {
            overlay.classList.add('hidden');
            alert('Gagal mengunggah file. Silakan coba lagi.');
        };

        xhr.send(new FormData(form));
    });

    function fileChips(files, allowManage) {
        if (!files || !files.length) {
            return '<span class="text-xs text-slate-400 italic">Belum ada file</span>';
        }
        return files.map(function (f) {
            const isPdf = String(f.name || '').toLowerCase().endsWith('.pdf');
            const trimBtn = (allowManage && isPdf)
                ? `<button type="button" onclick="openPdfTrimModal(${f.id}, '${String(f.name || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'")}')" title="Ekstrak halaman PDF (mis. unduh halaman terakhir)"
                    class="w-5 h-5 flex items-center justify-center rounded-full bg-amber-100 text-amber-800 hover:bg-amber-200 transition-colors shrink-0">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                </button>`
                : '';
            const deleteBtn = allowManage
                ? `<button type="button" onclick="manageDocDelete(${f.id})" title="Hapus file ini"
                    class="w-4 h-4 flex items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 transition-colors shrink-0">
                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>`
                : '';
            return `<span class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded-lg pl-2.5 pr-1.5 py-1.5">
                <a href="${f.url}" target="_blank" class="inline-flex items-center gap-1.5 hover:text-brand-900">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    ${f.name}
                </a>
                ${trimBtn}
                ${deleteBtn}
            </span>`;
        }).join('');
    }

    function addFileButton(spjId, fieldName) {
        return `<label class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 border border-dashed border-brand-300 rounded-lg px-2.5 py-1.5 cursor-pointer hover:bg-brand-50 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah
            <input type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" onchange="manageDocUpload(${spjId}, '${fieldName}', this)">
        </label>`;
    }

    function manageDocDelete(documentId) {
        if (!confirm('Hapus file ini? Gunakan tombol Tambah untuk mengunggah file penggantinya.')) {
            return;
        }
        fetch('/spj/documents/' + documentId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        }).then(function (res) {
            if (!res.ok) {
                return res.json().then(function (data) { throw new Error(data.message || 'Gagal menghapus file.'); });
            }
            location.reload();
        }).catch(function (err) {
            alert(err.message || 'Gagal menghapus file.');
        });
    }

    function manageDocUpload(spjId, fieldName, inputEl) {
        if (!inputEl.files || !inputEl.files.length) {
            return;
        }
        const formData = new FormData();
        formData.append(fieldName, inputEl.files[0]);
        fetch('/spj/' + spjId + '/documents', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData,
        }).then(function (res) {
            if (!res.ok) {
                return res.json().then(function (data) { throw new Error(data.message || 'Gagal mengupload file.'); });
            }
            location.reload();
        }).catch(function (err) {
            alert(err.message || 'Gagal mengupload file.');
            inputEl.value = '';
        });
    }

    let currentReviewSpj = null;

    function showReviewForm(spj, readonly) {
        currentReviewSpj = spj;

        document.getElementById('reviewForm').action = '{{ url("/spj") }}/' + spj.id + '/review';
        document.getElementById('review_modal_title').textContent = readonly ? 'Lihat SPJ' : 'Reviu SPJ';
        document.getElementById('review_modal_subtitle').textContent = spj.nomor_sp2d;
        document.getElementById('review_nomor_sp2d').textContent = spj.nomor_sp2d;
        document.getElementById('review_tanggal_sp2d').textContent = spj.tanggal;
        document.getElementById('review_nilai_total').textContent = 'Rp ' + Number(spj.jumlah_total).toLocaleString('id-ID');
        document.getElementById('review_scan_files').innerHTML = fileChips(spj.sp2d_scan, spj.allow_manage)
            + (spj.allow_manage ? addFileButton(spj.id, 'sp2d_scan[]') : '');

        const initialReviewStatus = (spj.status === 'reviewed' || spj.status === 'in_review') ? spj.status : '';
        document.getElementById('review_status_wrapper').classList.toggle('hidden', readonly);
        document.getElementById('review_submit_wrap').classList.toggle('hidden', readonly);
        selectReviewStatus(initialReviewStatus);

        // Default mode gabungan mengikuti bukti yang sudah tersimpan (jika sudah ada
        // bukti gabungan, berarti memang diupload gabungan), dengan fallback ke pola
        // nomor SP2D LS-GAJI/UP untuk SPJ yang belum ada buktinya sama sekali. Pemeriksa
        // tetap dapat mengubah pilihan ini secara manual melalui toggle di bawah.
        const spjNomorSp2d = spj.nomor_sp2d || '';
        const hasGabunganDocs = spj.bukti_gabungan && spj.bukti_gabungan.length > 0;
        const isBuktiGabunganDefault = hasGabunganDocs
            || spjNomorSp2d.includes('SP2D/LS-GAJI')
            || spjNomorSp2d.includes('SP2D/UP');

        const gabunganToggle = document.getElementById('review_gabungan_toggle');
        const gabunganToggleWrapper = document.getElementById('review_gabungan_toggle_wrapper');
        const modeGabunganInput = document.getElementById('review_mode_gabungan_input');

        gabunganToggle.checked = isBuktiGabunganDefault;
        gabunganToggle.disabled = readonly;
        gabunganToggleWrapper.classList.toggle('hidden', readonly && !isBuktiGabunganDefault);
        modeGabunganInput.value = isBuktiGabunganDefault ? '1' : '0';

        gabunganToggle.onchange = function () {
            modeGabunganInput.value = gabunganToggle.checked ? '1' : '0';
            renderReviewGabunganSection(currentReviewSpj, gabunganToggle.checked, readonly);
        };

        const catatanGabungan = document.getElementById('review_catatan_gabungan');
        catatanGabungan.value = spj.catatan_gabungan || '';
        catatanGabungan.readOnly = readonly;

        renderReviewGabunganSection(spj, isBuktiGabunganDefault, readonly);

        document.getElementById('reviewModal').classList.remove('hidden');
    }

    // Menyusun ulang bagian bukti/status/catatan gabungan & tabel per akun belanja
    // sesuai mode yang dipilih pemeriksa (gabungan atau per akun belanja). Bukti
    // yang benar-benar sudah terupload per akun belanja tidak pernah disembunyikan,
    // meski toggle gabungan sedang aktif, agar tidak ada bukti yang tampak hilang.
    function renderReviewGabunganSection(spj, isBuktiGabungan, readonly) {
        const gabunganSection = document.getElementById('reviewGabunganSection');
        const buktiGabunganCol = document.getElementById('reviewBuktiGabunganCol');
        const statusCatatanGabunganCol = document.getElementById('reviewStatusCatatanGabunganCol');
        const hasGabunganDocs = spj.bukti_gabungan && spj.bukti_gabungan.length > 0;

        gabunganSection.classList.toggle('hidden', !isBuktiGabungan);
        gabunganSection.classList.toggle('md:grid-cols-2', isBuktiGabungan);
        buktiGabunganCol.classList.toggle('hidden', !isBuktiGabungan);
        statusCatatanGabunganCol.classList.toggle('hidden', !isBuktiGabungan);

        if (isBuktiGabungan) {
            document.getElementById('review_bukti_gabungan_files').innerHTML = fileChips(spj.bukti_gabungan, spj.allow_manage)
                + (spj.allow_manage ? addFileButton(spj.id, 'bukti_belanja_gabungan[]') : '');

            const statusGabunganWrapperEl = document.getElementById('review_status_bukti_gabungan_wrapper');
            statusGabunganWrapperEl.innerHTML = statusPickerHtml('status_bukti_gabungan', hasGabunganDocs, spj.status_bukti_gabungan, readonly);
            bindStatusPicker(statusGabunganWrapperEl);
        }

        const container = document.getElementById('reviewBudgetCodesContainer');
        container.innerHTML = '';

        (spj.budget_codes || []).forEach(function (code) {
            const row = document.createElement('tr');
            const rowHasOwnBukti = code.bukti && code.bukti.length > 0;
            const showGabunganCell = isBuktiGabungan && !rowHasOwnBukti;
            const buktiCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top"><div class="flex flex-wrap items-center gap-1.5">${fileChips(code.bukti, spj.allow_manage)}${spj.allow_manage ? addFileButton(spj.id, 'bukti_belanja[' + code.id + '][]') : ''}</div></td>`;
            const hasBukti = showGabunganCell ? hasGabunganDocs : rowHasOwnBukti;
            const catatanInputId = 'review_catatan_code_' + code.id;
            const catatanPreviewId = 'review_catatan_preview_' + code.id;
            const catatanText = (code.catatan || '').trim();
            const hasNote = catatanText.length > 0;
            const statusCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td id="review_status_cell_${code.id}" class="px-4 py-3 align-top">${statusPickerHtml('status_bukti[' + code.id + ']', hasBukti, code.status_bukti, readonly)}</td>`;
            const safeTitle = String(code.kode_belanja || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            const safeSubtitle = String(code.uraian || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            const openEditorCall = `openCatatanEditorModal('${catatanInputId}', '${safeTitle}', '${safeSubtitle}', '${catatanPreviewId}', ${readonly ? 'true' : 'false'})`;
            const catatanCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top">
                    <textarea id="${catatanInputId}" name="catatan_reviu[${code.id}]" class="hidden" ${readonly ? 'readonly' : ''}>${code.catatan || ''}</textarea>
                    <div class="catatan-cell-wrap">
                        <p id="${catatanPreviewId}" onclick="${openEditorCall}" title="${hasNote ? escapeHtml(catatanText) : 'Klik untuk menulis catatan'}" class="catatan-cell-preview ${hasNote ? '' : 'is-empty'}">${hasNote ? escapeHtml(catatanText) : 'Belum ada catatan'}</p>
                        <button type="button" onclick="${openEditorCall}" class="catatan-cell-btn">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            ${readonly ? 'Lihat' : (hasNote ? 'Edit' : 'Tulis')}
                        </button>
                    </div>
                </td>`;
            row.innerHTML = `
                <td class="px-4 py-3 align-top">
                    <p class="font-semibold text-slate-900 font-mono text-xs">${code.kode_belanja}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${code.uraian}</p>
                </td>
                <td class="px-4 py-3 align-top text-right font-medium text-slate-900 whitespace-nowrap">
                    Rp ${Number(code.jumlah).toLocaleString('id-ID')}
                </td>
                ${buktiCell}
                ${statusCell}
                ${catatanCell}
            `;
            container.appendChild(row);
            bindStatusPicker(row);
        });

        if (!readonly) {
            syncBottomReviewStatusLock();
        }
    }

    let catatanEditorState = {
        inputId: null,
        previewId: null,
        readonly: false,
    };

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function openCatatanEditorModal(inputId, title, subtitle, previewId, readonlyFlag) {
        const targetInput = document.getElementById(inputId);
        if (!targetInput) return;

        const isReadonly = typeof readonlyFlag === 'boolean' ? readonlyFlag : Boolean(targetInput.readOnly);
        catatanEditorState = {
            inputId: inputId,
            previewId: previewId || null,
            readonly: isReadonly,
        };

        document.getElementById('catatan_editor_title').textContent = title || 'Catatan Reviu';
        document.getElementById('catatan_editor_subtitle').textContent = subtitle || '';

        const editorTextarea = document.getElementById('catatan_editor_textarea');
        editorTextarea.value = targetInput.value || '';
        editorTextarea.readOnly = isReadonly;

        document.getElementById('catatan_editor_save_btn').classList.toggle('hidden', isReadonly);
        document.getElementById('catatan_editor_clear_btn').classList.toggle('hidden', isReadonly);

        updateCatatanEditorCounter();
        document.getElementById('catatanEditorModal').classList.remove('hidden');
        setTimeout(() => editorTextarea.focus(), 50);
    }

    function closeCatatanEditorModal() {
        document.getElementById('catatanEditorModal').classList.add('hidden');
        catatanEditorState = { inputId: null, previewId: null, readonly: false };
    }

    function updateCatatanEditorCounter() {
        const editorTextarea = document.getElementById('catatan_editor_textarea');
        const counter = document.getElementById('catatan_editor_counter');
        if (editorTextarea && counter) {
            counter.textContent = editorTextarea.value.length + ' karakter';
        }
    }

    function clearCatatanEditor() {
        const editorTextarea = document.getElementById('catatan_editor_textarea');
        if (editorTextarea && !catatanEditorState.readonly) {
            editorTextarea.value = '';
            updateCatatanEditorCounter();
            editorTextarea.focus();
        }
    }

    function saveCatatanEditor() {
        if (!catatanEditorState.inputId || catatanEditorState.readonly) {
            closeCatatanEditorModal();
            return;
        }
        const targetInput = document.getElementById(catatanEditorState.inputId);
        const editorTextarea = document.getElementById('catatan_editor_textarea');
        if (!targetInput || !editorTextarea) return;

        const newVal = editorTextarea.value;
        targetInput.value = newVal;

        // Sinkronkan ke state currentReviewSpj agar tidak hilang saat toggle gabungan diubah
        if (currentReviewSpj) {
            if (catatanEditorState.inputId === 'review_catatan_gabungan') {
                currentReviewSpj.catatan_gabungan = newVal;
            } else if (catatanEditorState.inputId.startsWith('review_catatan_code_')) {
                const codeId = Number(catatanEditorState.inputId.replace('review_catatan_code_', ''));
                const found = (currentReviewSpj.budget_codes || []).find(c => Number(c.id) === codeId);
                if (found) found.catatan = newVal;
            }
        }

        // Perbarui tampilan pratinjau catatan di baris tabel
        if (catatanEditorState.previewId) {
            const previewEl = document.getElementById(catatanEditorState.previewId);
            if (previewEl) {
                const trimmed = newVal.trim();
                const hasNote = trimmed.length > 0;
                previewEl.textContent = hasNote ? trimmed : 'Belum ada catatan';
                previewEl.title = hasNote ? trimmed : 'Klik untuk menulis catatan';
                previewEl.classList.toggle('is-empty', !hasNote);

                const wrapEl = previewEl.closest('.catatan-cell-wrap');
                const btn = wrapEl ? wrapEl.querySelector('button') : null;
                if (btn) {
                    const iconSvg = btn.querySelector('svg') ? btn.querySelector('svg').outerHTML : '';
                    btn.innerHTML = iconSvg + ' ' + (hasNote ? 'Edit' : 'Tulis');
                }
            }
        }

        closeCatatanEditorModal();
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const catatanModal = document.getElementById('catatanEditorModal');
            if (catatanModal && !catatanModal.classList.contains('hidden')) {
                e.stopPropagation();
                closeCatatanEditorModal();
            }
        }
    });

    function showReviewSubmitTooltip() {
        const submitBtn = document.getElementById('review_submit_btn');
        const tooltip = document.getElementById('review_submit_tooltip');
        if (submitBtn && submitBtn.disabled && tooltip) {
            tooltip.style.display = 'block';
        }
    }

    function hideReviewSubmitTooltip() {
        const tooltip = document.getElementById('review_submit_tooltip');
        if (tooltip) {
            tooltip.style.display = 'none';
        }
    }

    function selectReviewStatus(status) {
        const input = document.getElementById('review_status');
        const submitBtn = document.getElementById('review_submit_btn');
        const valid = status === 'in_review' || status === 'reviewed';

        input.value = valid ? status : '';

        document.querySelectorAll('#review_status_cards .review-status-card').forEach(function (card) {
            const cardVal = card.getAttribute('data-review-status');
            const isSelected = valid && cardVal === status;

            card.style.borderColor = '';
            card.style.backgroundColor = '';
            card.style.color = '';
            card.style.boxShadow = '';

            if (isSelected && cardVal === 'in_review') {
                card.style.borderColor = '#d97706';
                card.style.backgroundColor = '#fef3c7';
                card.style.color = '#92400e';
                card.style.boxShadow = '0 0 0 2px rgba(217, 119, 6, 0.2)';
            } else if (isSelected && cardVal === 'reviewed') {
                card.style.borderColor = '#059669';
                card.style.backgroundColor = '#d1fae5';
                card.style.color = '#065f46';
                card.style.boxShadow = '0 0 0 2px rgba(5, 150, 105, 0.2)';
            }
        });

        submitBtn.disabled = !valid;
        submitBtn.style.opacity = valid ? '1' : '0.5';
        submitBtn.style.cursor = valid ? 'pointer' : 'not-allowed';

        if (valid) {
            hideReviewSubmitTooltip();
        }
    }

    function hideReviewForm() {
        document.getElementById('reviewModal').classList.add('hidden');
    }

    let pdfTrimDocId = null;

    function openPdfTrimModal(docId, fileName) {
        pdfTrimDocId = docId;
        const modal = document.getElementById('pdfTrimModal');
        document.getElementById('pdf_trim_filename').textContent = fileName || 'Dokumen PDF';
        document.getElementById('pdf_trim_page_info').textContent = 'Memeriksa jumlah halaman PDF...';
        document.getElementById('pdf_trim_error').classList.add('hidden');
        document.getElementById('pdf_trim_mode_last').checked = true;
        document.getElementById('pdf_trim_custom_wrap').classList.add('hidden');
        document.getElementById('pdf_trim_pages_input').value = '';
        document.getElementById('pdf_trim_download_btn').disabled = true;
        modal.classList.remove('hidden');

        fetch('/spj/documents/' + docId + '/pdf-info', {
            headers: { 'Accept': 'application/json' },
        })
            .then(res => res.json().then(data => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                if (!ok) {
                    throw new Error(data.message || 'Gagal membaca informasi PDF.');
                }
                document.getElementById('pdf_trim_page_info').innerHTML =
                    'Total: <strong class="text-slate-900">' + data.page_count + ' halaman</strong> &bull; Halaman terakhir: <strong class="text-brand-700">Hal. ' + data.page_count + '</strong>';
                document.getElementById('pdf_trim_download_btn').disabled = false;
            })
            .catch(err => {
                const errEl = document.getElementById('pdf_trim_error');
                errEl.textContent = err.message || 'Gagal membaca PDF.';
                errEl.classList.remove('hidden');
                document.getElementById('pdf_trim_page_info').textContent = '-';
            });
    }

    function closePdfTrimModal() {
        document.getElementById('pdfTrimModal').classList.add('hidden');
        pdfTrimDocId = null;
    }

    function togglePdfTrimCustomInput() {
        const isCustom = document.getElementById('pdf_trim_mode_custom').checked;
        document.getElementById('pdf_trim_custom_wrap').classList.toggle('hidden', !isCustom);
        if (isCustom) {
            document.getElementById('pdf_trim_pages_input').focus();
        }
    }

    function submitPdfTrim(action) {
        if (!pdfTrimDocId) return;
        const mode = document.querySelector('input[name="pdf_trim_mode"]:checked')?.value || 'last';
        const pages = document.getElementById('pdf_trim_pages_input').value.trim();
        const errEl = document.getElementById('pdf_trim_error');
        errEl.classList.add('hidden');

        if (mode === 'custom' && !pages) {
            errEl.textContent = 'Masukkan nomor halaman yang ingin diambil (contoh: 1, 3-5).';
            errEl.classList.remove('hidden');
            return;
        }

        const downloadBtn = document.getElementById('pdf_trim_download_btn');
        downloadBtn.disabled = true;

        fetch('/spj/documents/' + pdfTrimDocId + '/trim-pdf', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/pdf, application/json',
            },
            body: JSON.stringify({ mode, pages, action: 'download' }),
        })
            .then(async res => {
                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    throw new Error(data.message || 'Gagal mengekstrak halaman PDF.');
                }
                const blob = await res.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                const cd = res.headers.get('Content-Disposition') || '';
                const match = cd.match(/filename="?([^"]+)"?/);
                a.download = match ? match[1] : 'ekstrak.pdf';
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);
                closePdfTrimModal();
            })
            .catch(err => {
                errEl.textContent = err.message || 'Terjadi kesalahan saat mengekstrak PDF.';
                errEl.classList.remove('hidden');
                downloadBtn.disabled = false;
            });
    }

    document.addEventListener('DOMContentLoaded', function () {
        const params = new URLSearchParams(window.location.search);
        const openReviewId = params.get('open_review');
        if (openReviewId) {
            const targetBtn = document.querySelector('[data-open-review-sp2d="' + openReviewId + '"]');
            if (targetBtn) {
                targetBtn.click();
            }
            params.delete('open_review');
            const cleanQuery = params.toString();
            const cleanUrl = window.location.pathname + (cleanQuery ? '?' + cleanQuery : '');
            history.replaceState(null, '', cleanUrl);
        }
    });

    // Wajibkan pemeriksa memilih status reviu dan status kelengkapan bukti
    // sebelum reviu dapat disimpan.
    document.getElementById('reviewForm').addEventListener('submit', function (e) {
        const reviewStatusInput = document.getElementById('review_status');
        if (!reviewStatusInput || !reviewStatusInput.value) {
            e.preventDefault();
            return;
        }

        const pickers = this.querySelectorAll('.status-picker');
        let hasEmptyStatus = false;

        pickers.forEach(function (picker) {
            if (picker.closest('.hidden')) {
                return;
            }
            const hiddenInput = picker.querySelector('input[type=hidden]');
            if (!hiddenInput || !hiddenInput.value) {
                hasEmptyStatus = true;
            }
        });

        if (hasEmptyStatus) {
            e.preventDefault();
            document.getElementById('statusRequiredModal').classList.remove('hidden');
        }
    });
    </script>
    @endpush

    {{-- Modal Ekstrak Halaman PDF --}}
    <div id="pdfTrimModal" class="hidden fixed inset-0 flex items-center justify-center p-4"
        style="z-index: 9999; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(3px);">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200">
            <div class="px-5 py-4 flex items-start justify-between gap-3"
                style="background: linear-gradient(135deg, #101a29 0%, #1b2b42 100%); border-bottom: 2px solid #dfb45f;">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-widest" style="color: #f3d28a;">Ekstrak Halaman PDF</p>
                    <h3 id="pdf_trim_filename" class="text-sm font-bold text-white truncate mt-0.5">Dokumen PDF</h3>
                </div>
                <button type="button" onclick="closePdfTrimModal()" class="text-slate-300 hover:text-white p-1 rounded-lg">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-5 space-y-4">
                <div id="pdf_trim_page_info" class="text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2.5">
                    Memeriksa jumlah halaman PDF...
                </div>

                <div id="pdf_trim_error" class="hidden text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-lg px-3.5 py-2.5"></div>

                <div class="space-y-2 text-xs">
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" id="pdf_trim_mode_last" name="pdf_trim_mode" value="last" checked onchange="togglePdfTrimCustomInput()" class="text-brand-600">
                        <div>
                            <div class="font-semibold text-slate-800">Ekstrak Halaman Terakhir Saja</div>
                            <div class="text-[11px] text-slate-500">Unduh hanya halaman paling akhir tanpa mengubah file asli</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" id="pdf_trim_mode_first" name="pdf_trim_mode" value="first" onchange="togglePdfTrimCustomInput()" class="text-brand-600">
                        <div>
                            <div class="font-semibold text-slate-800">Ekstrak Halaman Pertama Saja</div>
                            <div class="text-[11px] text-slate-500">Unduh hanya halaman ke-1 tanpa mengubah file asli</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" id="pdf_trim_mode_custom" name="pdf_trim_mode" value="custom" onchange="togglePdfTrimCustomInput()" class="text-brand-600">
                        <div>
                            <div class="font-semibold text-slate-800">Pilih Halaman Tertentu</div>
                            <div class="text-[11px] text-slate-500">Contoh: <code>1, 3-5</code> atau <code>12</code></div>
                        </div>
                    </label>
                </div>

                <div id="pdf_trim_custom_wrap" class="hidden">
                    <label for="pdf_trim_pages_input" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">Nomor Halaman</label>
                    <input type="text" id="pdf_trim_pages_input" placeholder="Contoh: 1, 3-5"
                        class="w-full rounded-lg border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closePdfTrimModal()" class="btn-secondary btn-sm">Batal</button>
                    <button type="button" id="pdf_trim_download_btn" onclick="submitPdfTrim('download')" disabled
                        class="btn-primary btn-sm disabled:opacity-40">
                        Download Halaman Terpilih
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
