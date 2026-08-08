<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h1 class="page-title">Upload &amp; Reviu SPJ</h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    @if (($mode ?? 'sp2d_list') === 'opd_list')
                        Pilih OPD untuk melihat detail SP2D
                    @else
                        Upload Surat Pertanggungjawaban &amp; catatan reviu per SP2D
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="alert-success">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert-error">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="alert-error">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (($mode ?? 'sp2d_list') === 'opd_list')
                {{-- ================= TAHAP 1: RINGKASAN PER OPD ================= --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                    <div class="stat-card">
                        <div class="flex items-center justify-between mb-3">
                            <span class="stat-label">Jumlah OPD</span>
                            <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                        </div>
                        <span class="stat-value text-brand-700">{{ $opdSummaries->count() }}</span>
                        <span class="text-xs text-slate-400 mt-1">{{ $totalSp2dSemua }} SP2D terdaftar</span>
                    </div>
                    <div class="stat-card">
                        <div class="flex items-center justify-between mb-3">
                            <span class="stat-label">Total Anggaran</span>
                            <div class="w-9 h-9 bg-gold-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <span class="stat-value text-slate-900 text-[1.5rem]">Rp {{ number_format($totalAnggaranSemua, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-400 mt-1">Seluruh OPD dalam daftar ini</span>
                    </div>
                    <div class="stat-card">
                        <div class="flex items-center justify-between mb-3">
                            <span class="stat-label">Rata-rata Kelengkapan Bukti</span>
                            <div class="w-9 h-9 bg-teal-50 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <span class="stat-value text-teal-700">{{ $rataPersentase }}%</span>
                        <span class="text-xs text-slate-400 mt-1">Rata-rata seluruh OPD</span>
                    </div>
                </div>

                <div class="card overflow-hidden">
                    <div class="card-header flex items-center justify-between gap-3">
                        <h2 class="text-base font-semibold text-slate-900">Daftar OPD</h2>
                        <form method="GET" action="{{ route('spj.upload') }}" class="flex items-center gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama OPD..."
                                class="form-input w-56">
                            <button type="submit" class="btn-secondary btn-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                Cari
                            </button>
                        </form>
                    </div>

                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nama OPD</th>
                                    <th class="text-center">Jumlah SP2D</th>
                                    <th class="text-right">Total Anggaran</th>
                                    <th class="w-64">Persentase Kelengkapan Bukti</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($opdSummaries as $item)
                                    @php
                                        $pct = $item->persentase;
                                        $barGradient = $pct >= 80 ? 'from-emerald-400 to-emerald-600' : ($pct >= 40 ? 'from-amber-400 to-amber-600' : 'from-red-400 to-red-500');
                                        $pctText = $pct >= 80 ? 'text-emerald-700' : ($pct >= 40 ? 'text-amber-700' : 'text-red-600');
                                        $initial = mb_strtoupper(mb_substr($item->opd->nama_opd, 0, 1));
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-700 to-brand-900 text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                                                    {{ $initial }}
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-slate-900">{{ $item->opd->nama_opd }}</p>
                                                    @if ($item->opd->singkatan)
                                                        <p class="text-xs text-slate-400">{{ $item->opd->singkatan }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center text-slate-600">{{ $item->total_sp2d }}</td>
                                        <td class="text-right font-medium text-slate-900">Rp {{ number_format($item->total_anggaran, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 h-2.5 rounded-full bg-slate-100 overflow-hidden shadow-inner">
                                                    <div class="h-full rounded-full bg-gradient-to-r {{ $barGradient }}" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold {{ $pctText }} w-12 text-right">{{ $pct }}%</span>
                                            </div>
                                            <p class="text-[11px] text-slate-400 mt-1">{{ $item->akun_dengan_bukti }} / {{ $item->total_akun }} akun belanja</p>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('spj.upload', ['opd_id' => $item->opd->id]) }}" class="btn-primary btn-sm whitespace-nowrap">
                                                Detail
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            Tidak ada OPD yang sesuai
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                {{-- ================= TAHAP 2: DAFTAR SP2D PER OPD ================= --}}
                @if ($showOpdFilter)
                <a href="{{ route('spj.upload') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-700 hover:text-brand-800 mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Kembali ke daftar OPD
                </a>
                @endif

                @if (!$uploadSchedule && !auth()->user()->can('manage_sp2d') && !$showOpdFilter)
                <div class="alert-warning">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Periode upload SPJ saat ini tidak aktif. Mohon tunggu jadwal yang ditentukan oleh Inspektorat.
                </div>
                @else
                    @if ($uploadSchedule)
                    <div class="card mb-5 p-4 flex items-center gap-3">
                        <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode Upload Aktif</p>
                            <p class="text-sm font-semibold text-slate-900">{{ $uploadSchedule->start_date->format('d/m/Y') }} &mdash; {{ $uploadSchedule->end_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    @endif

                    @php
                        // $totalSp2dCount, $reviewedCount, $prosesCount, $belumCount dikirim dari controller (dihitung dari seluruh data sesuai filter)
                    @endphp
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div class="stat-card">
                            <span class="stat-label">Total SP2D</span>
                            <span class="stat-value text-slate-900 text-xl">{{ $totalSp2dCount }}</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-label">Belum Ada SPJ</span>
                            <span class="stat-value text-slate-500 text-xl">{{ $belumCount }}</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-label">Dalam Proses Reviu</span>
                            <span class="stat-value text-amber-600 text-xl">{{ $prosesCount }}</span>
                        </div>
                        <div class="stat-card">
                            <span class="stat-label">Selesai Direviu</span>
                            <span class="stat-value text-emerald-600 text-xl">{{ $reviewedCount }}</span>
                        </div>
                    </div>

                    <div class="card overflow-hidden">
                        <div class="card-header">
                            <div class="flex items-center gap-2.5">
                                <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-brand-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <h2 class="text-base font-semibold text-slate-900">
                                    Daftar SP2D
                                    @if ($selectedOpd)
                                        &mdash; {{ $selectedOpd->nama_opd }}
                                    @endif
                                </h2>
                            </div>
                        </div>

                        <form method="GET" action="{{ route('spj.upload') }}" class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                            @if ($selectedOpd)
                                <input type="hidden" name="opd_id" value="{{ $selectedOpd->id }}">
                            @endif
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3">
                                <div class="lg:col-span-2">
                                    <label class="form-label">Cari Nomor SP2D</label>
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor SP2D..."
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
                                    <select name="bulan" class="form-select w-full" onchange="this.form.submit()">
                                        <option value="">Semua Bulan</option>
                                        @php
                                            $bulanList = [
                                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                                            ];
                                        @endphp
                                        @foreach ($bulanList as $num => $label)
                                            <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Triwulan</label>
                                    <select name="triwulan" class="form-select w-full" onchange="this.form.submit()">
                                        <option value="">Semua Triwulan</option>
                                        @foreach ([1, 2, 3, 4] as $tw)
                                            <option value="{{ $tw }}" {{ (string) request('triwulan') === (string) $tw ? 'selected' : '' }}>Triwulan {{ $tw }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Status SPJ</label>
                                    <select name="status" class="form-select w-full" onchange="this.form.submit()">
                                        <option value="">Semua Status</option>
                                        @php
                                            $statusFilterList = [
                                                'belum' => 'Belum Ada SPJ',
                                                'draft' => 'Draft',
                                                'submitted' => 'Menunggu Reviu',
                                                'in_review' => 'Dalam Proses Reviu',
                                                'reviewed' => 'Selesai Direviu',
                                            ];
                                        @endphp
                                        @foreach ($statusFilterList as $value => $label)
                                            <option value="{{ $value }}" {{ (string) request('status') === (string) $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Tampilkan</label>
                                    <select name="per_page" class="form-select w-full" onchange="this.form.submit()">
                                        @foreach ([10, 20, 50, 100] as $opt)
                                            <option value="{{ $opt }}" {{ (string) $perPage === (string) $opt ? 'selected' : '' }}>{{ $opt }} data</option>
                                        @endforeach
                                        <option value="all" {{ $perPage === 'all' ? 'selected' : '' }}>Semua data</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-3">
                                <button type="submit" class="btn-secondary btn-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                                    Terapkan Filter
                                </button>
                                @if (request()->hasAny(['search', 'tahun', 'bulan', 'triwulan', 'status']))
                                <a href="{{ route('spj.upload', $selectedOpd ? ['opd_id' => $selectedOpd->id] : []) }}" class="text-xs text-slate-500 hover:text-slate-700 font-medium">Reset Filter</a>
                                @endif
                            </div>
                        </form>

                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No SP2D</th>
                                        <th>Tanggal</th>
                                        <th class="text-right">Nilai Total</th>
                                        <th class="text-center">Status SPJ</th>
                                        <th class="text-center">Kelengkapan Akun Belanja</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $currentUser = auth()->user();
                                        $currentUserIsAdmin = $currentUser->hasRole('admin') || $currentUser->hasRole('inspektur');
                                        $currentUserIsIrban = $currentUser->hasRole('irban');
                                        $currentUserAssignedOpdIds = $currentUserIsIrban
                                            ? \App\Models\AuditorOpdAssignment::where('user_id', $currentUser->id)->pluck('opd_id')->all()
                                            : [];
                                    @endphp
                                    @forelse ($sp2ds as $sp2d)
                                        @php
                                            $existingSpj = $sp2d->spj->first();
                                            $sp2dJson = [
                                                'id' => $sp2d->id,
                                                'nomor_sp2d' => $sp2d->nomor_sp2d,
                                                'tanggal' => $sp2d->tanggal->format('d/m/Y'),
                                                'jumlah_total' => $sp2d->jumlah_total,
                                                'budget_codes' => $sp2d->budgetCodes->map(function ($c) {
                                                    return [
                                                        'id' => $c->id,
                                                        'kode_belanja' => $c->kode_belanja,
                                                        'uraian' => $c->uraian,
                                                        'jumlah' => $c->jumlah,
                                                    ];
                                                }),
                                            ];

                                            $statusBadge = [
                                                'draft' => 'badge-slate',
                                                'submitted' => 'badge-blue',
                                                'in_review' => 'badge-yellow',
                                                'reviewed' => 'badge-green',
                                            ];
                                            $statusDot = [
                                                'draft' => 'bg-slate-400',
                                                'submitted' => 'bg-blue-500',
                                                'in_review' => 'bg-amber-500',
                                                'reviewed' => 'bg-emerald-500',
                                            ];
                                            $statusLabel = [
                                                'draft' => 'Draft',
                                                'submitted' => 'Menunggu Reviu',
                                                'in_review' => 'Dalam Proses Reviu',
                                                'reviewed' => 'Selesai Direviu',
                                            ];

                                            $reviewJson = null;
                                            if ($existingSpj) {
                                                $documents = $existingSpj->documents;
                                                $findings = $existingSpj->findings;

                                                $allowManage = $existingSpj->status !== 'reviewed' && (
                                                    $currentUserIsAdmin
                                                    || ($currentUserIsIrban && in_array($sp2d->opd_id, $currentUserAssignedOpdIds, true))
                                                    || $currentUser->opd_id === $sp2d->opd_id
                                                );

                                                $reviewJson = [
                                                    'id' => $existingSpj->id,
                                                    'nomor_sp2d' => $sp2d->nomor_sp2d,
                                                    'tanggal' => $sp2d->tanggal->format('d/m/Y'),
                                                    'jumlah_total' => $sp2d->jumlah_total,
                                                    'status' => $existingSpj->status,
                                                    'allow_manage' => $allowManage,
                                                    'sp2d_scan' => $documents->where('document_type', 'sp2d_scan')->values()->map(fn ($d) => [
                                                        'id' => $d->id,
                                                        'name' => $d->file_name,
                                                        'url' => route('spj.documents.download', $d->id),
                                                    ]),
                                                    'bukti_gabungan' => $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->values()->map(fn ($d) => [
                                                        'id' => $d->id,
                                                        'name' => $d->file_name,
                                                        'url' => route('spj.documents.download', $d->id),
                                                    ]),
                                                    'catatan_gabungan' => optional($findings->firstWhere('sp2d_budget_code_id', null))->description ?? '',
                                                    'status_bukti_gabungan' => optional($findings->firstWhere('sp2d_budget_code_id', null))->status_bukti,
                                                    'budget_codes' => $sp2d->budgetCodes->map(function ($c) use ($documents, $findings) {
                                                        return [
                                                            'id' => $c->id,
                                                            'kode_belanja' => $c->kode_belanja,
                                                            'uraian' => $c->uraian,
                                                            'jumlah' => $c->jumlah,
                                                            'bukti' => $documents->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $c->id)->values()->map(fn ($d) => [
                                                                'id' => $d->id,
                                                                'name' => $d->file_name,
                                                                'url' => route('spj.documents.download', $d->id),
                                                            ]),
                                                            'catatan' => optional($findings->firstWhere('sp2d_budget_code_id', $c->id))->description ?? '',
                                                            'status_bukti' => optional($findings->firstWhere('sp2d_budget_code_id', $c->id))->status_bukti,
                                                        ];
                                                    }),
                                                ];
                                            }

                                            // Rincian status kelengkapan bukti per akun belanja (untuk kolom ringkasan di daftar SP2D).
                                            // Diselaraskan menjadi 4 status yang sama seperti pada cetakan laporan:
                                            // Lengkap, Tidak Lengkap, Belum Ada Bukti, Belum Dibelanjakan.
                                            $documentsForCount = $existingSpj ? $existingSpj->documents : collect();
                                            $findingsForCount = $existingSpj ? $existingSpj->findings : collect();
                                            $hasGabunganBukti = $documentsForCount->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->isNotEmpty();
                                            $findingGabungan = $findingsForCount->firstWhere('sp2d_budget_code_id', null);

                                            $countLengkap = 0;
                                            $countTidakLengkap = 0;
                                            $countBelumAdaBukti = 0;
                                            $countBelumDibelanjakan = 0;

                                            // SP2D tanpa rincian akun belanja tetap dihitung 1 baris berdasarkan
                                            // hasil reviu gabungan, agar konsisten dengan cetakan laporan.
                                            $kodeUntukDihitung = $sp2d->budgetCodes->isNotEmpty() ? $sp2d->budgetCodes : collect([null]);

                                            foreach ($kodeUntukDihitung as $code) {
                                                $finding = ($code ? $findingsForCount->firstWhere('sp2d_budget_code_id', $code->id) : null) ?? $findingGabungan;
                                                $statusBuktiCode = $finding->status_bukti ?? null;

                                                // Dana belum dibelanjakan: tidak perlu bukti, dianggap tuntas.
                                                if ($statusBuktiCode === 'belum_dibelanjakan') {
                                                    $countBelumDibelanjakan++;
                                                    continue;
                                                }

                                                $hasBuktiPerKode = $code ? $documentsForCount->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $code->id)->isNotEmpty() : false;
                                                $hasBukti = $hasBuktiPerKode || $hasGabunganBukti;

                                                if (!$hasBukti) {
                                                    $countBelumAdaBukti++;
                                                    continue;
                                                }

                                                if ($statusBuktiCode === 'lengkap') {
                                                    $countLengkap++;
                                                } elseif ($statusBuktiCode === 'tidak_lengkap') {
                                                    $countTidakLengkap++;
                                                } else {
                                                    // Bukti sudah ada tapi reviewer belum memberi status pasti
                                                    // -> dianggap belum ada bukti yang terkonfirmasi lengkap.
                                                    $countBelumAdaBukti++;
                                                }
                                            }

                                            $totalAkun = $countLengkap + $countTidakLengkap + $countBelumAdaBukti + $countBelumDibelanjakan;
                                        @endphp
                                        <tr>
                                            <td class="font-mono text-xs text-slate-600">{{ $sp2d->nomor_sp2d }}</td>
                                            <td class="text-slate-600">{{ $sp2d->tanggal->format('d/m/Y') }}</td>
                                            <td class="text-right font-medium text-slate-900">Rp {{ number_format($sp2d->jumlah_total, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                @if ($existingSpj)
                                                    <span class="{{ $statusBadge[$existingSpj->status] ?? 'badge-slate' }}">
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDot[$existingSpj->status] ?? 'bg-slate-400' }} mr-1.5"></span>
                                                        {{ $statusLabel[$existingSpj->status] ?? ucfirst(str_replace('_', ' ', $existingSpj->status)) }}
                                                    </span>
                                                @else
                                                    <span class="badge-slate">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                                        Belum ada SPJ
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="inline-flex flex-col items-center gap-1.5 w-36">
                                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden flex">
                                                        @if ($totalAkun > 0)
                                                            @if ($countLengkap > 0)
                                                                <span class="h-full bg-emerald-500" style="width: {{ $countLengkap / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countTidakLengkap > 0)
                                                                <span class="h-full bg-amber-500" style="width: {{ $countTidakLengkap / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countBelumAdaBukti > 0)
                                                                <span class="h-full bg-red-500" style="width: {{ $countBelumAdaBukti / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                            @if ($countBelumDibelanjakan > 0)
                                                                <span class="h-full bg-slate-400" style="width: {{ $countBelumDibelanjakan / $totalAkun * 100 }}%"></span>
                                                            @endif
                                                        @endif
                                                    </div>
                                                    <div class="flex items-center justify-center gap-2 text-[11px] text-slate-500 leading-none">
                                                        <span class="inline-flex items-center gap-1" title="Lengkap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>{{ $countLengkap }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Tidak Lengkap">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>{{ $countTidakLengkap }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Belum Ada Bukti">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>{{ $countBelumAdaBukti }}
                                                        </span>
                                                        <span class="inline-flex items-center gap-1" title="Belum Dibelanjakan">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>{{ $countBelumDibelanjakan }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    @if (!$existingSpj)
                                                        <button type="button"
                                                            onclick='showUploadForm(@json($sp2dJson))'
                                                            class="btn-primary btn-sm">
                                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                            Upload
                                                        </button>
                                                    @else
                                                        @can('review_spj')
                                                            <button type="button"
                                                                onclick='showReviewForm(@json($reviewJson), false)'
                                                                class="btn-secondary btn-sm">
                                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                                Reviu
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                onclick='showReviewForm(@json($reviewJson), true)'
                                                                class="btn-secondary btn-sm">
                                                                Lihat
                                                            </button>
                                                        @endcan
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Tidak ada SP2D yang sesuai dengan filter
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if ($sp2dsPaginator && $sp2dsPaginator->hasPages())
                            <div class="px-6 py-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                                <p class="text-xs text-slate-500">
                                    Menampilkan {{ $sp2dsPaginator->firstItem() }}&ndash;{{ $sp2dsPaginator->lastItem() }} dari {{ $sp2dsPaginator->total() }} data
                                </p>
                                <div>{{ $sp2dsPaginator->links() }}</div>
                            </div>
                        @elseif ($sp2dsPaginator)
                            <div class="px-6 py-4 border-t border-slate-100">
                                <p class="text-xs text-slate-500">Menampilkan seluruh {{ $sp2dsPaginator->total() }} data</p>
                            </div>
                        @else
                            <div class="px-6 py-4 border-t border-slate-100">
                                <p class="text-xs text-slate-500">Menampilkan seluruh {{ $sp2ds->count() }} data</p>
                            </div>
                        @endif
                    </div>
                @endif
            @endif

            <!-- Upload Modal -->
            <div id="uploadModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-start justify-center p-4">
                <div class="bg-white rounded-3xl shadow-card-lg ring-1 ring-black/5 w-full max-w-6xl my-8 max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-brand-950 via-brand-900 to-brand-700 shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 bg-white/10 rounded-xl flex items-center justify-center border border-white/15 shrink-0">
                                <svg class="w-5 h-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-white tracking-tight">Upload SPJ</h3>
                                <p id="modal_subtitle" class="text-xs text-brand-200 mt-0.5 font-mono"></p>
                            </div>
                        </div>
                        <button type="button" onclick="hideUploadForm()" class="w-8 h-8 flex items-center justify-center rounded-lg text-brand-200 hover:text-white hover:bg-white/10 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form id="uploadForm" action="{{ route('spj.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col min-h-0 flex-1">
                        @csrf
                        <input type="hidden" name="sp2d_id" id="modal_sp2d_id">

        <div class="p-6 space-y-6 overflow-y-auto flex-1 min-h-0">
                            <!-- a. Data Detail SP2D + upload scan SP2D (multi kolom) -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-6 h-6 rounded-full bg-brand-700 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                                    <p class="text-sm font-semibold text-slate-800">Data Detail SP2D</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-8 gap-y-3 bg-gradient-to-r from-brand-50 to-white border border-brand-100 rounded-xl px-5 py-3.5 mb-4">
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nomor SP2D</p>
                                        <p id="modal_nomor_sp2d" class="text-sm font-mono font-semibold text-slate-800 break-all"></p>
                                    </div>
                                    <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Tanggal SP2D</p>
                                        <p id="modal_tanggal_sp2d" class="text-sm font-semibold text-slate-800"></p>
                                    </div>
                                    <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                    <div>
                                        <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nilai Total</p>
                                        <p id="modal_nilai_total" class="text-base font-bold text-brand-700"></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="form-label">Upload File Scan SP2D</label>
                                        <label for="sp2d_scan_input" class="flex items-center gap-3 border-2 border-dashed border-brand-200 bg-slate-50/50 rounded-xl px-4 py-3.5 cursor-pointer hover:border-brand-500 hover:bg-brand-50 transition-colors">
                                            <div class="w-9 h-9 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-xs">
                                                <span class="font-semibold text-brand-700">Pilih file</span>
                                                <span class="text-slate-500"> atau seret &mdash; PDF/JPG/PNG, maks 100MB/file</span>
                                            </span>
                                        </label>
                                        <input type="file" name="sp2d_scan[]" id="sp2d_scan_input" multiple required accept=".pdf,.jpg,.jpeg,.png" class="hidden">
                                        <div id="sp2d_scan_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>

                                    <div>
                                        <label class="form-label">Upload File Lainnya <span class="text-slate-400 font-normal normal-case">(Opsional)</span></label>
                                        <label for="dokumen_lainnya_input" class="flex items-center gap-3 border-2 border-dashed border-brand-200 bg-slate-50/50 rounded-xl px-4 py-3.5 cursor-pointer hover:border-brand-500 hover:bg-brand-50 transition-colors">
                                            <div class="w-9 h-9 bg-brand-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-xs">
                                                <span class="font-semibold text-brand-700">Pilih file</span>
                                                <span class="text-slate-500"> atau seret &mdash; PDF/JPG/PNG/XLS, maks 100MB/file</span>
                                            </span>
                                        </label>
                                        <input type="file" name="dokumen_lainnya[]" id="dokumen_lainnya_input" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx,.doc,.docx" class="hidden">
                                        <div id="dokumen_lainnya_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- b. Kode, nama, nilai akun belanja + upload bukti belanja -->
                            <div>
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="w-6 h-6 rounded-full bg-brand-700 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                                    <p class="text-sm font-semibold text-slate-800">Akun Belanja &amp; Bukti Belanja</p>
                                </div>

                                <label class="flex items-start gap-2.5 mb-4 border border-slate-200 rounded-xl px-4 py-3 bg-slate-50/60 cursor-pointer hover:bg-slate-100/60 transition-colors">
                                    <input type="checkbox" id="modal_gabungan_toggle" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                    <span class="text-sm text-slate-700">
                                        Gunakan <strong>1 bukti belanja untuk seluruh akun belanja</strong>
                                        <span class="block text-xs text-slate-400 font-normal mt-0.5">Aktifkan jika bukti belanjanya berupa 1 dokumen gabungan untuk semua akun (misalnya SP2D Gaji/UP). Otomatis aktif untuk SP2D Gaji/UP, namun dapat diubah manual.</span>
                                    </span>
                                </label>

                                <div id="gabunganSection" class="mb-4 hidden grid grid-cols-1 gap-4 items-stretch">
                                    <div id="buktiGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col justify-center">
                                        <label class="form-label">Upload Bukti Belanja <span class="text-slate-400 font-normal normal-case">(Digabung untuk seluruh akun belanja)</span></label>
                                        <label for="bukti_belanja_gabungan_input" class="flex items-center gap-3 border-2 border-dashed border-gold-400 bg-gold-50/60 rounded-xl px-4 py-3.5 cursor-pointer hover:border-gold-500 hover:bg-gold-100/60 transition-colors">
                                            <div class="w-9 h-9 bg-gold-100 rounded-lg flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                            </div>
                                            <span class="text-sm">
                                                <span class="font-semibold text-gold-600">Pilih file</span>
                                                <span class="text-slate-500"> atau seret ke sini &mdash; berlaku untuk seluruh akun belanja</span>
                                            </span>
                                        </label>
                                        <input type="file" name="bukti_belanja_gabungan[]" id="bukti_belanja_gabungan_input" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx" class="hidden">
                                        <div id="bukti_belanja_gabungan_filenames" class="flex flex-wrap gap-2.5 mt-2"></div>
                                    </div>
                                </div>

                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-brand-50/60 border-b border-brand-100">
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider">Kode &amp; Nama Akun</th>
                                                <th class="px-4 py-2.5 text-right text-xs font-semibold text-brand-700 uppercase tracking-wider w-40">Nilai</th>
                                                <th id="buktiBelanjaColHeader" class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-72">Bukti Belanja</th>
                                            </tr>
                                        </thead>
                                        <tbody id="budgetCodesContainer" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 px-6 py-4 bg-slate-50/60 border-t border-slate-100 shrink-0">
                            <button type="button" onclick="hideUploadForm()" class="btn-secondary">Batal</button>
                            <button type="submit" class="btn-primary shadow-card-md">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                Upload SPJ
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Upload Progress Overlay -->
            <div id="uploadProgressOverlay" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm hidden z-[60] flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-card-lg ring-1 ring-black/5 w-full max-w-sm p-6">
                    <p class="text-sm font-semibold text-slate-800 mb-3 text-center">Mengunggah file&hellip;</p>
                    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                        <div id="uploadProgressBar" class="h-full bg-brand-600 transition-all duration-150" style="width: 0%"></div>
                    </div>
                    <p id="uploadProgressPercent" class="text-xs text-slate-500 mt-2 text-center font-mono">0%</p>
                </div>
            </div>

            <!-- Review Modal -->
            <div id="reviewModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-50 flex items-start justify-center p-4">
                <div class="bg-white rounded-3xl shadow-card-lg ring-1 ring-black/5 w-full max-w-4xl my-8 max-h-[90vh] flex flex-col overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-brand-950 via-brand-900 to-brand-700 shrink-0">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 bg-white/10 rounded-xl flex items-center justify-center border border-white/15 shrink-0">
                                <svg class="w-5 h-5 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h3 id="review_modal_title" class="text-base font-bold text-white tracking-tight">Reviu SPJ</h3>
                                <p id="review_modal_subtitle" class="text-xs text-brand-200 mt-0.5 font-mono"></p>
                            </div>
                        </div>
                        <button type="button" onclick="hideReviewForm()" class="w-8 h-8 flex items-center justify-center rounded-lg text-brand-200 hover:text-white hover:bg-white/10 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form id="reviewForm" method="POST" class="flex flex-col min-h-0 flex-1">
                        @csrf
                        <input type="hidden" name="mode_gabungan" id="review_mode_gabungan_input" value="0">

                        <div class="p-6 space-y-6 overflow-y-auto flex-1 min-h-0">
                            <div class="flex flex-wrap items-center gap-x-8 gap-y-3 bg-gradient-to-r from-brand-50 to-white border border-brand-100 rounded-xl px-5 py-3.5">
                                <div>
                                    <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nomor SP2D</p>
                                    <p id="review_nomor_sp2d" class="text-sm font-mono font-semibold text-slate-800 break-all"></p>
                                </div>
                                <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                <div>
                                    <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Tanggal SP2D</p>
                                    <p id="review_tanggal_sp2d" class="text-sm font-semibold text-slate-800"></p>
                                </div>
                                <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                <div>
                                    <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">Nilai Total</p>
                                    <p id="review_nilai_total" class="text-base font-bold text-brand-700"></p>
                                </div>
                                <div class="w-px h-9 bg-brand-100 hidden sm:block"></div>
                                <div id="review_scan_wrapper" class="min-w-[10rem]">
                                    <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider mb-1">File Scan SP2D</p>
                                    <div id="review_scan_files" class="flex flex-wrap gap-2"></div>
                                </div>
                            </div>

                            <label id="review_gabungan_toggle_wrapper" class="flex items-start gap-2.5 border border-slate-200 rounded-xl px-4 py-3 bg-slate-50/60 cursor-pointer hover:bg-slate-100/60 transition-colors">
                                <input type="checkbox" id="review_gabungan_toggle" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500 shrink-0">
                                <span class="text-sm text-slate-700">
                                    Gunakan <strong>1 bukti &amp; status/catatan gabungan</strong> untuk seluruh akun belanja
                                    <span class="block text-xs text-slate-400 font-normal mt-0.5">Aktifkan jika bukti belanjanya berupa 1 dokumen gabungan untuk semua akun (misalnya SP2D Gaji/UP).</span>
                                </span>
                            </label>

                            <div id="reviewGabunganSection" class="hidden grid grid-cols-1 gap-4 items-stretch">
                                <div id="reviewBuktiGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col justify-center">
                                    <label class="form-label">Bukti Belanja <span class="text-slate-400 font-normal normal-case">(Digabung untuk seluruh akun belanja)</span></label>
                                    <div id="review_bukti_gabungan_files" class="flex flex-wrap gap-2"></div>
                                </div>
                                <div id="reviewStatusCatatanGabunganCol" class="hidden border border-slate-200 rounded-xl p-4 bg-slate-50/50 flex flex-col">
                                    <label class="form-label">Status Kelengkapan Bukti</label>
                                    <div id="review_status_bukti_gabungan_wrapper" class="mb-3"></div>
                                    <label for="review_catatan_gabungan" class="form-label">Catatan Reviu <span class="text-slate-400 font-normal normal-case">(Sekali untuk seluruh akun belanja)</span></label>
                                    <textarea name="catatan_reviu_gabungan" id="review_catatan_gabungan" rows="3" placeholder="Catatan reviu untuk SPJ ini"
                                        class="form-input text-sm w-full resize-none flex-1"></textarea>
                                </div>
                            </div>

                            <div>
                                <div class="border border-slate-200 rounded-xl overflow-x-auto">
                                    <table class="w-full text-sm min-w-[760px]">
                                        <thead>
                                            <tr class="bg-brand-50/60 border-b border-brand-100">
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider">Kode &amp; Nama Akun</th>
                                                <th class="px-4 py-2.5 text-right text-xs font-semibold text-brand-700 uppercase tracking-wider w-28">Nilai</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-40">Bukti Belanja</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-48">Status</th>
                                                <th class="px-4 py-2.5 text-left text-xs font-semibold text-brand-700 uppercase tracking-wider w-56">Catatan Reviu</th>
                                            </tr>
                                        </thead>
                                        <tbody id="reviewBudgetCodesContainer" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div id="review_status_wrapper">
                                <label class="form-label">Status Reviu</label>
                                <select name="status" id="review_status" class="form-select w-full sm:w-64">
                                    <option value="in_review">Dalam Proses Reviu</option>
                                    <option value="reviewed">Selesai Direviu</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end gap-3 px-6 py-4 bg-slate-50/60 border-t border-slate-100 shrink-0">
                            <button type="button" onclick="hideReviewForm()" class="btn-secondary">Tutup</button>
                            <button type="submit" id="review_submit_btn" class="btn-primary shadow-card-md">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Simpan Reviu
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Peringatan: status reviu belum diberikan. Memakai inline style z-index (bukan hanya class z-[60])
                 agar tetap tampil di atas modal Reviu meski aset CSS belum di-build ulang. -->
            <div id="statusRequiredModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4" style="z-index: 9999;">
                <div class="bg-white rounded-2xl shadow-card-lg ring-1 ring-black/5 w-full max-w-sm overflow-hidden">
                    <div class="px-6 pt-6 pb-4 text-center">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-amber-50 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Status Belum Diberikan</h3>
                        <p class="text-sm text-slate-500 mt-1.5">Mohon pilih status kelengkapan bukti untuk setiap akun belanja sebelum menyimpan reviu.</p>
                    </div>
                    <div class="flex justify-center px-6 pb-6">
                        <button type="button" onclick="document.getElementById('statusRequiredModal').classList.add('hidden')" class="btn-primary shadow-card-md">Mengerti</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    function statusPickerHtml(inputName, hasBukti, currentStatus, readonly) {
        const isLengkap = currentStatus === 'lengkap';
        const isTidak = currentStatus === 'tidak_lengkap';
        const isBelumBelanja = currentStatus === 'belum_dibelanjakan';
        const isBelumAdaBukti = currentStatus === 'belum_ada_bukti';
        // Aturan status reviu:
        // - "Lengkap"/"Tidak Lengkap" hanya bisa dipilih jika bukti SUDAH terupload.
        // - "Belum Dibelanjakan"/"Belum Ada Bukti" hanya bisa dipilih jika bukti BELUM terupload
        //   (dana belum dibelanjakan = tidak perlu bukti, belum ada bukti = seharusnya ada tapi belum diunggah).
        const buktiDisabled = readonly || !hasBukti;
        const buktiExtraClass = !hasBukti ? 'opacity-40 cursor-not-allowed' : '';
        const buktiTitle = !hasBukti ? 'title="Perlu bukti terupload untuk memilih status ini"' : '';
        const belumDisabled = readonly || hasBukti;
        const belumExtraClass = hasBukti ? 'opacity-40 cursor-not-allowed' : '';
        const belumTitle = hasBukti ? 'title="Hanya bisa dipilih jika belum ada bukti terupload"' : '';
        return `<div class="grid grid-cols-2 gap-1.5 status-picker">
            <button type="button" ${buktiDisabled ? 'disabled' : ''} data-value="lengkap" ${buktiTitle} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${buktiExtraClass} ${isLengkap ? 'bg-emerald-50 text-emerald-700 border-emerald-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Lengkap</button>
            <button type="button" ${buktiDisabled ? 'disabled' : ''} data-value="tidak_lengkap" ${buktiTitle} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${buktiExtraClass} ${isTidak ? 'bg-red-50 text-red-700 border-red-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Tidak Lengkap</button>
            <button type="button" ${belumDisabled ? 'disabled' : ''} data-value="belum_dibelanjakan" ${belumTitle || 'title="Dana akun ini belum dibelanjakan, tidak perlu bukti"'} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${belumExtraClass} ${isBelumBelanja ? 'bg-indigo-50 text-indigo-700 border-indigo-300' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Belum Dibelanjakan</button>
            <button type="button" ${belumDisabled ? 'disabled' : ''} data-value="belum_ada_bukti" ${belumTitle || 'title="Bukti belanja untuk akun ini belum diunggah"'} class="status-btn w-full text-center px-2 py-1.5 rounded-lg text-[11px] font-semibold border transition-colors leading-tight ${belumExtraClass} ${isBelumAdaBukti ? 'bg-slate-200 text-slate-700 border-slate-400' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'}">Belum Ada Bukti</button>
            <input type="hidden" name="${inputName}" value="${currentStatus || ''}">
        </div>`;
    }

    function bindStatusPicker(container) {
        const picker = container.querySelector('.status-picker');
        if (!picker) return;
        const hiddenInput = picker.querySelector('input[type=hidden]');
        const buttons = picker.querySelectorAll('.status-btn');
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.disabled) return;
                hiddenInput.value = btn.dataset.value;
                buttons.forEach(function (b) {
                    b.classList.remove('bg-emerald-50', 'text-emerald-700', 'border-emerald-300', 'bg-red-50', 'text-red-700', 'border-red-300', 'bg-indigo-50', 'text-indigo-700', 'border-indigo-300', 'bg-slate-200', 'text-slate-700', 'border-slate-400', 'bg-white', 'text-slate-500', 'border-slate-200', 'hover:bg-slate-50');
                    if (b === btn && b.dataset.value === 'lengkap') {
                        b.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-300');
                    } else if (b === btn && b.dataset.value === 'tidak_lengkap') {
                        b.classList.add('bg-red-50', 'text-red-700', 'border-red-300');
                    } else if (b === btn && b.dataset.value === 'belum_dibelanjakan') {
                        b.classList.add('bg-indigo-50', 'text-indigo-700', 'border-indigo-300');
                    } else if (b === btn && b.dataset.value === 'belum_ada_bukti') {
                        b.classList.add('bg-slate-200', 'text-slate-700', 'border-slate-400');
                    } else {
                        b.classList.add('bg-white', 'text-slate-500', 'border-slate-200', 'hover:bg-slate-50');
                    }
                });
            });
        });
    }

    // Render daftar nama file terpilih sebagai chip dengan tanda silang di pojok
    // kanan atas untuk menghapus file tersebut sebelum diupload (antisipasi
    // salah pilih file atau perubahan dokumen sebelum submit).
    function renderFileChips(inputEl, containerEl) {
        const files = Array.from(inputEl.files || []);
        if (!files.length) {
            containerEl.innerHTML = '';
            return;
        }
        containerEl.innerHTML = files.map(function (file, idx) {
            return `<span class="relative inline-flex items-center bg-white border border-slate-200 rounded-lg pl-2.5 pr-2 py-1.5 mt-2 mr-1.5 shadow-sm max-w-[12rem]">
                <span class="text-xs text-slate-700 truncate">${file.name}</span>
                <button type="button" data-idx="${idx}" title="Hapus file" class="remove-file-btn absolute -top-2 -right-2 w-5 h-5 flex items-center justify-center rounded-full bg-red-500 border-2 border-white text-white shadow hover:bg-red-600 transition-colors z-10">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </span>`;
        }).join('');

        containerEl.querySelectorAll('.remove-file-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const idx = parseInt(btn.dataset.idx, 10);
                const dt = new DataTransfer();
                Array.from(inputEl.files).forEach(function (file, i) {
                    if (i !== idx) dt.items.add(file);
                });
                inputEl.files = dt.files;
                renderFileChips(inputEl, containerEl);
            });
        });
    }

    let currentUploadSp2d = null;

    function showUploadForm(sp2d) {
        currentUploadSp2d = sp2d;

        document.getElementById('modal_sp2d_id').value = sp2d.id;
        document.getElementById('modal_nomor_sp2d').textContent = sp2d.nomor_sp2d;
        document.getElementById('modal_tanggal_sp2d').textContent = sp2d.tanggal;
        document.getElementById('modal_nilai_total').textContent = 'Rp ' + Number(sp2d.jumlah_total).toLocaleString('id-ID');
        document.getElementById('modal_subtitle').textContent = sp2d.nomor_sp2d;

        const scanInput = document.getElementById('sp2d_scan_input');
        scanInput.value = '';
        const scanFilenamesEl = document.getElementById('sp2d_scan_filenames');
        scanFilenamesEl.innerHTML = '';
        scanInput.onchange = function () {
            renderFileChips(scanInput, scanFilenamesEl);
        };

        const lainnyaInput = document.getElementById('dokumen_lainnya_input');
        lainnyaInput.value = '';
        const lainnyaFilenamesEl = document.getElementById('dokumen_lainnya_filenames');
        lainnyaFilenamesEl.innerHTML = '';
        lainnyaInput.onchange = function () {
            renderFileChips(lainnyaInput, lainnyaFilenamesEl);
        };

        // SP2D dengan LS-GAJI/UP secara default diupload sebagai satu bukti belanja
        // gabungan, namun petugas OPD tetap dapat mengubah pilihan ini secara manual
        // melalui toggle "Gunakan 1 bukti belanja untuk seluruh akun belanja" — ada
        // kasus lain (mis. TU) yang buktinya juga hanya 1 dokumen untuk semua akun.
        const nomorSp2d = sp2d.nomor_sp2d || '';
        const isBuktiGabunganDefault = nomorSp2d.includes('SP2D/LS-GAJI') || nomorSp2d.includes('SP2D/UP');

        const gabunganToggle = document.getElementById('modal_gabungan_toggle');
        gabunganToggle.checked = isBuktiGabunganDefault;
        gabunganToggle.onchange = function () {
            renderBuktiBelanjaSection(currentUploadSp2d, gabunganToggle.checked);
        };

        renderBuktiBelanjaSection(sp2d, isBuktiGabunganDefault);

        document.getElementById('uploadModal').classList.remove('hidden');
    }

    // Menampilkan/menyusun ulang bagian upload bukti belanja sesuai mode yang
    // dipilih: 1 bukti gabungan untuk seluruh akun belanja, atau bukti per akun
    // belanja. Dipanggil saat modal dibuka maupun saat toggle diubah manual.
    function renderBuktiBelanjaSection(sp2d, isBuktiGabungan) {
        const gabunganSection = document.getElementById('gabunganSection');
        const buktiGabunganCol = document.getElementById('buktiGabunganCol');
        const gabunganInput = document.getElementById('bukti_belanja_gabungan_input');
        const gabunganFilenamesEl = document.getElementById('bukti_belanja_gabungan_filenames');

        // Kosongkan pilihan file sebelumnya setiap kali mode berganti agar tidak
        // ada file "tersembunyi" yang ikut terkirim dari mode yang tidak aktif.
        gabunganInput.value = '';
        gabunganFilenamesEl.innerHTML = '';
        gabunganInput.required = false;

        gabunganSection.classList.toggle('hidden', !isBuktiGabungan);
        buktiGabunganCol.classList.toggle('hidden', !isBuktiGabungan);

        if (isBuktiGabungan) {
            gabunganInput.onchange = function () {
                renderFileChips(gabunganInput, gabunganFilenamesEl);
            };
        }

        const container = document.getElementById('budgetCodesContainer');
        container.innerHTML = '';

        (sp2d.budget_codes || []).forEach(function (code) {
            const row = document.createElement('tr');
            const buktiCell = isBuktiGabungan
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top">
                    <label class="btn-secondary btn-sm cursor-pointer inline-flex">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        Pilih File
                        <input type="file" name="bukti_belanja[${code.id}][]" multiple accept=".pdf,.jpg,.jpeg,.png,.xls,.xlsx" class="hidden">
                    </label>
                    <div class="flex flex-wrap gap-2.5 mt-2 file-names"></div>
                </td>`;
            row.innerHTML = `
                <td class="px-4 py-3 align-top">
                    <p class="font-semibold text-slate-900 font-mono text-xs">${code.kode_belanja}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${code.uraian}</p>
                </td>
                <td class="px-4 py-3 align-top text-right font-medium text-slate-900 whitespace-nowrap">
                    Rp ${Number(code.jumlah).toLocaleString('id-ID')}
                </td>
                ${buktiCell}
            `;
            if (!isBuktiGabungan) {
                const fileInput = row.querySelector('input[type=file]');
                const nameLabel = row.querySelector('.file-names');
                fileInput.addEventListener('change', function () {
                    renderFileChips(fileInput, nameLabel);
                });
            }
            container.appendChild(row);
        });
    }

    function hideUploadForm() {
        document.getElementById('uploadModal').classList.add('hidden');
    }

    // Upload SPJ dikirim lewat XMLHttpRequest (bukan submit form biasa) supaya
    // progres unggah file dapat dipantau & ditampilkan di tengah layar, lalu
    // otomatis hilang setelah proses upload selesai.
    document.getElementById('uploadForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const overlay = document.getElementById('uploadProgressOverlay');
        const bar = document.getElementById('uploadProgressBar');
        const percentText = document.getElementById('uploadProgressPercent');

        bar.style.width = '0%';
        percentText.textContent = '0%';
        overlay.classList.remove('hidden');

        const xhr = new XMLHttpRequest();
        xhr.open(form.method, form.action, true);

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                bar.style.width = percent + '%';
                percentText.textContent = percent + '%';
            }
        };

        xhr.onload = function () {
            overlay.classList.add('hidden');

            if (xhr.responseURL) {
                history.replaceState(null, '', xhr.responseURL);
            }

            document.open();
            document.write(xhr.responseText);
            document.close();
        };

        xhr.onerror = function () {
            overlay.classList.add('hidden');
            alert('Gagal mengunggah file. Silakan coba lagi.');
        };

        xhr.send(new FormData(form));
    });

    function fileChips(files, allowManage) {
        if (!files || !files.length) {
            return '<span class="text-xs text-slate-400 italic">Belum ada file</span>';
        }
        return files.map(function (f) {
            const deleteBtn = allowManage
                ? `<button type="button" onclick="manageDocDelete(${f.id})" title="Hapus file ini"
                    class="w-4 h-4 flex items-center justify-center rounded-full bg-red-500 text-white hover:bg-red-600 transition-colors shrink-0">
                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>`
                : '';
            return `<span class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-700 bg-brand-50 border border-brand-100 rounded-lg pl-2.5 pr-1.5 py-1.5">
                <a href="${f.url}" target="_blank" class="inline-flex items-center gap-1.5 hover:text-brand-900">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    ${f.name}
                </a>
                ${deleteBtn}
            </span>`;
        }).join('');
    }

    function addFileButton(spjId, fieldName) {
        return `<label class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 border border-dashed border-brand-300 rounded-lg px-2.5 py-1.5 cursor-pointer hover:bg-brand-50 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Tambah
            <input type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" onchange="manageDocUpload(${spjId}, '${fieldName}', this)">
        </label>`;
    }

    function manageDocDelete(documentId) {
        if (!confirm('Hapus file ini? Gunakan tombol Tambah untuk mengunggah file penggantinya.')) {
            return;
        }
        fetch('/spj/documents/' + documentId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        }).then(function (res) {
            if (!res.ok) {
                return res.json().then(function (data) { throw new Error(data.message || 'Gagal menghapus file.'); });
            }
            location.reload();
        }).catch(function (err) {
            alert(err.message || 'Gagal menghapus file.');
        });
    }

    function manageDocUpload(spjId, fieldName, inputEl) {
        if (!inputEl.files || !inputEl.files.length) {
            return;
        }
        const formData = new FormData();
        formData.append(fieldName, inputEl.files[0]);
        fetch('/spj/' + spjId + '/documents', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData,
        }).then(function (res) {
            if (!res.ok) {
                return res.json().then(function (data) { throw new Error(data.message || 'Gagal mengupload file.'); });
            }
            location.reload();
        }).catch(function (err) {
            alert(err.message || 'Gagal mengupload file.');
            inputEl.value = '';
        });
    }

    let currentReviewSpj = null;

    function showReviewForm(spj, readonly) {
        currentReviewSpj = spj;

        document.getElementById('reviewForm').action = '{{ url("/spj") }}/' + spj.id + '/review';
        document.getElementById('review_modal_title').textContent = readonly ? 'Lihat SPJ' : 'Reviu SPJ';
        document.getElementById('review_modal_subtitle').textContent = spj.nomor_sp2d;
        document.getElementById('review_nomor_sp2d').textContent = spj.nomor_sp2d;
        document.getElementById('review_tanggal_sp2d').textContent = spj.tanggal;
        document.getElementById('review_nilai_total').textContent = 'Rp ' + Number(spj.jumlah_total).toLocaleString('id-ID');
        document.getElementById('review_scan_files').innerHTML = fileChips(spj.sp2d_scan, spj.allow_manage)
            + (spj.allow_manage ? addFileButton(spj.id, 'sp2d_scan[]') : '');

        const statusSelect = document.getElementById('review_status');
        statusSelect.value = (spj.status === 'reviewed') ? 'reviewed' : 'in_review';
        statusSelect.disabled = readonly;
        document.getElementById('review_status_wrapper').classList.toggle('hidden', readonly);
        document.getElementById('review_submit_btn').classList.toggle('hidden', readonly);

        // Default mode gabungan mengikuti bukti yang sudah tersimpan (jika sudah ada
        // bukti gabungan, berarti memang diupload gabungan), dengan fallback ke pola
        // nomor SP2D LS-GAJI/UP untuk SPJ yang belum ada buktinya sama sekali. Pemeriksa
        // tetap dapat mengubah pilihan ini secara manual melalui toggle di bawah.
        const spjNomorSp2d = spj.nomor_sp2d || '';
        const hasGabunganDocs = spj.bukti_gabungan && spj.bukti_gabungan.length > 0;
        const isBuktiGabunganDefault = hasGabunganDocs
            || spjNomorSp2d.includes('SP2D/LS-GAJI')
            || spjNomorSp2d.includes('SP2D/UP');

        const gabunganToggle = document.getElementById('review_gabungan_toggle');
        const gabunganToggleWrapper = document.getElementById('review_gabungan_toggle_wrapper');
        const modeGabunganInput = document.getElementById('review_mode_gabungan_input');

        gabunganToggle.checked = isBuktiGabunganDefault;
        gabunganToggle.disabled = readonly;
        gabunganToggleWrapper.classList.toggle('hidden', readonly && !isBuktiGabunganDefault);
        modeGabunganInput.value = isBuktiGabunganDefault ? '1' : '0';

        gabunganToggle.onchange = function () {
            modeGabunganInput.value = gabunganToggle.checked ? '1' : '0';
            renderReviewGabunganSection(currentReviewSpj, gabunganToggle.checked, readonly);
        };

        const catatanGabungan = document.getElementById('review_catatan_gabungan');
        catatanGabungan.value = spj.catatan_gabungan || '';
        catatanGabungan.readOnly = readonly;

        renderReviewGabunganSection(spj, isBuktiGabunganDefault, readonly);

        document.getElementById('reviewModal').classList.remove('hidden');
    }

    // Menyusun ulang bagian bukti/status/catatan gabungan & tabel per akun belanja
    // sesuai mode yang dipilih pemeriksa (gabungan atau per akun belanja). Bukti
    // yang benar-benar sudah terupload per akun belanja tidak pernah disembunyikan,
    // meski toggle gabungan sedang aktif, agar tidak ada bukti yang tampak hilang.
    function renderReviewGabunganSection(spj, isBuktiGabungan, readonly) {
        const gabunganSection = document.getElementById('reviewGabunganSection');
        const buktiGabunganCol = document.getElementById('reviewBuktiGabunganCol');
        const statusCatatanGabunganCol = document.getElementById('reviewStatusCatatanGabunganCol');
        const hasGabunganDocs = spj.bukti_gabungan && spj.bukti_gabungan.length > 0;

        gabunganSection.classList.toggle('hidden', !isBuktiGabungan);
        gabunganSection.classList.toggle('md:grid-cols-2', isBuktiGabungan);
        buktiGabunganCol.classList.toggle('hidden', !isBuktiGabungan);
        statusCatatanGabunganCol.classList.toggle('hidden', !isBuktiGabungan);

        if (isBuktiGabungan) {
            document.getElementById('review_bukti_gabungan_files').innerHTML = fileChips(spj.bukti_gabungan, spj.allow_manage)
                + (spj.allow_manage ? addFileButton(spj.id, 'bukti_belanja_gabungan[]') : '');

            const statusGabunganWrapperEl = document.getElementById('review_status_bukti_gabungan_wrapper');
            statusGabunganWrapperEl.innerHTML = statusPickerHtml('status_bukti_gabungan', hasGabunganDocs, spj.status_bukti_gabungan, readonly);
            bindStatusPicker(statusGabunganWrapperEl);
        }

        const container = document.getElementById('reviewBudgetCodesContainer');
        container.innerHTML = '';

        (spj.budget_codes || []).forEach(function (code) {
            const row = document.createElement('tr');
            const rowHasOwnBukti = code.bukti && code.bukti.length > 0;
            const showGabunganCell = isBuktiGabungan && !rowHasOwnBukti;
            const buktiCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top"><div class="flex flex-wrap items-center gap-1.5">${fileChips(code.bukti, spj.allow_manage)}${spj.allow_manage ? addFileButton(spj.id, 'bukti_belanja[' + code.id + '][]') : ''}</div></td>`;
            const hasBukti = showGabunganCell ? hasGabunganDocs : rowHasOwnBukti;
            const statusCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top">${statusPickerHtml('status_bukti[' + code.id + ']', hasBukti, code.status_bukti, readonly)}</td>`;
            const catatanCell = showGabunganCell
                ? `<td class="px-4 py-3 align-top text-xs text-slate-400 italic">Digabung di atas</td>`
                : `<td class="px-4 py-3 align-top">
                    <textarea name="catatan_reviu[${code.id}]" rows="2" placeholder="Catatan reviu untuk akun ini"
                        class="form-input text-xs w-full resize-none" ${readonly ? 'readonly' : ''}>${code.catatan || ''}</textarea>
                </td>`;
            row.innerHTML = `
                <td class="px-4 py-3 align-top">
                    <p class="font-semibold text-slate-900 font-mono text-xs">${code.kode_belanja}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${code.uraian}</p>
                </td>
                <td class="px-4 py-3 align-top text-right font-medium text-slate-900 whitespace-nowrap">
                    Rp ${Number(code.jumlah).toLocaleString('id-ID')}
                </td>
                ${buktiCell}
                ${statusCell}
                ${catatanCell}
            `;
            container.appendChild(row);
            bindStatusPicker(row);
        });
    }

    function hideReviewForm() {
        document.getElementById('reviewModal').classList.add('hidden');
    }

    // Wajibkan pemeriksa memilih status kelengkapan bukti (Lengkap / Tidak
    // Lengkap / Belum Dibelanjakan / Belum Ada Bukti) untuk setiap akun
    // belanja (atau status gabungan jika mode gabungan aktif) sebelum reviu
    // dapat disimpan. Hanya status-picker yang benar-benar tampil di form
    // (tidak disembunyikan) yang divalidasi.
    document.getElementById('reviewForm').addEventListener('submit', function (e) {
        const pickers = this.querySelectorAll('.status-picker');
        let hasEmptyStatus = false;

        pickers.forEach(function (picker) {
            if (picker.closest('.hidden')) {
                return;
            }
            const hiddenInput = picker.querySelector('input[type=hidden]');
            if (!hiddenInput || !hiddenInput.value) {
                hasEmptyStatus = true;
            }
        });

        if (hasEmptyStatus) {
            e.preventDefault();
            document.getElementById('statusRequiredModal').classList.remove('hidden');
        }
    });
    </script>
    @endpush
</x-app-layout>
