<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Laporan</h1>
                <p class="text-sm text-slate-500 mt-0.5">Rekap kelengkapan bukti belanja per OPD</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Ringkasan -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="stat-card">
                    <span class="stat-label">OPD Terpantau</span>
                    <span class="stat-value text-brand-700 text-xl">{{ $summary->total_opd }}</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total SP2D</span>
                    <span class="stat-value text-blue-700 text-xl">{{ $summary->total_sp2d }}</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total Akun Belanja</span>
                    <span class="stat-value text-slate-900 text-xl">{{ $summary->total_akun }}</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">SPJ Selesai Direviu</span>
                    <span class="stat-value text-emerald-700 text-xl">{{ $summary->spj_reviewed }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-1">
                        <span class="stat-label">Akun Lengkap</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    </div>
                    <span class="stat-value text-emerald-700 text-xl">{{ $summary->akun_lengkap }}</span>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-1">
                        <span class="stat-label">Akun Tidak Lengkap</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                    </div>
                    <span class="stat-value text-red-700 text-xl">{{ $summary->akun_tidak_lengkap }}</span>
                </div>
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-1">
                        <span class="stat-label">Belum Ada Bukti</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                    </div>
                    <span class="stat-value text-slate-500 text-xl">{{ $summary->akun_belum_ada_bukti }}</span>
                </div>
            </div>

            @if ($summary->akun_belum_dinilai > 0)
                <p class="text-xs text-amber-600 mb-6 -mt-2">
                    Catatan: {{ $summary->akun_belum_dinilai }} akun belanja sudah memiliki bukti namun status kelengkapannya belum ditentukan oleh pemeriksa.
                </p>
            @endif

            <!-- Filter -->
            <div class="card p-4 mb-6">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                    <div class="lg:col-span-2">
                        <label class="form-label">Cari Nama OPD</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama OPD..."
                            class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select w-full" onchange="this.form.submit()">
                            <option value="">Semua Tahun</option>
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" {{ (string) request('tahun') === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Bulan</label>
                        <select name="bulan" id="filter-bulan" class="form-select w-full" onchange="handleBulanFilterChange(this)" {{ $triwulan ? 'disabled' : '' }}>
                            <option value="">Semua Bulan</option>
                            @php
                                $bulanList = [
                                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                                ];
                            @endphp
                            @foreach ($bulanList as $num => $label)
                                <option value="{{ $num }}" {{ (string) $bulan === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Triwulan</label>
                        <select name="triwulan" id="filter-triwulan" class="form-select w-full" onchange="handleTriwulanFilterChange(this)" {{ $bulan ? 'disabled' : '' }}>
                            <option value="">Semua Triwulan</option>
                            @foreach ([1, 2, 3, 4] as $tw)
                                <option value="{{ $tw }}" {{ (string) $triwulan === (string) $tw ? 'selected' : '' }}>Triwulan {{ $tw }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-5 flex justify-end gap-2">
                        <button type="submit" class="btn-primary">Terapkan Filter</button>
                        @if (request()->hasAny(['search', 'tahun', 'bulan', 'triwulan']))
                            <a href="{{ route('reports.index') }}" class="btn bg-slate-100 text-slate-600 hover:bg-slate-200">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Detail per OPD -->
            <div class="card overflow-hidden mb-6">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base font-semibold text-slate-900">Detail Kelengkapan Bukti per OPD</h2>
                        <span class="text-xs text-slate-400">{{ $opdReports->count() }} OPD</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" target="_blank" rel="noopener"
                            class="btn bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 shadow-sm px-3 py-1.5 text-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Cetak PDF
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}"
                            class="btn bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-emerald-500 shadow-sm px-3 py-1.5 text-xs">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            Cetak Excel
                        </a>
                    </div>
                </div>
                @php
                    $rupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
                @endphp
                <div class="px-4 pt-3 pb-1 flex flex-wrap items-center gap-3 text-xs text-slate-500">
                    <span class="font-semibold text-slate-700 text-sm">
                        Laporan {{ $bulan ? ($bulanList[$bulan] ?? '-') : 'Seluruh Bulan' }} {{ request('tahun') ?: '(Semua Tahun)' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Lengkap</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Tidak Lengkap</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span> Belum Dibelanjakan</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span> Belum Ada Bukti</span>
                    @if (!request()->filled('tahun'))
                        <span class="ml-auto text-amber-600">Menampilkan seluruh tahun (pilih Tahun untuk hasil per periode yang lebih spesifik).</span>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>OPD</th>
                                <th class="text-center">SP2D</th>
                                <th class="text-right">Lengkap</th>
                                <th class="text-right">Tidak Lengkap</th>
                                <th class="text-right">Belum Dibelanjakan</th>
                                <th class="text-right">Belum Ada Bukti</th>
                                <th class="text-center">% Lengkap</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($opdReports as $row)
                                <tr class="hover:bg-slate-50">
                                    <td>
                                        <a href="{{ route('spj.upload', ['opd_id' => $row->opd->id]) }}" class="font-medium text-slate-800 hover:text-brand-700 hover:underline">{{ $row->opd->nama_opd }}</a>
                                        <p class="text-xs text-slate-400">{{ $row->opd->singkatan ?? '-' }}</p>
                                    </td>
                                    <td class="text-center">{{ $row->total_sp2d }}</td>
                                    <td class="text-right text-emerald-700 font-medium whitespace-nowrap">{{ $rupiah($row->anggaran_lengkap) }}</td>
                                    <td class="text-right text-red-700 font-medium whitespace-nowrap">{{ $rupiah($row->anggaran_tidak_lengkap) }}</td>
                                    <td class="text-right text-indigo-600 font-medium whitespace-nowrap">{{ $rupiah($row->anggaran_belum_dibelanjakan) }}</td>
                                    <td class="text-right text-slate-500 font-medium whitespace-nowrap">{{ $rupiah($row->anggaran_belum_ada_bukti) }}</td>
                                    <td class="text-center">
                                        <div class="flex items-center gap-2 justify-center">
                                            <div class="w-16 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-emerald-500" style="width: {{ min($row->persentase_lengkap_anggaran, 100) }}%"></div>
                                            </div>
                                            <span class="text-xs font-medium text-slate-600">{{ $row->persentase_lengkap_anggaran }}%</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                            onclick="showOpdDetail('{{ route('reports.sp2d', ['opd' => $row->opd->id, 'tahun' => request('tahun'), 'bulan' => $bulan, 'triwulan' => $triwulan, 'modal' => 1]) }}')"
                                            class="text-xs font-medium text-brand-700 hover:text-brand-800 hover:underline">Detail</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 text-center text-slate-400">Tidak ada data OPD yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($opdReports->count() > 0)
                            <tfoot>
                                <tr class="bg-slate-50 font-semibold">
                                    <td>Total</td>
                                    <td class="text-center">{{ $summary->total_sp2d }}</td>
                                    <td class="text-right text-emerald-700 whitespace-nowrap">{{ $rupiah($summary->anggaran_lengkap) }}</td>
                                    <td class="text-right text-red-700 whitespace-nowrap">{{ $rupiah($summary->anggaran_tidak_lengkap) }}</td>
                                    <td class="text-right text-indigo-600 whitespace-nowrap">{{ $rupiah($summary->anggaran_belum_dibelanjakan) }}</td>
                                    <td class="text-right text-slate-500 whitespace-nowrap">{{ $rupiah($summary->anggaran_belum_ada_bukti) }}</td>
                                    <td class="text-center">
                                        {{ $summary->total_akun_anggaran > 0 ? round(($summary->anggaran_lengkap / $summary->total_akun_anggaran) * 100, 1) : 0 }}%
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Detail per OPD -->
    <x-modal name="opd-detail" maxWidth="3xl">
        <div id="opd-detail-content">
            <div class="p-10 flex items-center justify-center text-slate-400 text-sm">
                <svg class="w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                Memuat detail...
            </div>
        </div>
    </x-modal>

    <script>
        function handleBulanFilterChange(select) {
            if (select.value) {
                const triwulan = document.getElementById('filter-triwulan');
                triwulan.value = '';
                triwulan.disabled = true;
            }
            select.form.submit();
        }

        function handleTriwulanFilterChange(select) {
            if (select.value) {
                const bulan = document.getElementById('filter-bulan');
                bulan.value = '';
                bulan.disabled = true;
            }
            select.form.submit();
        }

        function showOpdDetail(url) {
            const content = document.getElementById('opd-detail-content');
            content.innerHTML = `
                <div class="p-10 flex items-center justify-center text-slate-400 text-sm">
                    <svg class="w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    Memuat detail...
                </div>
            `;
            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'opd-detail' }));

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(response => response.text())
                .then(html => { content.innerHTML = html; })
                .catch(() => {
                    content.innerHTML = '<div class="p-10 text-center text-red-500 text-sm">Gagal memuat detail. Silakan coba lagi.</div>';
                });
        }

        function closeOpdDetail() {
            window.dispatchEvent(new CustomEvent('close-modal', { detail: 'opd-detail' }));
        }
    </script>
</x-app-layout>
