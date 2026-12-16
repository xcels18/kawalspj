<h3 class="overview-caption">Kelengkapan berdasarkan nilai anggaran</h3>
<dl class="overview-metrics">
    @foreach ($metrics as [$label, $share, $amount, $tone])
        <div data-tone="{{ $tone }}">
            <dt>{{ $label }}</dt>
            <dd>{{ $share }}% <small>Rp {{ number_format($amount, 0, ',', '.') }}</small></dd>
            <div class="overview-track" aria-hidden="true"><i style="width: {{ $share }}%"></i></div>
        </div>
    @endforeach
</dl>
