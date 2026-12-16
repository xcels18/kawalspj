@php
    $amount = fn($value) => $excel ? $value : 'Rp ' . number_format($value, 0, ',', '.');
    $columns = ['No'=>4, 'No SP2D'=>13, 'Tanggal SP2D'=>9, 'Nilai SP2D'=>14, 'Akun Belanja'=>19, 'Nilai Akun Belanja'=>14, 'Status'=>12, 'Catatan Reviu'=>15];
    $widths = array_values($columns);
@endphp
<table class="main">
    <thead>
        <tr>
            @foreach($columns as $label=>$width)
                <th @unless($excel) width="{{ $width }}%" @endunless style="background-color:#1e3a5f;color:#ffffff;text-align:center;font-weight:bold">{{ $label }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($groups as $group)
            @php
                $background = $loop->odd ? '#ffffff' : '#f1f5f9';
                $nested = ($pdfTable ?? false) && count($group->items) > 1;
                $parts = $nested ? $splitRows($group->items) : [$group->items];
            @endphp
            @foreach($parts as $part => $items)
                @if($nested)
                    <tr><td colspan="8" style="padding:0;border:none"><table class="main"><tbody>
                @endif
                @foreach($items as $item)
                    @php([$bg,$fg] = $meta['colors'][$item->status])
                    <tr style="background-color:{{ $background }};vertical-align:middle">
                        @if($loop->first)
                            <td @if($nested && $loop->first) width="{{ $widths[0] }}%" @endif rowspan="{{ $loop->count }}" align="center">{{ $group->no }}</td>
                            <td @if($nested && $loop->first) width="{{ $widths[1] }}%" @endif rowspan="{{ $loop->count }}" data-type="s">{{ $group->nomor_sp2d }}</td>
                            <td @if($nested && $loop->first) width="{{ $widths[2] }}%" @endif rowspan="{{ $loop->count }}" align="center">{{ $group->tanggal_sp2d->format('d/m/Y') }}</td>
                            <td @if($nested && $loop->first) width="{{ $widths[3] }}%" @endif rowspan="{{ $loop->count }}" align="right" data-type="n" data-format='"Rp" #,##0'>{{ $part ? 'Lanjutan' : $amount($group->nilai_sp2d) }}</td>
                        @endif
                        <td @if($nested && $loop->first) width="{{ $widths[4] }}%" @endif data-type="s">{{ $item->akun_belanja }}</td>
                        <td @if($nested && $loop->first) width="{{ $widths[5] }}%" @endif align="right" data-type="n" data-format='"Rp" #,##0'>{{ $amount($item->nilai_akun) }}</td>
                        <td @if($nested && $loop->first) width="{{ $widths[6] }}%" @endif style="text-align:center;font-weight:bold;background-color:{{ $bg }};color:{{ $fg }}">{{ $item->status }}</td>
                        <td @if($nested && $loop->first) width="{{ $widths[7] }}%" @endif data-type="s">{!! nl2br(e($item->catatan_reviu ?: '-')) !!}</td>
                    </tr>
                @endforeach
                @if($nested)
                    </tbody></table></td></tr>
                @endif
            @endforeach
        @endforeach
    </tbody>
</table>
