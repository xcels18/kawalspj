<table style="border-collapse: collapse; font-family: Calibri, Arial, sans-serif;">
    <tr>
        <td colspan="10" style="text-align:center; font-size:16px; font-weight:bold;">PEMERINTAH KABUPATEN PUNCAK JAYA</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center; font-size:14px; font-weight:bold;">INSPEKTORAT DAERAH KABUPATEN PUNCAK JAYA</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center; font-size:13px; font-weight:bold; text-decoration:underline;">REKAP CAPAIAN KELENGKAPAN BUKTI SPJ PER OPD</td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td style="font-weight:bold;">Urutan</td>
        <td>:</td>
        <td colspan="8">{{ $meta['urutan'] }}</td>
    </tr>
    @if ($meta['show_irban'])
        <tr>
            <td style="font-weight:bold;">Wilayah Irban</td>
            <td>:</td>
            <td colspan="8">{{ $meta['irban'] }}</td>
        </tr>
    @endif
    <tr>
        <td style="font-weight:bold;">Capaian Bukti</td>
        <td>:</td>
        <td colspan="8">{{ $totals->capaian_aktual }}% ({{ $totals->akun_dengan_bukti }} dari {{ $totals->total_akun }} akun)</td>
    </tr>
    <tr>
        <td style="font-weight:bold;">Tanggal Cetak</td>
        <td>:</td>
        <td colspan="8">{{ date('d/m/Y H:i') }}</td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">No</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Nama OPD</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">SP2D</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Total Anggaran</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Total Akun</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Lengkap</th>
        <th style="color:#ffdf55; background-color:#1e3a5f;  font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Perlu Perbaikan</th>
        <th style="color:#d1d5db; background-color:#1e3a5f;  font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Belum Dinilai</th>
        <th style="color:#ff9999; background-color:#1e3a5f;  font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Belum Ada Bukti</th>
        <th style="background-color:#1e3a5f; color:#ffffff; font-weight:bold; border:1px solid #0f2338; text-align:center; padding:6px;">Capaian (%)</th>
    </tr>
    @forelse ($opdSummaries as $i => $row)
        @php $rowBg = $i % 2 === 0 ? '#ffffff' : '#f1f5f9'; @endphp
        <tr>
            <td style="border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $i + 1 }}</td>
            <td style="border:1px solid #cbd5e1; background-color: {{ $rowBg }};">{{ $row->opd->nama_opd }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $row->total_sp2d }}</td>
            <td style="border:1px solid #cbd5e1; text-align:right; background-color: {{ $rowBg }};">Rp {{ number_format($row->total_anggaran, 0, ',', '.') }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color: {{ $rowBg }};">{{ $row->total_akun }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $row->akun_lengkap }}</td>
            <td style="color:#916600; font-weight:bold; border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $row->akun_perlu_perbaikan }}</td>
            <td style="color:#566170; font-weight:bold; border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $row->akun_belum_dinilai }}</td>
            <td style="color:#bd2026; font-weight:bold; border:1px solid #cbd5e1; text-align:center; background-color: {{ $rowBg }};">{{ $row->akun_tidak_ada_bukti }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color: {{ $rowBg }};">{{ $row->persentase }}%</td>
        </tr>
    @empty
        <tr>
            <td colspan="10" style="border:1px solid #cbd5e1; text-align:center; padding:14px;">Tidak ada data OPD.</td>
        </tr>
    @endforelse
    @if ($opdSummaries->count() > 0)
        <tr>
            <td colspan="2" style="border:1px solid #cbd5e1; font-weight:bold; background-color:#f8fafc;">Total / Rata-rata</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->total_sp2d }}</td>
            <td style="border:1px solid #cbd5e1; text-align:right; font-weight:bold; background-color:#f8fafc;">Rp {{ number_format($totals->total_anggaran, 0, ',', '.') }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->total_akun }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->akun_lengkap }}</td>
            <td style="color:#916600; font-weight:bold; border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->akun_perlu_perbaikan }}</td>
            <td style="color:#566170; font-weight:bold; border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->akun_belum_dinilai }}</td>
            <td style="color:#bd2026; font-weight:bold; border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->akun_tidak_ada_bukti }}</td>
            <td style="border:1px solid #cbd5e1; text-align:center; font-weight:bold; background-color:#f8fafc;">{{ $totals->rata_persentase }}%</td>
        </tr>
    @endif
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="10" style="font-size:10px; color:#64748b;">Dicetak oleh {{ $meta['dicetak_oleh'] }} pada {{ date('d/m/Y H:i') }}</td>
    </tr>
</table>
