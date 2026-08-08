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

    <div class="p-6">
        @if (session('success'))
            <div class="alert-success mb-5">
                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="card overflow-hidden">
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
                            <td class="font-medium text-slate-900">{{ $opd->nama_opd }}</td>
                            <td>
                                @if ($opd->singkatan)
                                <span class="badge-slate">{{ $opd->singkatan }}</span>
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
</x-app-layout>
