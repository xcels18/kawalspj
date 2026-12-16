@php
    $excel = $excel ?? false;
    $rupiah = fn ($value) => number_format($value, 0, ',', '.');
    $columns = [
        'total_nilai_akun' => 'Total anggaran',
        'anggaran_lengkap' => 'Lengkap',
        'anggaran_perlu_perbaikan' => 'Perlu Perbaikan',
        'anggaran_belum_dinilai' => 'Belum Dinilai',
        'anggaran_tidak_ada_bukti' => 'Belum Ada Bukti',
    ];
    $headingColors = ['anggaran_perlu_perbaikan' => '#ffdf55', 'anggaran_belum_dinilai' => '#d1d5db', 'anggaran_tidak_ada_bukti' => '#ff9999'];
    $valueColors = ['anggaran_perlu_perbaikan' => '#916600', 'anggaran_belum_dinilai' => '#566170', 'anggaran_tidak_ada_bukti' => '#bd2026'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Capaian SPJ Anggaran</title>
    @unless($excel)
    <style>
        @page { margin: 11mm; }
        body { font: 10px Arial, sans-serif; color: #173453; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 5px 3px; }
        .data { table-layout: fixed; font-size: 9px; }
        .data td, .data th { border: 1px solid #b8c7d5; }
        .data tr { page-break-inside: avoid; }
        .data tbody tr:nth-child(even) { background: #f2f6fa; }
        .data td { text-align: right; }
        .data td.opd { text-align: left; word-wrap: break-word; }
        .data td:last-child { color: #006653; font-weight: bold; }
    </style>
    @endunless
</head>
<body>
@if($excel)
<table>
    <tr><td colspan="8" align="center" style="font-size:13px;font-weight:bold">PEMERINTAH KABUPATEN PUNCAK JAYA</td></tr>
    <tr><td colspan="8" align="center" style="font-weight:bold">INSPEKTORAT DAERAH KABUPATEN PUNCAK JAYA</td></tr>
    <tr><td colspan="8" align="center" style="border-top:2px solid #173453;font-size:14px;font-weight:bold">Rekap Capaian Bukti SPJ Berdasarkan Nilai Anggaran</td></tr>
    <tr><td colspan="8">{{ $totals->jumlah_opd }} OPD @if($meta['show_irban']) | {{ $meta['irban'] }} @endif
        @if(filled($meta['search'])) | Pencarian "{{ $meta['search'] }}" @endif | Urutan {{ $meta['urutan'] }}</td></tr>
    <tr><td colspan="8" style="background-color:#ddf5ee;color:#005849;font-weight:bold;font-size:12px">
        Capaian keseluruhan {{ number_format($totals->capaian_aktual, 1, ',', '.') }}% &nbsp; | &nbsp;
        Total anggaran Rp {{ $rupiah($totals->total_nilai_akun) }}
    </td></tr>
    <tr><td colspan="8">Seluruh nominal dalam rupiah. Total anggaran merupakan jumlah nilai akun belanja.</td></tr>
</table>
@else
    @include('reports.rekap-kop')
@endif
<table class="data">
    <thead>
        <tr style="background-color:#173453;color:#ffffff;font-weight:bold">
            <th @unless($excel) width="3%" @endunless>No.</th><th @unless($excel) width="24%" @endunless>Nama OPD</th>
            @foreach($columns as $key => $label)
                <th style="background-color:#173453;color:{{ $headingColors[$key] ?? '#ffffff' }};font-weight:bold" @unless($excel) width="13%" @endunless>{{ $label }}</th>
            @endforeach
            <th @unless($excel) width="8%" @endunless>Capaian</th>
        </tr>
    </thead>
    <tbody>
        @if($opdSummaries->isEmpty())
            <tr><td colspan="8">Tidak ada OPD sesuai filter.</td></tr>
        @endif
        @foreach($opdSummaries->concat([$totals]) as $row)
            <tr @if($loop->last) style="background-color:#dce9f5;font-weight:bold" @endif>
                @if($loop->last)
                    <td class="opd" colspan="2">TOTAL</td>
                @else
                    <td>{{ $loop->iteration }}</td>
                    <td class="opd" data-type="s">{{ $row->opd->nama_opd }}</td>
                @endif
                @foreach($columns as $key => $label)
                    <td @if(isset($valueColors[$key])) style="color:{{ $valueColors[$key] }};font-weight:bold" @endif data-type="n" data-format="#,##0">{{ $excel ? $row->$key : $rupiah($row->$key) }}</td>
                @endforeach
                <td data-type="n" data-format="0.0%">{{ $excel ? $row->persentase / 100 : number_format($row->persentase, 1, ',', '.') . '%' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@if($excel)
<table>
    <tr><td colspan="8"></td></tr>
    <tr><td colspan="8" style="font-weight:bold">Catatan</td></tr>
    <tr><td colspan="8">1. Capaian dihitung dari persentase total anggaran pada tiga status berikut.</td></tr>
    <tr><td colspan="8">2. Status yang dihitung adalah Lengkap, Perlu Perbaikan, dan Belum Dinilai.</td></tr>
    <tr><td colspan="8">3. Kategori Lengkap mencakup akun berstatus Belum Dibelanjakan.</td></tr>
    <tr><td colspan="8">4. Persentase menunjukkan cakupan bukti SPJ, bukan realisasi belanja.</td></tr>
    <tr><td colspan="8"></td></tr>
    <tr><td colspan="8" style="color:#475569">Dicetak oleh {{ $meta['dicetak_oleh'] }} pada {{ now()->format('d/m/Y H:i') }}</td></tr>
</table>
@else
    @include('reports.rekap-catatan')
@endif
</body>
</html>
