@include('spj.detail-styles')

<section class="spj-overview" aria-label="Ringkasan reviu SPJ">
    <header class="spj-banner">
        <div class="spj-identity">
            <div class="spj-context">
                @if ($showOpdFilter)
                    <a href="{{ route('spj.upload', $showIrbanFilter && request()->filled('irban_id') ? ['irban_id' => request('irban_id')] : []) }}">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H4m7-7-7 7 7 7"/></svg>
                        Daftar OPD
                    </a>
                @else
                    <span>Portal SPJ OPD</span>
                @endif
                @if ($selectedOpd && $selectedOpd->singkatan)
                    <span class="spj-short-name">{{ $selectedOpd->singkatan }}</span>
                @endif
            </div>
            <h2>{{ $selectedOpd ? $selectedOpd->nama_opd : 'Daftar SP2D' }}</h2>
            <div class="spj-meta">
                @if ($selectedOpd)
                    <span>
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        {{ collect($selectedOpdIrbans ?? [])->implode(' · ') ?: 'Belum ditetapkan wilayah Irban' }}
                    </span>
                @endif
                @if ($uploadSchedule)
                    <span><i></i>Periode aktif {{ $uploadSchedule->start_date->format('d/m/Y') }} – {{ $uploadSchedule->end_date->format('d/m/Y') }}</span>
                @endif
            </div>
        </div>
        <div class="spj-progress">
            <div class="spj-dial" style="--done: {{ $completionPct }}%">
                <strong>{{ $completionPct }}%</strong>
            </div>
            <div>
                <h3>Progres reviu</h3>
                <p>{{ $reviewedCount }} dari {{ $totalSp2dCount }} SP2D selesai</p>
                <span>{{ $prosesCount }} dalam proses</span>
            </div>
        </div>
    </header>
    @if ($uploadSchedule || auth()->user()->can('manage_sp2d') || $showOpdFilter)
        <dl class="spj-stats">
            @foreach ([
                ['Total SP2D', $totalSp2dCount, null, 'M5 3h10l4 4v14H5z M14 3v5h5 M8 12h8 M8 16h5'],
                ['Belum ada SPJ', $belumCount, $belumPct, 'M3 13l4-9h10l4 9v7H3z M3 13h5l2 3h4l2-3h5'],
                ['Proses reviu', $prosesCount, $prosesPct, 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0 M12 7v5l4 2'],
                ['Selesai direviu', $reviewedCount, $completionPct, 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0 M8 12l3 3 5-6'],
            ] as [$label, $count, $percent, $icon])
                <div>
                    <dt><svg width="20" height="20" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" aria-hidden="true"><path d="{{ $icon }}"/></svg>{{ $label }}</dt>
                    <dd>{{ $count }} @if ($percent !== null)<small>{{ $percent }}%</small>@endif</dd>
                </div>
            @endforeach
        </dl>
    @endif
</section>
