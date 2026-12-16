@php
    $statuses = [
        ['Lengkap', '#059669', $akunLengkap, $pctAkunLengkap, $anggaranLengkap, $pctDanaLengkap, 'Termasuk akun yang belum dibelanjakan'],
        ['Tidak Lengkap', '#e9a319', $akunTidakLengkap, $pctAkunPerbaikan, $anggaranTidakLengkap, $pctDanaPerbaikan, 'Berkas perlu diperbaiki'],
        ['Belum Dinilai', '#879ab3', $akunBelumDinilai, $pctAkunBlmDinilai, $anggaranBelumDinilai, $pctDanaBlmDinilai, 'Menunggu reviu pemeriksa'],
        ['Belum Ada Bukti', '#e34063', $akunBelumAdaBukti, $pctAkunBlmBukti, $anggaranBelumAdaBukti, $pctDanaBlmBukti, 'Bukti SPJ belum diunggah'],
    ];
    $number = fn ($n) => number_format($n, 0, ',', '.');
    $percent = fn ($n) => number_format($n, 1, ',', '.') . '%';
    $offset = 0;
@endphp
<style>
    .evidence-card { container-type:inline-size; min-width:0; display:flex; flex-direction:column; }
    .evidence-card .sw-card-head { flex-wrap:wrap; gap:8px; }
    .evidence-card small { display:block; font-size:12px; font-weight:500; color:#53667b; margin-top:3px; }
    .evidence-body { display:grid; flex:1; grid-template-columns:clamp(166px,25cqi,218px) minmax(0,1fr); align-items:center; gap:clamp(18px,3cqi,32px); padding:20px; }
    .evidence-ring { display:grid; place-items:center; margin:auto; width:100%; max-width:218px; aspect-ratio:1; }
    .evidence-ring > * { grid-area:1 / 1; }
    .evidence-ring svg { width:100%; height:auto; display:block; }
    .evidence-core { text-align:center; line-height:1.35; }
    .evidence-core small { margin:0; }
    .evidence-core strong { display:block; margin:3px 0; font-size:clamp(22px,3.6cqi,29px); color:#153654; letter-spacing:-.035em; }
    .evidence-core span { color:#047857; font-size:12px; font-weight:650; }
    .evidence-data { width:100%; border-collapse:collapse; font-size:13px; color:#193653; }
    .evidence-data :is(th,td) { text-align:right; padding:12px 5px; vertical-align:middle; border-bottom:1px solid #e2e8f0; }
    .evidence-data th:first-child { text-align:left; padding-left:0; }
    .evidence-data :is(th,td):last-child { padding-right:0; }
    .evidence-data thead th { font-size:12px; color:#53667b; padding-top:0; font-weight:600; }
    .evidence-data tbody th { font-weight:650; }
    .evidence-data td { font-weight:650; white-space:nowrap; }
    .evidence-key { display:flex; align-items:center; gap:8px; }
    .evidence-key::before { content:''; width:10px; height:10px; flex:none; background:var(--dot); border-radius:50%; }
    .evidence-data th small { margin-left:18px; font-size:11px; }
    .evidence-data tfoot :is(th,td) { border-bottom:0; padding-bottom:0; font-weight:700; }
    @container (max-width:585px) {
        .evidence-body { grid-template-columns:minmax(0,1fr); gap:18px; padding:16px; }
        .evidence-ring { width:180px; }
    }
    @container (max-width:465px) {
        .evidence-card .sw-card-head { padding:16px; }
        .evidence-data, .evidence-data :is(thead,tbody,tfoot) { display:block; }
        .evidence-data thead { position:absolute; clip-path:inset(50%); width:1px; height:1px; overflow:hidden; }
        .evidence-data tr { display:grid; grid-template-columns:auto 1fr; gap:7px; padding:12px 0; border-top:1px solid #e2e8f0; }
        .evidence-data :is(th,td) { padding:0; border:none; white-space:normal; overflow-wrap:anywhere; }
        .evidence-data th { grid-column:1/-1; }
        .evidence-data td:nth-child(2) { text-align:left; }
        .evidence-data td:nth-child(2)::before { content:'Akun '; font-weight:500; color:#53667b; }
        .evidence-data tfoot tr { padding-bottom:0; }
    }
</style>
<section class="sw-card evidence-card sw-num" aria-label="Rekonsiliasi bukti akun belanja">
    <header class="sw-card-head">
        <div>
            <h3 class="text-sm font-semibold">Rekonsiliasi 4 Status Bukti Akun Belanja</h3>
            <small>Diagram menunjukkan persentase jumlah akun per status.</small>
        </div>
    </header>
    <div class="evidence-body">
        <div class="evidence-ring">
            <svg viewBox="0 0 160 160" fill="none" stroke-width="17" aria-hidden="true">
                <circle cx="80" cy="80" r="70" stroke="#edf2f7"/>
                <g transform="rotate(-90 80 80)">
                    @foreach($statuses as [$label, $color, $count])
                        @if($count > 0 && $totalAkunBelanja > 0)
                            @php($share = 100 * $count / $totalAkunBelanja)
                            <circle cx="80" cy="80" r="70" pathLength="100" stroke="{{ $color }}"
                                stroke-dasharray="{{ $share }} 100" stroke-dashoffset="{{ -$offset }}"/>
                            @php($offset += $share)
                        @endif
                    @endforeach
                </g>
            </svg>
            <div class="evidence-core">
                <small>Total akun</small>
                <strong @if($totalAkunBelanja >= 1000000) style="font-size:17px" @endif>{{ $number($totalAkunBelanja) }}</strong>
                <span>{{ $totalAkunBelanja ? $percent($pctAkunLengkap).' tuntas' : 'Belum ada data' }}</span>
            </div>
        </div>
        <table class="evidence-data" aria-label="Jumlah akun dan nilai dana per status">
            <thead><tr><th scope="col">Status bukti</th><th scope="col">Akun</th><th scope="col">Nilai dana</th></tr></thead>
            <tbody>
                @foreach($statuses as [$label, $color, $count, $accountPct, $amount, $amountPct, $description])
                    <tr>
                        <th scope="row"><span class="evidence-key" style="--dot:{{ $color }}">{{ $label }}</span><small>{{ $description }}</small></th>
                        <td>{{ $number($count) }}<small>{{ $percent($accountPct) }}</small></td>
                        <td>Rp {{ $number($amount) }}<small>{{ $percent($amountPct) }}</small></td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th scope="row">Total rekonsiliasi</th>
                    <td>{{ $number($totalAkunBelanja) }}<small>{{ $totalAkunBelanja ? '100%' : '0%' }}</small></td>
                    <td>Rp {{ $number($totalAkunAnggaran) }}<small>{{ $totalAkunAnggaran ? '100%' : '0%' }}</small></td>
                </tr>
            </tfoot>
        </table>
    </div>
</section>
