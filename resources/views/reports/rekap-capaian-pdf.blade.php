<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Capaian Kelengkapan Bukti SPJ per OPD</title>
    <style>
        @page { size: A4 landscape; margin: 12mm 14mm; }
        body { font-family: Arial, sans-serif; font-size: 10px; color: #1e293b; margin: 0; }
        table.main { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 4px; }
        table.main thead { display: table-header-group; }
        table.main tr { page-break-inside: avoid; }
        table.main th, table.main td { border: 1px solid #94a3b8; padding: 5px 5px; text-align: left; font-size: 9.5px; vertical-align: middle; word-wrap: break-word; }
        table.main th { background-color: #1e3a5f; color: #ffffff; text-align: center; font-weight: bold; }
        table.main tbody tr:nth-child(even) { background-color: #f8fafc; }
        table.main tfoot td { font-weight: bold; background-color: #e2e8f0; border-top: 1.5px solid #475569; }
        table.main td.text-center { text-align: center; }
        table.main td.text-right { text-align: right; }
        .nowrap { white-space: nowrap; }
        .pct-high { color: #047857; font-weight: bold; }
        .pct-mid { color: #b45309; font-weight: bold; }
        .pct-low { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    @include('reports.rekap-kop')

    <table class="main">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 28%;">Nama OPD</th>
                <th style="width: 6%;">SP2D</th>
                <th style="width: 15%;">Total Anggaran</th>
                <th style="width: 7%;">Total Akun</th>
                <th style="width: 7%;">Lengkap</th>
                <th style="color:#ffdf55; width: 9%;">Perlu Perbaikan</th>
                <th style="color:#d1d5db; width: 8%;">Belum Dinilai</th>
                <th style="color:#ff9999; width: 9%;">Belum Ada Bukti</th>
                <th style="width: 7%;">Capaian (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($opdSummaries as $i => $row)
                @php
                    $pctClass = $row->persentase >= 80 ? 'pct-high' : ($row->persentase >= 40 ? 'pct-mid' : 'pct-low');
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $row->opd->nama_opd }}</td>
                    <td class="text-center">{{ $row->total_sp2d }}</td>
                    <td class="text-right nowrap">Rp {{ number_format($row->total_anggaran, 0, ',', '.') }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $row->total_akun }}</td>
                    <td class="text-center pct-high">{{ $row->akun_lengkap }}</td>
                    <td class="text-center" style="color:#916600; font-weight:bold;">{{ $row->akun_perlu_perbaikan }}</td>
                    <td class="text-center" style="color:#566170; font-weight:bold;">{{ $row->akun_belum_dinilai }}</td>
                    <td class="text-center" style="color:#bd2026; font-weight:bold;">{{ $row->akun_tidak_ada_bukti }}</td>
                    <td class="text-center {{ $pctClass }}">{{ $row->persentase }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data OPD.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($opdSummaries->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="2">Total / Rata-rata</td>
                    <td class="text-center">{{ $totals->total_sp2d }}</td>
                    <td class="text-right nowrap">Rp {{ number_format($totals->total_anggaran, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $totals->total_akun }}</td>
                    <td class="text-center">{{ $totals->akun_lengkap }}</td>
                    <td class="text-center" style="color:#916600; font-weight:bold;">{{ $totals->akun_perlu_perbaikan }}</td>
                    <td class="text-center" style="color:#566170; font-weight:bold;">{{ $totals->akun_belum_dinilai }}</td>
                    <td class="text-center" style="color:#bd2026; font-weight:bold;">{{ $totals->akun_tidak_ada_bukti }}</td>
                    <td class="text-center">{{ $totals->rata_persentase }}%</td>
                </tr>
            </tfoot>
        @endif
    </table>

    @include('reports.rekap-catatan')
</body>
</html>
