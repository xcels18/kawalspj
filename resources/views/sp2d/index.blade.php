<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title !text-xl">Kelola SP2D</h1>
                <p class="text-[13px] text-slate-500 mt-0.5">Surat Perintah Pencairan Dana</p>
            </div>
            <a href="{{ route('sp2d.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah SP2D
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))
                <div class="alert-success !mb-0">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert-error !mb-0">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Ringkasan -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="card !rounded-xl p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total SP2D</p>
                        <p class="text-lg font-bold text-slate-900 tracking-tight leading-tight">{{ number_format($totalCount, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="card !rounded-xl p-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Nilai</p>
                        <p class="text-lg font-bold text-slate-900 tracking-tight leading-tight truncate">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="card !rounded-xl p-4 flex items-center gap-3 col-span-2 lg:col-span-1">
                    <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m8-18h.01M11 8h.01M11 12h.01M15 8h.01M15 12h.01M7 8h.01M7 12h.01M7 16h.01M11 16h.01M15 16h.01"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">OPD Terdaftar</p>
                        <p class="text-lg font-bold text-slate-900 tracking-tight leading-tight">{{ number_format($opds->count(), 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Filter & Import -->
            <div class="card p-4">
                <div class="flex flex-col lg:flex-row lg:items-center gap-3 lg:gap-4">
                    <form method="GET" class="flex flex-wrap items-center gap-2 flex-1">
                        <select name="opd_id" class="form-select !py-2 text-[13px] max-w-[220px]">
                            <option value="">Semua OPD</option>
                            @foreach ($opds as $opd)
                            <option value="{{ $opd->id }}" {{ request('opd_id') == $opd->id ? 'selected' : '' }}>{{ $opd->nama_opd }}</option>
                            @endforeach
                        </select>
                        <select name="tahun" class="form-select !py-2 text-[13px] w-24">
                            <option value="">Tahun</option>
                            @foreach ($availableYears as $tahun)
                            <option value="{{ $tahun }}" {{ (string) request('tahun') === (string) $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn-secondary btn-sm">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                            Filter
                        </button>
                        @if (request()->hasAny(['opd_id', 'tahun']))
                        <a href="{{ route('sp2d.index') }}" class="text-[13px] font-medium text-slate-400 hover:text-slate-600">Reset</a>
                        @endif
                    </form>

                    <div class="hidden lg:block w-px h-8 bg-slate-100"></div>

                    <form action="{{ route('sp2d.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" class="text-[13px] text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-[13px] file:font-medium file:bg-white file:text-slate-700 hover:file:bg-slate-50">
                        <button type="submit" class="btn-success btn-sm">Import</button>
                        <a href="{{ route('sp2d.template') }}" class="text-[13px] font-medium text-brand-700 hover:text-brand-800 whitespace-nowrap">Template</a>
                    </form>
                </div>
            </div>

            <!-- Tabel -->
            <div class="card overflow-hidden">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="!py-3">No SP2D</th>
                                <th class="!py-3">OPD</th>
                                <th class="!py-3">Tanggal</th>
                                <th class="!py-3 text-center">TW</th>
                                <th class="!py-3 text-right">Jumlah</th>
                                <th class="!py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sp2ds as $sp2d)
                            <tr>
                                <td class="!py-2.5 font-mono text-[12.5px] font-medium text-slate-900">{{ $sp2d->nomor_sp2d }}</td>
                                <td class="!py-2.5 text-[13px] text-slate-700">{{ $sp2d->opd->nama_opd }}</td>
                                <td class="!py-2.5 text-[13px] text-slate-500 whitespace-nowrap">{{ $sp2d->tanggal->format('d/m/Y') }}</td>
                                <td class="!py-2.5 text-center">
                                    <span class="badge-blue">TW {{ $sp2d->triwulan }}</span>
                                </td>
                                <td class="!py-2.5 text-right text-[13px] font-semibold text-slate-900 tabular-nums whitespace-nowrap">Rp {{ number_format($sp2d->jumlah_total, 0, ',', '.') }}</td>
                                <td class="!py-2.5 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('sp2d.show', $sp2d) }}" class="btn-secondary btn-sm !px-2.5">Detail</a>
                                        <a href="{{ route('sp2d.edit', $sp2d) }}" class="btn btn-sm !px-2.5 bg-amber-50 text-amber-700 border border-amber-100 hover:bg-amber-100">Edit</a>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    Belum ada data SP2D
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($sp2ds->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-100 text-[13px]">
                    {{ $sp2ds->withQueryString()->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
