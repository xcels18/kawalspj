<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Cetak Rekap Capaian</h1>
                <p class="text-sm text-slate-500 mt-0.5">Rekap capaian kelengkapan bukti SPJ per OPD yang dapat diurutkan dan dicetak ke PDF atau Excel</p>
            </div>
        </div>
    </x-slot>

    @include('layouts.overview-styles')
    <div class="py-5" x-data="rekapCapaianModal()">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 space-y-5" style="max-width: 1536px;">
            <style>
                .rc-exports label { font-size: 13px; color: white; font-weight: 600; }
                .rc-exports select { background-color: white; color: #153455; border-radius: 8px; font-size: 13px; padding: 7px 32px 7px 10px; min-height: 36px; }
                .rc-exports { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
                .rc-exports button {
                    display: inline-flex;
                    align-items: center;
                    min-height: 36px;
                    padding: 0 13px;
                    border: 1px solid #ffffff40;
                    border-radius: 8px;
                    font-weight: 600;
                    font-size: 13px;
                    color: white;
                }
                .rc-exports button[value="pdf"] { background: #be123c; }
                .rc-exports button[value="excel"] { background: #047857; }
                .rc-exports button:hover { filter: brightness(.88); }
                .rc-overview .spj-dial strong { font-size: 17px; }
                .rc-overview .overview-metrics small { font-variant-numeric: tabular-nums; }
                .rc-kpi-grid .rc-kpi-val { overflow-wrap: anywhere; white-space: normal; }
                .rc-kpi-grid .rc-kpi-card:last-child .justify-between { flex-wrap: wrap; gap: 6px; }
                @container (max-width: 680px) {
                    .rc-overview .spj-dial { width: 78px; }
                    .rc-exports select, .rc-exports button { min-height: 44px; }
                }
                .rc-kpi-grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }
                .rc-kpi-card {
                    position: relative;
                    overflow: hidden;
                    background: #ffffff;
                    border: 1px solid #e6ecf5;
                    border-radius: 1.125rem;
                    padding: 1.25rem;
                    box-shadow: 0 2px 6px rgba(16, 26, 41, 0.04);
                    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
                }
                .rc-kpi-card:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 12px 24px -8px rgba(16, 26, 41, 0.1);
                    border-color: #c9d7e9;
                }
                .rc-kpi-accent {
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    height: 3px;
                }
                .rc-kpi-val {
                    font-size: 1.625rem;
                    line-height: 1.2;
                    font-weight: 800;
                    margin-top: 0.35rem;
                    font-variant-numeric: tabular-nums;
                }
                .rc-filter-bar {
                    background: #f4f7fb;
                    border-bottom: 1px solid #e2e8f0;
                    padding: 1rem 1.25rem;
                }
                .rc-filter-grid {
                    display: grid;
                    grid-template-columns: 1fr;
                    gap: 0.75rem;
                    align-items: end;
                }
                .rc-filter-label {
                    display: block;
                    font-size: 0.6875rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.05em;
                    color: #64748b;
                    margin-bottom: 0.35rem;
                }
                .rc-search-wrap {
                    position: relative;
                }
                .rc-search-icon {
                    position: absolute;
                    top: 50%;
                    left: 0.75rem;
                    transform: translateY(-50%);
                    color: #94a3b8;
                    pointer-events: none;
                    display: flex;
                    align-items: center;
                }
                .rc-search-input {
                    width: 100%;
                    padding: 0.5rem 0.75rem 0.5rem 2.35rem !important;
                    font-size: 0.875rem;
                    background: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #1e293b;
                }
                .rc-select {
                    width: 100%;
                    padding: 0.5rem 2rem 0.5rem 0.75rem !important;
                    font-size: 0.875rem;
                    background-color: #ffffff;
                    border: 1px solid #cbd5e1;
                    border-radius: 0.65rem;
                    color: #334155;
                }
                @media (min-width: 768px) {
                    .rc-kpi-grid {
                        grid-template-columns: repeat(3, minmax(0, 1fr));
                    }
                    .rc-filter-grid {
                        grid-template-columns: minmax(190px, 1.3fr) minmax(200px, 1.8fr) auto;
                    }
                    .rc-filter-grid.has-irban {
                        grid-template-columns: minmax(180px, 1.2fr) minmax(160px, 1.1fr) minmax(190px, 1.6fr) auto;
                    }
                }
            </style>

            {{-- Ringkasan berdasarkan data laporan yang ditampilkan --}}
            @php
                $rcTotalNilaiAkun = $totals->anggaran_lengkap + $totals->anggaran_perlu_perbaikan + $totals->anggaran_belum_dinilai + $totals->anggaran_tidak_ada_bukti;
                $rcPctLengkap = $rcTotalNilaiAkun > 0 ? round(($totals->anggaran_lengkap / $rcTotalNilaiAkun) * 100, 1) : 0;
                $rcPctPerbaikan = $rcTotalNilaiAkun > 0 ? round(($totals->anggaran_perlu_perbaikan / $rcTotalNilaiAkun) * 100, 1) : 0;
                $rcPctBlmDinilai = $rcTotalNilaiAkun > 0 ? round(($totals->anggaran_belum_dinilai / $rcTotalNilaiAkun) * 100, 1) : 0;
                $rcPctBlmBukti = $rcTotalNilaiAkun > 0 ? round(($totals->anggaran_tidak_ada_bukti / $rcTotalNilaiAkun) * 100, 1) : 0;
            @endphp
            <section class="spj-overview rc-overview" aria-label="Ringkasan capaian OPD">
                <header class="spj-banner">
                    <div class="spj-identity">
                        <div class="spj-context">
                            <span class="spj-short-name">Laporan Capaian OPD</span>
                            <form class="rc-exports" method="get" action="{{ route('reports.rekap-capaian') }}" rel="noopener">
                                <input type="hidden" name="sort_kelengkapan" value="{{ $sortDirection }}">
                                @foreach (['irban_id', 'search'] as $filter)
                                    @if (request()->filled($filter))
                                        <input type="hidden" name="{{ $filter }}" value="{{ request($filter) }}">
                                    @endif
                                @endforeach
                                <label for="rc-basis">Dasar cetak</label>
                                <select id="rc-basis" name="basis">
                                    <option value="akun">Akun Belanja</option>
                                    <option value="anggaran">Nilai Anggaran</option>
                                </select>
                                <button name="export" value="pdf" formtarget="_blank">Cetak PDF</button>
                                <button name="export" value="excel">Cetak Excel</button>
                            </form>
                        </div>
                        <h2>Rekap Capaian Kelengkapan SPJ</h2>
                        <div class="spj-meta">
                            <span>{{ number_format($totals->jumlah_opd, 0, ',', '.') }} OPD</span>
                            <span>{{ number_format($totals->total_sp2d, 0, ',', '.') }} SP2D</span>
                            <span>{{ number_format($totals->total_akun, 0, ',', '.') }} akun belanja</span>
                        </div>
                    </div>
                    <div class="spj-progress">
                        <div class="spj-dial" style="--done: {{ min(100, max(0, $capaianAktual)) }}%">
                            <strong>{{ number_format($capaianAktual, 1) }}%</strong>
                        </div>
                        <div>
                            <h3>Capaian bukti</h3>
                            <p>Berdasarkan jumlah akun</p>
                        </div>
                    </div>
                </header>
                @include('layouts.budget-metrics', ['metrics' => [
                    ['Lengkap', $rcPctLengkap, $totals->anggaran_lengkap, 'green'],
                    ['Tidak lengkap', $rcPctPerbaikan, $totals->anggaran_perlu_perbaikan, 'amber'],
                    ['Belum dinilai', $rcPctBlmDinilai, $totals->anggaran_belum_dinilai, 'slate'],
                    ['Tidak ada bukti', $rcPctBlmBukti, $totals->anggaran_tidak_ada_bukti, 'rose'],
                ]])
            </section>

            {{-- 3 Bento KPI Cards --}}
            <div class="rc-kpi-grid">
                <div class="rc-kpi-card">
                    <div class="rc-kpi-accent" style="background: linear-gradient(90deg, #1b2b42, #496fa0);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jumlah OPD</p>
                            <p class="rc-kpi-val text-brand-900">{{ $opdSummaries->count() }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-brand-50 text-brand-700 border border-brand-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">{{ number_format($totalSp2dSemua, 0, ',', '.') }} SP2D terdaftar</div>
                </div>

                <div class="rc-kpi-card">
                    <div class="rc-kpi-accent" style="background: linear-gradient(90deg, #c6963b, #dfb45f);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Anggaran</p>
                            <p class="rc-kpi-val text-slate-900" title="Rp {{ number_format($totalAnggaranSemua, 0, ',', '.') }}">Rp {{ number_format($totalAnggaranSemua, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">Seluruh OPD dalam daftar ini</div>
                </div>

                <div class="rc-kpi-card">
                    <div class="rc-kpi-accent" style="background: linear-gradient(90deg, #0d9488, #14b8a6);"></div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Capaian Aktual (Total Akun)</p>
                            <p class="rc-kpi-val text-teal-700">{{ number_format($capaianAktual, 1) }}%</p>
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                        <div class="w-full h-1.5 rounded-full bg-teal-100 overflow-hidden">
                            <div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, max(0, $capaianAktual)) }}%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] text-slate-500">
                            <span>{{ number_format($totals->akun_dengan_bukti, 0, ',', '.') }} / {{ number_format($totals->total_akun, 0, ',', '.') }} akun memiliki bukti</span>
                            <span class="font-semibold text-slate-700">Rata-rata OPD: {{ number_format($rataPersentase, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Rekap Capaian --}}
            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                <form method="GET" action="{{ route('reports.rekap-capaian') }}" class="rc-filter-bar">
                    <div class="rc-filter-grid {{ $showIrbanFilter ? 'has-irban' : '' }}">
                        <div>
                            <label class="rc-filter-label">Urutkan Capaian</label>
                            <select name="sort_kelengkapan" aria-label="Urutkan Capaian" class="rc-select" onchange="this.form.submit()">
                                <option value="desc" {{ $sortDirection === 'desc' ? 'selected' : '' }}>Tertinggi → Terendah</option>
                                <option value="asc" {{ $sortDirection === 'asc' ? 'selected' : '' }}>Terendah → Tertinggi</option>
                                <option value="nama" {{ $sortDirection === 'nama' ? 'selected' : '' }}>Nama OPD (A-Z)</option>
                            </select>
                        </div>

                        @if ($showIrbanFilter)
                            <div>
                                <label class="rc-filter-label">Wilayah Irban</label>
                                <select name="irban_id" aria-label="Filter Irban" class="rc-select" onchange="this.form.submit()">
                                    <option value="">Semua Irban</option>
                                    @foreach ($irbanUsers as $irban)
                                        <option value="{{ $irban->id }}" {{ (string) request('irban_id') === (string) $irban->id ? 'selected' : '' }}>{{ $irban->jabatan ?: $irban->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="rc-filter-label">Cari Nama OPD</label>
                            <div class="rc-search-wrap">
                                <span class="rc-search-icon">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama OPD..."
                                    class="rc-search-input">
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit" class="btn-primary py-2.5 px-4 text-xs shrink-0">Cari</button>
                            @if (request()->filled('search') || ($showIrbanFilter && request()->filled('irban_id')))
                                <a href="{{ route('reports.rekap-capaian', ['sort_kelengkapan' => $sortDirection]) }}"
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
                                <th class="w-12 text-center">No</th>
                                <th>Nama OPD</th>
                                <th class="text-center">SP2D</th>
                                <th class="text-right">Total Anggaran</th>
                                <th class="text-center">Total Akun</th>
                                <th class="text-center">Lengkap</th>
                                <th class="text-center">Perlu Perbaikan</th>
                                <th class="text-center">Belum Dinilai</th>
                                <th class="text-center">Tidak Ada Bukti</th>
                                <th class="w-48" aria-sort="{{ $sortDirection === 'desc' ? 'descending' : ($sortDirection === 'asc' ? 'ascending' : 'none') }}">
                                    <a href="{{ route('reports.rekap-capaian', array_merge(request()->except('page'), ['sort_kelengkapan' => $sortDirection === 'desc' ? 'asc' : 'desc'])) }}"
                                        class="inline-flex items-center gap-2 hover:text-brand-700"
                                        title="{{ $sortDirection === 'desc' ? 'Urutkan dari terendah ke tertinggi' : 'Urutkan dari tertinggi ke terendah' }}">
                                        Capaian (%)
                                        <span aria-hidden="true">{{ $sortDirection === 'desc' ? '↓' : ($sortDirection === 'asc' ? '↑' : '↕') }}</span>
                                    </a>
                                </th>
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
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-700 to-brand-900 text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                                                {{ $initial }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-slate-900">{{ $item->opd->nama_opd }}</p>
                                                @if ($item->opd->singkatan)
                                                    <p class="text-xs text-slate-400">{{ $item->opd->singkatan }}</p>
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
                                        @if ($item->akun_perlu_perbaikan > 0)
                                            <button type="button"
                                                @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'perlu_perbaikan']) }}')"
                                                class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 hover:bg-amber-100 hover:ring-2 hover:ring-amber-300 transition cursor-pointer"
                                                title="Klik untuk melihat rincian akun Perlu Perbaikan">
                                                {{ $item->akun_perlu_perbaikan }}
                                            </button>
                                        @else
                                            <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                                0
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($item->akun_belum_dinilai > 0)
                                            <button type="button"
                                                @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'belum_dinilai']) }}')"
                                                class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 hover:ring-2 hover:ring-slate-300 transition cursor-pointer"
                                                title="Klik untuk melihat rincian akun Belum Dinilai">
                                                {{ $item->akun_belum_dinilai }}
                                            </button>
                                        @else
                                            <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                                                0
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($item->akun_tidak_ada_bukti > 0)
                                            <button type="button"
                                                @click="openModal('{{ route('reports.rekap-capaian.accounts', ['opd' => $item->opd->id, 'status' => 'tidak_ada_bukti']) }}')"
                                                class="inline-flex items-center justify-center min-w-[2.25rem] px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 hover:bg-red-100 hover:ring-2 hover:ring-red-300 transition cursor-pointer"
                                                title="Klik untuk melihat rincian akun Tidak Ada Bukti">
                                                {{ $item->akun_tidak_ada_bukti }}
                                            </button>
                                        @else
                                            <span class="inline-flex items-center justify-center min-w-[2rem] px-2 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                                0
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="py-12 text-center text-slate-400">
                                        <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Tidak ada OPD yang sesuai
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($opdSummaries->count() > 0)
                            <tfoot class="bg-slate-50 border-t border-slate-200 font-semibold text-slate-800">
                                <tr>
                                    <td colspan="2" class="px-4 py-3 text-sm">Total / Rata-rata</td>
                                    <td class="px-4 py-3 text-center text-sm">{{ $totals->total_sp2d }}</td>
                                    <td class="px-4 py-3 text-right text-sm whitespace-nowrap">Rp {{ number_format($totals->total_anggaran, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-slate-800">{{ $totals->total_akun }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-emerald-700">{{ $totals->akun_lengkap }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-amber-700">{{ $totals->akun_perlu_perbaikan }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-slate-600">{{ $totals->akun_belum_dinilai }}</td>
                                    <td class="px-4 py-3 text-center text-sm text-red-700">{{ $totals->akun_tidak_ada_bukti }}</td>
                                    <td class="px-4 py-3 text-right text-sm font-bold text-slate-900">{{ $totals->rata_persentase }}%</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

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

                {{-- Header Modal Profesional --}}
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

                {{-- Body Modal --}}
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
                            {{-- Ringkasan Nilai --}}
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

                            {{-- Daftar SP2D & Akun --}}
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
                                                <p class="text-sm font-bold text-slate-900 leading-tight" x-text="group.nomor_sp2d"></p>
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

                {{-- Footer Modal --}}
                <div class="px-6 py-3.5 border-t border-slate-200 bg-white flex flex-wrap items-center justify-between gap-3 shrink-0">
                    <p class="text-[11px] text-slate-400">* Nilai Akun adalah nilai rincian akun pada kategori ini; Nilai SP2D adalah nilai keseluruhan dokumen SP2D.</p>
                    <button type="button" @click="closeModal()" class="btn-secondary btn-sm px-4">Tutup</button>
                </div>
            </div>
        </div>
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
</x-app-layout>
