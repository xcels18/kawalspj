<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Compile SPJ</h1>
            <p class="text-sm text-slate-500 mt-0.5">Buat ZIP di browser dari file asli SP2D &amp; bukti belanja, tanpa kompresi ulang.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" x-data="spjCompileWizard()" x-init="init()">

            @if (session('error'))
                <div class="alert-error mb-6">{{ session('error') }}</div>
            @endif

            <!-- Stepper -->
            <div class="flex items-center gap-2 mb-6">
                <template x-for="(label, index) in ['Pilih Dinas', 'Pilih SP2D & Akun', 'Konfirmasi & Compile']" :key="index">
                    <div class="flex items-center gap-2 flex-1">
                        <div class="flex items-center gap-2 flex-1">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold shrink-0"
                                :class="step === index + 1 ? 'bg-brand-700 text-white' : (step > index + 1 ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-400')">
                                <span x-show="step <= index + 1" x-text="index + 1"></span>
                                <svg x-show="step > index + 1" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-sm font-medium hidden sm:inline" :class="step === index + 1 ? 'text-slate-900' : 'text-slate-400'" x-text="label"></span>
                        </div>
                        <div class="h-px flex-1 bg-slate-200" x-show="index < 2"></div>
                    </div>
                </template>
            </div>

            <div class="card p-6">
                <!-- Step 1: Pilih Dinas -->
                <div x-show="step === 1">
                    <h2 class="text-base font-semibold text-slate-900 mb-1">Langkah 1: Pilih Dinas / OPD</h2>
                    <p class="text-sm text-slate-500 mb-4">Pilih dinas yang SPJ-nya akan dikompilasi.</p>

                    <label class="form-label">Dinas / OPD</label>
                    <select class="form-select w-full" x-model="opdId">
                        <option value="">-- Pilih Dinas --</option>
                        @foreach ($opds as $opd)
                            <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                        @endforeach
                    </select>

                    <div class="flex justify-end mt-6">
                        <button type="button" class="btn-primary" :disabled="!opdId" @click="loadSp2dList()">Lanjut</button>
                    </div>
                </div>

                <!-- Step 2: Pilih SP2D & Akun Belanja (langsung dalam satu langkah) -->
                <div x-show="step === 2">
                    <h2 class="text-base font-semibold text-slate-900 mb-1">Langkah 2: Pilih SP2D & Akun Belanja</h2>
                    <p class="text-sm text-slate-500 mb-4">Centang SP2D untuk membuka daftar akun belanjanya, lalu pilih akun yang buktinya akan dikompilasi.</p>

                    <div x-show="loadingSp2d" class="text-sm text-slate-400 py-6 text-center">Memuat data SP2D...</div>

                    <div x-show="!loadingSp2d && sp2dList.length === 0" class="text-sm text-slate-400 py-6 text-center">
                        Belum ada SPJ yang terupload untuk dinas ini.
                    </div>

                    <div x-show="!loadingSp2d && sp2dList.length > 0">
                        <div class="flex items-center justify-between mb-3">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" class="rounded border-slate-300 text-brand-700 focus:ring-brand-500"
                                    :checked="selectedSp2dIds.length === sp2dList.length"
                                    @change="toggleAllSp2d($event.target.checked)">
                                Pilih Semua SP2D
                            </label>
                            <span x-show="loadingBudget" class="text-xs text-slate-400">Menyiapkan data akun belanja...</span>
                        </div>

                        <div class="border border-slate-200 rounded-lg divide-y divide-slate-100 max-h-[28rem] overflow-y-auto">
                            <template x-for="row in sp2dList" :key="row.id">
                                <div>
                                    <label class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 cursor-pointer">
                                        <input type="checkbox"
                                            :checked="selectedSp2dIds.includes(row.id)"
                                            @change="toggleSp2d(row.id, $event.target.checked)"
                                            class="rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <div class="text-sm font-medium text-slate-800" x-text="row.nomor_sp2d"></div>
                                            <div class="text-xs text-slate-500" x-text="row.tanggal + ' • ' + row.total_akun + ' akun belanja'"></div>
                                        </div>
                                        <span class="text-xs font-semibold text-brand-600 shrink-0" x-show="selectedSp2dIds.includes(row.id)"
                                            x-text="akunSelectedCount(row.id) + ' dipilih'"></span>
                                        <svg class="w-4 h-4 text-slate-400 transition-transform shrink-0" :class="selectedSp2dIds.includes(row.id) ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </label>

                                    <div x-show="selectedSp2dIds.includes(row.id)" class="px-4 pb-4 pt-1 bg-slate-50/60 border-t border-slate-100">
                                        <div x-show="!budgetDataMap[row.id]" class="text-xs text-slate-400 py-2">Memuat akun belanja...</div>

                                        <template x-if="budgetDataMap[row.id]">
                                            <div>
                                                <div class="flex items-center justify-between mb-2 gap-2">
                                                    <span class="badge-slate text-[11px]" x-show="!budgetDataMap[row.id].has_scan">Tanpa scan SP2D</span>
                                                    <label class="inline-flex items-center gap-1.5 text-xs text-slate-500 cursor-pointer ml-auto"
                                                        x-show="(budgetDataMap[row.id].akun || []).length > 0">
                                                        <input type="checkbox"
                                                            :checked="akunSelectedCount(row.id) === (budgetDataMap[row.id].akun || []).length"
                                                            @change="toggleAllAkun(row.id, $event.target.checked)"
                                                            class="rounded border-slate-300 text-brand-700 focus:ring-brand-500">
                                                        Pilih semua akun
                                                    </label>
                                                </div>

                                                <div x-show="(budgetDataMap[row.id].akun || []).length === 0" class="text-xs text-slate-400 italic py-2">
                                                    Belum ada akun belanja dengan bukti pada SP2D ini.
                                                </div>

                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5" x-show="(budgetDataMap[row.id].akun || []).length > 0">
                                                    <template x-for="akun in (budgetDataMap[row.id].akun || [])" :key="akun.id">
                                                        <label class="flex items-center gap-2 text-sm text-slate-700 px-2 py-1.5 rounded bg-white border border-slate-200 hover:border-brand-300 cursor-pointer">
                                                            <input type="checkbox"
                                                                :checked="(selectedBudget[row.id] || []).includes(akun.id)"
                                                                @change="toggleAkun(row.id, akun.id, $event.target.checked)"
                                                                class="rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                                            <span class="truncate"><span x-text="akun.kode_belanja"></span> &mdash; <span x-text="akun.uraian"></span></span>
                                                        </label>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-between mt-6">
                        <button type="button" class="btn bg-slate-100 text-slate-600 hover:bg-slate-200" @click="step = 1">Kembali</button>
                        <button type="button" class="btn-primary" :disabled="!hasAnyBudgetSelected()" @click="step = 3">Lanjut</button>
                    </div>
                </div>

                <!-- Step 3: Konfirmasi & Compile -->
                <div x-show="step === 3">
                    <h2 class="text-base font-semibold text-slate-900 mb-1">Langkah 3: Konfirmasi &amp; Compile</h2>
                    <p class="text-sm text-slate-500 mb-4">Folder utama OPD berisi folder SP2D. Di dalamnya langsung tersedia file SP2D-Nomor SP2D dan Bukti - Nama Akun Belanja, dengan ekstensi asli. Maksimal 1 GB per ZIP; pilih bertahap untuk data lebih besar. Biarkan halaman terbuka sampai ZIP siap.</p>

                    <div x-show="errorMessage" class="alert-error mb-4" x-text="errorMessage"></div>
                    <div x-show="successMessage" class="alert-success mb-4" x-text="successMessage"></div>

                    <div class="space-y-3 max-h-[24rem] overflow-y-auto">
                        <template x-for="row in resumeList" :key="row.id">
                            <div class="border border-slate-200 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="text-sm font-semibold text-slate-800" x-text="row.nomor_sp2d"></div>
                                    <div class="text-xs text-slate-500" x-text="row.tanggal"></div>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="akun in row.akun" :key="akun.id">
                                        <span class="inline-flex items-center text-xs font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded-lg px-2 py-1">
                                            <span x-text="akun.kode_belanja + ' — ' + akun.uraian"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div x-show="resumeList.length === 0" class="text-sm text-slate-400 italic py-6 text-center">
                            Belum ada akun belanja yang dipilih.
                        </div>
                    </div>

                    <div x-show="submitting" class="mt-4 border border-brand-100 bg-brand-50/60 rounded-lg p-4">
                        <div class="flex items-center justify-between text-xs font-medium text-brand-700 mb-2">
                            <span x-text="progressLabel"></span>
                            <span x-text="progressPercent + '%'"></span>
                        </div>
                        <div class="h-1.5 w-full bg-brand-100 rounded-full overflow-hidden relative">
                            <div class="h-full bg-brand-600 rounded-full transition-all duration-300 ease-out"
                                :style="`width: ${progressPercent}%`"></div>
                        </div>
                    </div>

                    <button type="button" x-show="submitting" class="btn-secondary mt-3" @click="abortController?.abort()">Batalkan</button>
                    <div class="flex justify-between mt-6">
                        <button type="button" class="btn bg-slate-100 text-slate-600 hover:bg-slate-200" :disabled="submitting" @click="step = 2">Kembali</button>
                        <button type="button" class="btn-primary" :disabled="resumeList.length === 0 || submitting" @click="submitForm()">
                            <span x-show="!submitting">Kompilasi &amp; Unduh ZIP</span>
                            <span x-show="submitting">Memproses di browser...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>



    @push('scripts')
    <script src="{{ asset('js/spj-local-zip.js') }}?v={{ filemtime(public_path('js/spj-local-zip.js')) }}"></script>
    <script>
        function spjCompileWizard() {
            return {
                step: 1,
                opdId: '',
                loadingSp2d: false,
                loadingBudget: false,
                submitting: false,
                progressLabel: '',
                progressPercent: 0,
                errorMessage: '',
                successMessage: '',
                abortController: null,
                sp2dList: [],
                selectedSp2dIds: [],
                budgetDataMap: {},
                selectedBudget: {},

                init() {},

                csrfToken() {
                    return document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';
                },

                async loadSp2dList() {
                    if (!this.opdId) return;
                    this.loadingSp2d = true;
                    this.sp2dList = [];
                    this.selectedSp2dIds = [];
                    this.budgetDataMap = {};
                    this.selectedBudget = {};
                    this.errorMessage = '';

                    try {
                        const res = await fetch(`/spj-compile/opd/${this.opdId}/sp2d`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        const data = await res.json();
                        this.sp2dList = data.sp2ds || [];

                        if (this.sp2dList.length > 0) {
                            await this.preloadBudgetData(this.sp2dList.map(r => r.id));
                        }
                    } finally {
                        this.loadingSp2d = false;
                        this.step = 2;
                    }
                },

                async preloadBudgetData(sp2dIds) {
                    if (!sp2dIds.length) return;
                    this.loadingBudget = true;

                    try {
                        const res = await fetch(`/spj-compile/budget-codes`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify({ sp2d_ids: sp2dIds }),
                        });
                        const data = await res.json();
                        (data.data || []).forEach(item => {
                            this.budgetDataMap[item.sp2d_id] = item;
                            if (!(item.sp2d_id in this.selectedBudget)) {
                                this.selectedBudget[item.sp2d_id] = [];
                            }
                        });
                    } finally {
                        this.loadingBudget = false;
                    }
                },

                toggleSp2d(id, checked) {
                    if (checked) {
                        if (!this.selectedSp2dIds.includes(id)) this.selectedSp2dIds.push(id);
                        const info = this.budgetDataMap[id];
                        this.selectedBudget[id] = info ? (info.akun || []).map(a => a.id) : [];
                    } else {
                        this.selectedSp2dIds = this.selectedSp2dIds.filter(x => x !== id);
                        this.selectedBudget[id] = [];
                    }
                },

                toggleAllSp2d(checked) {
                    this.selectedSp2dIds = checked ? this.sp2dList.map(r => r.id) : [];
                    this.sp2dList.forEach(row => {
                        const info = this.budgetDataMap[row.id];
                        this.selectedBudget[row.id] = (checked && info) ? (info.akun || []).map(a => a.id) : [];
                    });
                },

                toggleAllAkun(sp2dId, checked) {
                    const info = this.budgetDataMap[sp2dId];
                    this.selectedBudget[sp2dId] = (checked && info) ? (info.akun || []).map(a => a.id) : [];
                },

                toggleAkun(sp2dId, akunId, checked) {
                    const current = this.selectedBudget[sp2dId] || [];
                    if (checked) {
                        this.selectedBudget[sp2dId] = current.includes(akunId) ? current : [...current, akunId];
                    } else {
                        this.selectedBudget[sp2dId] = current.filter(id => id !== akunId);
                    }
                },

                akunSelectedCount(sp2dId) {
                    return (this.selectedBudget[sp2dId] || []).length;
                },

                hasAnyBudgetSelected() {
                    return Object.values(this.selectedBudget).some(arr => arr && arr.length > 0);
                },

                get resumeList() {
                    return this.sp2dList
                        .filter(row => (this.selectedBudget[row.id] || []).length > 0)
                        .map(row => {
                            const info = this.budgetDataMap[row.id] || { akun: [] };
                            const selectedIds = this.selectedBudget[row.id] || [];
                            const akun = (info.akun || []).filter(a => selectedIds.includes(a.id));
                            return Object.assign({}, row, { akun });
                        });
                },

                async submitForm() {
                    if (!this.hasAnyBudgetSelected() || this.submitting) return;
                    this.submitting = true;
                    this.errorMessage = '';
                    this.successMessage = '';
                    this.progressPercent = 0;
                    this.progressLabel = 'Menyiapkan daftar berkas...';
                    const controller = new AbortController();
                    this.abortController = controller;
                    try {
                        const res = await fetch('{{ route('spj-compile.generate') }}', {
                            method: 'POST',
                            signal: controller.signal,
                            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken() },
                            body: JSON.stringify({ opd_id: this.opdId, sp2d_ids: this.resumeList.map(row => row.id), budget_codes: this.selectedBudget }),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Gagal menyiapkan berkas.');
                        const blob = await SpjLocalZip.build(data.files, {
                            signal: controller.signal,
                            onProgress: ({ received, total, current, count }) => {
                                this.progressPercent = total ? Math.min(99, Math.round(received / total * 100)) : 0;
                                this.progressLabel = `Mengambil berkas ${current}/${count} (${(received / 1048576).toFixed(1)} / ${(total / 1048576).toFixed(1)} MB)`;
                            },
                        });
                        const url = URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = data.name;
                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                        setTimeout(() => URL.revokeObjectURL(url), 60000);
                        this.progressPercent = 100;
                        this.successMessage = 'ZIP siap. Unduhan telah dimulai; periksa daftar unduhan browser.';
                    } catch (error) {
                        this.errorMessage = error.name === 'AbortError' ? 'Compile dibatalkan.' : (error.message || 'Compile gagal. Silakan coba lagi.');
                    } finally {
                        this.submitting = false;
                        this.abortController = null;
                    }
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
