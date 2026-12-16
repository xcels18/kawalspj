@php
    $budget = $meta['by_budget'] ?? false;
    $summaryValue = $budget
        ? 'Rp ' . number_format($totals->total_nilai_akun, 0, ',', '.')
        : $totals->akun_dengan_bukti . ' dari ' . $totals->total_akun . ' akun';
@endphp
@include('reports.kop-instansi')
<div class="report-title">
    REKAPITULASI CAPAIAN KELENGKAPAN BUKTI SPJ PER OPD
    <div>Berdasarkan {{ $budget ? 'Nilai Anggaran (dalam rupiah)' : 'Jumlah Akun Belanja' }}</div>
</div>
<table class="details">
    <tr>
        <td class="key">Jumlah OPD</td><td class="sep">:</td><td style="width:32%">{{ $totals->jumlah_opd }}</td>
        <td class="key">Tanggal cetak</td><td class="sep">:</td><td>{{ now()->locale('id')->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td class="key">Urutan</td><td class="sep">:</td><td>{{ $meta['urutan'] }}</td>
        <td class="key">{{ $meta['show_irban'] ? 'Wilayah Irban' : 'Rata-rata OPD' }}</td><td class="sep">:</td>
        <td>{{ $meta['show_irban'] ? $meta['irban'] : number_format($totals->rata_persentase, 1, ',', '.') . '%' }}</td>
    </tr>
    @if(filled($meta['search']))
        <tr><td class="key">Pencarian OPD</td><td class="sep">:</td><td colspan="4">{{ $meta['search'] }}</td></tr>
    @endif
    <tr>
        <td class="key">Capaian bukti</td><td class="sep">:</td><td><strong>{{ number_format($totals->capaian_aktual, 1, ',', '.') }}%</strong></td>
        <td class="key">{{ $budget ? 'Total anggaran' : 'Akun tercakup' }}</td><td class="sep">:</td><td>{{ $summaryValue }}</td>
    </tr>
</table>
