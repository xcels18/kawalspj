<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full simbebas-header-wrap">
            <h1 class="simbebas-page-title truncate">Telaah Rekomendasi Tagihan</h1>
        </div>
    </x-slot>

    <style>
        .simbebas-header-wrap,
        .simbebas-scope {
            font-family: var(--app-font);
            color: #24364a;
        }
        .simbebas-page-title {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.4px;
            line-height: 1.2;
            color: #1e3a5f;
            margin: 0;
        }
        .simbebas-scope {
            background: #f8fafc;
        }
        .simbebas-topbar-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .simbebas-hero {
            background: #1e3a5f;
            border-radius: 13px;
            border-bottom: 3px solid #a1bdb2;
            box-shadow: 0 16px 50px rgba(30, 58, 95, 0.08);
            padding: 24px 28px;
            color: #ffffff;
        }
        .simbebas-hero-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .simbebas-hero-left {
            flex: 1 1 320px;
            min-width: 0;
        }
        .simbebas-hero-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .simbebas-hero-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.2;
        }
        .simbebas-hero-title {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.6px;
            line-height: 1.3;
            color: #ffffff;
            margin: 10px 0 6px;
        }
        .simbebas-hero-meta {
            font-size: 13px;
            line-height: 1.6;
            color: #c3cfdd;
            margin: 0;
        }
        .simbebas-hero-reg {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            padding: 5px 12px;
            border-radius: 7px;
            background: rgba(161, 189, 178, 0.14);
            border: 1px solid rgba(161, 189, 178, 0.3);
            font-size: 12px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #edf3f0;
        }
        .simbebas-hero-stat {
            min-width: 148px;
            padding: 12px 18px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: center;
        }
        .simbebas-card {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.05);
        }
        .simbebas-kpi-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #6f8196;
        }
        .simbebas-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0f4f8;
            color: #1e3a5f;
            border: 1px solid #c4d3e3;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 14px;
            text-decoration: none;
            transition: background-color 150ms ease;
        }
        .simbebas-btn-secondary:hover {
            background: #e1e9f1;
            color: #1e3a5f;
        }
        .simbebas-btn-sage {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #438268;
            color: #ffffff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            padding: 11px 16px;
            text-decoration: none;
            transition: background-color 150ms ease;
        }
        .simbebas-btn-sage:hover {
            background: #366c57;
            color: #ffffff;
        }
        .simbebas-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .simbebas-table thead th {
            background: #f8fafc;
            color: #6f8196;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 13px 18px;
            border-bottom: 1px solid #e2e8ee;
            white-space: nowrap;
        }
        .simbebas-table tbody td {
            padding: 14px 18px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: middle;
            color: #24364a;
            white-space: nowrap;
        }
        .simbebas-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .simbebas-table tbody tr:hover {
            background: #f8fafc;
        }
    </style>

    @php
        $rpLengkapLive = $live->anggaran_lengkap;
        $rpTidakLengkapLive = $live->anggaran_tidak_lengkap;
        $rpTidakAdaBuktiLive = $live->anggaran_belum_ada_bukti;
    @endphp

    <div class="py-6 simbebas-scope">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Bar Navigasi Kembali --}}
            <div class="simbebas-topbar-row">
                <div class="text-xs" style="color: #68788a;">
                    Lembar telaah kelayakan pemberian rekomendasi penagihan oleh Inspektur Daerah
                </div>
                <a href="{{ route('billing-recommendations.index', ['tahun' => $recommendation->tahun, 'target_triwulan' => $recommendation->target_triwulan]) }}"
                    class="simbebas-btn-secondary">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            {{-- Hero Header SIMBEBAS Deep Navy #1e3a5f + Sage #a1bdb2 --}}
            <div class="simbebas-hero">
                <div class="simbebas-hero-inner">
                    <div class="simbebas-hero-left">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="simbebas-hero-pill" style="background: rgba(161, 189, 178, 0.18); color: #a1bdb2; border: 1px solid rgba(161, 189, 178, 0.35);">
                                {{ $recommendation->periodeLabel() }} {{ $recommendation->tahun }}
                            </span>
                            @if ($recommendation->status === 'approved')
                                <span class="simbebas-hero-pill" style="background: #438268; color: #ffffff;">
                                    Rekomendasi Telah Terbit
                                </span>
                            @elseif ($recommendation->status === 'rejected')
                                <span class="simbebas-hero-pill" style="background: #e11d48; color: #ffffff;">
                                    Tidak Layak / Ditolak
                                </span>
                            @else
                                <span class="simbebas-hero-pill" style="background: #fbbf24; color: #0f172a;">
                                    Menunggu Keputusan Inspektur
                                </span>
                            @endif
                        </div>

                        <h2 class="simbebas-hero-title">
                            {{ $recommendation->opd->nama_opd }}
                        </h2>
                        <p class="simbebas-hero-meta">
                            Dasar Evaluasi: <strong class="text-white">{{ $recommendation->cakupanLabel() }} Tahun {{ $recommendation->tahun }}</strong> &bull;
                            Diajukan oleh <strong class="text-white">{{ $recommendation->proposer?->name ?? '-' }}</strong> ({{ $recommendation->proposed_at?->format('d/m/Y H:i') }})
                        </p>

                        @if ($recommendation->nomor_surat)
                            <div class="simbebas-hero-reg">
                                <span>Nomor Register:</span>
                                <strong class="text-white">{{ $recommendation->nomor_surat }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="simbebas-hero-right">
                        <div class="simbebas-hero-stat">
                            <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: #c3cfdd;">Capaian Kumulatif</div>
                            <div style="font-size: 28px; font-weight: 600; letter-spacing: -1px; color: #a1bdb2; margin-top: 4px; line-height: 1.1;">{{ number_format($recommendation->persentase_capaian, 1) }}%</div>
                            <div style="font-size: 11px; color: #c3cfdd; margin-top: 4px;">Live: <strong class="text-white">{{ number_format($live->persentase, 1) }}%</strong></div>
                        </div>

                        @if ($recommendation->status === 'approved')
                            <a href="{{ route('billing-recommendations.pdf', $recommendation) }}" target="_blank"
                                class="simbebas-btn-sage">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm8-14V3H7v4h10z"/>
                                </svg>
                                Cetak Surat PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 4 KPI Utama: Dana Cair, Bukti Lengkap, Tidak Lengkap, Tidak Ada Bukti --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="simbebas-card p-4">
                    <div class="simbebas-kpi-label">Total Dana Telah Cair</div>
                    <div class="text-lg font-semibold font-mono mt-1" style="color: #1e3a5f;">
                        Rp {{ number_format($recommendation->total_anggaran, 0, ',', '.') }}
                    </div>
                    <div class="text-xs mt-1" style="color: #68788a;">
                        <strong>{{ $recommendation->total_sp2d }}</strong> SP2D &bull; <strong>{{ $recommendation->total_akun }}</strong> akun belanja
                    </div>
                </div>

                <div class="simbebas-card p-4" style="border-color: #c7dcd3;">
                    <div class="flex items-center justify-between">
                        <span class="simbebas-kpi-label" style="color: #438268;">Bukti Lengkap</span>
                        <span class="w-2 h-2 rounded-full" style="background: #439575;"></span>
                    </div>
                    <div class="text-2xl font-semibold mt-1" style="color: #438268;">
                        {{ $recommendation->akun_lengkap }} <span class="text-xs font-medium" style="color: #729386;">akun</span>
                    </div>
                    <div class="text-xs font-mono mt-1" style="color: #366c57;">
                        Rp {{ number_format($rpLengkapLive, 0, ',', '.') }}
                    </div>
                </div>

                <div class="simbebas-card p-4" style="border-color: #f3e0b8;">
                    <div class="flex items-center justify-between">
                        <span class="simbebas-kpi-label text-amber-700">Tidak Lengkap</span>
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    </div>
                    <div class="text-2xl font-semibold text-amber-700 mt-1">
                        {{ $recommendation->akun_perlu_perbaikan }} <span class="text-xs font-medium text-amber-600">akun</span>
                    </div>
                    <div class="text-xs font-mono text-amber-800 mt-1">
                        Rp {{ number_format($rpTidakLengkapLive, 0, ',', '.') }}
                        @if ($recommendation->akun_belum_dinilai > 0)
                            <span class="block text-xs font-sans" style="color: #68788a;">+ {{ $recommendation->akun_belum_dinilai }} akun belum dinilai</span>
                        @endif
                    </div>
                </div>

                <div class="simbebas-card p-4" style="border-color: #f3d4d8;">
                    <div class="flex items-center justify-between">
                        <span class="simbebas-kpi-label text-rose-700">Tidak Ada Bukti</span>
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    </div>
                    <div class="text-2xl font-semibold text-rose-700 mt-1">
                        {{ $recommendation->akun_tidak_ada_bukti }} <span class="text-xs font-medium text-rose-600">akun</span>
                    </div>
                    <div class="text-xs font-mono text-rose-800 mt-1">
                        Rp {{ number_format($rpTidakAdaBuktiLive, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- Progress Bar + Rincian per Triwulan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Analisis Capaian Kumulatif &amp; Rincian per Triwulan</h3>
                        <p class="text-xs text-slate-500">Perbandingan capaian saat pengajuan dengan data terkini untuk memastikan akurasi keputusan</p>
                    </div>
                    @can('view_reports')
                        <a href="{{ route('reports.sp2d', ['opd' => $recommendation->opd_id, 'tahun' => $recommendation->tahun]) }}" target="_blank"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                            Lihat Detail SP2D OPD &rarr;
                        </a>
                    @endcan
                </div>

                <div class="p-5 space-y-5">
                    @php
                        $recThreshold = $recommendation->effectiveMinEligibilityPercent();
                        $recThresholdLabel = \App\Models\BillingRecommendation::formatThreshold($recThreshold);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="font-semibold text-slate-700">
                                Akun Lengkap: <strong>{{ $recommendation->akun_lengkap }} / {{ $recommendation->total_akun }} akun</strong>
                            </span>
                            <span class="font-bold {{ !$recommendation->isDiscretion() ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ number_format($recommendation->persentase_capaian, 1) }}% (Syarat: &ge; {{ $recThresholdLabel }}%)
                            </span>
                        </div>
                        <div class="relative w-full h-3.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full transition-all" style="width: {{ min(100, $recommendation->persentase_capaian) }}%"></div>
                            <div class="absolute top-0 bottom-0 w-0.5 bg-amber-600" style="left: {{ min(100, max(0, $recThreshold)) }}%;" title="Ambang Batas {{ $recThresholdLabel }}%"></div>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-xl" style="border: 1px solid #e2e8ee;">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-left">Triwulan</th>
                                    <th class="text-center">SP2D</th>
                                    <th class="text-right">Dana Cair (Rp)</th>
                                    <th class="text-right">Blm Ada Bukti (Rp)</th>
                                    <th class="text-center">Lengkap</th>
                                    <th class="text-center">Tdk Lengkap</th>
                                    <th class="text-center">Blm Dinilai</th>
                                    <th class="text-center">Tdk Ada Bukti</th>
                                    <th class="text-center">Capaian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($perTriwulan as $tw)
                                    <tr>
                                        <td class="font-semibold" style="color: #1e3a5f;">Triwulan {{ $tw->triwulan }}</td>
                                        <td class="text-center">{{ $tw->total_sp2d }}</td>
                                        <td class="text-right font-mono" style="color: #24364a;">Rp {{ number_format($tw->total_anggaran, 0, ',', '.') }}</td>
                                        <td class="text-right font-mono font-semibold text-rose-700">Rp {{ number_format($tw->anggaran_belum_ada_bukti, 0, ',', '.') }}</td>
                                        <td class="text-center font-semibold" style="color: #438268;">{{ $tw->akun_lengkap }}</td>
                                        <td class="text-center font-semibold text-amber-700">{{ $tw->akun_tidak_lengkap }}</td>
                                        <td class="text-center" style="color: #68788a;">{{ $tw->akun_belum_dinilai }}</td>
                                        <td class="text-center font-semibold text-rose-700">{{ $tw->akun_belum_ada_bukti }}</td>
                                        <td class="text-center font-bold {{ $tw->is_eligible ? 'text-emerald-700' : 'text-amber-700' }}">
                                            {{ number_format($tw->persentase, 1) }}%
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Catatan Irban & Hasil Keputusan (jika sudah diputuskan) --}}
            <div class="grid grid-cols-1 {{ $recommendation->reviewed_at ? 'md:grid-cols-2' : '' }} gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Catatan Pengajuan Irban</div>
                    <p class="text-sm text-slate-800 mt-2 whitespace-pre-line">{{ $recommendation->catatan_irban ?: 'Tidak ada catatan tambahan dari Irban.' }}</p>
                    <div class="text-xs text-slate-400 mt-3 pt-2 border-t border-slate-100">
                        Diajukan oleh <strong>{{ $recommendation->proposer?->name ?? '-' }}</strong> &bull; {{ $recommendation->proposed_at?->format('d/m/Y H:i') }}
                    </div>
                </div>

                @if ($recommendation->reviewed_at)
                    <div class="bg-white rounded-2xl border {{ $recommendation->status === 'approved' ? 'border-emerald-200' : 'border-rose-200' }} p-5 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wider {{ $recommendation->status === 'approved' ? 'text-emerald-700' : 'text-rose-700' }}">
                            Keputusan &amp; Catatan Telaah Inspektur
                        </div>
                        <p class="text-sm text-slate-800 mt-2 whitespace-pre-line">{{ $recommendation->catatan_inspektur ?: 'Tidak ada catatan tambahan dari Inspektur.' }}</p>
                        <div class="text-xs text-slate-400 mt-3 pt-2 border-t border-slate-100">
                            Diputuskan oleh <strong>{{ $recommendation->reviewer?->name ?? '-' }}</strong> &bull; {{ $recommendation->reviewed_at?->format('d/m/Y H:i') }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- Riwayat Pengajuan OPD di Tahun yang Sama --}}
            @if ($opdHistory->isNotEmpty())
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-3">Riwayat Rekomendasi OPD Tahun {{ $recommendation->tahun }}</h4>
                    <div class="space-y-2 text-xs">
                        @foreach ($opdHistory as $hist)
                            <div class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                <div>
                                    <span class="font-semibold text-slate-800">{{ $hist->periodeLabel() }}</span>
                                    <span class="text-slate-500"> &bull; Capaian {{ number_format($hist->persentase_capaian, 1) }}%</span>
                                    @if ($hist->nomor_surat)
                                        <span class="font-mono text-emerald-700"> &bull; No: {{ $hist->nomor_surat }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-full font-semibold {{ $hist->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($hist->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $hist->statusLabel() }}
                                    </span>
                                    <a href="{{ route('billing-recommendations.show', $hist) }}" class="text-brand-600 hover:underline font-semibold">Lihat</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Panel Keputusan Telaah Inspektur (Hanya saat status pending) --}}
            @if ($canReview && $recommendation->status === 'pending')
                <div class="simbebas-card overflow-hidden"
                    x-data="{ decision: '{{ old('decision', 'approved') }}' }">
                    @error('decision')
                        <div class="alert-error" role="alert">{{ $message }}</div>
                    @enderror
                    <div class="px-6 py-4 text-white" style="background: #1e3a5f; border-bottom: 3px solid #a1bdb2;">
                        <h3 class="text-base font-semibold text-white tracking-[-0.4px]">Keputusan Telaah Inspektur Daerah</h3>
                        <p class="text-xs mt-0.5" style="color: #c3cfdd;">
                            Pilih keputusan kelayakan rekomendasi tagihan untuk <strong>{{ $recommendation->opd->nama_opd }}</strong> ({{ $recommendation->periodeLabel() }} {{ $recommendation->tahun }}).
                        </p>
                    </div>

                    <form method="POST" action="{{ route('billing-recommendations.decide', $recommendation) }}" class="p-6 space-y-5">
                        @csrf

                        {{-- Pilihan Keputusan: Setuju / Tidak Setuju --}}
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2.5">
                                Pilihan Keputusan <span class="text-rose-600">*</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <label @click="decision = 'approved'"
                                    :class="decision === 'approved' ? 'border-emerald-500 bg-emerald-50/70 ring-2 ring-emerald-500/30' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                    class="cursor-pointer rounded-xl border-2 p-4 flex items-start gap-3 transition-all">
                                    <input type="radio" name="decision" value="approved" x-model="decision" class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                    <div>
                                        <div class="text-sm font-bold text-emerald-900">Setuju (Layak Rekomendasi)</div>
                                        <p class="text-xs text-slate-600 mt-0.5">
                                            Rekomendasi tagihan diterbitkan, masuk ke <strong>Register Rekomendasi Terbit</strong> dengan nomor urut otomatis, dan surat PDF siap dicetak.
                                        </p>
                                    </div>
                                </label>

                                <label @click="decision = 'rejected'"
                                    :class="decision === 'rejected' ? 'border-rose-500 bg-rose-50/70 ring-2 ring-rose-500/30' : 'border-slate-200 hover:border-slate-300 bg-white'"
                                    class="cursor-pointer rounded-xl border-2 p-4 flex items-start gap-3 transition-all">
                                    <input type="radio" name="decision" value="rejected" x-model="decision" class="mt-0.5 text-rose-600 focus:ring-rose-500">
                                    <div>
                                        <div class="text-sm font-bold text-rose-900">Tidak Setuju (Belum Layak)</div>
                                        <p class="text-xs text-slate-600 mt-0.5">
                                            Pengajuan ditolak dan dikembalikan ke Irban. OPD masih dapat diajukan ulang setelah kelengkapan diperbaiki.
                                        </p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Nomor Surat Otomatis (tampil saat Setuju dipilih) --}}
                        <div x-show="decision === 'approved'" class="rounded-xl bg-emerald-50/60 border border-emerald-200 p-4 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <label class="block text-xs font-bold text-emerald-900 uppercase tracking-wider">
                                    Nomor Surat Rekomendasi (Urut Otomatis #{{ str_pad((string) $nextApprovedSeq, 3, '0', STR_PAD_LEFT) }})
                                </label>
                                <span class="text-[11px] text-emerald-700 font-medium">Terurut otomatis dari rekomendasi yang disetujui tahun {{ $recommendation->tahun }}</span>
                            </div>
                            <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $suggestedNomorSurat) }}" maxlength="120"
                                class="w-full rounded-xl border-emerald-300 bg-white text-sm font-mono text-slate-900 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        {{-- Catatan Telaah Inspektur --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Catatan Telaah Inspektur
                            </label>
                            <textarea name="catatan_inspektur" rows="3" maxlength="2000"
                                placeholder="Tuliskan catatan telaah, pertimbangan, atau arahan untuk Irban / OPD..."
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">{{ old('catatan_inspektur') }}</textarea>
                        </div>

                        {{-- Tombol Simpan Keputusan --}}
                        <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-slate-100">
                            <button type="submit"
                                :class="decision === 'approved' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-rose-600 hover:bg-rose-700'"
                                onclick="return confirm('Simpan keputusan telaah Inspektur? Keputusan ini tidak dapat diubah setelah disimpan.')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white shadow-sm transition-colors">
                                <span x-text="decision === 'approved' ? 'Setujui & Terbitkan Rekomendasi' : 'Simpan Keputusan: Tidak Setuju'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
