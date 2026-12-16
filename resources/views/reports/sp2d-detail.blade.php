<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full simbebas-header-wrap">
            <h1 class="simbebas-page-title truncate">Detail Kelengkapan Bukti SP2D</h1>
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
            margin-bottom: 16px;
        }
        .simbebas-hero {
            background: #1e3a5f;
            border-radius: 13px;
            border-bottom: 3px solid #a1bdb2;
            box-shadow: 0 16px 50px rgba(30, 58, 95, 0.08);
            padding: 22px 26px;
            color: #ffffff;
            margin-bottom: 20px;
        }
        .simbebas-eyebrow {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: #a1bdb2;
        }
        .simbebas-hero-title {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.5px;
            line-height: 1.3;
            color: #ffffff;
            margin: 6px 0 6px;
        }
        .simbebas-hero-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            font-size: 12.5px;
            color: #c3cfdd;
            margin-top: 8px;
        }
        .simbebas-card {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.05);
        }
        .simbebas-panel {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            box-shadow: 0 16px 50px rgba(30, 58, 95, 0.05);
            overflow: hidden;
        }
        .simbebas-panel-header {
            padding: 16px 22px;
            border-bottom: 1px solid #e2e8ee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
        }
        .simbebas-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #f0f4f8;
            color: #1e3a5f;
            border: 1px solid #c4d3e3;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 8px 14px;
            transition: background-color 150ms ease;
            text-decoration: none;
            cursor: pointer;
        }
        .simbebas-btn-secondary:hover {
            background: #e1e9f1;
            color: #1e3a5f;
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
        }
        .simbebas-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .simbebas-table tbody tr:hover {
            background: #f8fafc;
        }
    </style>

    @php
        $statusBadge = [
            'draft' => 'badge-slate',
            'submitted' => 'badge-blue',
            'in_review' => 'badge-yellow',
            'reviewed' => 'badge-green',
        ];
        $statusLabel = [
            'draft' => 'Draft',
            'submitted' => 'Menunggu Reviu',
            'in_review' => 'Dalam Proses Reviu',
            'reviewed' => 'Selesai Direviu',
        ];
    @endphp

    <div class="py-6 simbebas-scope">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="simbebas-topbar-row">
                <div class="text-xs font-mono" style="color: #68788a;">
                    SP2D: {{ $sp2d->nomor_sp2d }}
                </div>
                <a href="{{ route('reports.sp2d', $sp2d->opd_id) }}" class="simbebas-btn-secondary">
                    &larr; Kembali ke Daftar SP2D
                </a>
            </div>

            <!-- Hero Info SP2D -->
            <div class="simbebas-hero">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="simbebas-eyebrow">{{ $sp2d->opd->nama_opd }}</div>
                        <h2 class="simbebas-hero-title font-mono">{{ $sp2d->nomor_sp2d }}</h2>
                        <div class="simbebas-hero-meta">
                            <span>Tanggal: <strong class="text-white">{{ $sp2d->tanggal->format('d/m/Y') }}</strong></span>
                            <span>&bull;</span>
                            <span>Nilai Total: <strong class="text-white font-mono">Rp {{ number_format($sp2d->jumlah_total, 0, ',', '.') }}</strong></span>
                        </div>
                    </div>
                    <div class="shrink-0">
                        @if ($spj)
                            <span class="{{ $statusBadge[$spj->status] ?? 'badge-slate' }}">{{ $statusLabel[$spj->status] ?? ucfirst(str_replace('_', ' ', $spj->status)) }}</span>
                        @else
                            <span class="badge-slate">Belum ada SPJ</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Ringkasan kelengkapan -->
            @php
                $summaryCards = [
                    [
                        'label' => 'Total Akun Belanja',
                        'count' => $summary->total,
                        'jumlah' => $summary->total_jumlah,
                        'color' => 'text-slate-900',
                        'dot' => 'bg-slate-400',
                    ],
                    [
                        'label' => 'Bukti Lengkap',
                        'count' => $summary->lengkap,
                        'jumlah' => $summary->lengkap_jumlah,
                        'color' => 'text-emerald-700',
                        'dot' => 'bg-emerald-500',
                    ],
                    [
                        'label' => 'Bukti Tidak Lengkap',
                        'count' => $summary->tidak_lengkap,
                        'jumlah' => $summary->tidak_lengkap_jumlah,
                        'color' => 'text-red-700',
                        'dot' => 'bg-red-500',
                    ],
                    [
                        'label' => 'Belum Ada Bukti',
                        'count' => $summary->belum_ada_bukti,
                        'jumlah' => $summary->belum_ada_bukti_jumlah,
                        'color' => 'text-slate-500',
                        'dot' => 'bg-slate-300',
                    ],
                    [
                        'label' => 'Belum Dibelanjakan',
                        'count' => $summary->belum_dibelanjakan,
                        'jumlah' => $summary->belum_dibelanjakan_jumlah,
                        'color' => 'text-indigo-700',
                        'dot' => 'bg-indigo-500',
                    ],
                ];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
                @foreach ($summaryCards as $c)
                    <div class="simbebas-card px-4 py-3.5">
                        <div class="flex items-center gap-1.5 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $c['dot'] }}"></span>
                            <span style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #6f8196;" class="truncate">{{ $c['label'] }}</span>
                        </div>
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-xl font-semibold leading-none {{ $c['color'] }}">{{ $c['count'] }}</span>
                            <span class="text-xs font-mono font-medium whitespace-nowrap" style="color: #68788a;">Rp {{ number_format($c['jumlah'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($summary->belum_dinilai > 0)
                <p class="text-xs text-amber-600 mb-6 -mt-2">
                    Catatan: {{ $summary->belum_dinilai }} akun belanja sudah memiliki bukti namun status kelengkapannya belum ditentukan oleh pemeriksa.
                </p>
            @endif

            @if (!$spj)
                <div class="alert-info mb-6">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    SPJ untuk SP2D ini belum diupload, sehingga seluruh akun belanja berikut masih berstatus belum ada bukti.
                </div>
            @endif

            <!-- Rincian per akun belanja -->
            <div class="simbebas-panel">
                <div class="simbebas-panel-header">
                    <h2 class="text-base font-semibold" style="color: #1e3a5f;">Rincian Akun Belanja</h2>
                    <span class="text-xs font-semibold" style="background: #e1e9f1; color: #1e3a5f; padding: 4px 10px; border-radius: 999px;">{{ $akunList->count() }} akun</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="simbebas-table">
                        <thead>
                            <tr>
                                <th class="text-left">Kode &amp; Nama Akun</th>
                                <th class="text-right">Nilai</th>
                                <th class="text-center">Status Bukti</th>
                                <th class="text-left">Bukti</th>
                                <th class="text-left">Catatan Reviu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $akunStatusBadge = [
                                    'lengkap' => 'badge-green',
                                    'tidak_lengkap' => 'badge-red',
                                    'belum_dinilai' => 'badge-yellow',
                                    'belum_ada_bukti' => 'badge-slate',
                                    'belum_dibelanjakan' => 'badge-indigo',
                                ];
                                $akunStatusLabel = [
                                    'lengkap' => 'Lengkap',
                                    'tidak_lengkap' => 'Tidak Lengkap',
                                    'belum_dinilai' => 'Belum Dinilai',
                                    'belum_ada_bukti' => 'Belum Ada Bukti',
                                    'belum_dibelanjakan' => 'Belum Dibelanjakan',
                                ];
                            @endphp
                            @forelse ($akunList as $akun)
                                <tr>
                                    <td>
                                        <p class="font-semibold text-slate-900 font-mono text-xs">{{ $akun->kode_belanja }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $akun->uraian }}</p>
                                    </td>
                                    <td class="text-right font-medium text-slate-900 whitespace-nowrap">Rp {{ number_format($akun->jumlah, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <span class="{{ $akunStatusBadge[$akun->status] }}">{{ $akunStatusLabel[$akun->status] }}</span>
                                    </td>
                                    <td>
                                        @if ($akun->bukti->isEmpty())
                                            <span class="text-xs text-slate-400 italic">Belum ada file</span>
                                        @else
                                            <div class="flex flex-wrap gap-1.5">
                                                @foreach ($akun->bukti as $file)
                                                    <a href="{{ route('spj.documents.download', $file->id) }}" target="_blank"
                                                        class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded-lg px-2.5 py-1.5 hover:bg-brand-100 transition-colors">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        {{ $file->file_name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-xs text-slate-600 max-w-xs">{{ $akun->catatan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">Tidak ada akun belanja untuk SP2D ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
