<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Kelola OPD</h1>
                <p class="text-sm text-slate-500 mt-0.5">Daftar Organisasi Perangkat Daerah</p>
            </div>
            @can('manage_opd')
            <a href="{{ route('opd.create') }}" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah OPD
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <style>
                .opd-hero {
                    position: relative;
                    overflow: hidden;
                    background: linear-gradient(135deg, #101a29 0%, #1b2b42 55%, #243957 100%);
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    box-shadow: 0 20px 40px -15px rgba(16, 26, 41, 0.28);
                    border-radius: 1.25rem;
                    padding: 1.5rem 1.75rem;
                }
                .opd-hero::before {
                    content: '';
                    position: absolute;
                    top: -90px;
                    right: -60px;
                    width: 300px;
                    height: 300px;
                    border-radius: 9999px;
                    background: radial-gradient(circle, rgba(223, 180, 95, 0.16) 0%, rgba(223, 180, 95, 0) 70%);
                    pointer-events: none;
                }
                .opd-hero-inner {
                    position: relative;
                    z-index: 2;
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: space-between;
                    gap: 1.25rem;
                }
                .opd-hero-icon {
                    width: 3.25rem;
                    height: 3.25rem;
                    border-radius: 0.95rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #dfb45f;
                    flex-shrink: 0;
                    background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.05));
                    border: 1px solid rgba(223,180,95,0.38);
                }
                .opd-hero-cta {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.625rem 1.125rem;
                    border-radius: 0.75rem;
                    font-size: 0.8125rem;
                    font-weight: 700;
                    color: #101a29;
                    background: linear-gradient(135deg, #ecc574 0%, #dfb45f 100%);
                    box-shadow: 0 6px 16px -4px rgba(223, 180, 95, 0.45);
                    transition: transform 0.15s ease, filter 0.15s ease;
                }
                .opd-hero-cta:hover {
                    transform: translateY(-1px);
                    filter: brightness(1.05);
                }
                .opd-count-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.45rem 0.9rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 700;
                    color: #dfb45f;
                    background: rgba(223, 180, 95, 0.14);
                    border: 1px solid rgba(223, 180, 95, 0.3);
                }
                .opd-avatar {
                    width: 2.25rem;
                    height: 2.25rem;
                    border-radius: 0.65rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-weight: 700;
                    font-size: 0.8125rem;
                    color: #ffffff;
                    flex-shrink: 0;
                    background: linear-gradient(135deg, #1b2b42, #375883);
                }
            </style>

            @if (session('success'))
                <div class="alert-success !mb-0">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Hero Banner --}}
            <div class="opd-hero">
                <div class="opd-hero-inner">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="opd-hero-icon">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m8-18h.01M11 8h.01M11 12h.01M15 8h.01M15 12h.01M7 8h.01M7 12h.01M7 16h.01M11 16h.01M15 16h.01"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: #9fb6d5;">Master Data Instansi</p>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight mt-0.5">Organisasi Perangkat Daerah</h2>
                            <p class="text-xs mt-1" style="color: #c9d7e9;">Daftar unit kerja OPD yang terdaftar dalam sistem monitoring reviu SPJ.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="opd-count-pill">
                            {{ method_exists($opds, 'total') ? $opds->total() : $opds->count() }} OPD Terdaftar
                        </span>
                        @can('manage_opd')
                        <a href="{{ route('opd.create') }}" class="opd-hero-cta">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah OPD
                        </a>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden shadow-card-md" style="border-color: #e6ecf5;">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama OPD</th>
                                <th>Singkatan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($opds as $opd)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="opd-avatar">
                                            {{ mb_strtoupper(mb_substr($opd->nama_opd, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-slate-900">{{ $opd->nama_opd }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($opd->singkatan)
                                    <span class="badge-blue">{{ $opd->singkatan }}</span>
                                    @else
                                    <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('opd.show', $opd) }}" class="btn-secondary btn-sm">Detail</a>
                                        @can('manage_opd')
                                        <a href="{{ route('opd.edit', $opd) }}" class="btn btn-sm bg-amber-50 text-amber-700 border border-amber-100 hover:bg-amber-100">Edit</a>
                                        <form action="{{ route('opd.destroy', $opd) }}" method="POST" onsubmit="return confirm('Yakin hapus OPD ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm bg-red-50 text-red-700 border border-red-100 hover:bg-red-100">Hapus</button>
                                        </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                    Belum ada data OPD
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($opds->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $opds->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
