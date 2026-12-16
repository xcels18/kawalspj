@php
    $fmt = fn ($n, $digits = 0) => $n === null ? '—' : number_format($n, $digits, ',', '.');
    $points = \App\Services\IrbanPerformance::POINTS;
@endphp
<style>
    .ir-performance {
        container-type:inline-size;
        color:#183650;
        --ir-columns:minmax(180px,1.65fr) repeat(2,minmax(118px,1fr)) 105px 134px 30px;
        --ir-line:#dce5ef;
    }
    .ir-head, .ir-head-title, .ir-method summary { display:flex; align-items:center; gap:14px; }
    .ir-head { justify-content:space-between; flex-wrap:wrap; padding:20px 24px; background:linear-gradient(110deg,#142f50,#164866 76%,#105c6b); color:white; }
    .ir-head svg { flex:none; padding:9px; border:1px solid #ffffff38; border-radius:12px; background:#ffffff10; color:#86efdc; }
    .ir-head h3 { font-size:17px; line-height:1.4; font-weight:700; color:white; margin:0; }
    .ir-head p { color:#d6e8f5; font-size:12px; margin:5px 0 0; }
    .ir-tag { font-size:12px; font-weight:600; padding:5px 11px; border:1px solid #ffffff45; border-radius:20px; background:#ffffff12; }
    .ir-performance summary { cursor:pointer; list-style:none; }
    .ir-performance summary::-webkit-details-marker { display:none; }
    .ir-performance summary:focus-visible { outline:3px solid #0284c7; outline-offset:-3px; }
    .ir-grid { display:grid; grid-template-columns:var(--ir-columns); gap:18px; align-items:center; padding:18px 24px; }
    .ir-columns { background:#f3f7fb; padding-block:12px; font-size:12px; font-weight:650; color:#445971; }
    .ir-columns span:nth-child(n+4), .ir-result, .ir-grade { text-align:center; }
    .ir-row { border-top:1px solid var(--ir-line); }
    .ir-row summary { font-size:14px; }
    .ir-row summary:hover, .ir-row[open] summary { background:#f7fbfd; }
    .ir-performance small { display:block; font-size:12px; color:#52657d; line-height:1.6; font-weight:500; }
    .ir-identity { min-width:0; overflow-wrap:anywhere; }
    .ir-identity b { display:block; margin-bottom:3px; }
    .ir-label { position:absolute; width:1px; height:1px; overflow:hidden; clip-path:inset(50%); }
    .ir-value { display:flex; align-items:center; gap:10px; font-weight:650; }
    .ir-track { flex:1; height:7px; background:#e5edf4; border-radius:8px; overflow:hidden; }
    .ir-track span { display:block; height:100%; background:var(--fill); border-radius:inherit; }
    .ir-result strong { color:#143654; font-size:22px; font-weight:750; }
    .ir-grade .sw-pill { font-size:12px; padding:5px 10px; }
    .ir-arrow { display:grid; place-items:center; border:1px solid #d6e1eb; color:#315672; background:white; width:30px; height:30px; border-radius:50%; }
    .ir-row[open] .ir-arrow, .ir-method[open] summary svg { transform:rotate(180deg); }
    .ir-detail { padding:0 24px 18px; background:#f7fbfd; font-size:13px; }
    .ir-detail .sw-table { min-width:560px; background:white; }
    .sw-dash .ir-detail .sw-table :is(th,td):not(:first-child) { text-align:right; }
    .ir-detail .sw-table tbody td:first-child { font-weight:600; }
    .ir-detail .sw-table tbody tr:last-child td { background:#f4f6f9; }
    .ir-facts { display:grid; grid-template-columns:1.25fr 1.7fr 1fr 1fr; gap:14px; padding:18px 0; font-weight:650; overflow-wrap:anywhere; }
    .ir-detail .sw-btn { padding:10px 14px; min-height:44px; }
    .ir-method { border-top:1px solid var(--ir-line); background:#f6f9fc; font-size:13px; line-height:1.65; }
    .ir-method summary { justify-content:space-between; padding:14px 24px; font-weight:650; color:#155575; }
    .ir-method div { padding:0 24px 18px; }
    .ir-method p+p { margin-top:7px; }
    @container (max-width:850px) {
        .ir-columns { display:none; }
        .ir-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px 22px; padding:16px; position:relative; }
        .ir-identity { grid-column:1/-1; padding-right:42px; }
        .ir-arrow { position:absolute; top:16px; right:16px; }
        .ir-label { position:static; display:block; width:auto; height:auto; clip-path:none; font-size:12px; font-weight:500; color:#52657d; }
        .ir-result, .ir-grade { text-align:left; }
        .ir-grade .sw-pill { margin-top:3px; }
        .ir-facts { grid-template-columns:1fr 1fr; }
        .ir-detail { padding:0 16px 16px; }
        .ir-head, .ir-method summary { padding:16px; }
        .ir-head h3 { font-size:16px; }
        .ir-head svg { display:none; }
    }
    @container (max-width:610px) {
        .ir-detail .sw-table { min-width:0; }
        .ir-detail thead { position:absolute; clip-path:inset(50%); width:1px; height:1px; overflow:hidden; display:block; }
        .ir-detail :is(table,tbody,tfoot) { display:block; }
        .ir-detail tr { display:grid; grid-template-columns:1fr auto; padding:10px; gap:5px; border-bottom:1px solid var(--ir-line); }
        .sw-dash .ir-detail .sw-table :is(tbody,tfoot) td { padding:0 !important; border:none !important; font-size:12px; overflow-wrap:anywhere; }
        .ir-detail td:nth-child(3) { grid-column:1/-1; text-align:left !important; }
        .ir-detail td:nth-child(2)::after { content:' akun'; }
        .ir-detail td:nth-child(4) { grid-row:3; text-align:left !important; }
        .ir-detail tbody tr:not(:last-child) td:nth-child(4)::after { content:' poin'; }
        .ir-detail tfoot tr { background:#e9f1f8; }
        .sw-dash .ir-detail .sw-table tfoot td { background:transparent !important; }
        .ir-detail tfoot td:empty { display:none; }
        .ir-detail .sw-table tbody tr:last-child td { background:transparent; }
    }
    @container (max-width:380px) {
        .ir-facts { grid-template-columns:1fr; }
        .ir-grade .sw-pill { white-space:normal; font-size:11px; }
        .ir-grid { column-gap:12px; }
    }
</style>
<section class="sw-card ir-performance sw-num" aria-label="Rekap Kinerja per Wilayah Irban">
    <header class="ir-head">
        <div class="ir-head-title">
            <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M3 3v18h18M8 16v-5m5 5V5m5 11V8"/>
            </svg>
            <div>
                <h3>Rekap Kinerja per Wilayah Irban</h3>
                <p>Semua tahun &middot; {{ $irbanSummaries->count() }} wilayah &middot; Pilih wilayah untuk melihat rincian</p>
            </div>
        </div>
        <span class="ir-tag">Simulasi penilaian</span>
    </header>
    <div class="ir-grid ir-columns" aria-hidden="true">
        <span>Wilayah Irban</span><span>Skor akun</span><span>Skor anggaran</span><span>Nilai akhir / 100</span><span>Predikat</span>
    </div>
    @foreach($irbanSummaries as $ir)
        @php($perf = $ir->performance)
        <details class="ir-row">
            <summary class="ir-grid">
                <span class="ir-identity">
                    <b>{{ $ir->label }}</b>
                    @if($ir->nama !== $ir->label)<small>{{ $ir->nama }}</small>@endif
                    <small>{{ $ir->total_opd }} OPD &middot; {{ $fmt($ir->total_sp2d) }} SP2D &middot; {{ $fmt($perf->accounts) }} akun</small>
                </span>
                @foreach([['Skor akun', $perf->countScore, '#3372b4'], ['Skor anggaran', $perf->amountScore, '#078478']] as [$label, $value, $fill])
                    <span>
                        <span class="ir-label">{{ $label }}</span>
                        <span class="ir-value">
                            <span class="ir-track" aria-hidden="true"><span style="--fill:{{ $fill }};width:{{ $value ?? 0 }}%"></span></span>
                            {{ $fmt($value, 2) }}
                        </span>
                        @if($loop->last && $value === null && $perf->accounts)<small>Hanya skor akun</small>@endif
                    </span>
                @endforeach
                <span class="ir-result"><span class="ir-label">Nilai akhir / 100</span><strong>{{ $fmt($perf->score, 2) }}</strong></span>
                <span class="ir-grade"><span class="ir-label">Predikat</span><span class="sw-pill sw-pill-{{ $perf->tone }}">{{ $perf->grade }}</span></span>
                <span class="ir-arrow" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 8 5 5 5-5"/></svg>
                </span>
            </summary>
            <div class="ir-detail">
                <div style="overflow-x:auto" tabindex="0" role="region" aria-label="Rincian {{ $ir->label }}">
                    <table class="sw-table">
                        <thead><tr><th>Status bukti SPJ</th><th>Akun</th><th>Nilai akun</th><th>Poin</th></tr></thead>
                        <tbody>
                            @foreach($perf->rows as $status => [$count, $value])
                                <tr><td>{{ $status }}</td><td>{{ $fmt($count) }}</td><td>Rp {{ $fmt($value) }}</td><td>{{ $points[$status] ?? 'Dikecualikan' }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr><td>Total dasar penilaian</td><td>{{ $fmt($perf->accounts) }}</td><td>Rp {{ $fmt($perf->amount) }}</td><td></td></tr></tfoot>
                    </table>
                </div>
                <div class="ir-facts">
                    <span><small>Total dana SP2D</small>Rp {{ $fmt($ir->total_anggaran) }}</span>
                    <span><small>Akun berbukti termasuk belum dibelanjakan</small>{{ $fmt($ir->akun_dengan_bukti) }} / {{ $fmt($ir->total_akun) }}</span>
                    <span><small>Capaian aktual</small>{{ $fmt($ir->persentase, 1) }}%</span>
                    <span><small>Rata-rata OPD</small>{{ $fmt($ir->rata_opd, 1) }}%</span>
                </div>
                @if($ir->total_opd)
                    <a class="sw-btn" href="{{ route('spj.upload', ['irban_id'=>$ir->id]) }}">Lihat rincian OPD</a>
                @endif
            </div>
        </details>
    @endforeach
    <details class="ir-method">
        <summary>Metode penilaian · 50% akun + 50% anggaran<svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 8 5 5 5-5"/></svg></summary>
        <div>
            <p>Skor menggambarkan kondisi bukti SPJ seluruh OPD penugasan setelah pengecualian. Kelengkapan unggahan OPD turut memengaruhi hasil sehingga skor ini tidak mengukur kinerja pribadi pemeriksa secara langsung.</p>
            <p><b>Usulan poin</b> ·
                @foreach($points as $label => $weight)
                    {{ $label }} {{ $weight }}{{ $loop->last ? '.' : ' / ' }}
                @endforeach
            </p>
            <p>Kalikan jumlah akun tiap status dengan poinnya, lalu bagi jumlah hasilnya dengan total akun yang dinilai. Ulangi dengan nilai rupiah akun belanja. Nilai akhir adalah rata-rata kedua skor sebelum pembulatan.</p>
            <p>Akun Belum Dibelanjakan dan SP2D tanpa rincian akun tidak masuk skor. Jika total nilai akun nol, hanya skor akun yang digunakan. Wilayah tanpa akun yang dapat dinilai tidak diberi predikat.</p>
            <p><b>Usulan predikat</b> ·
                @foreach(\App\Services\IrbanPerformance::GRADES as $min => [$label])
                    {{ $label }} ≥ {{ $min }}{{ $loop->last ? '.' : ' / ' }}
                @endforeach
                Gunakan ambang tertinggi yang tercapai.
            </p>
        </div>
    </details>
</section>
