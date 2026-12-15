<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="text-sm text-slate-500 mt-0.5">Pusat kendali monitoring kelengkapan bukti SPJ, realisasi SP2D, dan kinerja OPD</p>
            </div>
        </div>
    </x-slot>

    @php
        $spjUploadedPct = $totalSp2d > 0 ? round(($totalSpjUploaded / $totalSp2d) * 100, 1) : 0;
        $spjBelumPct = $totalSp2d > 0 ? round(($sp2dBelumUpload / $totalSp2d) * 100, 1) : 0;
        $roleLabel = match (Auth::user()->role ?? '') {
            'admin' => 'Administrator',
            'inspektur' => 'Inspektur Daerah',
            'irban' => Auth::user()->jabatan ?: 'Inspektur Pembantu',
            'operator_irban' => 'Operator Irban',
            default => ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'Pengguna')),
        };

        $pctAkunDenganBukti = $totalAkunBelanja > 0 ? round(($akunBelanjaDenganBukti / $totalAkunBelanja) * 100, 1) : 0;
        $pctAkunLengkap = $totalAkunBelanja > 0 ? round(($akunLengkap / $totalAkunBelanja) * 100, 1) : 0;
        $pctAkunPerbaikan = $totalAkunBelanja > 0 ? round(($akunTidakLengkap / $totalAkunBelanja) * 100, 1) : 0;
        $pctAkunBlmDinilai = $totalAkunBelanja > 0 ? round(($akunBelumDinilai / $totalAkunBelanja) * 100, 1) : 0;
        $pctAkunBlmBukti = $totalAkunBelanja > 0 ? round(($akunBelumAdaBukti / $totalAkunBelanja) * 100, 1) : 0;

        $anggaranSudahAdaBukti = $anggaranLengkap + $anggaranTidakLengkap + $anggaranBelumDinilai;
        $pctDanaSudahAdaBukti = $totalAkunAnggaran > 0 ? round(($anggaranSudahAdaBukti / $totalAkunAnggaran) * 100, 1) : 0;
        $pctDanaLengkap = $totalAkunAnggaran > 0 ? round(($anggaranLengkap / $totalAkunAnggaran) * 100, 1) : 0;
        $pctDanaPerbaikan = $totalAkunAnggaran > 0 ? round(($anggaranTidakLengkap / $totalAkunAnggaran) * 100, 1) : 0;
        $pctDanaBlmDinilai = $totalAkunAnggaran > 0 ? round(($anggaranBelumDinilai / $totalAkunAnggaran) * 100, 1) : 0;
        $pctDanaBlmBukti = $totalAkunAnggaran > 0 ? round(($anggaranBelumAdaBukti / $totalAkunAnggaran) * 100, 1) : 0;

        // SVG Donut Chart geometry (r = 54, circumference = 2 * pi * 54 = 339.292)
        $donutR = 54;
        $donutC = 2 * M_PI * $donutR;
        $segLengkap = $totalAkunBelanja > 0 ? ($akunLengkap / $totalAkunBelanja) * $donutC : 0;
        $segPerbaikan = $totalAkunBelanja > 0 ? ($akunTidakLengkap / $totalAkunBelanja) * $donutC : 0;
        $segBlmDinilai = $totalAkunBelanja > 0 ? ($akunBelumDinilai / $totalAkunBelanja) * $donutC : 0;
        $segBlmBukti = $totalAkunBelanja > 0 ? ($akunBelumAdaBukti / $totalAkunBelanja) * $donutC : 0;

        $offLengkap = 0;
        $offPerbaikan = -$segLengkap;
        $offBlmDinilai = -($segLengkap + $segPerbaikan);
        $offBlmBukti = -($segLengkap + $segPerbaikan + $segBlmDinilai);

        $totalRec = $recSummary->approved + $recSummary->pending + $recSummary->rejected;
    @endphp

    {{-- UI/UX Pro Max: Executive Enterprise Swiss (Inter + Institutional Slate-Blue) --}}
    <style>
        :root {
            --sw-bg: #f4f6f9;
            --sw-card: #ffffff;
            --sw-surface-subtle: #f8fafc;
            --sw-border: #e2e8f0;
            --sw-border-hover: #cbd5e1;
            --sw-ink: #0f172a;
            --sw-ink-2: #334155;
            --sw-muted: #64748b;
            --sw-primary: #1d4ed8;
            --sw-primary-hover: #1e40af;
            --sw-emerald: #059669;
            --sw-amber: #d97706;
            --sw-rose: #dc2626;
            --sw-slate: #64748b;
            --sw-blue: #1d4ed8;
        }

        .sw-dash {
            background: var(--sw-bg);
            color: var(--sw-ink);
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            min-height: calc(100vh - 4rem);
        }
        .sw-dash h1,
        .sw-dash h2,
        .sw-dash h3,
        .sw-dash h4,
        .sw-display {
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            letter-spacing: -0.025em;
        }
        .sw-num {
            font-variant-numeric: tabular-nums;
        }
        .sw-wrap {
            width: 100%;
            max-width: 1480px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 2.75rem;
        }
        @media (min-width: 1024px) {
            .sw-wrap {
                padding: 1.75rem 2rem 3rem;
            }
        }

        /* Editorial Header Strip (Google-style clean card + straight accent) */
        .sw-header-strip {
            background: #ffffff;
            border: 1px solid #dadce0;
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 1px 2px rgba(60, 64, 67, 0.08);
            display: flex;
            flex-direction: column;
            gap: 1.1rem;
        }
        .sw-header-title-block {
            border-left: 3px solid var(--sw-primary);
            padding-left: 1rem;
        }
        .sw-header-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem 1.25rem;
            flex-shrink: 0;
        }
        @media (min-width: 640px) {
            .sw-header-stats {
                grid-template-columns: repeat(4, auto);
                gap: 0.5rem 1.5rem;
            }
        }
        @media (min-width: 1024px) {
            .sw-header-stats {
                border-left: 1px solid #e5e7eb;
                padding-left: 1.5rem;
            }
        }
        .sw-header-metrics {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.65rem;
        }
        .sw-metric-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.65rem;
            border-radius: 0.45rem;
            background: #f3f5f8;
            border: 1px solid #e5e8ee;
            font-size: 0.75rem;
            color: var(--sw-muted);
        }
        .sw-metric-chip strong {
            color: var(--sw-ink);
            font-weight: 700;
        }
        .sw-metric-chip-accent {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }
        .sw-metric-chip-accent strong {
            color: #047857;
        }
        @media (min-width: 1024px) {
            .sw-header-strip {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        /* Grid Layouts */
        .sw-kpi-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        .sw-main-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: stretch;
        }
        .sw-rank-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        @media (min-width: 640px) {
            .sw-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .sw-kpi-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .sw-main-grid {
                grid-template-columns: minmax(0, 7.8fr) minmax(0, 4.2fr);
            }
            .sw-rank-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Refined Swiss Cards */
        .sw-card {
            background: var(--sw-card);
            border: 1px solid var(--sw-border);
            border-radius: 0.875rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            overflow: hidden;
        }
        .sw-kpi-card {
            background: var(--sw-card);
            border: 1px solid var(--sw-border);
            border-radius: 0.875rem;
            padding: 1.25rem 1.35rem;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }
        .sw-kpi-card:hover {
            border-color: var(--sw-border-hover);
            box-shadow: 0 6px 18px -6px rgba(16, 24, 40, 0.08);
        }
        .sw-card-head {
            padding: 1rem 1.35rem;
            border-bottom: 1px solid #f1f3f5;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        /* Action Buttons */
        .sw-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.875rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            background: #ffffff;
            color: var(--sw-ink-2);
            border: 1px solid var(--sw-border);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.03);
            transition: all 150ms ease;
            cursor: pointer;
            text-decoration: none;
        }
        .sw-btn:hover {
            background: var(--sw-surface-subtle);
            border-color: var(--sw-border-hover);
            color: var(--sw-ink);
        }
        .sw-btn-primary {
            background: var(--sw-primary);
            color: #ffffff;
            border-color: var(--sw-primary);
        }
        .sw-btn-primary:hover {
            background: var(--sw-primary-hover);
            border-color: var(--sw-primary-hover);
            color: #ffffff;
        }
        .sw-btn:focus-visible,
        .sw-seg-btn:focus-visible {
            outline: 2px solid var(--sw-primary);
            outline-offset: 2px;
        }

        /* Segmented Filter Controls */
        .sw-seg-group {
            display: inline-flex;
            padding: 0.2rem;
            background: #f3f4f6;
            border-radius: 0.5rem;
            gap: 0.15rem;
        }
        .sw-seg-btn {
            padding: 0.32rem 0.7rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--sw-muted);
            background: transparent;
            border: 0;
            cursor: pointer;
            transition: all 150ms ease;
        }
        .sw-seg-btn:hover {
            color: var(--sw-ink);
        }
        .sw-seg-btn.is-active {
            background: #ffffff;
            color: var(--sw-ink);
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.08);
        }

        /* Soft Semantic Badges */
        .sw-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .sw-pill-emerald { background: #ecfdf5; color: #047857; }
        .sw-pill-amber   { background: #fffbeb; color: #b45309; }
        .sw-pill-rose    { background: #fff1f2; color: #be123c; }
        .sw-pill-blue    { background: #eff6ff; color: #1d4ed8; }
        .sw-pill-slate   { background: #f1f5f9; color: #475569; }

        /* Clean Tables */
        .sw-dash .sw-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sw-dash .sw-table thead th {
            background: #fafbfc !important;
            color: var(--sw-muted) !important;
            font-size: 0.6875rem !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            letter-spacing: 0.05em !important;
            padding: 0.7rem 1rem !important;
            border-bottom: 1px solid var(--sw-border) !important;
            text-align: left;
        }
        .sw-dash .sw-table tbody td {
            padding: 0.8rem 1rem !important;
            border-bottom: 1px solid #f1f3f5 !important;
            color: var(--sw-ink-2) !important;
            font-size: 0.8125rem !important;
        }
        .sw-dash .sw-table tbody tr:last-child td {
            border-bottom: 0 !important;
        }
        .sw-dash .sw-table tbody tr:hover {
            background: #f9fafb !important;
        }
        .sw-dash .sw-table tfoot td {
            padding: 0.85rem 1rem !important;
            border-top: 1px solid var(--sw-border) !important;
            color: var(--sw-ink) !important;
            font-weight: 700;
            background: #fafbfc;
        }

        /* Rank Rows */
        .sw-rank-row {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.875rem 1.35rem;
            border-bottom: 1px solid #f1f3f5;
            transition: background-color 150ms ease;
        }
        .sw-rank-row:last-child {
            border-bottom: 0;
        }
        .sw-rank-row:hover {
            background: #f9fafb;
        }
        .sw-track {
            height: 6px;
            border-radius: 9999px;
            background: #eef0f4;
            overflow: hidden;
        }
        .sw-scroll {
            max-height: 22rem;
            overflow-y: auto;
            overflow-x: auto;
        }

        @media (prefers-reduced-motion: reduce) {
            .sw-kpi-card,
            .sw-btn,
            .sw-seg-btn,
            .sw-rank-row {
                transition: none !important;
            }
        }
    </style>

    <div class="sw-dash">
        <div class="sw-wrap space-y-6">

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="rounded-xl px-4 py-3 text-sm flex items-center gap-2.5 bg-emerald-50 border border-emerald-200 text-emerald-800">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- 1. Minimalist Executive Header --}}
            <header class="sw-header-strip">
                <div class="min-w-0 sw-header-title-block">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="sw-pill sw-pill-emerald">{{ $roleLabel }}</span>
                        @if ($isAdminInspektorat)
                            <button type="button" onclick="openExcludedOpdModal()"
                                class="sw-pill cursor-pointer transition {{ count($excludedOpdIds) > 0 ? 'sw-pill-rose' : 'sw-pill-slate hover:bg-slate-200' }}"
                                title="Pilih OPD yang dikecualikan dari perhitungan Dashboard">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                {{ count($excludedOpdIds) > 0 ? count($excludedOpdIds) . ' OPD Dikecualikan' : 'Pengecualian OPD' }}
                            </button>
                        @elseif (count($excludedOpdIds) > 0)
                            <span class="sw-pill sw-pill-rose">{{ count($excludedOpdIds) }} OPD Dikecualikan</span>
                        @endif
                    </div>

                    <h2 class="text-2xl sm:text-[26px] font-bold mt-2.5 leading-tight" style="color: var(--sw-ink);">
                        Selamat datang, {{ Auth::user()->name }}
                    </h2>
                    <div class="sw-header-metrics sw-num">
                        <span class="sw-metric-chip"><strong>{{ number_format($totalOpd, 0, ',', '.') }}</strong> OPD</span>
                        <span class="sw-metric-chip"><strong>{{ number_format($totalSp2d, 0, ',', '.') }}</strong> SP2D</span>
                        <span class="sw-metric-chip"><strong>{{ number_format($totalAkunBelanja, 0, ',', '.') }}</strong> Akun Belanja</span>
                        <span class="sw-metric-chip sw-metric-chip-accent">Capaian Bukti <strong>{{ number_format($persentaseBukti, 1) }}%</strong></span>
                    </div>
                </div>

                @can('view_reports')
                <div class="sw-header-stats sw-num">
                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider" style="color: var(--sw-muted);">Lengkap</div>
                        <div class="sw-display text-lg font-bold leading-tight mt-0.5" style="color: #047857;">{{ $pctDanaLengkap }}%</div>
                        <div class="text-[11px] whitespace-nowrap" style="color: var(--sw-ink-2);">Rp {{ number_format($anggaranLengkap, 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider" style="color: var(--sw-muted);">Tdk Lengkap</div>
                        <div class="sw-display text-lg font-bold leading-tight mt-0.5" style="color: #b45309;">{{ $pctDanaPerbaikan }}%</div>
                        <div class="text-[11px] whitespace-nowrap" style="color: var(--sw-ink-2);">Rp {{ number_format($anggaranTidakLengkap, 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider" style="color: var(--sw-muted);">Blm Dinilai</div>
                        <div class="sw-display text-lg font-bold leading-tight mt-0.5 text-slate-600">{{ $pctDanaBlmDinilai }}%</div>
                        <div class="text-[11px] whitespace-nowrap" style="color: var(--sw-ink-2);">Rp {{ number_format($anggaranBelumDinilai, 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider" style="color: var(--sw-muted);">Tdk Ada Bukti</div>
                        <div class="sw-display text-lg font-bold leading-tight mt-0.5" style="color: #be123c;">{{ $pctDanaBlmBukti }}%</div>
                        <div class="text-[11px] whitespace-nowrap" style="color: var(--sw-ink-2);">Rp {{ number_format($anggaranBelumAdaBukti, 0, ',', '.') }}</div>
                    </div>

                    <div style="grid-column: 1 / -1; text-align: right; font-size: 10px; color: var(--sw-muted); margin-top: 2px;">
                        * Persentase dihitung berdasarkan nilai anggaran
                    </div>
                </div>
                @endcan
            </header>

            @can('view_reports')
            {{-- 2. 4-Column Executive KPI Strip --}}
            <section class="sw-kpi-grid sw-num" aria-label="Ringkasan KPI Utama">
                {{-- KPI 1: Total Dana SP2D --}}
                <div class="sw-kpi-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-medium" style="color: var(--sw-muted);">Total Dana Cair (SP2D)</p>
                            <p class="sw-display text-xl font-bold mt-1.5 truncate" style="color: var(--sw-ink);" title="Rp {{ number_format($totalAnggaran, 0, ',', '.') }}">
                                Rp {{ number_format($totalAnggaran, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #f3f4f6; color: var(--sw-ink-2);">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="text-[11px] mt-1.5 truncate" style="color: var(--sw-muted);">
                        Akun: <span class="font-medium text-slate-700">Rp {{ number_format($totalAkunAnggaran, 0, ',', '.') }}</span>
                        @if ($upSummary->total_dana > 0)
                            &middot; UP: <span class="font-medium text-blue-700">Rp {{ number_format($upSummary->total_dana, 0, ',', '.') }}</span>
                        @endif
                    </p>
                    <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs" style="color: var(--sw-muted);">
                        <span><strong style="color: var(--sw-ink);">{{ number_format($totalSp2d, 0, ',', '.') }}</strong> SP2D</span>
                        <span><strong style="color: var(--sw-ink);">{{ number_format($totalOpd, 0, ',', '.') }}</strong> OPD</span>
                    </div>
                </div>

                {{-- KPI 2: Dana Sudah Ada Bukti --}}
                <div class="sw-kpi-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-medium" style="color: var(--sw-muted);">Dana Sudah Ada Bukti</p>
                            <p class="sw-display text-xl font-bold mt-1.5 truncate" style="color: #047857;" title="Rp {{ number_format($anggaranSudahAdaBukti, 0, ',', '.') }}">
                                Rp {{ number_format($anggaranSudahAdaBukti, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #ecfdf5; color: #059669;">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="text-[11px] mt-1.5 truncate" style="color: var(--sw-muted);">Lengkap, Tdk Lengkap &amp; Blm Dinilai</p>
                    <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs" style="color: var(--sw-muted);">
                        <span><strong style="color: #047857;">{{ number_format($akunBelanjaDenganBukti, 0, ',', '.') }}</strong> akun ({{ $pctAkunDenganBukti }}%)</span>
                        <span class="sw-pill sw-pill-emerald">{{ $pctDanaSudahAdaBukti }}%</span>
                    </div>
                </div>

                {{-- KPI 3: Dana Belum Ada Bukti --}}
                <div class="sw-kpi-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-medium" style="color: var(--sw-muted);">Dana Belum Ada Bukti</p>
                            <p class="sw-display text-xl font-bold mt-1.5 truncate" style="color: #be123c;" title="Rp {{ number_format($anggaranBelumAdaBukti, 0, ',', '.') }}">
                                Rp {{ number_format($anggaranBelumAdaBukti, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #fff1f2; color: #e11d48;">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                    </div>
                    <p class="text-[11px] mt-1.5 truncate" style="color: var(--sw-muted);">Akun belanja belum diunggah bukti</p>
                    <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs" style="color: var(--sw-muted);">
                        <span><strong style="color: #be123c;">{{ number_format($akunBelumAdaBukti, 0, ',', '.') }}</strong> akun ({{ $pctAkunBlmBukti }}%)</span>
                        <span class="sw-pill sw-pill-rose">{{ $pctDanaBlmBukti }}%</span>
                    </div>
                </div>

                {{-- KPI 4: SP2D Sudah Upload SPJ --}}
                <div class="sw-kpi-card">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-medium" style="color: var(--sw-muted);">SP2D Sudah Upload SPJ</p>
                            <div class="flex items-baseline gap-2 mt-1">
                                <p class="sw-display text-2xl font-bold" style="color: var(--sw-ink);">{{ number_format($totalSpjUploaded, 0, ',', '.') }}</p>
                                <span class="text-xs font-semibold" style="color: var(--sw-blue);">{{ $spjUploadedPct }}%</span>
                            </div>
                        </div>
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0" style="background: #eff6ff; color: #2563eb;">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                    </div>
                    <p class="text-[11px] mt-1.5 truncate" style="color: var(--sw-muted);">Dari {{ number_format($totalSp2d, 0, ',', '.') }} dokumen SP2D terdaftar</p>
                    <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs" style="color: var(--sw-muted);">
                        <span>Belum: <strong style="color: #b45309;">{{ number_format($sp2dBelumUpload, 0, ',', '.') }}</strong> ({{ $spjBelumPct }}%)</span>
                        <span>Catatan: <strong style="color: var(--sw-ink);">{{ number_format($spjWithFindings, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </section>

            {{-- 3. Primary Analytics: Rekonsiliasi Donut (8 col) + Rekomendasi Tagihan & Navigasi (4 col) --}}
            <section class="sw-main-grid" aria-label="Analitik Rekonsiliasi dan Rekomendasi">
                {{-- Left: Rekonsiliasi 4 Status Bukti Akun Belanja --}}
                <div class="sw-card flex flex-col">
                    <div class="sw-card-head">
                        <div>
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Rekonsiliasi 4 Status Bukti Akun Belanja</h3>
                            <p class="text-xs mt-0.5" style="color: var(--sw-muted);">Rincian jumlah akun dan nilai dana dari {{ number_format($totalAkunBelanja, 0, ',', '.') }} akun belanja</p>
                        </div>
                        <span class="sw-pill sw-pill-slate sw-num">
                            Total: Rp {{ number_format($totalAkunAnggaran, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Clean Segmented Distribution Bar --}}
                    <div class="px-5 pt-4">
                        <div class="h-2 w-full rounded-full overflow-hidden flex bg-slate-100">
                            @if ($pctAkunLengkap > 0)
                                <div style="width: {{ $pctAkunLengkap }}%; background: #059669;" title="Lengkap: {{ $pctAkunLengkap }}%"></div>
                            @endif
                            @if ($pctAkunPerbaikan > 0)
                                <div style="width: {{ $pctAkunPerbaikan }}%; background: #d97706;" title="Tidak Lengkap: {{ $pctAkunPerbaikan }}%"></div>
                            @endif
                            @if ($pctAkunBlmDinilai > 0)
                                <div style="width: {{ $pctAkunBlmDinilai }}%; background: #94a3b8;" title="Belum Dinilai: {{ $pctAkunBlmDinilai }}%"></div>
                            @endif
                            @if ($pctAkunBlmBukti > 0)
                                <div style="width: {{ $pctAkunBlmBukti }}%; background: #e11d48;" title="Belum Ada Bukti: {{ $pctAkunBlmBukti }}%"></div>
                            @endif
                        </div>
                    </div>

                    <div class="p-5 flex-1 flex flex-col lg:flex-row items-center gap-6">
                        {{-- SVG Donut Chart --}}
                        <div class="relative shrink-0" style="width: 168px; height: 168px;">
                            <svg width="168" height="168" style="width: 168px; height: 168px; transform: rotate(-90deg); display: block;" viewBox="0 0 140 140" aria-hidden="true">
                                <circle cx="70" cy="70" r="{{ $donutR }}" fill="none" stroke="#f1f5f9" stroke-width="13" />
                                <circle cx="70" cy="70" r="43" fill="none" stroke="#f1f5f9" stroke-width="1" />
                                @if ($segLengkap > 0)
                                <circle cx="70" cy="70" r="{{ $donutR }}" fill="none" stroke="#10b981" stroke-width="13"
                                    stroke-dasharray="{{ number_format(max(0, $segLengkap - 1.5), 2, '.', '') }} {{ number_format($donutC, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($offLengkap, 2, '.', '') }}" />
                                @endif
                                @if ($segPerbaikan > 0)
                                <circle cx="70" cy="70" r="{{ $donutR }}" fill="none" stroke="#f59e0b" stroke-width="13"
                                    stroke-dasharray="{{ number_format(max(0, $segPerbaikan - 1.5), 2, '.', '') }} {{ number_format($donutC, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($offPerbaikan, 2, '.', '') }}" />
                                @endif
                                @if ($segBlmDinilai > 0)
                                <circle cx="70" cy="70" r="{{ $donutR }}" fill="none" stroke="#94a3b8" stroke-width="13"
                                    stroke-dasharray="{{ number_format(max(0, $segBlmDinilai - 1.5), 2, '.', '') }} {{ number_format($donutC, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($offBlmDinilai, 2, '.', '') }}" />
                                @endif
                                @if ($segBlmBukti > 0)
                                <circle cx="70" cy="70" r="{{ $donutR }}" fill="none" stroke="#f43f5e" stroke-width="13"
                                    stroke-dasharray="{{ number_format(max(0, $segBlmBukti - 1.5), 2, '.', '') }} {{ number_format($donutC, 2, '.', '') }}"
                                    stroke-dashoffset="{{ number_format($offBlmBukti, 2, '.', '') }}" />
                                @endif
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center sw-num">
                                <span class="text-[10px] font-medium uppercase tracking-wider" style="color: var(--sw-muted);">Total Akun</span>
                                <span class="sw-display text-2xl font-bold leading-tight mt-0.5" style="color: var(--sw-ink);">{{ number_format($totalAkunBelanja, 0, ',', '.') }}</span>
                                <span class="text-[10px] font-semibold mt-0.5" style="color: #059669;">{{ $pctAkunLengkap }}% tuntas</span>
                            </div>
                        </div>

                        {{-- Reconciliation Table --}}
                        <div class="flex-1 w-full overflow-x-auto">
                            <table class="sw-table sw-num">
                                <thead>
                                    <tr>
                                        <th>Status Bukti Akun</th>
                                        <th class="text-right">Akun</th>
                                        <th class="text-right">% Akun</th>
                                        <th class="text-right">Nilai Dana (Rp)</th>
                                        <th class="text-right">% Dana</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-2 font-semibold" style="color: var(--sw-ink);">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: #059669;"></span>
                                                Bukti Lengkap (Tuntas)
                                            </div>
                                            <div class="text-[11px] pl-4.5" style="color: var(--sw-muted);">Sudah diunggah &amp; dinilai lengkap</div>
                                        </td>
                                        <td class="text-right font-semibold" style="color: #047857;">{{ number_format($akunLengkap, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: #047857;">{{ $pctAkunLengkap }}%</td>
                                        <td class="text-right text-xs font-medium whitespace-nowrap" style="color: var(--sw-ink);">Rp {{ number_format($anggaranLengkap, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: var(--sw-muted);">{{ $pctDanaLengkap }}%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-2 font-semibold" style="color: var(--sw-ink);">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: #d97706;"></span>
                                                Bukti Tidak Lengkap
                                            </div>
                                            <div class="text-[11px] pl-4.5" style="color: var(--sw-muted);">Sudah diunggah, perlu perbaikan berkas</div>
                                        </td>
                                        <td class="text-right font-semibold" style="color: #b45309;">{{ number_format($akunTidakLengkap, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: #b45309;">{{ $pctAkunPerbaikan }}%</td>
                                        <td class="text-right text-xs font-medium whitespace-nowrap" style="color: var(--sw-ink);">Rp {{ number_format($anggaranTidakLengkap, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: var(--sw-muted);">{{ $pctDanaPerbaikan }}%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-2 font-semibold" style="color: var(--sw-ink);">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: #94a3b8;"></span>
                                                Bukti Belum Dinilai
                                            </div>
                                            <div class="text-[11px] pl-4.5" style="color: var(--sw-muted);">Menunggu reviu pemeriksa</div>
                                        </td>
                                        <td class="text-right font-semibold text-slate-600">{{ number_format($akunBelumDinilai, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs text-slate-500">{{ $pctAkunBlmDinilai }}%</td>
                                        <td class="text-right text-xs font-medium whitespace-nowrap" style="color: var(--sw-ink);">Rp {{ number_format($anggaranBelumDinilai, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: var(--sw-muted);">{{ $pctDanaBlmDinilai }}%</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-2 font-semibold" style="color: var(--sw-ink);">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background: #e11d48;"></span>
                                                Belum Ada Bukti
                                            </div>
                                            <div class="text-[11px] pl-4.5" style="color: var(--sw-muted);">Belum ada file bukti SPJ diunggah</div>
                                        </td>
                                        <td class="text-right font-semibold" style="color: #be123c;">{{ number_format($akunBelumAdaBukti, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs" style="color: #be123c;">{{ $pctAkunBlmBukti }}%</td>
                                        <td class="text-right text-xs font-semibold whitespace-nowrap" style="color: #be123c;">Rp {{ number_format($anggaranBelumAdaBukti, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs font-semibold" style="color: #be123c;">{{ $pctDanaBlmBukti }}%</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="text-xs uppercase tracking-wider" style="color: var(--sw-muted);">Total Rekonsiliasi</td>
                                        <td class="text-right">{{ number_format($totalAkunBelanja, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs">100%</td>
                                        <td class="text-right text-xs whitespace-nowrap">Rp {{ number_format($totalAkunAnggaran, 0, ',', '.') }}</td>
                                        <td class="text-right text-xs">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Rekomendasi Tagihan + Navigasi Modul Utama --}}
                <div class="flex flex-col gap-5">
                    {{-- Rekomendasi Tagihan --}}
                    <div class="sw-card">
                        <div class="sw-card-head">
                            <div>
                                <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Rekomendasi Tagihan</h3>
                                <p class="text-xs mt-0.5" style="color: var(--sw-muted);">Syarat aktif: <strong style="color: var(--sw-ink);">&gt; {{ $recSummary->min_percent_label }}%</strong></p>
                            </div>
                            @if (auth()->user()->can('propose_billing_recommendation') || auth()->user()->can('review_billing_recommendation'))
                                <a href="{{ route('billing-recommendations.index') }}" class="text-xs font-semibold hover:underline" style="color: var(--sw-primary);">
                                    Kelola &rarr;
                                </a>
                            @endif
                        </div>
                        <div class="p-4 space-y-4 sw-num">
                            <div class="grid grid-cols-3 gap-2.5 text-center">
                                <div class="rounded-lg py-3 px-2" style="background: #ecfdf5;">
                                    <div class="sw-display text-2xl font-bold" style="color: #047857;">{{ $recSummary->approved }}</div>
                                    <div class="text-[11px] font-medium mt-0.5" style="color: #065f46;">Telah Terbit</div>
                                </div>
                                <div class="rounded-lg py-3 px-2" style="background: #fffbeb;">
                                    <div class="sw-display text-2xl font-bold" style="color: #b45309;">{{ $recSummary->pending }}</div>
                                    <div class="text-[11px] font-medium mt-0.5" style="color: #92400e;">Menunggu</div>
                                </div>
                                <div class="rounded-lg py-3 px-2" style="background: #fff1f2;">
                                    <div class="sw-display text-2xl font-bold" style="color: #be123c;">{{ $recSummary->rejected }}</div>
                                    <div class="text-[11px] font-medium mt-0.5" style="color: #9f1239;">Ditolak</div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs" style="color: var(--sw-muted);">
                                <span>Total pengajuan tercatat</span>
                                <strong style="color: var(--sw-ink);">{{ $totalRec }} pengajuan</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Navigasi Modul Utama --}}
                    <div class="sw-card flex-1">
                        <div class="sw-card-head">
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Navigasi Modul Utama</h3>
                        </div>
                        <div class="p-4 grid grid-cols-2 gap-2.5">
                            @can('upload_spj')
                            <a href="{{ route('spj.upload') }}" class="sw-btn justify-between py-2.5 px-3.5">
                                <span>Upload SPJ</span>
                                <span style="color: var(--sw-muted);">&rarr;</span>
                            </a>
                            @endcan
                            @can('manage_sp2d')
                            <a href="{{ route('sp2d.index') }}" class="sw-btn justify-between py-2.5 px-3.5">
                                <span>Kelola SP2D</span>
                                <span style="color: var(--sw-muted);">&rarr;</span>
                            </a>
                            @endcan
                            @can('export_reports')
                            <a href="{{ route('reports.cetak') }}" class="sw-btn justify-between py-2.5 px-3.5">
                                <span>Cetak Laporan</span>
                                <span style="color: var(--sw-muted);">&rarr;</span>
                            </a>
                            <a href="{{ route('reports.rekap-capaian') }}" class="sw-btn justify-between py-2.5 px-3.5">
                                <span>Rekap Capaian</span>
                                <span style="color: var(--sw-muted);">&rarr;</span>
                            </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </section>

            {{-- 3b. 2 Kolom Diagram Analitik Bulanan (Tren Pencairan + Analisis Akun Belanja) --}}
            <section class="sw-rank-grid" aria-label="Analitik Pencairan dan Akun Belanja per Bulan">
                {{-- Kolom Kiri: Tren Pencairan Dana (SP2D) per Bulan --}}
                <div class="sw-card flex flex-col">
                    <div class="sw-card-head">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Tren Pencairan per Bulan</h3>
                            <p id="monthlyChartSummary" class="text-xs mt-0.5 sw-num truncate" style="color: var(--sw-muted);">
                                Semua OPD
                            </p>
                        </div>
                        <div class="shrink-0 w-full sm:w-auto">
                            <label for="monthlyChartOpdSelect" class="sr-only">Pilih OPD</label>
                            <select id="monthlyChartOpdSelect"
                                class="w-full sm:w-48 rounded-lg text-xs font-medium py-1.5 pl-2.5 pr-7 cursor-pointer"
                                style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a;">
                                <option value="all">Semua OPD (Total)</option>
                                @foreach ($monthlyChartData['opds'] as $opdOpt)
                                    <option value="{{ $opdOpt['id'] }}">{{ $opdOpt['nama'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex items-center">
                        <div style="position: relative; height: 340px; width: 100%;">
                            <canvas id="monthlyDisbursementChart"></canvas>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Analisis Akun Belanja per Bulan --}}
                <div class="sw-card flex flex-col">
                    <div class="sw-card-head">
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Analisis Akun Belanja per Bulan</h3>
                            <p id="akunAnalysisSummary" class="text-xs mt-0.5 sw-num truncate" style="color: var(--sw-muted);">
                                Top 10 akun belanja terbanyak
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                            <label for="akunMonthSelect" class="sr-only">Pilih Bulan</label>
                            <select id="akunMonthSelect"
                                class="rounded-lg text-xs font-medium py-1.5 pl-2.5 pr-7 cursor-pointer"
                                style="background: #ffffff; border: 1px solid #cbd5e1; color: #0f172a;">
                                <option value="all">Semua Bulan</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                            <div class="sw-seg-group" role="group" aria-label="Urutkan berdasarkan">
                                <button type="button" id="akunSortNominal" class="sw-seg-btn is-active">Nominal</button>
                                <button type="button" id="akunSortFrek" class="sw-seg-btn">Frekuensi</button>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 space-y-4 flex-1 flex flex-col">
                        <div style="position: relative; height: 215px; width: 100%; flex-shrink: 0;">
                            <canvas id="akunBelanjaBarChart"></canvas>
                        </div>
                        <div class="overflow-x-auto overflow-y-auto flex-1" style="max-height: 155px; border-top: 1px solid #f1f3f5;">
                            <table class="sw-table sw-num">
                                <thead class="sticky top-0 z-10">
                                    <tr>
                                        <th class="w-8 text-center">#</th>
                                        <th>Akun Belanja</th>
                                        <th class="text-center">Frek</th>
                                        <th class="text-right">Nilai (Rp)</th>
                                        <th class="text-right w-14">%</th>
                                    </tr>
                                </thead>
                                <tbody id="akunAnalysisTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-xs" style="color: var(--sw-muted);">Memuat data...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 4. Peringkat OPD: Top 5 Terbaik & 5 Prioritas --}}
            <section class="sw-rank-grid" aria-label="Peringkat Kinerja OPD">
                {{-- Top 5 OPD --}}
                <div class="sw-card">
                    <div class="sw-card-head">
                        <div>
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Top 5 OPD Kinerja Terbaik</h3>
                            <p class="text-xs mt-0.5" style="color: var(--sw-muted);">Persentase akun sudah memiliki bukti SPJ tertinggi</p>
                        </div>
                        @can('export_reports')
                            <a href="{{ route('reports.rekap-capaian', ['sort_kelengkapan' => 'desc']) }}" class="text-xs font-semibold hover:underline" style="color: var(--sw-primary);">
                                Lihat Semua &rarr;
                            </a>
                        @endcan
                    </div>
                    <div>
                        @forelse ($topOpds as $idx => $row)
                            @php
                                $barColor = $row->persentase >= 80 ? '#059669' : ($row->persentase >= 40 ? '#d97706' : '#e11d48');
                            @endphp
                            <div class="sw-rank-row">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center font-semibold text-xs shrink-0 sw-num"
                                    style="{{ $idx === 0 ? 'background: #1d4ed8; color: #ffffff;' : 'background: #f1f5f9; color: #475569;' }}">
                                    {{ $idx + 1 }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('spj.upload', ['opd_id' => $row->opd->id]) }}" class="text-sm font-semibold hover:underline block truncate" style="color: var(--sw-ink);">
                                        {{ $row->opd->nama_opd }}
                                    </a>
                                    <div class="text-xs sw-num" style="color: var(--sw-muted);">
                                        {{ number_format($row->akun_dengan_bukti, 0, ',', '.') }} / {{ number_format($row->total_akun, 0, ',', '.') }} akun berbukti &middot; {{ $row->total_sp2d }} SP2D
                                    </div>
                                </div>
                                <div class="w-32 shrink-0 sw-num">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 sw-track">
                                            <div class="h-full rounded-full" style="width: {{ min(100, $row->persentase) }}%; background: {{ $barColor }};"></div>
                                        </div>
                                        <span class="text-xs font-semibold w-11 text-right" style="color: {{ $barColor }};">{{ number_format($row->persentase, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs" style="color: var(--sw-muted);">Belum ada data OPD.</div>
                        @endforelse
                    </div>
                </div>

                {{-- 5 OPD Prioritas Tindak Lanjut --}}
                <div class="sw-card">
                    <div class="sw-card-head">
                        <div>
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">5 OPD Prioritas Tindak Lanjut</h3>
                            <p class="text-xs mt-0.5" style="color: var(--sw-muted);">Capaian terendah &amp; nominal dana belum ada bukti</p>
                        </div>
                        @can('export_reports')
                            <a href="{{ route('reports.rekap-capaian', ['sort_kelengkapan' => 'asc']) }}" class="text-xs font-semibold hover:underline" style="color: #be123c;">
                                Lihat Semua &rarr;
                            </a>
                        @endcan
                    </div>
                    <div>
                        @forelse ($bottomOpds as $idx => $row)
                            @php
                                $barColor = $row->persentase >= 80 ? '#059669' : ($row->persentase >= 40 ? '#d97706' : '#e11d48');
                            @endphp
                            <div class="sw-rank-row">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center font-semibold text-xs shrink-0 sw-num"
                                    style="background: #fff1f2; color: #be123c;">
                                    {{ $idx + 1 }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('spj.upload', ['opd_id' => $row->opd->id]) }}" class="text-sm font-semibold hover:underline block truncate" style="color: var(--sw-ink);">
                                        {{ $row->opd->nama_opd }}
                                    </a>
                                    <div class="text-xs sw-num truncate" style="color: var(--sw-muted);">
                                        Belum bukti: <strong style="color: #be123c;">Rp {{ number_format($row->anggaran_belum_ada_bukti, 0, ',', '.') }}</strong> ({{ number_format($row->akun_belum_ada_bukti, 0, ',', '.') }} akun)
                                    </div>
                                </div>
                                <div class="w-32 shrink-0 sw-num">
                                    <div class="flex items-center gap-2.5">
                                        <div class="flex-1 sw-track">
                                            <div class="h-full rounded-full" style="width: {{ min(100, $row->persentase) }}%; background: {{ $barColor }};"></div>
                                        </div>
                                        <span class="text-xs font-semibold w-11 text-right" style="color: {{ $barColor }};">{{ number_format($row->persentase, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-xs" style="color: var(--sw-muted);">Belum ada data OPD.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- 5. Monitoring SP2D UP (Uang Persediaan) --}}
            @if ($upSummary->total_sp2d > 0)
            <section class="sw-card" x-data="{ upFilter: '{{ $upSummary->belum_spj_count > 0 ? 'belum_spj' : 'all' }}' }" aria-label="Monitoring SP2D UP">
                <div class="sw-card-head">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Monitoring SP2D UP (Uang Persediaan)</h3>
                            <span class="sw-pill sw-pill-blue sw-num">
                                {{ number_format($upSummary->total_sp2d, 0, ',', '.') }} SP2D &middot; Rp {{ number_format($upSummary->total_dana, 0, ',', '.') }}
                            </span>
                        </div>
                        <p class="text-xs mt-0.5" style="color: var(--sw-muted);">
                            SP2D UP tidak memiliki kode rekening belanja sehingga dipisahkan dari perhitungan Dana Sudah/Belum Ada Bukti.
                        </p>
                    </div>

                    <div class="sw-seg-group sw-num">
                        <button type="button" @click="upFilter = 'all'"
                            :class="upFilter === 'all' ? 'is-active' : ''"
                            class="sw-seg-btn">
                            Semua ({{ $upSummary->total_sp2d }})
                        </button>
                        <button type="button" @click="upFilter = 'belum_spj'"
                            :class="upFilter === 'belum_spj' ? 'is-active' : ''"
                            class="sw-seg-btn">
                            Belum Upload SPJ ({{ $upSummary->belum_spj_count }})
                        </button>
                        <button type="button" @click="upFilter = 'belum_gu'"
                            :class="upFilter === 'belum_gu' ? 'is-active' : ''"
                            class="sw-seg-btn">
                            Belum Ada GU ({{ $upSummary->belum_gu_count }})
                        </button>
                    </div>
                </div>

                <div class="sw-scroll">
                    <table class="sw-table sw-num">
                        <thead class="sticky top-0 z-10">
                            <tr>
                                <th class="text-center w-10">No</th>
                                <th>OPD</th>
                                <th>Nomor SP2D UP</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-right">Nilai UP</th>
                                <th class="text-center">Status SPJ UP</th>
                                <th class="text-center">Hasil Reviu</th>
                                <th class="text-right">Realisasi GU OPD</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($upSp2dList as $up)
                                <tr x-show="upFilter === 'all' || (upFilter === 'belum_spj' && {{ $up->has_spj ? 'false' : 'true' }}) || (upFilter === 'belum_gu' && {{ $up->gu_count === 0 ? 'true' : 'false' }})">
                                    <td class="text-center text-xs" style="color: var(--sw-muted);">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="font-semibold" style="color: var(--sw-ink);">
                                        {{ $up->nama_opd }}
                                    </td>
                                    <td class="text-xs whitespace-nowrap" style="color: var(--sw-muted);">
                                        {{ $up->nomor_sp2d }}
                                    </td>
                                    <td class="text-center text-xs whitespace-nowrap" style="color: var(--sw-muted);">
                                        {{ $up->tanggal ? \Carbon\Carbon::parse($up->tanggal)->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="text-right font-semibold whitespace-nowrap" style="color: #1d4ed8;">
                                        Rp {{ number_format($up->jumlah_total, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center whitespace-nowrap">
                                        @if ($up->has_spj)
                                            <span class="sw-pill sw-pill-emerald">Sudah Upload SPJ</span>
                                        @else
                                            <span class="sw-pill sw-pill-rose">Belum Upload SPJ</span>
                                        @endif
                                    </td>
                                    <td class="text-center whitespace-nowrap">
                                        @if ($up->status_bukti === 'lengkap')
                                            <span class="sw-pill sw-pill-emerald">Lengkap</span>
                                        @elseif ($up->status_bukti === 'tidak_lengkap')
                                            <span class="sw-pill sw-pill-amber">Tidak Lengkap</span>
                                        @elseif ($up->status_bukti === 'belum_dibelanjakan')
                                            <span class="sw-pill sw-pill-blue">Belum Dibelanjakan</span>
                                        @elseif ($up->has_spj)
                                            <span class="sw-pill sw-pill-slate">Belum Dinilai</span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right whitespace-nowrap">
                                        @if ($up->gu_count > 0)
                                            <span class="text-xs font-semibold" style="color: #047857;">{{ $up->gu_count }}x GU</span>
                                            <span class="text-[11px] block" style="color: var(--sw-muted);">Rp {{ number_format($up->gu_total, 0, ',', '.') }}</span>
                                        @else
                                            <span class="sw-pill sw-pill-amber">Belum Ada GU</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            {{-- 6. Rekap Kinerja per Wilayah Irban --}}
            @if ($irbanSummaries->isNotEmpty())
            <section class="sw-card" aria-label="Rekap Kinerja per Wilayah Irban">
                <div class="sw-card-head">
                    <div>
                        <h3 class="text-sm font-semibold" style="color: var(--sw-ink);">Rekap Kinerja per Wilayah Irban</h3>
                        <p class="text-xs mt-0.5" style="color: var(--sw-muted);">Perbandingan anggaran SP2D, dana belum ada bukti, capaian aktual, dan rata-rata per OPD</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="sw-table sw-num">
                        <thead>
                            <tr>
                                <th>Wilayah Irban</th>
                                <th class="text-center">OPD</th>
                                <th class="text-center">SP2D</th>
                                <th class="text-right">Total Dana SP2D</th>
                                <th class="text-right">Dana Belum Ada Bukti</th>
                                <th class="text-center">Akun Berbukti</th>
                                <th class="w-48">Capaian Aktual</th>
                                <th class="text-center">Rata-rata OPD</th>
                                <th class="text-center w-24">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($irbanSummaries as $ir)
                                @php
                                    $irColor = $ir->persentase >= 80 ? '#059669' : ($ir->persentase >= 40 ? '#d97706' : '#e11d48');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-semibold" style="color: var(--sw-ink);">{{ $ir->label }}</div>
                                        @if ($ir->label !== $ir->nama)
                                            <div class="text-xs" style="color: var(--sw-muted);">{{ $ir->nama }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center font-medium">{{ $ir->total_opd }}</td>
                                    <td class="text-center">{{ number_format($ir->total_sp2d, 0, ',', '.') }}</td>
                                    <td class="text-right font-medium whitespace-nowrap" style="color: var(--sw-ink);">Rp {{ number_format($ir->total_anggaran, 0, ',', '.') }}</td>
                                    <td class="text-right font-semibold whitespace-nowrap" style="color: #be123c;">Rp {{ number_format($ir->anggaran_belum_ada_bukti, 0, ',', '.') }}</td>
                                    <td class="text-center text-xs whitespace-nowrap">
                                        <strong style="color: var(--sw-ink);">{{ number_format($ir->akun_dengan_bukti, 0, ',', '.') }}</strong> / {{ number_format($ir->total_akun, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex-1 sw-track">
                                                <div class="h-full rounded-full" style="width: {{ min(100, $ir->persentase) }}%; background: {{ $irColor }};"></div>
                                            </div>
                                            <span class="text-xs font-semibold w-11 text-right" style="color: {{ $irColor }};">{{ number_format($ir->persentase, 1) }}%</span>
                                        </div>
                                    </td>
                                    <td class="text-center text-xs font-semibold">{{ number_format($ir->rata_opd, 1) }}%</td>
                                    <td class="text-center">
                                        <a href="{{ route('spj.upload', ['irban_id' => $ir->id]) }}" class="sw-btn py-1 px-3">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
            @endif
        @endcan
        </div>
    </div>

    @can('view_reports')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const chartData = @json($monthlyChartData);
                const canvas = document.getElementById('monthlyDisbursementChart');
                const selectEl = document.getElementById('monthlyChartOpdSelect');
                const summaryEl = document.getElementById('monthlyChartSummary');

                if (!canvas || typeof Chart === 'undefined') return;

                const formatRupiah = (val) => 'Rp ' + Math.round(val || 0).toLocaleString('id-ID');
                const formatCompact = (val) => {
                    if (val >= 1e12) return 'Rp ' + (val / 1e12).toFixed(1).replace('.', ',') + ' T';
                    if (val >= 1e9) return 'Rp ' + (val / 1e9).toFixed(1).replace('.', ',') + ' M';
                    if (val >= 1e6) return 'Rp ' + (val / 1e6).toFixed(0) + ' Jt';
                    if (val >= 1e3) return 'Rp ' + (val / 1e3).toFixed(0) + ' Rb';
                    return 'Rp ' + val;
                };

                const getSeries = (key) => {
                    if (key === 'all') return chartData.all;
                    return chartData.byOpd[key] || { totals: Array(12).fill(0), counts: Array(12).fill(0) };
                };

                const updateSummary = (key, series) => {
                    if (!summaryEl) return;
                    const sumVal = series.totals.reduce((a, b) => a + b, 0);
                    const sumCnt = series.counts.reduce((a, b) => a + b, 0);
                    const label = key === 'all'
                        ? 'Semua OPD'
                        : (selectEl?.options[selectEl.selectedIndex]?.text || 'OPD');
                    summaryEl.innerHTML = `<strong style="color:#0f172a;">${label}</strong> &middot; Total ${formatRupiah(sumVal)} (${sumCnt.toLocaleString('id-ID')} SP2D)`;
                };

                const ctx = canvas.getContext('2d');
                const gradient = ctx.createLinearGradient(0, 0, 0, 260);
                gradient.addColorStop(0, 'rgba(29, 78, 216, 0.14)');
                gradient.addColorStop(1, 'rgba(29, 78, 216, 0.0)');

                let currentCounts = chartData.all.counts;
                updateSummary('all', chartData.all);

                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Total Pencairan',
                            data: chartData.all.totals,
                            borderColor: '#1d4ed8',
                            backgroundColor: gradient,
                            borderWidth: 2.25,
                            fill: true,
                            tension: 0.32,
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#1d4ed8',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#f8fafc',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: false,
                                callbacks: {
                                    label: (ctx) => {
                                        const cnt = currentCounts[ctx.dataIndex] || 0;
                                        return `${formatRupiah(ctx.parsed.y)} (${cnt.toLocaleString('id-ID')} SP2D)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: '#64748b',
                                    font: { family: 'Inter, sans-serif', size: 11, weight: '500' }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                border: { display: false },
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    color: '#64748b',
                                    font: { family: 'Inter, sans-serif', size: 11 },
                                    callback: (val) => formatCompact(val)
                                }
                            }
                        }
                    }
                });

                if (selectEl) {
                    selectEl.addEventListener('change', function () {
                        const key = this.value;
                        const series = getSeries(key);
                        currentCounts = series.counts;
                        chart.data.datasets[0].data = series.totals;
                        chart.update();
                        updateSummary(key, series);
                    });
                }

                // === Analisis Akun Belanja per Bulan ===
                const akunData = @json($budgetAccountAnalysis);
                const akunCanvas = document.getElementById('akunBelanjaBarChart');
                const akunMonthSelect = document.getElementById('akunMonthSelect');
                const akunSortNominal = document.getElementById('akunSortNominal');
                const akunSortFrek = document.getElementById('akunSortFrek');
                const akunTableBody = document.getElementById('akunAnalysisTableBody');
                const akunSummaryEl = document.getElementById('akunAnalysisSummary');

                if (akunCanvas && akunTableBody) {
                    const monthNames = {
                        all: 'Semua Bulan',
                        '1': 'Januari', '2': 'Februari', '3': 'Maret', '4': 'April',
                        '5': 'Mei', '6': 'Juni', '7': 'Juli', '8': 'Agustus',
                        '9': 'September', '10': 'Oktober', '11': 'November', '12': 'Desember'
                    };
                    let akunSortMode = 'nominal';
                    let akunBarChart = null;
                    let currentTopForChart = [];

                    const escapeHtml = (str) => String(str || '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;');

                    const truncateLabel = (str, maxLen = 28) => str.length > maxLen ? str.slice(0, maxLen - 1) + '…' : str;

                    const renderAkunAnalysis = () => {
                        const monthKey = akunMonthSelect ? akunMonthSelect.value : 'all';
                        const bucket = monthKey === 'all'
                            ? akunData.all
                            : (akunData.byMonth[monthKey] || { total_nilai: 0, total_frek: 0, by_nominal: [], by_frekuensi: [] });
                        const items = akunSortMode === 'nominal' ? bucket.by_nominal : bucket.by_frekuensi;

                        if (akunSummaryEl) {
                            const mLabel = monthNames[monthKey] || 'Semua Bulan';
                            akunSummaryEl.innerHTML = `<strong style="color:#0f172a;">${mLabel}</strong> &middot; Total ${formatRupiah(bucket.total_nilai)} (${(bucket.total_frek || 0).toLocaleString('id-ID')} item tagihan)`;
                        }

                        if (!items || items.length === 0) {
                            akunTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-xs" style="color: var(--sw-muted);">Belum ada data tagihan akun belanja pada bulan ini.</td></tr>`;
                        } else {
                            akunTableBody.innerHTML = items.map((it, idx) => {
                                const pct = akunSortMode === 'nominal' ? it.pct_nilai : it.pct_frek;
                                return `
                                    <tr>
                                        <td class="text-center font-semibold text-xs" style="color: ${idx < 3 ? '#1d4ed8' : '#64748b'};">${idx + 1}</td>
                                        <td>
                                            <div class="font-semibold text-xs" style="color: #0f172a;">${escapeHtml(it.uraian)}</div>
                                            <div class="text-[11px]" style="color: #64748b;">${escapeHtml(it.kode)} &middot; ${it.jumlah_opd} OPD</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="sw-pill sw-pill-blue">${it.frekuensi.toLocaleString('id-ID')}x</span>
                                        </td>
                                        <td class="text-right font-semibold text-xs whitespace-nowrap" style="color: #0f172a;">${formatRupiah(it.total)}</td>
                                        <td class="text-right text-xs font-semibold" style="color: #1d4ed8;">${pct}%</td>
                                    </tr>
                                `;
                            }).join('');
                        }

                        const topForChart = (items || []).slice(0, 5);
                        currentTopForChart = topForChart;
                        const labels = topForChart.map(it => truncateLabel(it.uraian, 24));
                        const values = topForChart.map(it => akunSortMode === 'nominal' ? it.total : it.frekuensi);
                        const barPalette = ['#1e3a8a', '#1d4ed8', '#2563eb', '#3b82f6', '#60a5fa'];

                        if (akunBarChart) {
                            akunBarChart.data.labels = labels;
                            akunBarChart.data.datasets[0].data = values;
                            akunBarChart.data.datasets[0].backgroundColor = barPalette.slice(0, values.length);
                            akunBarChart.data.datasets[0].label = akunSortMode === 'nominal' ? 'Total Nilai' : 'Frekuensi Tagihan';
                            akunBarChart.options.scales.x.ticks.callback = (v) => akunSortMode === 'nominal' ? formatCompact(v) : (v + 'x');
                            akunBarChart.update();
                        } else {
                            akunBarChart = new Chart(akunCanvas.getContext('2d'), {
                                type: 'bar',
                                data: {
                                    labels,
                                    datasets: [{
                                        label: 'Total Nilai',
                                        data: values,
                                        backgroundColor: barPalette.slice(0, values.length),
                                        hoverBackgroundColor: '#1e40af',
                                        borderRadius: { topRight: 6, bottomRight: 6, topLeft: 2, bottomLeft: 2 },
                                        borderSkipped: false,
                                        barThickness: 14,
                                        maxBarThickness: 16,
                                    }]
                                },
                                options: {
                                    indexAxis: 'y',
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    layout: {
                                        padding: { left: 2, right: 12, top: 6, bottom: 4 }
                                    },
                                    plugins: {
                                        legend: { display: false },
                                        tooltip: {
                                            backgroundColor: '#0f172a',
                                            titleColor: '#f8fafc',
                                            bodyColor: '#e2e8f0',
                                            padding: 10,
                                            cornerRadius: 8,
                                            displayColors: false,
                                            callbacks: {
                                                title: (tItems) => {
                                                    const row = currentTopForChart[tItems[0].dataIndex];
                                                    return row ? row.uraian : '';
                                                },
                                                label: (ctx) => {
                                                    const row = currentTopForChart[ctx.dataIndex];
                                                    if (!row) return '';
                                                    return `${formatRupiah(row.total)} (${row.frekuensi.toLocaleString('id-ID')}x ditagihkan)`;
                                                }
                                            }
                                        }
                                    },
                                    scales: {
                                        x: {
                                            beginAtZero: true,
                                            border: { display: false },
                                            grid: { color: '#f1f5f9' },
                                            ticks: {
                                                color: '#64748b',
                                                maxTicksLimit: 5,
                                                font: { family: 'Inter, sans-serif', size: 10 },
                                                callback: (v) => akunSortMode === 'nominal' ? formatCompact(v) : (v + 'x')
                                            }
                                        },
                                        y: {
                                            border: { display: false },
                                            grid: { display: false },
                                            ticks: {
                                                color: '#334155',
                                                padding: 8,
                                                font: { family: 'Inter, sans-serif', size: 11, weight: '500' }
                                            }
                                        }
                                    }
                                }
                            });
                        }
                    };

                    if (akunMonthSelect) {
                        akunMonthSelect.addEventListener('change', renderAkunAnalysis);
                    }
                    if (akunSortNominal && akunSortFrek) {
                        akunSortNominal.addEventListener('click', () => {
                            akunSortMode = 'nominal';
                            akunSortNominal.classList.add('is-active');
                            akunSortFrek.classList.remove('is-active');
                            renderAkunAnalysis();
                        });
                        akunSortFrek.addEventListener('click', () => {
                            akunSortMode = 'frekuensi';
                            akunSortFrek.classList.add('is-active');
                            akunSortNominal.classList.remove('is-active');
                            renderAkunAnalysis();
                        });
                    }

                    renderAkunAnalysis();
                }
            })();
        </script>
    @endcan

    {{-- Modal Pengecualian OPD (Admin & Inspektur) --}}
    @if ($isAdminInspektorat)
        <div id="excludedOpdModal" class="hidden fixed inset-0 flex items-center justify-center p-4"
            style="z-index: 9999; background: rgba(17, 24, 39, 0.5); backdrop-filter: blur(3px);">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col overflow-hidden border border-slate-200"
                style="max-height: 85vh; font-family: 'Inter', sans-serif;">
                <div class="px-6 py-4 flex items-start justify-between gap-3 shrink-0 border-b border-slate-200 bg-slate-50/70">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider" style="color: #1d4ed8;">Pengaturan Dashboard</p>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Pengecualian OPD dari Perhitungan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Centang OPD yang <strong class="text-slate-800">tidak</strong> dimasukkan ke dalam seluruh hitungan Dashboard.</p>
                    </div>
                    <button type="button" onclick="closeExcludedOpdModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg cursor-pointer" aria-label="Tutup modal">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('dashboard.excluded-opds') }}" class="flex flex-col flex-1 min-h-0">
                    @csrf
                    <div class="px-6 py-3 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-2 shrink-0">
                        <input type="text" id="excluded_opd_search" oninput="filterExcludedOpdList()"
                            placeholder="Cari nama OPD..."
                            class="flex-1 min-w-[200px] rounded-lg border-slate-200 text-xs focus:border-teal-600 focus:ring-teal-600">
                        <div class="flex items-center gap-3 text-xs">
                            <span id="excluded_opd_count" class="font-semibold text-rose-700 sw-num">{{ count($excludedOpdIds) }} dikecualikan</span>
                            <button type="button" onclick="clearExcludedOpds()" class="text-xs font-medium text-slate-500 hover:text-slate-900 underline cursor-pointer">Reset Semua</button>
                        </div>
                    </div>

                    <div id="excluded_opd_list" class="p-4 flex-1 overflow-y-auto divide-y divide-slate-100">
                        @foreach ($allOpdsForExclusion as $opdItem)
                            @php $isExcluded = in_array((int) $opdItem->id, $excludedOpdIds, true); @endphp
                            <label class="excluded-opd-row flex items-center gap-3 py-2.5 px-2.5 rounded-lg hover:bg-slate-50 cursor-pointer"
                                data-search="{{ mb_strtolower($opdItem->nama_opd . ' ' . ($opdItem->singkatan ?? '')) }}">
                                <input type="checkbox" name="excluded_opd_ids[]" value="{{ $opdItem->id }}"
                                    {{ $isExcluded ? 'checked' : '' }}
                                    onchange="updateExcludedOpdCount()"
                                    class="excluded-opd-checkbox rounded border-slate-300 text-teal-700 focus:ring-teal-600">
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold text-slate-800 truncate">{{ $opdItem->nama_opd }}</div>
                                    @if ($opdItem->singkatan)
                                        <div class="text-[11px] text-slate-400">{{ $opdItem->singkatan }}</div>
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2 shrink-0">
                        <button type="button" onclick="closeExcludedOpdModal()" class="sw-btn">Batal</button>
                        <button type="submit" class="sw-btn sw-btn-primary">Simpan Pengecualian</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openExcludedOpdModal() {
                document.getElementById('excludedOpdModal').classList.remove('hidden');
                const searchInput = document.getElementById('excluded_opd_search');
                if (searchInput) {
                    searchInput.value = '';
                    filterExcludedOpdList();
                    searchInput.focus();
                }
            }
            function closeExcludedOpdModal() {
                document.getElementById('excludedOpdModal').classList.add('hidden');
            }
            function filterExcludedOpdList() {
                const q = (document.getElementById('excluded_opd_search')?.value || '').toLowerCase().trim();
                document.querySelectorAll('#excluded_opd_list .excluded-opd-row').forEach(function (row) {
                    row.style.display = (q === '' || (row.dataset.search || '').includes(q)) ? '' : 'none';
                });
            }
            function updateExcludedOpdCount() {
                const count = document.querySelectorAll('#excluded_opd_list .excluded-opd-checkbox:checked').length;
                const el = document.getElementById('excluded_opd_count');
                if (el) el.textContent = count + ' dikecualikan';
            }
            function clearExcludedOpds() {
                document.querySelectorAll('#excluded_opd_list .excluded-opd-checkbox').forEach(function (cb) {
                    cb.checked = false;
                });
                updateExcludedOpdCount();
            }
        </script>
    @endif
</x-app-layout>
