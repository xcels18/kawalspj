<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Edit SP2D</h1>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card p-6">
                <form action="{{ route('sp2d.update', $sp2d) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="opd_id" class="form-label">OPD</label>
                            <select name="opd_id" id="opd_id" class="form-input" required>
                                @foreach ($opds as $opd)
                                <option value="{{ $opd->id }}" {{ $sp2d->opd_id == $opd->id ? 'selected' : '' }}>{{ $opd->nama_opd }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="nomor_sp2d" class="form-label">Nomor SP2D</label>
                            <input type="text" name="nomor_sp2d" id="nomor_sp2d" value="{{ old('nomor_sp2d', $sp2d->nomor_sp2d) }}"
                                class="form-input" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ $sp2d->tanggal->format('Y-m-d') }}"
                                class="form-input" required>
                        </div>
                        <div>
                            <label for="tahun" class="form-label">Tahun</label>
                            <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $sp2d->tahun) }}"
                                class="form-input" required>
                        </div>
                        <div>
                            <label for="triwulan" class="form-label">Triwulan</label>
                            <select name="triwulan" id="triwulan" class="form-input" required>
                                @foreach ([1, 2, 3, 4] as $tw)
                                <option value="{{ $tw }}" {{ $sp2d->triwulan == $tw ? 'selected' : '' }}>Triwulan {{ $tw }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="jumlah_total" class="form-label">Jumlah Total</label>
                        <input type="number" name="jumlah_total" id="jumlah_total" value="{{ old('jumlah_total', $sp2d->jumlah_total) }}"
                            class="form-input" step="0.01" required>
                    </div>

                    <div class="border-t border-slate-100 pt-6 mb-6">
                        <h3 class="text-sm font-semibold text-slate-800 mb-3">Kode Belanja</h3>
                        <div id="budget-codes" class="space-y-3">
                            @foreach ($sp2d->budgetCodes as $index => $code)
                            <div class="grid grid-cols-12 gap-2 items-center budget-row">
                                <input type="text" name="budget_codes[{{ $index }}][kode_belanja]" value="{{ $code->kode_belanja }}"
                                    class="col-span-3 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                                <input type="text" name="budget_codes[{{ $index }}][uraian]" value="{{ $code->uraian }}"
                                    class="col-span-6 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                                <input type="number" name="budget_codes[{{ $index }}][jumlah]" value="{{ $code->jumlah }}"
                                    class="col-span-2 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
                                <button type="button" class="col-span-1 text-red-600 hover:text-red-800" onclick="removeBudgetRow(this)">✕</button>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" onclick="addBudgetRow()" class="mt-2 text-sm text-brand-700 hover:text-brand-800 font-medium">+ Tambah Kode Belanja</button>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('sp2d.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    let budgetRowIndex = {{ $sp2d->budgetCodes->count() }};
    function addBudgetRow() {
        const container = document.getElementById('budget-codes');
        const row = document.createElement('div');
        row.className = 'grid grid-cols-12 gap-2 items-center budget-row';
        row.innerHTML = `
            <input type="text" name="budget_codes[${budgetRowIndex}][kode_belanja]" placeholder="Kode" class="col-span-3 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            <input type="text" name="budget_codes[${budgetRowIndex}][uraian]" placeholder="Uraian" class="col-span-6 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            <input type="number" name="budget_codes[${budgetRowIndex}][jumlah]" placeholder="Jumlah" class="col-span-2 rounded-lg border border-slate-200 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-transparent transition">
            <button type="button" class="col-span-1 text-red-600 hover:text-red-800" onclick="removeBudgetRow(this)">✕</button>
        `;
        container.appendChild(row);
        budgetRowIndex++;
    }

    function removeBudgetRow(btn) {
        const rows = document.querySelectorAll('.budget-row');
        if (rows.length > 1) {
            btn.closest('.budget-row').remove();
        }
    }
    </script>
    @endpush
</x-app-layout>
