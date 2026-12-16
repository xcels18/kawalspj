<div class="notes">
    <strong>Catatan</strong>
    <ol>
        @if($meta['by_budget'] ?? false)
            <li>Total anggaran adalah jumlah nilai akun belanja.</li>
            <li>Capaian dihitung dengan membagi jumlah nilai akun berstatus Lengkap, Perlu Perbaikan, dan Belum Dinilai dengan total anggaran. Persentase ini menunjukkan cakupan bukti SPJ, bukan realisasi belanja.</li>
            <li>Kategori Lengkap mencakup akun berstatus Belum Dibelanjakan.</li>
        @else
            <li>Capaian bukti dihitung dari jumlah akun yang tercakup dibagi jumlah seluruh akun belanja.</li>
            <li>Persentase pada baris terakhir merupakan rata-rata capaian seluruh OPD yang ditampilkan.</li>
        @endif
    </ol>
    <div class="printed">Dicetak oleh {{ $meta['dicetak_oleh'] }} pada {{ now()->locale('id')->translatedFormat('d F Y') }} pukul {{ now()->format('H.i') }}</div>
</div>
