@php
    $bulanList = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $periodeParts = [];
    $periodeParts[] = $bulan ? ($bulanList[(int) $bulan] ?? null) : 'Seluruh Bulan';
    if ($triwulan) {
        $periodeParts[] = 'Triwulan ' . $triwulan;
    }
    $periodeParts[] = $tahun ?: 'Semua Tahun';
    $periodeLabel = implode(' &middot; ', array_filter($periodeParts));

    $summaryCards = [
        ['label' => 'Jumlah SP2D', 'count' => $summary->sp2d_count, 'jumlah' => $summary->sp2d_jumlah, 'color' => 'text-brand-700', 'dot' => 'bg-brand-600'],
        ['label' => 'Bukti Lengkap', 'count' => $summary->lengkap, 'jumlah' => $summary->lengkap_jumlah, 'color' => 'text-emerald-700', 'dot' => 'bg-emerald-500'],
        ['label' => 'Tidak Lengkap', 'count' => $summary->tidak_lengkap, 'jumlah' => $summary->tidak_lengkap_jumlah, 'color' => 'text-amber-700', 'dot' => 'bg-amber-500'],
        ['label' => 'Belum Ada Bukti', 'count' => $summary->belum_ada_bukti, 'jumlah' => $summary->belum_ada_bukti_jumlah, 'color' => 'text-red-700', 'dot' => 'bg-red-500'],
        ['label' => 'Belum Dibelanjakan', 'count' => $summary->belum_dibelanjakan, 'jumlah' => $summary->belum_dibelanjakan_jumlah, 'color' => 'text-slate-600', 'dot' => 'bg-slate-400'],
    ];

    $statusLabel = [
        'draft' => 'Draft',
        'submitted' => 'Menunggu Reviu',
        'in_review' => 'Dalam Reviu',
        'reviewed' => 'Selesai',
    ];
    $statusBadge = [
        'draft' => 'badge-slate',
        'submitted' => 'badge-blue',
        'in_review' => 'badge-yellow',
        'reviewed' => 'badge-green',
    ];

    $akunStatusBadge = [
        'lengkap' => 'badge-green',
        'tidak_lengkap' => 'badge-red',
        'belum_dinilai' => 'badge-yellow',
        'belum_ada_bukti' => 'badge-slate',
        'belum_dibelanjakan' => 'badge-indigo',
    ];
    $akunStatusLabel = [
        'lengkap' => 'Lengkap',
        'tidak_lengkap' => 'Tidak Lengkap',
        'belum_dinilai' => 'Belum Dinilai',
        'belum_ada_bukti' => 'Belum Ada Bukti',
        'belum_dibelanjakan' => 'Belum Dibelanjakan',
    ];
@endphp

<div class="p-5 sm:p-6 border-b border-slate-100">
    <div class="flex items-start justify-between gap-3 mb-1">
        <div>
            <h3 class="text-base font-semibold text-slate-900">{{ $opd->nama_opd }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">{!! $periodeLabel !!}</p>
        </div>
        <button type="button" onclick="closeOpdDetail()"
            class="text-slate-400 hover:text-slate-600 shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Data umum -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 mt-4">
        @foreach ($summaryCards as $c)
            <div class="rounded-lg border border-slate-100 bg-slate-50 px-3 py-2">
                <div class="flex items-center gap-1.5 mb-1">
                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $c['dot'] }}"></span>
                    <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-500 truncate">{{ $c['label'] }}</span>
                </div>
                <div class="text-lg font-bold leading-none {{ $c['color'] }}">{{ $c['count'] }}</div>
                <div class="text-[10px] font-medium text-slate-500 whitespace-nowrap mt-0.5">Rp {{ number_format($c['jumlah'], 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>
</div>

<!-- Tabel detail SP2D -->
<div class="max-h-[22rem] overflow-y-auto">
    <table class="w-full text-xs">
        <thead class="sticky top-0 bg-white shadow-sm">
            <tr class="text-slate-500 border-b border-slate-100">
                <th class="text-left font-semibold px-3 py-2">No SP2D</th>
                <th class="text-left font-semibold px-3 py-2">Tanggal</th>
                <th class="text-right font-semibold px-3 py-2">Nilai</th>
                <th class="text-center font-semibold px-3 py-2">Status SPJ</th>
                <th class="text-center font-semibold px-3 py-2">Kelengkapan Bukti</th>
                <th class="text-center font-semibold px-3 py-2">Akun Belanja</th>
            </tr>
        </thead>
        @forelse ($rows as $row)
            <tbody x-data="{ open: false }" class="divide-y divide-slate-50">
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-2 font-mono text-slate-600 whitespace-nowrap">{{ $row->sp2d->nomor_sp2d }}</td>
                    <td class="px-3 py-2 text-slate-600 whitespace-nowrap">{{ $row->sp2d->tanggal->format('d/m/Y') }}</td>
                    <td class="px-3 py-2 text-right text-slate-900 whitespace-nowrap">Rp {{ number_format($row->sp2d->jumlah_total, 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-center">
                        @if ($row->spj)
                            <span class="{{ $statusBadge[$row->spj->status] ?? 'badge-slate' }} text-[10px] px-1.5 py-0.5">
                                {{ $statusLabel[$row->spj->status] ?? ucfirst(str_replace('_', ' ', $row->spj->status)) }}
                            </span>
                        @else
                            <span class="badge-slate text-[10px] px-1.5 py-0.5">Belum ada SPJ</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        <div class="flex items-center justify-center gap-2 text-[10px] text-slate-500 leading-none whitespace-nowrap">
                            <span class="inline-flex items-center gap-1" title="Lengkap">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>{{ $row->lengkap }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Tidak Lengkap">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>{{ $row->tidak_lengkap }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Belum Ada Bukti">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>{{ $row->belum_ada_bukti }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Belum Dibelanjakan">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>{{ $row->belum_dibelanjakan }}
                            </span>
                        </div>
                    </td>
                    <td class="px-3 py-2 text-center">
                        <button type="button" @click="open = !open"
                            class="inline-flex items-center gap-1 text-[11px] font-medium text-brand-700 hover:text-brand-800">
                            <span x-text="open ? 'Tutup' : 'Lihat'"></span>
                            <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </td>
                </tr>
                <tr x-show="open" x-cloak>
                    <td colspan="6" class="px-3 py-2.5 bg-slate-50">
                        <div class="mb-2.5 flex flex-wrap items-center gap-1.5">
                            <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400 mr-1">File SP2D:</span>
                            @if ($row->sp2d_files->isEmpty())
                                <span class="text-[11px] text-slate-400 italic">Belum ada file</span>
                            @else
                                @foreach ($row->sp2d_files as $file)
                                    <a href="{{ route('spj.documents.download', $file->id) }}" target="_blank"
                                        class="inline-flex items-center gap-1 text-[10px] font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded px-1.5 py-0.5 hover:bg-brand-100 transition-colors">
                                        <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        {{ $file->file_name }}
                                    </a>
                                @endforeach
                            @endif
                        </div>
                        <table class="w-full text-[11px]">
                            <thead>
                                <tr class="text-slate-400">
                                    <th class="text-left font-semibold px-2 py-1">Kode &amp; Nama Akun</th>
                                    <th class="text-right font-semibold px-2 py-1">Nilai</th>
                                    <th class="text-center font-semibold px-2 py-1">Status</th>
                                    <th class="text-left font-semibold px-2 py-1">Bukti</th>
                                    <th class="text-left font-semibold px-2 py-1">Catatan Reviu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($row->akun_list as $akun)
                                    <tr>
                                        <td class="px-2 py-1">
                                            <p class="font-semibold text-slate-800 font-mono">{{ $akun->kode_belanja }}</p>
                                            <p class="text-slate-500">{{ $akun->uraian }}</p>
                                        </td>
                                        <td class="px-2 py-1 text-right text-slate-900 whitespace-nowrap">Rp {{ number_format($akun->jumlah, 0, ',', '.') }}</td>
                                        <td class="px-2 py-1 text-center">
                                            <span class="{{ $akunStatusBadge[$akun->status] }} text-[10px] px-1.5 py-0.5">{{ $akunStatusLabel[$akun->status] }}</span>
                                        </td>
                                        <td class="px-2 py-1">
                                            @if ($akun->bukti->isEmpty())
                                                <span class="text-slate-400 italic">Belum ada file</span>
                                            @else
                                                <div class="flex flex-wrap gap-1">
                                                    @foreach ($akun->bukti as $file)
                                                        <a href="{{ route('spj.documents.download', $file->id) }}" target="_blank"
                                                            class="inline-flex items-center gap-1 text-[10px] font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded px-1.5 py-0.5 hover:bg-brand-100 transition-colors">
                                                            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                            {{ $file->file_name }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-2 py-1 text-slate-600">{{ $akun->catatan ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-slate-400">Tidak ada akun belanja untuk SP2D ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        @empty
            <tbody>
                <tr>
                    <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Tidak ada SP2D yang sesuai dengan filter.</td>
                </tr>
            </tbody>
        @endforelse
    </table>
</div>

<div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 flex items-center justify-between gap-3 bg-slate-50">
    <span class="text-xs text-slate-500">{{ $rows->count() }} SP2D ditampilkan</span>
    <div class="flex items-center gap-2">
        <a href="{{ route('reports.sp2d', ['opd' => $opd->id, 'tahun' => $tahun, 'bulan' => $bulan, 'triwulan' => $triwulan]) }}"
            class="text-xs font-medium text-brand-700 hover:text-brand-800 hover:underline">Buka halaman lengkap</a>
        <button type="button" onclick="closeOpdDetail()" class="btn bg-slate-100 text-slate-600 hover:bg-slate-200 px-3 py-1.5 text-xs">Tutup</button>
    </div>
</div>
