<?php

namespace App\Http\Controllers\Spj;

use App\Http\Controllers\Controller;
use App\Models\AuditorOpdAssignment;
use App\Models\Opd;
use App\Models\Schedule;
use App\Models\ReviewGuide;
use App\Models\Sp2d;
use App\Models\Sp2dBudgetCode;
use App\Models\Spj;
use App\Models\SpjDocument;
use App\Services\ExternalBackup;
use App\Models\SpjFinding;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SpjController extends Controller
{
    public function upload(Request $request)
    {
        $user = auth()->user();
        $opdId = $user->opd_id;
        $isAdminInspektorat = $user->canViewAllOpds();
        $isIrban = $user->isIrbanLike();
        $showIrbanFilter = $user->hasRole('admin') || ($isAdminInspektorat && $request->filled('irban_id'));
        $irbanUsers = $showIrbanFilter ? User::role('irban')->orderBy('jabatan')->orderBy('name')->get(['id', 'name', 'jabatan']) : collect();
        if ($showIrbanFilter && $request->filled('irban_id')) {
            $request->validate(['irban_id' => 'integer']);
            abort_unless($irbanUsers->contains('id', (int) $request->input('irban_id')), 422, 'Irban tidak valid.');
        }

        $assignedOpdIds = [];
        if ($isIrban) {
            $assignedOpdIds = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())->pluck('opd_id')->toArray();
        }

        // Menu ini merangkap proses upload SPJ sekaligus penulisan catatan reviu
        $showOpdFilter = $isAdminInspektorat || $isIrban;

        // Tahap 1: bagi admin/inspektur/irban, tampilkan ringkasan per OPD terlebih dahulu
        // (Nama OPD, Total Anggaran, Persentase kelengkapan bukti, tombol Detail)
        if ($showOpdFilter && !$request->filled('opd_id')) {
            return $this->renderOpdSummary($request, $isAdminInspektorat, $assignedOpdIds)
                ->with(compact('showIrbanFilter', 'irbanUsers'));
        }

        // Tahap 2: daftar SP2D lengkap dengan tombol Upload & Reviu untuk satu OPD
        return $this->renderSp2dList($request, $user, $isAdminInspektorat, $isIrban, $assignedOpdIds, $opdId, $showOpdFilter)
            ->with(compact('showIrbanFilter', 'irbanUsers'));
    }

    protected function renderOpdSummary(Request $request, bool $isAdminInspektorat, array $assignedOpdIds)
    {
        $opdQuery = Opd::includedInProgress();
        if (!$isAdminInspektorat) {
            $opdQuery->whereIn('id', $assignedOpdIds);
        }

        if ($isAdminInspektorat && $request->filled('irban_id')) {
            $opdQuery->whereIn('id', AuditorOpdAssignment::where('user_id', $request->input('irban_id'))->select('opd_id'));
        }

        if ($request->filled('search')) {
            $opdQuery->where('nama_opd', 'like', '%' . $request->input('search') . '%');
        }

        $opds = $opdQuery->orderBy('nama_opd')->get();
        $opdIds = $opds->pluck('id')->all();

        $progressService = app(SpjProgressService::class);
        $statsByOpd = $progressService->aggregateByOpd($opdIds);

        $opdSummaries = $opds->map(function ($opd) use ($statsByOpd, $progressService) {
            $s = $statsByOpd[$opd->id] ?? $progressService->emptyOpdStats();
            $persentase = $s['total_akun'] > 0
                ? round(($s['akun_dengan_bukti'] / $s['total_akun']) * 100, 1)
                : 0;

            return (object) [
                'opd' => $opd,
                'total_sp2d' => $s['total_sp2d'],
                'total_anggaran' => $s['total_anggaran'],
                'total_akun' => $s['total_akun'],
                'akun_dengan_bukti' => $s['akun_dengan_bukti'],
                'akun_lengkap' => $s['akun_lengkap'],
                'akun_perlu_perbaikan' => $s['akun_tidak_lengkap'],
                'akun_belum_dinilai' => $s['akun_belum_dinilai'],
                'akun_tidak_ada_bukti' => $s['akun_belum_ada_bukti'],
                'anggaran_lengkap' => $s['anggaran_lengkap'] + $s['anggaran_belum_dibelanjakan'],
                'anggaran_perlu_perbaikan' => $s['anggaran_perlu_perbaikan'],
                'anggaran_belum_dinilai' => $s['anggaran_belum_dinilai'],
                'anggaran_tidak_ada_bukti' => $s['anggaran_belum_ada_bukti'],
                'persentase' => $persentase,
            ];
        });

        $sortDirection = $request->input('sort_kelengkapan');
        if (!in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = null;
        }
        if ($sortDirection !== null) {
            $opdSummaries = $opdSummaries
                ->sortBy('persentase', SORT_NUMERIC, $sortDirection === 'desc')
                ->values();
        }

        $totalAnggaranSemua = $opdSummaries->sum('total_anggaran');
        $totalSp2dSemua = $opdSummaries->sum('total_sp2d');
        $rataPersentase = $opdSummaries->count() > 0 ? round($opdSummaries->avg('persentase'), 1) : 0;

        return view('spj.upload', [
            'mode' => 'opd_list',
            'sortDirection' => $sortDirection,
            'opdSummaries' => $opdSummaries,
            'totalAnggaranSemua' => $totalAnggaranSemua,
            'totalSp2dSemua' => $totalSp2dSemua,
            'rataPersentase' => $rataPersentase,
        ]);
    }

    protected function hitungKelengkapanBukti(array $sp2dIds): array
    {
        $totalAkun = Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds ?: [0])->count();

        $budgetCodeIdsWithBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNotNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds ?: [0])
            ->distinct()
            ->pluck('spj_documents.sp2d_budget_code_id')
            ->all();

        $sp2dIdsWithGabunganBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds ?: [0])
            ->distinct()
            ->pluck('spj.sp2d_id')
            ->all();

        // Akun belanja yang dinilai "belum dibelanjakan" oleh pemeriksa dianggap
        // tuntas walau tanpa bukti upload (memang tidak ada yang perlu diunggah).
        $budgetCodeIdsBelumDibelanjakan = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->where('spj_findings.status_bukti', 'belum_dibelanjakan')
            ->whereNotNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds ?: [0])
            ->distinct()
            ->pluck('spj_findings.sp2d_budget_code_id')
            ->all();

        $sp2dIdsWithGabunganBelumDibelanjakan = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->where('spj_findings.status_bukti', 'belum_dibelanjakan')
            ->whereNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds ?: [0])
            ->distinct()
            ->pluck('spj.sp2d_id')
            ->all();

        $akunDenganBukti = Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds ?: [0])
            ->where(function ($q) use ($budgetCodeIdsWithBukti, $sp2dIdsWithGabunganBukti, $budgetCodeIdsBelumDibelanjakan, $sp2dIdsWithGabunganBelumDibelanjakan) {
                $q->whereIn('id', $budgetCodeIdsWithBukti ?: [0])
                  ->orWhereIn('sp2d_id', $sp2dIdsWithGabunganBukti ?: [0])
                  ->orWhereIn('id', $budgetCodeIdsBelumDibelanjakan ?: [0])
                  ->orWhereIn('sp2d_id', $sp2dIdsWithGabunganBelumDibelanjakan ?: [0]);
            })
            ->count();

        $persentase = $totalAkun > 0 ? round(($akunDenganBukti / $totalAkun) * 100, 1) : 0;

        return [$totalAkun, $akunDenganBukti, $persentase];
    }

    protected function renderSp2dList(Request $request, $user, bool $isAdminInspektorat, bool $isIrban, array $assignedOpdIds, ?int $opdId, bool $showOpdFilter)
    {
        // Check if there's an active upload schedule
        $uploadSchedule = Schedule::where('type', 'upload_period')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        // Get SP2Ds (satu baris per SP2D), dibatasi ke OPD milik user (opd_admin/kepala_opd)
        // atau ke wilayah kerja user (irban), kecuali admin/inspektur yang dapat melihat & memfilter seluruh dinas
        $sp2dQuery = Sp2d::with(['opd', 'budgetCodes', 'spj.documents', 'spj.findings']);

        $selectedOpd = null;

        if ($isAdminInspektorat && $request->filled('irban_id')) {
            $sp2dQuery->whereIn('opd_id', AuditorOpdAssignment::where('user_id', $request->input('irban_id'))->select('opd_id'));
        }

        if ($isAdminInspektorat) {
            if ($request->filled('opd_id')) {
                $sp2dQuery->where('opd_id', $request->input('opd_id'));
                $selectedOpd = Opd::find($request->input('opd_id'));
            }
        } elseif ($isIrban) {
            $sp2dQuery->whereIn('opd_id', $assignedOpdIds);
            if ($request->filled('opd_id') && in_array((int) $request->input('opd_id'), $assignedOpdIds, true)) {
                $sp2dQuery->where('opd_id', $request->input('opd_id'));
                $selectedOpd = Opd::find($request->input('opd_id'));
            }
        } else {
            $sp2dQuery->where('opd_id', $opdId);
            $selectedOpd = Opd::find($opdId);
        }

        if ($request->filled('search')) {
            $sp2dQuery->where('nomor_sp2d', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('tahun')) {
            $sp2dQuery->where('tahun', (int) $request->input('tahun'));
        }

        if ($request->filled('bulan')) {
            if ($request->filled('tahun')) {
                $start = sprintf('%04d-%02d-01', (int) $request->input('tahun'), (int) $request->input('bulan'));
                $end = date('Y-m-t', strtotime($start));
                $sp2dQuery->whereBetween('tanggal', [$start, $end]);
            } else {
                $sp2dQuery->whereMonth('tanggal', $request->input('bulan'));
            }
        }

        if ($request->filled('triwulan')) {
            $sp2dQuery->where('triwulan', $request->input('triwulan'));
        }

        // Hitung statistik SEBELUM filter status diterapkan agar ringkasan KPI & progres
        // tetap akurat menampilkan keseluruhan SP2D pada OPD/periode terpilih.
        $statsBase = (clone $sp2dQuery)->setEagerLoads([]);
        $totalSp2dCount = (clone $statsBase)->count();
        $reviewedCount = (clone $statsBase)->whereHas('spj', fn ($q) => $q->where('status', 'reviewed'))->count();
        $prosesCount = (clone $statsBase)
            ->whereHas('spj', fn ($q) => $q->whereIn('status', ['submitted', 'in_review']))
            ->whereDoesntHave('spj', fn ($q) => $q->where('status', 'reviewed'))
            ->count();
        $belumCount = (clone $statsBase)->whereDoesntHave('spj')->count();

        if ($request->filled('status')) {
            $statusFilter = $request->input('status');

            if ($statusFilter === 'belum') {
                $sp2dQuery->whereDoesntHave('spj');
            } elseif (in_array($statusFilter, ['draft', 'submitted', 'in_review', 'reviewed'], true)) {
                $sp2dQuery->whereHas('spj', function ($q) use ($statusFilter) {
                    $q->where('status', $statusFilter);
                });
            }
        }

        $sp2dQuery->orderBy('tanggal', 'desc');

        $perPageOptions = [10, 20, 50, 100];
        $perPageInput = (string) $request->input('per_page', '20');

        if ($perPageInput === 'all') {
            $perPage = 'all';
            $sp2ds = $sp2dQuery->get();
            $sp2dsPaginator = null;
        } else {
            $perPage = in_array((int) $perPageInput, $perPageOptions, true) ? (int) $perPageInput : 20;
            $sp2dsPaginator = $sp2dQuery->paginate($perPage)->withQueryString();
            $sp2ds = $sp2dsPaginator->getCollection();
        }

        $availableYears = app(SpjProgressService::class)->availableYears();

        $selectedOpdIrbans = collect();
        if ($selectedOpd) {
            $selectedOpdIrbans = AuditorOpdAssignment::with('user:id,name,jabatan')
                ->where('opd_id', $selectedOpd->id)
                ->get()
                ->map(fn ($assignment) => trim((string) ($assignment->user?->jabatan ?: $assignment->user?->name)))
                ->filter()
                ->unique()
                ->values();
        }

        $reviewGuides = null;
        if ($user->can('review_spj') && $user->can('view_review_guide')) {
            $codes = $sp2ds->flatMap(fn ($sp2d) => $sp2d->budgetCodes->pluck('kode_belanja'))
                ->map(fn ($code) => trim((string) $code))->filter()->uniqueStrict();
            $reviewGuides = ReviewGuide::where('is_active', true)
                ->whereIn('kode_rekening', $codes)
                ->get(['kode_rekening', 'nama_belanja', 'required_documents', 'notes'])
                ->keyBy('kode_rekening');
        }

        return view('spj.upload', [
            'mode' => 'sp2d_list',
            'reviewGuides' => $reviewGuides,
            'sp2ds' => $sp2ds,
            'sp2dsPaginator' => $sp2dsPaginator,
            'perPage' => $perPage,
            'totalSp2dCount' => $totalSp2dCount,
            'reviewedCount' => $reviewedCount,
            'prosesCount' => $prosesCount,
            'belumCount' => $belumCount,
            'uploadSchedule' => $uploadSchedule,
            'availableYears' => $availableYears,
            'showOpdFilter' => $showOpdFilter,
            'selectedOpd' => $selectedOpd,
            'selectedOpdIrbans' => $selectedOpdIrbans,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sp2d_id' => 'required|exists:sp2d,id',
            'sp2d_scan' => 'required|array|min:1',
            'sp2d_scan.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'dokumen_lainnya' => 'nullable|array',
            'dokumen_lainnya.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'bukti_belanja' => 'nullable|array',
            'bukti_belanja.*' => 'array',
            'bukti_belanja.*.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'bukti_belanja_gabungan' => 'nullable|array',
            'bukti_belanja_gabungan.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'catatan_reviu' => 'nullable|array',
            'catatan_reviu.*' => 'nullable|string|max:2000',
            'catatan_reviu_gabungan' => 'nullable|string|max:2000',
            'status_bukti' => 'nullable|array',
            'status_bukti.*' => 'nullable|in:lengkap,tidak_lengkap,belum_dibelanjakan,belum_ada_bukti',
            'status_bukti_gabungan' => 'nullable|in:lengkap,tidak_lengkap,belum_dibelanjakan,belum_ada_bukti',
        ]);
        $user = auth()->user();
        $uploadSchedule = Schedule::where('type', 'upload_period')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        if (!$uploadSchedule && !$user->can('manage_sp2d') && !$user->isIrbanLike() && !$user->hasRole('inspektur')) {
            return back()->with('error', 'Periode upload tidak aktif.');
        }

        $sp2dQuery = Sp2d::where('id', $validated['sp2d_id'])->with('budgetCodes');

        if ($user->hasRole('admin') || $user->hasRole('inspektur')) {
            // Tidak dibatasi wilayah kerja
        } elseif ($user->isIrbanLike()) {
            $assignedOpdIds = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())->pluck('opd_id')->toArray();
            $sp2dQuery->whereIn('opd_id', $assignedOpdIds);
        } else {
            $sp2dQuery->where('opd_id', $user->opd_id);
        }

        $sp2d = $sp2dQuery->first();

        if (!$sp2d) {
            return back()->with('error', 'SP2D tidak valid.');
        }

        // Cegah pembuatan record SPJ ganda untuk SP2D yang sama (double-click / submit bersamaan)
        $spj = DB::transaction(function () use ($sp2d) {
            if (Spj::where('sp2d_id', $sp2d->id)->lockForUpdate()->exists()) {
                return null;
            }

            return Spj::create([
                'sp2d_id' => $sp2d->id,
                'opd_id' => $sp2d->opd_id,
                'sp2d_budget_code_id' => null,
                'nomor_spj' => $sp2d->nomor_sp2d,
                'tanggal' => now()->format('Y-m-d'),
                'jumlah' => $sp2d->jumlah_total,
                'status' => 'submitted',
            ]);
        });

        if (!$spj) {
            return back()->with('error', 'SP2D ini sudah memiliki data SPJ. Gunakan tombol Reviu/Tambah file jika ingin menambahkan dokumen.');
        }

        // Simpan file scan SP2D
        foreach ($request->file('sp2d_scan', []) as $file) {
            $path = $file->store("spj/{$spj->id}/sp2d_scan", 'local');
            SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'sp2d_scan',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        // Simpan bukti belanja per kode belanja
        $budgetCodeIds = $sp2d->budgetCodes->pluck('id')->all();

        // SP2D dengan LS-GAJI/UP diupload sebagai satu bukti belanja gabungan
        // & status/catatan reviu gabungan. SP2D/TU tetap per akun belanja untuk semuanya.
        $isBuktiGabungan = $this->isBuktiBelanjaGabungan($sp2d->nomor_sp2d);
        $isStatusCatatanGabungan = $this->isStatusCatatanGabungan($sp2d->nomor_sp2d);

        foreach ($request->file('bukti_belanja', []) as $budgetCodeId => $files) {
            if (!in_array((int) $budgetCodeId, $budgetCodeIds, true)) {
                continue;
            }

            foreach ($files as $file) {
                $path = $file->store("spj/{$spj->id}/bukti_belanja/{$budgetCodeId}", 'local');
                SpjDocument::create([
                    'spj_id' => $spj->id,
                    'sp2d_budget_code_id' => $budgetCodeId,
                    'document_type' => 'bukti_belanja',
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'uploaded_by' => $user->id,
                ]);
            }
        }

        // Simpan bukti belanja gabungan (untuk SP2D LS-GAJI, satu upload untuk seluruh akun belanja)
        foreach ($request->file('bukti_belanja_gabungan', []) as $file) {
            $path = $file->store("spj/{$spj->id}/bukti_belanja/gabungan", 'local');
            SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'bukti_belanja',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        // Simpan status kelengkapan bukti & catatan reviu (dapat diisi awal saat upload, atau dilengkapi kemudian oleh pemeriksa saat Reviu)
        if ($isStatusCatatanGabungan) {
            // SP2D/LS-GAJI & UP: status & catatan reviu cukup sekali untuk seluruh akun belanja
            $catatanGabungan = trim((string) $request->input('catatan_reviu_gabungan'));
            $statusGabungan = $request->input('status_bukti_gabungan');
            if (!in_array($statusGabungan, ['lengkap', 'tidak_lengkap', 'belum_dibelanjakan', 'belum_ada_bukti'], true)) {
                $statusGabungan = null;
            }

            if ($catatanGabungan !== '' || $statusGabungan !== null) {
                SpjFinding::create([
                    'spj_id' => $spj->id,
                    'sp2d_budget_code_id' => null,
                    'finding_type' => 'note',
                    'status_bukti' => $statusGabungan,
                    'description' => $catatanGabungan,
                    'created_by' => $user->id,
                ]);
            }
        } else {
            $catatanReviu = $request->input('catatan_reviu', []);
            $statusBukti = $request->input('status_bukti', []);

            $uploadedCodeIds = SpjDocument::where('spj_id', $spj->id)
                ->where('document_type', 'bukti_belanja')
                ->whereNotNull('sp2d_budget_code_id')
                ->pluck('sp2d_budget_code_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->all();
            $uploadedCodeSet = array_flip($uploadedCodeIds);

            foreach ($budgetCodeIds as $budgetCodeId) {
                $status = $statusBukti[$budgetCodeId] ?? null;
                if (isset($uploadedCodeSet[(int) $budgetCodeId]) && !in_array($status, ['lengkap', 'tidak_lengkap'], true)) {
                    return back()->with('error', 'Semua bukti yang telah diupload wajib ditentukan statusnya (Lengkap atau Tidak Lengkap) sebelum menyimpan status reviu.');
                }
            }

            foreach ($budgetCodeIds as $budgetCodeId) {
                $catatan = trim((string) ($catatanReviu[$budgetCodeId] ?? ''));
                $status = $statusBukti[$budgetCodeId] ?? null;
                if (!in_array($status, ['lengkap', 'tidak_lengkap', 'belum_dibelanjakan', 'belum_ada_bukti'], true)) {
                    $status = null;
                }

                if ($catatan === '' && $status === null) {
                    continue;
                }

                SpjFinding::create([
                    'spj_id' => $spj->id,
                    'sp2d_budget_code_id' => $budgetCodeId,
                    'finding_type' => 'note',
                    'status_bukti' => $status,
                    'description' => $catatan,
                    'created_by' => $user->id,
                ]);
            }
        }

        // Simpan dokumen lainnya (opsional, tidak terikat ke kode belanja tertentu)
        foreach ($request->file('dokumen_lainnya', []) as $file) {
            $path = $file->store("spj/{$spj->id}/lainnya", 'local');
            SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'lainnya',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        ActivityLogger::log('upload', 'spj', "Upload SPJ untuk SP2D {$sp2d->nomor_sp2d} (OPD: {$sp2d->opd->nama_opd})", $spj);

        return redirect()->route('spj.upload', ['opd_id' => $sp2d->opd_id])->with('success', 'SPJ berhasil diupload.');
    }

    /**
     * Unduh dokumen SPJ secara terautentikasi. Hanya dapat diakses oleh
     * admin/inspektur (tanpa batas wilayah), irban (wilayah yang ditugaskan),
     * atau pengguna OPD yang bersangkutan (bukan OPD lain).
     */
    public function downloadDocument(SpjDocument $document)
    {
        $user = auth()->user();
        $spj = $document->spj()->with('opd')->firstOrFail();

        $authorized = $user->canViewAllOpds();

        if (!$authorized && $user->isIrbanLike()) {
            $authorized = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())
                ->where('opd_id', $spj->opd_id)
                ->exists();
        }

        if (!$authorized) {
            $authorized = $user->opd_id === $spj->opd_id;
        }

        if (!$authorized) {
            abort(403);
        }

        $disk = Storage::disk('local')->exists($document->file_path) ? 'local' : 'public';

        if (!Storage::disk($disk)->exists($document->file_path)) {
            abort(404);
        }

        return Storage::disk($disk)->response($document->file_path, $document->file_name);
    }

    /**
     * Ambil informasi jumlah halaman file PDF untuk fitur Potong Halaman PDF.
     */
    public function pdfInfo(SpjDocument $document)
    {
        $spj = $document->spj()->firstOrFail();
        $this->authorizeManageSpj($spj);

        $disk = Storage::disk('local')->exists($document->file_path) ? 'local' : 'public';
        if (!Storage::disk($disk)->exists($document->file_path)) {
            return response()->json(['message' => 'File tidak ditemukan di server.'], 404);
        }

        $isPdf = strtolower(pathinfo($document->file_name, PATHINFO_EXTENSION)) === 'pdf'
            || str_contains(strtolower((string) $document->file_type), 'pdf');
        if (!$isPdf) {
            return response()->json(['message' => 'Fitur potong halaman hanya mendukung file PDF.'], 422);
        }

        try {
            $fpdi = new \setasign\Fpdi\Fpdi();
            $pageCount = $fpdi->setSourceFile(Storage::disk($disk)->path($document->file_path));

            return response()->json([
                'file_name' => $document->file_name,
                'page_count' => $pageCount,
                'is_reviewed' => $spj->status === 'reviewed',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'PDF ini menggunakan kompresi yang tidak didukung FPDI (' . $e->getMessage() . ').',
            ], 422);
        }
    }

    /**
     * Potong/ekstrak halaman tertentu dari file PDF (mis. halaman terakhir saja),
     * lalu langsung mengganti file dokumen tersebut atau mengunduh hasil potongannya.
     */
    public function trimPdf(Request $request, SpjDocument $document)
    {
        $spj = $document->spj()->firstOrFail();
        $this->authorizeManageSpj($spj);

        $validated = $request->validate([
            'mode' => 'required|in:last,first,custom',
            'pages' => 'nullable|string|max:120',
            'action' => 'required|in:replace,download',
        ]);

        if ($validated['action'] === 'replace' && $spj->status === 'reviewed') {
            return response()->json([
                'message' => 'SPJ yang sudah selesai direviu tidak dapat diubah. Gunakan opsi Download Hasil Potongan.',
            ], 422);
        }

        $disk = Storage::disk('local')->exists($document->file_path) ? 'local' : 'public';
        if (!Storage::disk($disk)->exists($document->file_path)) {
            return response()->json(['message' => 'File tidak ditemukan di server.'], 404);
        }

        $fullPath = Storage::disk($disk)->path($document->file_path);

        try {
            $fpdi = new \setasign\Fpdi\Fpdi();
            $pageCount = $fpdi->setSourceFile($fullPath);

            $selectedPages = match ($validated['mode']) {
                'last' => [$pageCount],
                'first' => [1],
                default => $this->parsePdfPageSpec((string) ($validated['pages'] ?? ''), $pageCount),
            };

            if (empty($selectedPages)) {
                return response()->json([
                    'message' => "Format halaman tidak valid. Masukkan angka antara 1 sampai {$pageCount} (contoh: {$pageCount} atau 1, 3-5).",
                ], 422);
            }

            foreach ($selectedPages as $pageNo) {
                $tplId = $fpdi->importPage($pageNo);
                $size = $fpdi->getTemplateSize($tplId);
                $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $fpdi->useTemplate($tplId);
            }

            $outputBinary = $fpdi->Output('S');
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal memproses PDF: ' . $e->getMessage(),
            ], 422);
        }

        $pageLabel = implode(',', $selectedPages);

        if ($validated['action'] === 'download') {
            $baseName = pathinfo($document->file_name, PATHINFO_FILENAME);
            $downloadName = "{$baseName}_hal_{$pageLabel}.pdf";

            return response($outputBinary, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . str_replace('"', '', $downloadName) . '"',
            ]);
        }

        ExternalBackup::changing($fullPath, $document->file_name, function () use ($disk, $document, $outputBinary) {
            if (!Storage::disk($disk)->put($document->file_path, $outputBinary)) {
                throw new \RuntimeException('PDF tidak dapat disimpan.');
            }
            $document->update(['size' => strlen($outputBinary)]);
        });

        ActivityLogger::log(
            'update',
            'spj_document',
            "Memotong PDF '{$document->file_name}' pada SPJ #{$spj->nomor_spj} (mengambil halaman: {$pageLabel} dari {$pageCount} halaman)",
            $document
        );

        return response()->json([
            'message' => "PDF berhasil dipotong (halaman {$pageLabel} dari {$pageCount}) dan file dokumen telah diperbarui.",
        ]);
    }

    /**
     * Parse spesifikasi halaman seperti "1, 3-5, 10" menjadi array nomor halaman unik terurut.
     *
     * @return array<int, int>
     */
    protected function parsePdfPageSpec(string $spec, int $maxPage): array
    {
        $pages = [];
        $parts = array_filter(array_map('trim', explode(',', $spec)));

        foreach ($parts as $part) {
            if (preg_match('/^(\d+)\s*-\s*(\d+)$/', $part, $m)) {
                $start = (int) $m[1];
                $end = (int) $m[2];
                if ($start < 1 || $end > $maxPage || $start > $end) {
                    return [];
                }
                for ($p = $start; $p <= $end; $p++) {
                    $pages[$p] = $p;
                }
            } elseif (preg_match('/^\d+$/', $part)) {
                $p = (int) $part;
                if ($p < 1 || $p > $maxPage) {
                    return [];
                }
                $pages[$p] = $p;
            } else {
                return [];
            }
        }

        return array_values($pages);
    }

    /**
     * Hapus satu dokumen SPJ yang sudah terupload, untuk memperbaiki kesalahan
     * upload (salah file / salah akun belanja). Hanya dapat dilakukan oleh
     * pemilik OPD atau admin/irban, dan selama SPJ belum selesai direviu. Jika
     * file yang dihapus adalah dokumen terakhir, record SPJ ikut dihapus agar
     * SP2D kembali ke status "Belum ada SPJ".
     */
    public function destroyDocument(Request $request, SpjDocument $document)
    {
        $spj = $document->spj()->firstOrFail();
        $this->authorizeManageSpj($spj);

        if ($spj->status === 'reviewed') {
            $message = 'SPJ yang sudah selesai direviu tidak dapat diubah. Hubungi admin untuk membuka kembali reviu.';

            return $request->wantsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $disk = Storage::disk('local')->exists($document->file_path) ? 'local' : 'public';
        if (Storage::disk($disk)->exists($document->file_path)) {
            ExternalBackup::changing(Storage::disk($disk)->path($document->file_path), $document->file_name, function () use ($disk, $document) {
                if (!Storage::disk($disk)->delete($document->file_path)) {
                    throw new \RuntimeException('Dokumen tidak dapat dihapus.');
                }
            });
        }

        $fileName = $document->file_name;
        $document->delete();
        ActivityLogger::log('delete', 'spj', "Menghapus dokumen SPJ '{$fileName}' dari SPJ #{$spj->nomor_spj}", $spj);

        // Jika tidak ada dokumen tersisa sama sekali untuk SPJ ini, kembalikan
        // SP2D ke kondisi "Belum ada SPJ" dengan menghapus record SPJ (catatan
        // reviu terkait ikut terhapus otomatis via cascade), agar OPD dapat
        // mengunggah ulang dari awal alih-alih tersangkut di status "Menunggu
        // Reviu" tanpa satupun bukti.
        if ($spj->documents()->count() === 0) {
            $spj->delete();

            $message = 'File berhasil dihapus. Karena tidak ada dokumen tersisa, SPJ ini dikembalikan ke status "Belum ada SPJ".';

            return $request->wantsJson()
                ? response()->json(['message' => $message, 'spj_deleted' => true])
                : back()->with('success', $message);
        }

        $message = 'File berhasil dihapus.';

        return $request->wantsJson()
            ? response()->json(['message' => $message])
            : back()->with('success', $message);
    }

    /**
     * Tambahkan dokumen baru ke SPJ yang sudah ada, untuk melengkapi/mengganti
     * file yang salah upload sebelumnya. Aturan wewenang sama dengan
     * destroyDocument(): pemilik OPD atau admin/irban, selama belum direviu.
     */
    public function addDocuments(Request $request, Spj $spj)
    {
        $this->authorizeManageSpj($spj);

        if ($spj->status === 'reviewed') {
            $message = 'SPJ yang sudah selesai direviu tidak dapat diubah. Hubungi admin untuk membuka kembali reviu.';

            return $request->wantsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $request->validate([
            'sp2d_scan' => 'nullable|array',
            'sp2d_scan.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'dokumen_lainnya' => 'nullable|array',
            'dokumen_lainnya.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'bukti_belanja' => 'nullable|array',
            'bukti_belanja.*' => 'array',
            'bukti_belanja.*.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
            'bukti_belanja_gabungan' => 'nullable|array',
            'bukti_belanja_gabungan.*' => 'file|max:102400|mimes:pdf,jpg,jpeg,png',
        ]);

        $user = auth()->user();
        $sp2d = $spj->sp2d()->with('budgetCodes')->first();
        $budgetCodeIds = $sp2d ? $sp2d->budgetCodes->pluck('id')->all() : [];

        $added = [];
        foreach ($request->file('sp2d_scan', []) as $file) {
            $path = $file->store("spj/{$spj->id}/sp2d_scan", 'local');
            $added[] = SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'sp2d_scan',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        foreach ($request->file('bukti_belanja', []) as $budgetCodeId => $files) {
            if (!in_array((int) $budgetCodeId, $budgetCodeIds, true)) {
                continue;
            }

            foreach ($files as $file) {
                $path = $file->store("spj/{$spj->id}/bukti_belanja/{$budgetCodeId}", 'local');
                $added[] = SpjDocument::create([
                    'spj_id' => $spj->id,
                    'sp2d_budget_code_id' => $budgetCodeId,
                    'document_type' => 'bukti_belanja',
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getClientMimeType(),
                    'size' => $file->getSize(),
                    'uploaded_by' => $user->id,
                ]);
            }
        }

        foreach ($request->file('bukti_belanja_gabungan', []) as $file) {
            $path = $file->store("spj/{$spj->id}/bukti_belanja/gabungan", 'local');
            $added[] = SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'bukti_belanja',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        foreach ($request->file('dokumen_lainnya', []) as $file) {
            $path = $file->store("spj/{$spj->id}/lainnya", 'local');
            $added[] = SpjDocument::create([
                'spj_id' => $spj->id,
                'sp2d_budget_code_id' => null,
                'document_type' => 'lainnya',
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
                'uploaded_by' => $user->id,
            ]);
        }

        $message = 'File tambahan berhasil diupload.';
        ActivityLogger::log('update', 'spj', "Menambahkan dokumen SPJ #{$spj->nomor_spj}", $spj);

        return $request->wantsJson()
            ? response()->json([
                'message' => $message,
                'documents' => array_map(fn (SpjDocument $doc) => [
                    'id' => $doc->id,
                    'name' => $doc->file_name,
                    'url' => route('spj.documents.download', $doc->id),
                ], $added),
            ])
            : back()->with('success', $message);
    }

    /**
     * Pastikan user berwenang mengelola (menambah/menghapus) dokumen SPJ ini:
     * admin/inspektur (semua wilayah), irban (khusus OPD yang ditugaskan),
     * atau OPD pemilik SPJ itu sendiri.
     */
    private function authorizeManageSpj(Spj $spj): void
    {
        $user = auth()->user();
        $authorized = $user->hasRole('admin') || $user->hasRole('inspektur');

        if (!$authorized && $user->isIrbanLike()) {
            $authorized = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())
                ->where('opd_id', $spj->opd_id)
                ->exists();
        }

        if (!$authorized) {
            $authorized = $user->opd_id === $spj->opd_id;
        }

        if (!$authorized) {
            abort(403);
        }
    }

    public function reviewStore(Request $request, Spj $spj)
    {
        $user = auth()->user();

        if (!$user->can('review_spj')) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:in_review,reviewed',
            'mode_gabungan' => 'nullable|in:0,1',
            'catatan_reviu' => 'nullable|array',
            'catatan_reviu.*' => 'nullable|string|max:2000',
            'catatan_reviu_gabungan' => 'nullable|string|max:2000',
            'status_bukti' => 'nullable|array',
            'status_bukti.*' => 'nullable|in:lengkap,tidak_lengkap,belum_dibelanjakan,belum_ada_bukti',
            'status_bukti_gabungan' => 'nullable|in:lengkap,tidak_lengkap,belum_dibelanjakan,belum_ada_bukti',
        ]);

        $sp2d = $spj->sp2d()->with('budgetCodes')->first();
        $budgetCodeIds = $sp2d ? $sp2d->budgetCodes->pluck('id')->all() : [];

        // Mode gabungan (1 bukti/status/catatan untuk seluruh akun belanja) dapat
        // dipilih manual oleh pemeriksa lewat toggle di modal Reviu. Jika toggle
        // tidak dikirim (mis. request lama), fallback ke deteksi pola nomor SP2D.
        $isStatusCatatanGabungan = $request->filled('mode_gabungan')
            ? $request->input('mode_gabungan') === '1'
            : ($sp2d && $this->isStatusCatatanGabungan($sp2d->nomor_sp2d));

        if ($isStatusCatatanGabungan) {
            $catatan = trim((string) $request->input('catatan_reviu_gabungan'));
            $status = $request->input('status_bukti_gabungan');
            if (!in_array($status, ['lengkap', 'tidak_lengkap', 'belum_dibelanjakan', 'belum_ada_bukti'], true)) {
                $status = null;
            }

            $hasGabunganBukti = SpjDocument::where('spj_id', $spj->id)
                ->where('document_type', 'bukti_belanja')
                ->whereNull('sp2d_budget_code_id')
                ->exists();

            if ($hasGabunganBukti && !in_array($status, ['lengkap', 'tidak_lengkap'], true)) {
                return back()->with('error', 'Bukti yang telah diupload wajib ditentukan statusnya (Lengkap atau Tidak Lengkap) sebelum menyimpan status reviu.');
            }

            if ($catatan === '' && $status === null) {
                SpjFinding::where('spj_id', $spj->id)->whereNull('sp2d_budget_code_id')->delete();
            } else {
                $finding = SpjFinding::updateOrCreate(
                    ['spj_id' => $spj->id, 'sp2d_budget_code_id' => null],
                    ['finding_type' => 'note', 'status_bukti' => $status, 'description' => $catatan, 'created_by' => $user->id]
                );
                SpjFinding::where('spj_id', $spj->id)
                    ->whereNull('sp2d_budget_code_id')
                    ->where('id', '!=', $finding->id)
                    ->delete();
            }

            // Hapus temuan per-akun yang sudah tidak berlaku agar tidak bentrok dengan mode gabungan
            SpjFinding::where('spj_id', $spj->id)
                ->whereNotNull('sp2d_budget_code_id')
                ->delete();
        } else {
            $catatanReviu = $request->input('catatan_reviu', []);
            $statusBukti = $request->input('status_bukti', []);

            $uploadedCodeIds = SpjDocument::where('spj_id', $spj->id)
                ->where('document_type', 'bukti_belanja')
                ->whereNotNull('sp2d_budget_code_id')
                ->pluck('sp2d_budget_code_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->all();
            $uploadedCodeSet = array_flip($uploadedCodeIds);

            foreach ($budgetCodeIds as $budgetCodeId) {
                $status = $statusBukti[$budgetCodeId] ?? null;
                if (isset($uploadedCodeSet[(int) $budgetCodeId]) && !in_array($status, ['lengkap', 'tidak_lengkap'], true)) {
                    return back()->with('error', 'Semua bukti yang telah diupload wajib ditentukan statusnya (Lengkap atau Tidak Lengkap) sebelum menyimpan status reviu.');
                }
            }

            foreach ($budgetCodeIds as $budgetCodeId) {
                $catatan = trim((string) ($catatanReviu[$budgetCodeId] ?? ''));
                $status = $statusBukti[$budgetCodeId] ?? null;
                if (!in_array($status, ['lengkap', 'tidak_lengkap', 'belum_dibelanjakan', 'belum_ada_bukti'], true)) {
                    $status = null;
                }

                if ($catatan === '' && $status === null) {
                    SpjFinding::where('spj_id', $spj->id)->where('sp2d_budget_code_id', $budgetCodeId)->delete();
                    continue;
                }

                $finding = SpjFinding::updateOrCreate(
                    ['spj_id' => $spj->id, 'sp2d_budget_code_id' => $budgetCodeId],
                    ['finding_type' => 'note', 'status_bukti' => $status, 'description' => $catatan, 'created_by' => $user->id]
                );
                SpjFinding::where('spj_id', $spj->id)
                    ->where('sp2d_budget_code_id', $budgetCodeId)
                    ->where('id', '!=', $finding->id)
                    ->delete();
            }
            // Hapus temuan gabungan yang sudah tidak berlaku agar tidak bentrok dengan mode per-akun
            SpjFinding::where('spj_id', $spj->id)
                ->whereNull('sp2d_budget_code_id')
                ->delete();
        }

        Spj::where('sp2d_id', $spj->sp2d_id)->update([
            'status' => $validated['status'],
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        ActivityLogger::log('review', 'spj', "Mereviu SPJ #{$spj->nomor_spj} dengan status: {$validated['status']}", $spj);

        return back()->with('success', 'Reviu berhasil disimpan.');
    }

    /**
     * SP2D dengan jenis LS-GAJI atau UP diupload sebagai satu bukti belanja
     * gabungan untuk seluruh akun belanja (keduanya umumnya tidak memiliki
     * rincian bukti per akun belanja di data sumbernya). SP2D/TU tetap
     * memakai bukti belanja per akun belanja seperti biasa.
     */
    private function isBuktiBelanjaGabungan(string $nomorSp2d): bool
    {
        return str_contains($nomorSp2d, 'SP2D/LS-GAJI')
            || str_contains($nomorSp2d, 'SP2D/UP');
    }

    /**
     * SP2D dengan jenis LS-GAJI atau UP menggunakan satu status kelengkapan &
     * satu catatan reviu untuk seluruh akun belanja. SP2D/TU tetap memakai
     * status & catatan reviu per akun belanja seperti biasa.
     */
    private function isStatusCatatanGabungan(string $nomorSp2d): bool
    {
        return str_contains($nomorSp2d, 'SP2D/LS-GAJI')
            || str_contains($nomorSp2d, 'SP2D/UP');
    }
}
