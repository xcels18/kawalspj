@php
    $statusMeta = [
        'lengkap' => ['label' => 'Lengkap', 'badge' => 'badge-green'],
        'tidak_lengkap' => ['label' => 'Tidak Lengkap', 'badge' => 'badge-red'],
        'belum_upload' => ['label' => 'Belum Upload Bukti SPJ', 'badge' => 'badge-slate'],
    ];
    $bulanLabel = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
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
    $totalNilaiSp2d = $groups->sum(fn ($g) => $g->sp2d->jumlah_total);
    $totalAkun = $groups->sum(fn ($g) => $g->akun_list->count());
@endphp

<div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white rounded-lg border border-slate-100 px-3.5 py-2.5 min-w-0">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Periode</p>
            <p class="text-sm font-semibold text-slate-800 truncate">{{ $bulanLabel[$bulan] }}{{ $tahun ? ' ' . $tahun : '' }}</p>
        </div>
        <div class="bg-white rounded-lg border border-slate-100 px-3.5 py-2.5 min-w-0">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Status</p>
            <span class="{{ $statusMeta[$status]['badge'] }}">{{ $statusMeta[$status]['label'] }}</span>
        </div>
        <div class="bg-white rounded-lg border border-slate-100 px-3.5 py-2.5 min-w-0">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Jumlah SP2D</p>
            <p class="text-sm font-semibold text-slate-800 truncate">{{ $groups->count() }} SP2D &middot; {{ $totalAkun }} akun</p>
        </div>
        <div class="bg-white rounded-lg border border-slate-100 px-3.5 py-2.5 min-w-0">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Nilai SP2D</p>
            <p class="text-sm font-bold text-brand-700 truncate">Rp {{ number_format($totalNilaiSp2d, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="p-6 space-y-5">
    @forelse ($groups as $group)
        <div class="rounded-xl border border-slate-100 overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 bg-slate-50 border-b border-slate-100">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 flex-1 min-w-[200px]">
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Nomor SP2D</p>
                        <p class="text-sm font-mono font-semibold text-slate-800 truncate">{{ $group->sp2d->nomor_sp2d }}</p>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Tanggal</p>
                        <p class="text-sm font-semibold text-slate-800">{{ $group->sp2d->tanggal->format('d/m/Y') }}</p>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Nilai SP2D</p>
                        <p class="text-sm font-bold text-brand-700 truncate">Rp {{ number_format($group->sp2d->jumlah_total, 0, ',', '.') }}</p>
                    </div>
                </div>
                <a href="{{ route('reports.sp2d.detail', $group->sp2d->id) }}" target="_blank" rel="noopener"
                    class="text-xs font-medium text-brand-700 hover:text-brand-800 hover:underline whitespace-nowrap shrink-0">Lihat Detail Lengkap &rarr;</a>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode &amp; Nama Akun</th>
                            <th class="text-right">Pagu / Nilai</th>
                            <th class="text-center">Status Bukti</th>
                            <th>Catatan Reviu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($group->akun_list as $akun)
                            <tr>
                                <td>
                                    <p class="font-semibold text-slate-900 font-mono text-xs">{{ $akun->kode_belanja }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $akun->uraian }}</p>
                                </td>
                                <td class="text-right font-medium text-slate-900 whitespace-nowrap">Rp {{ number_format($akun->jumlah, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="{{ $akunStatusBadge[$akun->status] }}">{{ $akunStatusLabel[$akun->status] }}</span>
                                </td>
                                <td class="text-xs text-slate-600 max-w-xs">{{ $akun->catatan ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="py-12 text-center text-slate-400">
            Tidak ada SP2D dengan status ini pada periode yang dipilih.
        </div>
    @endforelse
</div>
