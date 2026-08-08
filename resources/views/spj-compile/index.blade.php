<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Compile SPJ</h1>
            <p class="text-sm text-slate-500 mt-0.5">Gabungkan file SP2D & bukti akun belanja menjadi satu PDF per SP2D, lalu unduh sebagai ZIP.</p>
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
                    <p class="text-sm text-slate-500 mb-4">Periksa kembali SP2D dan akun belanja yang akan dikompilasi, lalu proses.</p>

                    <div x-show="errorMessage" class="alert-error mb-4" x-text="errorMessage"></div>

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

                    <div class="flex justify-between mt-6">
                        <button type="button" class="btn bg-slate-100 text-slate-600 hover:bg-slate-200" :disabled="submitting" @click="step = 2">Kembali</button>
                        <button type="button" class="btn-primary" :disabled="resumeList.length === 0 || submitting" @click="submitForm()">
                            <span x-show="!submitting">Kompilasi &amp; Unduh ZIP</span>
                            <span x-show="submitting">Memproses...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <iframe id="compile-download-frame" name="compile-download-frame" style="display:none"></iframe>

    @push('scripts')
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

                submitForm() {
                    if (!this.hasAnyBudgetSelected() || this.submitting) return;
                    this.submitting = true;
                    this.errorMessage = '';
                    this.progressPercent = 0;

                    const stageLabels = {
                        pending: 'Menyiapkan...',
                        compiling: 'Menggabungkan berkas SP2D...',
                        zipping: 'Membungkus ZIP...',
                        done: 'Menyiapkan unduhan...',
                    };
                    this.progressLabel = stageLabels.pending;

                    // Unduhan file ZIP dikirim lewat submit form native ke iframe
                    // tersembunyi (bukan fetch()+blob()). Untuk file besar (kompilasi
                    // banyak SP2D sekaligus), fetch()+blob() harus membufer seluruh
                    // response di memori JS terlebih dahulu sehingga rentan gagal
                    // dengan "net::ERR_FAILED" bila koneksi sempat tersendat.
                    // Form submit memakai mekanisme unduhan native browser yang jauh
                    // lebih tahan terhadap hal ini.
                    const frame = document.getElementById('compile-download-frame');
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('spj-compile.generate') }}';
                    form.target = 'compile-download-frame';
                    form.style.display = 'none';

                    const appendInput = (name, value) => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = name;
                        input.value = value;
                        form.appendChild(input);
                    };

                    const downloadToken = 'dl' + Date.now() + Math.random().toString(16).slice(2);
                    const cookieName = 'spj_compile_download_' + downloadToken;

                    appendInput('_token', this.csrfToken());
                    appendInput('opd_id', this.opdId);
                    appendInput('download_token', downloadToken);
                    // Dikirim sebagai satu payload JSON (bukan ratusan/ribuan field
                    // sp2d_ids[]/budget_codes[x][] terpisah) supaya tidak terpotong
                    // diam-diam oleh batas max_input_vars PHP saat memilih banyak
                    // SP2D + akun belanja sekaligus.
                    appendInput('sp2d_ids_json', JSON.stringify(this.selectedSp2dIds));
                    appendInput('budget_codes_json', JSON.stringify(this.selectedBudget));

                    let settled = false;
                    let pollTimer = null;
                    let lastProgressKey = '';
                    let lastProgressAt = Date.now();

                    const cleanup = () => {
                        if (settled) return;
                        settled = true;
                        if (pollTimer) clearInterval(pollTimer);
                        this.submitting = false;
                        this.progressLabel = '';
                        this.progressPercent = 0;
                        form.remove();
                        // Bersihkan cookie penanda di sisi klien.
                        document.cookie = cookieName + '=; Max-Age=0; path=/';
                    };

                    // Ambil status progres asli dari server (jumlah SP2D yang sudah
                    // selesai digabungkan) supaya persentase yang ditampilkan benar-benar
                    // mencerminkan proses di backend, bukan sekadar animasi.
                    const checkProgress = async () => {
                        try {
                            const res = await fetch(`/spj-compile/progress/${downloadToken}`, {
                                headers: { Accept: 'application/json' },
                            });
                            const data = await res.json();

                            if (data.stage === 'error') {
                                this.errorMessage = data.message || 'Gagal mengompilasi file.';
                                cleanup();
                                return;
                            }

                            const total = data.total || 0;
                            const current = data.current || 0;

                            if (data.stage === 'compiling') {
                                this.progressPercent = total > 0 ? Math.min(90, Math.round((current / total) * 90)) : 0;
                            } else if (data.stage === 'zipping') {
                                this.progressPercent = 95;
                            } else if (data.stage === 'done') {
                                this.progressPercent = 100;
                            }

                            this.progressLabel = (stageLabels[data.stage] || 'Memproses...') +
                                (data.stage === 'compiling' && total > 0 ? ` (${current}/${total})` : '');

                            // Deteksi proses yang macet (progres tidak berubah cukup lama)
                            // supaya pengguna tidak menunggu tanpa kepastian.
                            const progressKey = data.stage + ':' + current;
                            if (progressKey !== lastProgressKey) {
                                lastProgressKey = progressKey;
                                lastProgressAt = Date.now();
                            } else if (Date.now() - lastProgressAt > 45000) {
                                this.errorMessage = 'Proses kompilasi tampak berhenti/macet. Coba lagi dengan memilih SP2D yang lebih sedikit, atau periksa koneksi ke server.';
                                cleanup();
                            }
                        } catch (e) {
                            /* Satu polling gagal tidak menggagalkan seluruh proses, coba lagi di interval berikutnya. */
                        }
                    };

                    // Sinyal utama selesainya unduhan: server menyertakan cookie
                    // begitu header respons dikirim (baik berhasil maupun gagal),
                    // jauh lebih cepat & lebih dapat diandalkan daripada event
                    // onload pada iframe untuk respons attachment (yang di banyak
                    // browser tidak konsisten terpicu untuk unduhan file).
                    pollTimer = setInterval(() => {
                        if (document.cookie.indexOf(cookieName + '=') !== -1) {
                            cleanup();
                            return;
                        }
                        checkProgress();
                    }, 800);

                    // Bila server mengembalikan error (JSON, direspons ke iframe
                    // tanpa cookie penanda), tangkap pesannya di sini selama masih
                    // sama origin.
                    frame.onload = () => {
                        try {
                            const doc = frame.contentDocument || frame.contentWindow.document;
                            const text = (doc.body && doc.body.innerText) ? doc.body.innerText.trim() : '';
                            if (text.startsWith('{')) {
                                const data = JSON.parse(text);
                                this.errorMessage = data.message || 'Gagal mengompilasi file.';
                                cleanup();
                            }
                        } catch (e) {
                            /* cross-origin atau respons biner (unduhan sukses), abaikan */
                        }
                    };

                    document.body.appendChild(form);
                    form.submit();

                    // Jaring pengaman terakhir bila polling & cookie sama sekali tidak terpicu
                    // (mis. progress endpoint juga tidak terjangkau).
                    setTimeout(cleanup, 900000);
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
