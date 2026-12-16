<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full simbebas-header-wrap">
            <h1 class="simbebas-page-title truncate">Pemantauan Reviu SPJ</h1>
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
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.6px;
            line-height: 1.3;
            color: #ffffff;
            margin: 6px 0 4px;
        }
        .simbebas-hero-sub {
            font-size: 13px;
            color: #c3cfdd;
            margin: 0;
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
        .simbebas-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #6f8196;
            margin-bottom: 6px;
        }
        .simbebas-input {
            width: 100%;
            background: #fcfdfd;
            border: 1px solid #d9e1e9;
            border-radius: 7px;
            color: #24364a;
            font-size: 13px;
            padding: 8px 12px;
        }
        .simbebas-input:focus {
            background: #ffffff;
            border-color: #759ccc;
            outline: 2px solid rgba(117, 156, 204, 0.25);
            box-shadow: none;
        }
        .simbebas-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #1e3a5f;
            color: #ffffff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 9px 16px;
            transition: background-color 150ms ease;
            text-decoration: none;
            cursor: pointer;
        }
        .simbebas-btn-primary:hover {
            background: #2d517b;
            color: #ffffff;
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

    <div class="py-6 simbebas-scope">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="simbebas-topbar-row">
                <div class="text-xs" style="color: #68788a;">
                    Daftar SP2D &amp; Kelengkapan Bukti SPJ Perangkat Daerah
                </div>
                <a href="{{ route('reports.index') }}" class="simbebas-btn-secondary">
                    &larr; Kembali ke Laporan
                </a>
            </div>

            {{-- Hero Header SIMBEBAS --}}
            <div class="simbebas-hero">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="simbebas-eyebrow">
                            Daftar SP2D OPD {{ request('tahun') ? '• Tahun Anggaran ' . request('tahun') : '' }}
                        </div>
                        <h2 class="simbebas-hero-title">{{ $opd->nama_opd }}</h2>
                        <p class="simbebas-hero-sub">
                            Total <strong class="text-white">{{ $summary->sp2d_count }} SP2D</strong> dengan nilai pencairan
                            <strong class="text-white font-mono">Rp {{ number_format($summary->sp2d_jumlah, 0, ',', '.') }}</strong>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ringkasan kelengkapan -->
            @php
                $summaryCards = [
                    [
                        'label' => 'Jumlah SP2D',
                        'count' => $summary->sp2d_count,
                        'jumlah' => $summary->sp2d_jumlah,
                        'color' => 'text-brand-700',
                        'dot' => 'bg-brand-600',
                    ],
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
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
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

            <!-- Filter -->
            <div class="simbebas-card p-5 mb-6">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    <div class="lg:col-span-2">
                        <label class="simbebas-label">Cari Nomor SP2D</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor SP2D..."
                            class="simbebas-input">
                    </div>
                    <div>
                        <label class="simbebas-label">Tahun</label>
                        <select name="tahun" class="simbebas-input" onchange="this.form.submit()">
                            <option value="">Semua Tahun</option>
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" {{ (string) request('tahun') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="simbebas-label">Bulan</label>
                        <select name="bulan" id="filter-bulan" class="simbebas-input" onchange="handleBulanFilterChange(this)" {{ request('triwulan') ? 'disabled' : '' }}>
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
                        <label class="simbebas-label">Triwulan</label>
                        <select name="triwulan" id="filter-triwulan" class="simbebas-input" onchange="handleTriwulanFilterChange(this)" {{ request('bulan') ? 'disabled' : '' }}>
                            <option value="">Semua Triwulan</option>
                            @foreach ([1, 2, 3, 4] as $tw)
                                <option value="{{ $tw }}" {{ (string) request('triwulan') === (string) $tw ? 'selected' : '' }}>Triwulan {{ $tw }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-5 flex justify-end gap-2 pt-1">
                        <button type="submit" class="simbebas-btn-primary">Terapkan Filter</button>
                        @if (request()->hasAny(['search', 'tahun', 'bulan', 'triwulan']))
                            <a href="{{ route('reports.sp2d', $opd->id) }}" class="simbebas-btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="simbebas-panel">
                <div class="simbebas-panel-header">
                    <h2 class="text-base font-semibold" style="color: #1e3a5f;">Daftar SP2D</h2>
                    <span class="text-xs font-semibold" style="background: #e1e9f1; color: #1e3a5f; padding: 4px 10px; border-radius: 999px;">{{ $sp2dsPaginator->total() }} SP2D</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="simbebas-table">
                        <thead>
                            <tr>
                                <th class="text-left">No SP2D</th>
                                <th class="text-left">Tanggal</th>
                                <th class="text-right">Nilai Total</th>
                                <th class="text-center">Status SPJ</th>
                                <th class="text-center">Kelengkapan Bukti Akun Belanja</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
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
                            @forelse ($rows as $row)
                                <tr>
                                    <td class="font-mono text-xs text-slate-600">{{ $row->sp2d->nomor_sp2d }}</td>
                                    <td class="text-slate-600">{{ $row->sp2d->tanggal->format('d/m/Y') }}</td>
                                    <td class="text-right font-medium text-slate-900">Rp {{ number_format($row->sp2d->jumlah_total, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @if ($row->spj)
                                            <span class="{{ $statusBadge[$row->spj->status] ?? 'badge-slate' }}">
                                                {{ $statusLabel[$row->spj->status] ?? ucfirst(str_replace('_', ' ', $row->spj->status)) }}
                                            </span>
                                        @else
                                            <span class="badge-slate">Belum ada SPJ</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="inline-flex flex-col items-center gap-1.5 w-36">
                                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden flex">
                                                @if ($row->total_akun > 0)
                                                    @if ($row->lengkap > 0)
                                                        <span class="h-full bg-emerald-500" style="width: {{ $row->lengkap / $row->total_akun * 100 }}%"></span>
                                                    @endif
                                                    @if ($row->tidak_lengkap > 0)
                                                        <span class="h-full bg-red-500" style="width: {{ $row->tidak_lengkap / $row->total_akun * 100 }}%"></span>
                                                    @endif
                                                    @if ($row->belum_dinilai > 0)
                                                        <span class="h-full bg-amber-400" style="width: {{ $row->belum_dinilai / $row->total_akun * 100 }}%"></span>
                                                    @endif
                                                    @if ($row->belum_ada_bukti > 0)
                                                        <span class="h-full bg-slate-300" style="width: {{ $row->belum_ada_bukti / $row->total_akun * 100 }}%"></span>
                                                    @endif
                                                    @if ($row->belum_dibelanjakan > 0)
                                                        <span class="h-full bg-indigo-400" style="width: {{ $row->belum_dibelanjakan / $row->total_akun * 100 }}%"></span>
                                                    @endif
                                                @endif
                                            </div>
                                            <div class="flex items-center justify-center gap-2 text-[11px] text-slate-500 leading-none">
                                                <span class="inline-flex items-center gap-1" title="Bukti lengkap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>{{ $row->lengkap }}
                                                </span>
                                                <span class="inline-flex items-center gap-1" title="Bukti tidak lengkap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>{{ $row->tidak_lengkap }}
                                                </span>
                                                <span class="inline-flex items-center gap-1" title="Belum ada bukti">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>{{ $row->belum_ada_bukti }}
                                                </span>
                                                @if ($row->belum_dinilai > 0)
                                                    <span class="inline-flex items-center gap-1" title="Sudah ada bukti, belum dinilai">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>{{ $row->belum_dinilai }}
                                                    </span>
                                                @endif
                                                @if ($row->belum_dibelanjakan > 0)
                                                    <span class="inline-flex items-center gap-1" title="Dana belum dibelanjakan">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>{{ $row->belum_dibelanjakan }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('reports.sp2d.detail', $row->sp2d->id) }}" class="simbebas-btn-secondary">
                                            Detail
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                        </a>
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

                @if ($sp2dsPaginator->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-slate-500">
                            Menampilkan {{ $sp2dsPaginator->firstItem() }}&ndash;{{ $sp2dsPaginator->lastItem() }} dari {{ $sp2dsPaginator->total() }} data
                        </p>
                        <div>{{ $sp2dsPaginator->links() }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function handleBulanFilterChange(select) {
            if (select.value) {
                const triwulan = document.getElementById('filter-triwulan');
                triwulan.value = '';
                triwulan.disabled = true;
            }
            select.form.submit();
        }

        function handleTriwulanFilterChange(select) {
            if (select.value) {
                const bulan = document.getElementById('filter-bulan');
                bulan.value = '';
                bulan.disabled = true;
            }
            select.form.submit();
        }
    </script>
</x-app-layout>
