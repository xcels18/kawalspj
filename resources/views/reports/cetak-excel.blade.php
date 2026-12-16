<table>
    <tr><td colspan="8" style="text-align:center;font-size:16px;font-weight:bold">PEMERINTAH KABUPATEN PUNCAK JAYA</td></tr>
    <tr><td colspan="8" style="text-align:center;font-size:18px;font-weight:bold;border-bottom:2px solid #111111">INSPEKTORAT DAERAH</td></tr>
    <tr><td colspan="8" style="text-align:center;font-size:14px;font-weight:bold">LAPORAN HASIL REVIU SURAT PERTANGGUNGJAWABAN (SPJ)</td></tr>
    <tr><td colspan="8" align="center">{{ $meta['triwulan_label'] }} &middot; {{ $meta['tahun'] ?: 'Semua Tahun' }}</td></tr>
    <tr><td colspan="2">Nama OPD</td><td colspan="4" data-type="s">{{ $meta['opd']->nama_opd }}</td><td>Tanggal cetak</td><td>{{ now()->format('d/m/Y') }}</td></tr>
    <tr><td colspan="2">Jumlah SP2D</td><td colspan="4">{{ $meta['total_sp2d'] }}</td><td>Akun belanja</td><td>{{ $meta['total_akun'] }}</td></tr>
</table>
@include('reports.cetak-rincian', ['excel' => true])
<table>
    <tr><td colspan="8"></td></tr>
    <tr><td colspan="8" style="font-weight:bold">Catatan</td></tr>
    <tr><td colspan="8">1. Seluruh nilai dinyatakan dalam rupiah. Nilai SP2D dihitung satu kali untuk setiap SP2D.</td></tr>
    <tr><td colspan="8">2. SP2D tanpa rincian tetap ditampilkan dan tidak menambah jumlah akun belanja.</td></tr>
    <tr><td colspan="8"></td></tr>
    <tr><td colspan="8" style="color:#475569">Dicetak oleh {{ $meta['dicetak_oleh'] }} pada {{ now()->format('d/m/Y H:i') }}</td></tr>
</table>
