<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">Cetak Laporan</h1>
    </x-slot>
    @include('layouts.overview-styles')
    <style>
        .review-print { max-width:1536px; margin:auto; padding:20px clamp(12px,2vw,32px); }
        .review-print form { padding:22px; }
        .review-print .fields { display:grid; grid-template-columns:minmax(0,2fr) 1fr 1fr; gap:16px; }
        .review-print label { min-width:0; font-weight:600; font-size:13px; }
        .review-print select { display:block; width:100%; margin-top:6px; border:1px solid #becddd; border-radius:9px; font-size:14px; min-height:44px; text-overflow:ellipsis; }
        .review-print .actions,.review-print .bar { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        .review-print .actions { margin-top:18px; }
        .review-print button { background:#193e62; color:white; padding:10px 18px; min-height:44px; font-size:13px; font-weight:650; border-radius:9px; }
        .review-print button[value=pdf] { background:#be123c; }
        .review-print button[value=excel] { background:#047857; }
        .review-print button:hover { filter:brightness(.9); }
        .review-print .actions a { margin-right:auto; padding:10px; font-size:13px; font-weight:600; }
        .review-print .bar { padding:18px 22px; justify-content:space-between; border-bottom:1px solid #dae3ed; }
        .review-print .bar h3 { font-size:16px; font-weight:700; overflow-wrap:anywhere; }
        .review-print .hint { font-size:13px; color:#52657b; margin-top:5px; }
        .review-print .blank { padding:36px 20px; text-align:center; font-size:14px; }
        .review-print .totals { display:flex; flex-wrap:wrap; gap:10px 32px; padding:14px 22px; background:#f1f6fb; font-size:13px; }
        .review-print table { width:100%; min-width:1150px; table-layout:fixed; font-size:13px; border-collapse:collapse; }
        .review-print th,.review-print td { padding:12px 8px; overflow-wrap:anywhere; border:1px solid #d7e1ed; vertical-align:middle; }
        .review-print td[rowspan] { vertical-align:top; }
        .review-print td[align=right] { text-align:right; }
        .review-print td[align=center] { text-align:center; }
        @container (max-width:720px) {
            .review-print .fields { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
            .review-print label:first-child { grid-column:1/-1; }
            .review-print .actions { display:grid; grid-template-columns:1fr 1fr; }
            .review-print button { padding:8px; }
            .review-print form { padding:15px; }
        }
    </style>
    @php
        $money = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
        $counts = $meta['statuses'];
    @endphp
    <div class="review-print" x-data="{ changed: false }">
        <section class="spj-overview">
            <header class="spj-banner">
                <div class="spj-identity">
                    <div class="spj-context"><span class="spj-short-name">LAPORAN PER OPD</span></div>
                    <h2>Hasil Reviu SPJ</h2>
                    <div class="spj-meta">Pilih OPD dan periode untuk melihat rincian atau langsung mencetak laporan.</div>
                </div>
                <div class="spj-progress"><div><h3>A4 lanskap</h3><p>PDF dan Excel</p></div></div>
            </header>
            @if($opds->isEmpty())
                <p class="blank">Tidak ada OPD dalam wilayah kerja Anda.</p>
            @else
                <form method="get" action="{{ route('reports.cetak') }}" rel="noopener" x-on:change="changed = true">
                    <div class="fields">
                        <label>Organisasi Perangkat Daerah
                            <select required name="opd_id">
                                <option value="">Pilih OPD</option>
                                @foreach($opds as $opd)
                                    <option value="{{ $opd->id }}" @selected($opd->id === $selectedOpd?->id || $opds->count() === 1)>{{ $opd->nama_opd }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Tahun anggaran
                            <select name="tahun">
                                <option value="">Semua tahun</option>
                                @foreach($availableYears as $year)
                                    <option value="{{ $year }}" @selected($year == $meta['tahun'])>{{ $year }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Triwulan
                            <select name="triwulan">
                                <option value="all">Seluruh triwulan</option>
                                @foreach([1,2,3,4] as $quarter)
                                    <option value="{{ $quarter }}" @selected($meta['triwulan'] == $quarter)>Triwulan {{ $quarter }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="actions">
                        <button>Pratinjau</button>
                        <a href="{{ route('reports.cetak') }}">Atur ulang</a>
                        <button name="export" value="pdf" formtarget="_blank">Cetak PDF</button>
                        <button name="export" value="excel">Unduh Excel</button>
                    </div>
                    @if($selectedOpd)
                        <p x-cloak x-show="changed" class="hint" role="status">Pilihan berubah. Klik Pratinjau untuk memperbarui rincian. PDF dan Excel langsung memakai pilihan terbaru.</p>
                    @endif
                </form>
            @endif
        </section>
        @if($selectedOpd)
            <section id="preview" class="spj-ledger" x-show="!changed">
                <div class="bar">
                    <div><h3>{{ $selectedOpd->nama_opd }}</h3>
                        <p class="hint">{{ $meta['triwulan_label'] }} &middot; {{ $meta['tahun'] ?: 'Semua tahun' }}</p>
                    </div>
                    <strong>{{ $meta['total_sp2d'] }} SP2D &middot; {{ $meta['total_akun'] }} akun belanja</strong>
                </div>
                @if($groups->isEmpty())
                    <p class="blank" role="status">Tidak ada SP2D pada periode ini. Pilih tahun atau triwulan lain.</p>
                @else
                    <dl class="overview-metrics">
                        @foreach(['Lengkap'=>'green','Perlu Perbaikan'=>'amber','Belum Dinilai'=>'slate','Belum Ada Bukti'=>'rose'] as $label=>$tone)
                            <div data-tone="{{ $tone }}"><dt>{{ $label }}</dt>
                                <dd>{{ $counts->get($label,0) + ($label === 'Lengkap' ? $counts->get('Belum Dibelanjakan',0) : 0) }}</dd>
                                @if($label === 'Lengkap')<small>Termasuk {{ $counts->get('Belum Dibelanjakan',0) }} belum dibelanjakan</small>@endif
                            </div>
                        @endforeach
                    </dl>
                    <div class="totals">
                        <span>Nilai SP2D <strong>{{ $money($meta['nilai_sp2d']) }}</strong></span>
                        <span>Nilai akun belanja <strong>{{ $money($meta['nilai_akun']) }}</strong></span>
                    </div>
                    <div class="bar"><strong>Rincian SP2D</strong><span class="hint">Menampilkan {{ $groups->firstItem() }}&ndash;{{ $groups->lastItem() }} dari {{ $groups->total() }}. Cetakan mencakup seluruh halaman.</span></div>
                    <div style="overflow:auto" tabindex="0" role="region" aria-label="Tabel rincian SP2D">
                        @include('reports.cetak-rincian', ['excel' => false])
                    </div>
                    @if($groups->hasPages())<div class="p-4">{{ $groups->links() }}</div>@endif
                @endif
            </section>
        @endif
    </div>
</x-app-layout>
