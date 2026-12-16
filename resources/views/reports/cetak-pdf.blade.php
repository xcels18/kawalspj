<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Reviu SPJ</title>
    <style>
        @page { margin:11mm; }
        body { font:10px Arial, sans-serif; color:#173453; }
        table { width:100%; border-collapse:collapse; }
        .main { table-layout:fixed; font-size:9.5px; }
        .main thead { display:table-header-group; }
        .main tr { page-break-inside:avoid; }
        .main td,.main th { padding:5px 4px; border:1px solid #b8c7d5; word-wrap:break-word; vertical-align:middle; }
        .main th { color:white; background:#1e3a5f; }
    </style>
</head>
<body>
    @include('reports.kop-instansi')
    <div class="report-title">LAPORAN HASIL REVIU SURAT PERTANGGUNGJAWABAN (SPJ)
        <div>{{ $meta['triwulan_label'] }} &middot; {{ $meta['tahun'] ?: 'Semua Tahun' }}</div>
    </div>
    <table class="details">
        <tr>
            <td class="key">Nama OPD</td><td class="sep">:</td><td style="width:42%">{{ $meta['opd']->nama_opd }}</td>
            <td class="key">Tanggal cetak</td><td class="sep">:</td><td>{{ now()->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="key">Jumlah SP2D</td><td class="sep">:</td><td>{{ $meta['total_sp2d'] }}</td>
            <td class="key">Akun belanja</td><td class="sep">:</td><td>{{ $meta['total_akun'] }}</td>
        </tr>
    </table>
    @php
        // Dompdf cannot continue a rowspan across pages. Keep each block in one outer row.
        $splitRows = static function (array $items): array {
            $parts = [];
            $part = 0;
            $height = 0;
            foreach ($items as $item) {
                $lines = 0;
                foreach (preg_split('/\R/u', $item->catatan_reviu ?: '-') as $line) {
                    $lines += max(1, ceil(mb_strlen($line) / 21));
                }
                $cost = 1 + max($lines, ceil(mb_strlen($item->akun_belanja) / 28), 2);
                if ($height && $height + $cost > 40) {
                    $part++;
                    $height = 0;
                }
                $parts[$part][] = $item;
                $height += $cost;
            }
            return $parts;
        };
    @endphp
    @include('reports.cetak-rincian', ['excel' => false, 'pdfTable' => true])
    <div class="notes">
        <strong>Catatan</strong>
        <ol>
            <li>Seluruh nilai dinyatakan dalam rupiah. Nilai SP2D dihitung satu kali untuk setiap SP2D.</li>
            <li>SP2D tanpa rincian tetap ditampilkan dan tidak menambah jumlah akun belanja.</li>
        </ol>
        <div class="printed">Dicetak oleh {{ $meta['dicetak_oleh'] }} pada {{ now()->locale('id')->translatedFormat('d F Y') }} pukul {{ now()->format('H.i') }}</div>
    </div>
</body>
</html>
