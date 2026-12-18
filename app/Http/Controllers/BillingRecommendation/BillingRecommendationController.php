<?php

namespace App\Http\Controllers\BillingRecommendation;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\AuditorOpdAssignment;
use App\Models\BillingRecommendation;
use App\Models\Opd;
use App\Services\ActivityLogger;
use App\Services\PdfFooter;
use App\Services\SpjProgressService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BillingRecommendationController extends Controller
{
    /**
     * Wilayah kerja user:
     * - admin, inspektur, sekretaris & aklap: null (seluruh OPD)
     * - irban & operator_irban: array ID OPD sesuai auditor_opd_assignments
     */
    protected function scopedOpdIds(): ?array
    {
        $user = auth()->user();

        if ($user->canViewAllOpds() || $user->hasRole('aklap')) {
            return null;
        }

        if ($user->isIrbanLike()) {
            return AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())
                ->pluck('opd_id')
                ->all();
        }

        return [];
    }

    protected function authorizeRecommendationScope(BillingRecommendation $recommendation): void
    {
        $scopedOpdIds = $this->scopedOpdIds();
        if ($scopedOpdIds !== null && !in_array((int) $recommendation->opd_id, $scopedOpdIds, true)) {
            abort(403, 'Anda tidak memiliki akses ke rekomendasi OPD ini.');
        }
    }

    public function index(Request $request, SpjProgressService $progressService)
    {
        $user = auth()->user();
        $scopedOpdIds = $this->scopedOpdIds();

        $availableYears = $progressService->availableYears();
        $currentYear = (string) date('Y');
        $defaultYear = $availableYears->contains($currentYear)
            ? $currentYear
            : ($availableYears->first() ?: $currentYear);
        $tahun = (int) $request->input('tahun', $defaultYear);

        $currentQuarter = (int) ceil((int) date('n') / 3);
        $defaultTargetTriwulan = max(2, min(4, $currentQuarter));

        $targetTriwulan = (int) $request->input('target_triwulan', $defaultTargetTriwulan);
        if (!in_array($targetTriwulan, BillingRecommendation::ALLOWED_TARGET_TRIWULAN, true)) {
            $targetTriwulan = $defaultTargetTriwulan;
        }

        $statusFilter = $request->input('status', '');
        if (!in_array($statusFilter, ['', 'pending', 'approved', 'rejected'], true)) {
            $statusFilter = '';
        }

        $maxTriwulan = $targetTriwulan - 1;

        // Query daftar pengajuan untuk tahun & periode terpilih
        $baseQuery = BillingRecommendation::with(['opd', 'proposer', 'reviewer'])
            ->where('tahun', $tahun)
            ->where('target_triwulan', $targetTriwulan);

        if ($scopedOpdIds !== null) {
            $baseQuery->whereIn('opd_id', $scopedOpdIds ?: [0]);
        }

        $allForPeriod = (clone $baseQuery)->get();
        $kpi = (object) [
            'total' => $allForPeriod->count(),
            'pending' => $allForPeriod->where('status', BillingRecommendation::STATUS_PENDING)->count(),
            'approved' => $allForPeriod->where('status', BillingRecommendation::STATUS_APPROVED)->count(),
            'rejected' => $allForPeriod->where('status', BillingRecommendation::STATUS_REJECTED)->count(),
        ];

        $recommendationsQuery = (clone $baseQuery);
        if ($statusFilter !== '') {
            $recommendationsQuery->where('status', $statusFilter);
        } else {
            // Default tab Pengajuan & Telaah hanya menampilkan pengajuan yang masuk dan belum ditindaklanjuti
            $recommendationsQuery->where('status', BillingRecommendation::STATUS_PENDING);
        }

        $recommendations = $recommendationsQuery
            ->orderByDesc('proposed_at')
            ->get();

        // Register Rekomendasi Terbit (seluruh rekomendasi yang disetujui pada tahun berjalan)
        $registerQuery = BillingRecommendation::with(['opd', 'proposer', 'reviewer'])
            ->where('tahun', $tahun)
            ->where('status', BillingRecommendation::STATUS_APPROVED)
            ->orderBy('reviewed_at')
            ->orderBy('id');

        if ($scopedOpdIds !== null) {
            $registerQuery->whereIn('opd_id', $scopedOpdIds ?: [0]);
        }

        $approvedRegister = $registerQuery->get();

        $minEligibilityPercent = BillingRecommendation::currentMinEligibilityPercent();
        $minEligibilityLabel = BillingRecommendation::formatThreshold($minEligibilityPercent);

        // Daftar khusus OPD yang mendapatkan rekomendasi melalui kewenangan Diskresi Inspektur (capaian <= batas minimal)
        $discretionRegister = $approvedRegister->filter(function ($rec) {
            return $rec->isDiscretion();
        })->values();

        // Daftar seluruh OPD dalam wilayah kerja beserta status kelayakan (>= 80% kumulatif)
        $canPropose = $user->can('propose_billing_recommendation');
        $canReview = $user->can('review_billing_recommendation');
        $opdCandidates = collect();
        $eligibleCount = 0;
        $ineligibleCount = 0;

        if ($canPropose || $canReview || $user->hasRole('sekretaris')) {
            $opds = ($scopedOpdIds === null
                ? Opd::query()
                : Opd::whereIn('id', $scopedOpdIds ?: [0]))
                ->orderBy('nama_opd')
                ->get(['id', 'nama_opd', 'singkatan']);

            $opdIds = $opds->pluck('id')->all();
            $statsByOpd = $progressService->aggregateByOpd(
                $opdIds,
                (string) $tahun,
                null,
                null,
                false,
                $maxTriwulan
            );

            // Prioritaskan rekomendasi yang sudah terbit (approved), lalu pending, lalu terbaru
            $latestByOpd = $allForPeriod
                ->sortBy(function ($rec) {
                    $rank = match ($rec->status) {
                        BillingRecommendation::STATUS_APPROVED => 0,
                        BillingRecommendation::STATUS_PENDING => 1,
                        default => 2,
                    };
                    return sprintf('%d-%010d', $rank, 9999999999 - $rec->id);
                })
                ->groupBy('opd_id')
                ->map(fn ($group) => $group->first());

            foreach ($opds as $opd) {
                $s = $statsByOpd[$opd->id] ?? $progressService->emptyOpdStats();
                $s = BillingRecommendation::evaluateCompletion($s, $minEligibilityPercent);
                $persentase = $s['persentase'];
                $isEligible = $s['is_eligible'];

                if ($isEligible) {
                    $eligibleCount++;
                } else {
                    $ineligibleCount++;
                }

                $existing = $latestByOpd->get($opd->id);
                $opdCandidates->push((object) [
                    'opd' => $opd,
                    'total_sp2d' => $s['total_sp2d'],
                    'total_anggaran' => $s['total_anggaran'],
                    'total_akun' => $s['total_akun'],
                    'akun_dengan_bukti' => $s['akun_dengan_bukti'],
                    'akun_lengkap' => $s['akun_lengkap'],
                    'akun_perlu_perbaikan' => $s['akun_tidak_lengkap'],
                    'akun_belum_dinilai' => $s['akun_belum_dinilai'],
                    'akun_tidak_ada_bukti' => $s['akun_belum_ada_bukti'],
                    'anggaran_lengkap' => $s['anggaran_lengkap'],
                    'anggaran_tidak_lengkap' => $s['anggaran_tidak_lengkap'],
                    'anggaran_belum_dibelanjakan' => $s['anggaran_belum_dibelanjakan'],
                    'anggaran_belum_ada_bukti' => $s['anggaran_belum_ada_bukti'],
                    'persentase' => $persentase,
                    'is_eligible' => $isEligible,
                    'existing' => $existing,
                    'can_submit' => $isEligible && (!$existing || $existing->status === BillingRecommendation::STATUS_REJECTED),
                ]);
            }

            $opdCandidates = $opdCandidates
                ->sort(function ($a, $b) {
                    if ($a->persentase !== $b->persentase) {
                        return $b->persentase <=> $a->persentase;
                    }
                    return strcmp($a->opd->nama_opd, $b->opd->nama_opd);
                })
                ->values();
        }

        $nextApprovedSeq = $this->nextApprovedSequence($tahun);
        $suggestedNomorSurat = $this->formatNomorSurat($nextApprovedSeq, $targetTriwulan, $tahun);

        // OPD yang masuk kategori belum bisa dapat rekomendasi (< 80% dan belum terbit via diskresi)
        $ineligibleOpds = $opdCandidates->filter(function ($row) {
            return !$row->is_eligible && !($row->existing && $row->existing->status === BillingRecommendation::STATUS_APPROVED);
        })->values();

        return view('billing-recommendations.index', [
            'recommendations' => $recommendations,
            'approvedRegister' => $approvedRegister,
            'discretionRegister' => $discretionRegister,
            'ineligibleOpds' => $ineligibleOpds,
            'kpi' => $kpi,
            'availableYears' => $availableYears->isNotEmpty() ? $availableYears : collect([(string) $tahun]),
            'tahun' => $tahun,
            'targetTriwulan' => $targetTriwulan,
            'statusFilter' => $statusFilter,
            'canPropose' => $canPropose,
            'canReview' => $canReview,
            'opdCandidates' => $opdCandidates,
            'eligibleCount' => $eligibleCount,
            'ineligibleCount' => $ineligibleCount,
            'nextApprovedSeq' => $nextApprovedSeq,
            'suggestedNomorSurat' => $suggestedNomorSurat,
            'minEligibilityPercent' => $minEligibilityPercent,
            'minEligibilityLabel' => $minEligibilityLabel,
        ]);
    }

    public function store(Request $request, SpjProgressService $progressService)
    {
        $user = auth()->user();
        abort_unless($user->can('propose_billing_recommendation'), 403);

        $validated = $request->validate([
            'opd_id' => 'required|integer|exists:opds,id',
            'tahun' => 'required|integer|min:2020|max:2100',
            'target_triwulan' => 'required|integer|in:2,3,4',
            'catatan_irban' => 'nullable|string|max:2000',
        ]);

        $opdId = (int) $validated['opd_id'];
        $tahun = (int) $validated['tahun'];
        $targetTriwulan = (int) $validated['target_triwulan'];
        $maxTriwulan = $targetTriwulan - 1;

        $scopedOpdIds = $this->scopedOpdIds();
        if ($scopedOpdIds !== null && !in_array($opdId, $scopedOpdIds, true)) {
            abort(403, 'OPD ini tidak berada dalam wilayah kerja Anda.');
        }

        $opd = Opd::findOrFail($opdId);

        // Cegah pengajuan ganda jika masih pending atau rekomendasi sudah terbit (approved)
        $existingActive = BillingRecommendation::where('opd_id', $opdId)
            ->where('tahun', $tahun)
            ->where('target_triwulan', $targetTriwulan)
            ->whereIn('status', [BillingRecommendation::STATUS_PENDING, BillingRecommendation::STATUS_APPROVED])
            ->orderByRaw("CASE WHEN status = 'approved' THEN 0 ELSE 1 END")
            ->first();

        if ($existingActive) {
            $periodeText = BillingRecommendation::labelForTargetTriwulan($targetTriwulan) . ' ' . $tahun;
            if ($existingActive->status === BillingRecommendation::STATUS_APPROVED) {
                return back()->with('error', "Rekomendasi tagihan untuk {$opd->nama_opd} pada periode {$periodeText} telah terbit (No: {$existingActive->nomor_surat}) dan tidak dapat diajukan ulang.");
            }

            return back()->with('error', "Pengajuan rekomendasi untuk {$opd->nama_opd} pada periode {$periodeText} sudah ada dan sedang menunggu telaah Inspektur.");
        }

        // Validasi ulang capaian kumulatif di sisi server (>= 80%)
        $statsByOpd = $progressService->aggregateByOpd(
            [$opdId],
            (string) $tahun,
            null,
            null,
            false,
            $maxTriwulan
        );
        $s = $statsByOpd[$opdId] ?? $progressService->emptyOpdStats();

        $minEligibilityPercent = BillingRecommendation::currentMinEligibilityPercent();
        $s = BillingRecommendation::evaluateCompletion($s, $minEligibilityPercent);
        $persentase = $s['persentase'];
        $minEligibilityLabel = BillingRecommendation::formatThreshold($minEligibilityPercent);

        if (!$s['is_eligible']) {
            return back()->with(
                'error',
                "OPD {$opd->nama_opd} belum memenuhi syarat rekomendasi tagihan (capaian kumulatif saat ini {$persentase}%, syarat akun lengkap minimal {$minEligibilityLabel}%)."
            );
        }

        $recommendation = BillingRecommendation::create([
            'opd_id' => $opdId,
            'tahun' => $tahun,
            'target_triwulan' => $targetTriwulan,
            'status' => BillingRecommendation::STATUS_PENDING,
            'total_sp2d' => $s['total_sp2d'],
            'total_anggaran' => $s['total_anggaran'],
            'total_akun' => $s['total_akun'],
            'akun_dengan_bukti' => $s['akun_dengan_bukti'],
            'akun_lengkap' => $s['akun_lengkap'],
            'akun_perlu_perbaikan' => $s['akun_tidak_lengkap'],
            'akun_belum_dinilai' => $s['akun_belum_dinilai'],
            'akun_tidak_ada_bukti' => $s['akun_belum_ada_bukti'],
            'persentase_capaian' => $persentase,
            'min_eligibility_percent' => $minEligibilityPercent,
            'proposed_by' => $user->id,
            'proposed_at' => now(),
            'catatan_irban' => trim((string) ($validated['catatan_irban'] ?? '')) ?: null,
        ]);

        ActivityLogger::log(
            'create',
            'billing_recommendation',
            "Mengajukan rekomendasi tagihan {$recommendation->periodeLabel()} {$tahun} untuk OPD {$opd->nama_opd} (capaian {$persentase}%)",
            $recommendation
        );

        return redirect()
            ->route('billing-recommendations.index', ['tahun' => $tahun, 'target_triwulan' => $targetTriwulan])
            ->with('success', "Pengajuan rekomendasi tagihan untuk {$opd->nama_opd} berhasil dikirim ke Inspektur.");
    }

    public function show(BillingRecommendation $recommendation, SpjProgressService $progressService)
    {
        $this->authorizeRecommendationScope($recommendation);
        $recommendation->load(['opd', 'proposer', 'reviewer']);

        $maxTriwulan = $recommendation->evaluatedMaxTriwulan();

        // Capaian terkini (live) agar Inspektur dapat membandingkan dengan snapshot saat pengajuan
        $liveByOpd = $progressService->aggregateByOpd(
            [$recommendation->opd_id],
            (string) $recommendation->tahun,
            null,
            null,
            false,
            $maxTriwulan
        );
        $live = $liveByOpd[$recommendation->opd_id] ?? $progressService->emptyOpdStats();
        $live = BillingRecommendation::evaluateCompletion($live, $recommendation->effectiveMinEligibilityPercent());

        // Rincian per triwulan (TW 1 .. maxTriwulan) untuk bahan telaah Inspektur
        $perTriwulan = [];
        for ($tw = 1; $tw <= $maxTriwulan; $tw++) {
            $twStats = $progressService->aggregateByOpd(
                [$recommendation->opd_id],
                (string) $recommendation->tahun,
                null,
                (string) $tw
            );
            $ts = $twStats[$recommendation->opd_id] ?? $progressService->emptyOpdStats();
            $ts['triwulan'] = $tw;
            $ts = BillingRecommendation::evaluateCompletion($ts, $recommendation->effectiveMinEligibilityPercent());
            $perTriwulan[] = (object) $ts;
        }

        // Nomor urut otomatis berdasarkan jumlah rekomendasi yang SUDAH DISETUJUI pada tahun yang sama
        $nextApprovedSeq = $this->nextApprovedSequence($recommendation->tahun);
        $suggestedNomorSurat = $this->formatNomorSurat($nextApprovedSeq, $recommendation->target_triwulan, $recommendation->tahun);

        // Riwayat pengajuan OPD ini pada tahun yang sama (untuk konteks telaah Inspektur)
        $opdHistory = BillingRecommendation::with(['proposer', 'reviewer'])
            ->where('opd_id', $recommendation->opd_id)
            ->where('tahun', $recommendation->tahun)
            ->where('id', '!=', $recommendation->id)
            ->orderByDesc('created_at')
            ->get();

        return view('billing-recommendations.show', [
            'recommendation' => $recommendation,
            'live' => (object) $live,
            'perTriwulan' => $perTriwulan,
            'opdHistory' => $opdHistory,
            'canReview' => auth()->user()->can('review_billing_recommendation'),
            'suggestedNomorSurat' => $suggestedNomorSurat,
            'nextApprovedSeq' => $nextApprovedSeq,
        ]);
    }

    protected function nextApprovedSequence(int $tahun): int
    {
        return BillingRecommendation::where('tahun', $tahun)
            ->where('status', BillingRecommendation::STATUS_APPROVED)
            ->count() + 1;
    }

    protected function formatNomorSurat(int $seq, int $targetTriwulan, int $tahun): string
    {
        return sprintf('700/%03d/REK-SPJ/TW%d/%d', $seq, $targetTriwulan, $tahun);
    }

    public function decide(Request $request, BillingRecommendation $recommendation)
    {
        $user = auth()->user();
        abort_unless($user->can('review_billing_recommendation'), 403);
        $this->authorizeRecommendationScope($recommendation);

        if ($recommendation->status !== BillingRecommendation::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan rekomendasi ini sudah diputuskan sebelumnya.');
        }

        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'nomor_surat' => 'nullable|string|max:120',
            'catatan_inspektur' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($recommendation, $validated, $user) {
            $locked = BillingRecommendation::where('id', $recommendation->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== BillingRecommendation::STATUS_PENDING) {
                return;
            }

            $nomorSurat = null;
            if ($validated['decision'] === BillingRecommendation::STATUS_APPROVED) {
                $progress = app(SpjProgressService::class);
                $stats = $progress->aggregateByOpd([$locked->opd_id], (string) $locked->tahun, null, null, false, $locked->evaluatedMaxTriwulan());
                $minimum = $locked->effectiveMinEligibilityPercent();
                $current = BillingRecommendation::evaluateCompletion($stats[$locked->opd_id] ?? $progress->emptyOpdStats(), $minimum);
                if (!$current['is_eligible']) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'decision' => "Hanya {$current['akun_lengkap']} dari {$current['total_akun']} akun berstatus Lengkap. Syarat penerbitan minimal {$minimum}%.",
                    ]);
                }
                $locked->fill([
                    'total_sp2d' => $current['total_sp2d'],
                    'total_anggaran' => $current['total_anggaran'],
                    'total_akun' => $current['total_akun'],
                    'akun_dengan_bukti' => $current['akun_dengan_bukti'],
                    'akun_lengkap' => $current['akun_lengkap'],
                    'akun_perlu_perbaikan' => $current['akun_tidak_lengkap'],
                    'akun_belum_dinilai' => $current['akun_belum_dinilai'],
                    'akun_tidak_ada_bukti' => $current['akun_belum_ada_bukti'],
                    'persentase_capaian' => $current['persentase'],
                ]);
                $inputNomor = trim((string) ($validated['nomor_surat'] ?? ''));
                if ($inputNomor !== '') {
                    $nomorSurat = $inputNomor;
                } else {
                    $seq = BillingRecommendation::where('tahun', $locked->tahun)
                        ->where('status', BillingRecommendation::STATUS_APPROVED)
                        ->lockForUpdate()
                        ->count() + 1;
                    $nomorSurat = $this->formatNomorSurat($seq, $locked->target_triwulan, $locked->tahun);
                }
            }

            $locked->update([
                'status' => $validated['decision'],
                'nomor_surat' => $nomorSurat,
                'catatan_inspektur' => trim((string) ($validated['catatan_inspektur'] ?? '')) ?: null,
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
            ]);
        });

        $recommendation->refresh();

        $recommendation->load('opd');
        $statusText = $validated['decision'] === BillingRecommendation::STATUS_APPROVED ? 'DISETUJUI (Layak)' : 'DITOLAK (Belum Layak)';

        ActivityLogger::log(
            'review',
            'billing_recommendation',
            "Keputusan rekomendasi tagihan {$recommendation->periodeLabel()} {$recommendation->tahun} untuk OPD {$recommendation->opd->nama_opd}: {$statusText}",
            $recommendation
        );

        return redirect()
            ->route('billing-recommendations.show', $recommendation)
            ->with('success', "Keputusan telaah berhasil disimpan: {$statusText}.");
    }

    /**
     * Kewenangan diskresi Inspektur / Admin untuk langsung menerbitkan rekomendasi tagihan
     * bagi OPD yang capaian kumulatifnya belum mencapai >= 80% (atau tanpa menunggu pengajuan Irban).
     */
    public function directApprove(Request $request, SpjProgressService $progressService)
    {
        $user = auth()->user();
        abort_unless($user->can('review_billing_recommendation'), 403);

        $validated = $request->validate([
            'opd_id' => 'required|integer|exists:opds,id',
            'tahun' => 'required|integer|min:2020|max:2100',
            'target_triwulan' => 'required|integer|in:2,3,4',
            'nomor_surat' => 'nullable|string|max:120',
            'catatan_inspektur' => 'required|string|max:2000',
        ], [
            'catatan_inspektur.required' => 'Alasan / pertimbangan Inspektur wajib diisi untuk penerbitan rekomendasi diskresi.',
        ]);

        $opdId = (int) $validated['opd_id'];
        $tahun = (int) $validated['tahun'];
        $targetTriwulan = (int) $validated['target_triwulan'];
        $maxTriwulan = $targetTriwulan - 1;

        $opd = Opd::findOrFail($opdId);

        $existingApproved = BillingRecommendation::where('opd_id', $opdId)
            ->where('tahun', $tahun)
            ->where('target_triwulan', $targetTriwulan)
            ->where('status', BillingRecommendation::STATUS_APPROVED)
            ->first();

        if ($existingApproved) {
            return back()->with('error', "Rekomendasi tagihan untuk {$opd->nama_opd} pada periode ini sudah terbit (No: {$existingApproved->nomor_surat}).");
        }

        $statsByOpd = $progressService->aggregateByOpd(
            [$opdId],
            (string) $tahun,
            null,
            null,
            false,
            $maxTriwulan
        );
        $s = $statsByOpd[$opdId] ?? $progressService->emptyOpdStats();
        $minEligibilityPercent = BillingRecommendation::currentMinEligibilityPercent();
        $s = BillingRecommendation::evaluateCompletion($s, $minEligibilityPercent);
        $persentase = $s['persentase'];
        $minEligibilityLabel = BillingRecommendation::formatThreshold($minEligibilityPercent);

        if ($s['is_eligible']) {
            return back()->with(
                'error',
                "OPD {$opd->nama_opd} sudah memenuhi syarat capaian ({$persentase}% >= {$minEligibilityLabel}%), sehingga tidak termasuk kategori diskresi — silakan melalui pengajuan normal oleh Irban."
            );
        }

        $recommendation = DB::transaction(function () use ($opdId, $tahun, $targetTriwulan, $validated, $user, $s, $persentase, $minEligibilityPercent) {
            $inputNomor = trim((string) ($validated['nomor_surat'] ?? ''));
            if ($inputNomor !== '') {
                $nomorSurat = $inputNomor;
            } else {
                $seq = BillingRecommendation::where('tahun', $tahun)
                    ->where('status', BillingRecommendation::STATUS_APPROVED)
                    ->lockForUpdate()
                    ->count() + 1;
                $nomorSurat = $this->formatNomorSurat($seq, $targetTriwulan, $tahun);
            }

            // Jika ada pengajuan pending untuk OPD+periode yang sama, langsung setujui record tsb
            $pending = BillingRecommendation::where('opd_id', $opdId)
                ->where('tahun', $tahun)
                ->where('target_triwulan', $targetTriwulan)
                ->where('status', BillingRecommendation::STATUS_PENDING)
                ->lockForUpdate()
                ->first();

            if ($pending) {
                $pending->update([
                    'status' => BillingRecommendation::STATUS_APPROVED,
                    'nomor_surat' => $nomorSurat,
                    'catatan_inspektur' => trim($validated['catatan_inspektur']),
                    'reviewed_by' => $user->id,
                    'reviewed_at' => now(),
                ]);
                return $pending;
            }

            return BillingRecommendation::create([
                'opd_id' => $opdId,
                'tahun' => $tahun,
                'target_triwulan' => $targetTriwulan,
                'status' => BillingRecommendation::STATUS_APPROVED,
                'nomor_surat' => $nomorSurat,
                'total_sp2d' => $s['total_sp2d'],
                'total_anggaran' => $s['total_anggaran'],
                'total_akun' => $s['total_akun'],
                'akun_dengan_bukti' => $s['akun_dengan_bukti'],
                'akun_lengkap' => $s['akun_lengkap'],
                'akun_perlu_perbaikan' => $s['akun_tidak_lengkap'],
                'akun_belum_dinilai' => $s['akun_belum_dinilai'],
                'akun_tidak_ada_bukti' => $s['akun_belum_ada_bukti'],
                'persentase_capaian' => $persentase,
                'min_eligibility_percent' => $minEligibilityPercent,
                'proposed_by' => $user->id,
                'proposed_at' => now(),
                'catatan_irban' => 'Diterbitkan langsung atas kewenangan diskresi Inspektur Daerah.',
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'catatan_inspektur' => trim($validated['catatan_inspektur']),
            ]);
        });

        ActivityLogger::log(
            'review',
            'billing_recommendation',
            "Menerbitkan rekomendasi tagihan (diskresi Inspektur) {$recommendation->periodeLabel()} {$tahun} untuk OPD {$opd->nama_opd} (capaian {$persentase}%, No: {$recommendation->nomor_surat})",
            $recommendation
        );

        return redirect()
            ->route('billing-recommendations.show', $recommendation)
            ->with('success', "Rekomendasi tagihan (diskresi Inspektur) untuk {$opd->nama_opd} berhasil diterbitkan dengan nomor {$recommendation->nomor_surat}.");
    }

    public function updateThreshold(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->can('review_billing_recommendation'), 403);

        $validated = $request->validate([
            'min_eligibility_percent' => 'required|numeric|min:0|max:99.9',
        ], [
            'min_eligibility_percent.required' => 'Batas minimal persentase wajib diisi.',
            'min_eligibility_percent.numeric' => 'Batas minimal persentase harus berupa angka.',
            'min_eligibility_percent.min' => 'Batas minimal persentase tidak boleh kurang dari 0%.',
            'min_eligibility_percent.max' => 'Batas minimal persentase maksimal 99.9%.',
        ]);

        $oldPercent = BillingRecommendation::currentMinEligibilityPercent();
        $newPercent = round((float) $validated['min_eligibility_percent'], 1);

        AppSetting::setValue(
            BillingRecommendation::SETTING_KEY_MIN_PERCENT,
            BillingRecommendation::formatThreshold($newPercent),
            $user->id
        );

        $oldLabel = BillingRecommendation::formatThreshold($oldPercent);
        $newLabel = BillingRecommendation::formatThreshold($newPercent);

        ActivityLogger::log(
            'update',
            'billing_recommendation_setting',
            "Mengubah batas minimal capaian rekomendasi tagihan dari > {$oldLabel}% menjadi > {$newLabel}%"
        );

        return back()->with('success', "Batas minimal capaian rekomendasi tagihan berhasil diperbarui menjadi > {$newLabel}%.");
    }

    public function destroy(BillingRecommendation $recommendation)
    {
        $user = auth()->user();
        abort_unless($user->can('propose_billing_recommendation'), 403);
        $this->authorizeRecommendationScope($recommendation);

        if ($recommendation->status !== BillingRecommendation::STATUS_PENDING) {
            return back()->with('error', 'Hanya pengajuan berstatus Menunggu Telaah yang dapat dibatalkan.');
        }

        if (!$user->hasRole('admin') && (int) $recommendation->proposed_by !== (int) $user->id) {
            abort(403, 'Anda hanya dapat membatalkan pengajuan yang Anda buat sendiri.');
        }

        $opdName = $recommendation->opd?->nama_opd ?? '-';
        $periode = $recommendation->periodeLabel() . ' ' . $recommendation->tahun;
        $recommendation->delete();

        ActivityLogger::log(
            'delete',
            'billing_recommendation',
            "Membatalkan pengajuan rekomendasi tagihan {$periode} untuk OPD {$opdName}"
        );

        return back()->with('success', 'Pengajuan rekomendasi berhasil dibatalkan.');
    }

    public function cetakPdf(BillingRecommendation $recommendation, \App\Services\PdfCertificateSignerService $signer)
    {
        $this->authorizeRecommendationScope($recommendation);

        if ($recommendation->status !== BillingRecommendation::STATUS_APPROVED) {
            abort(422, 'Surat rekomendasi hanya dapat dicetak untuk pengajuan yang telah disetujui Inspektur.');
        }

        $recommendation->load(['opd', 'proposer', 'reviewer']);

        // Penandatangan tetap Inspektur Daerah (bukan akun pengaju/admin yang menyetujui)
        $inspekturUser = \App\Models\User::role('inspektur')->orderBy('id')->first();
        $inspekturName = $inspekturUser?->name ?? 'Inspektur Daerah Kabupaten Puncak Jaya';
        $certInfo = $signer->inspectCertificate();

        $logo = '';
        $logoPath = public_path('images/logo-puncak-jaya.png');
        if (is_file($logoPath)) {
            $logo = 'data:image/png;base64,' . base64_encode((string) file_get_contents($logoPath));
        }

        $signatureCode = $recommendation->signatureCode();
        $verifyUrl = url('/cek-surat/' . $signatureCode);
        $qrOptions = new \chillerlan\QRCode\QROptions([
            'outputInterface' => \chillerlan\QRCode\Output\QRMarkupSVG::class,
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
            'outputBase64' => true,
            'addQuietzone' => true,
            'quietzoneSize' => 1,
        ]);
        $qrDataUri = (new \chillerlan\QRCode\QRCode($qrOptions))->render($verifyUrl);

        $pdf = Pdf::loadView('billing-recommendations.pdf', [
            'recommendation' => $recommendation,
            'inspekturName' => $inspekturName,
            'inspekturNip' => trim((string) ($inspekturUser?->nip ?: config('esign.inspektur_nip', ''))),
            'signatureCode' => $signatureCode,
            'signatureHash' => $recommendation->signatureHash(),
            'qrDataUri' => $qrDataUri,
            'certInfo' => $certInfo,
            'logo' => $logo,
        ])->setPaper('a4', 'portrait');

        PdfFooter::addPageNumbers($pdf, 22);
        $pdfBytes = $signer->signPdfIfPossible($pdf->output(), [
            'name' => $inspekturName,
            'reason' => "Pengesahan Surat Rekomendasi Penagihan {$recommendation->nomor_surat}",
            'location' => 'Mulia, Kabupaten Puncak Jaya',
        ]);

        $filename = 'rekomendasi-tagihan-'
            . Str::slug($recommendation->opd->singkatan ?: $recommendation->opd->nama_opd)
            . '-tw' . $recommendation->target_triwulan
            . '-' . $recommendation->tahun . '.pdf';

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    /**
     * Ekstrak kode KWL-... baik dari teks langsung maupun dari URL hasil scan QR Code.
     */
    protected function extractSignatureCode(string $raw): string
    {
        $raw = trim($raw);
        if (preg_match('/(KWL-[A-Z0-9-]+)/i', $raw, $m)) {
            return strtoupper($m[1]);
        }

        return strtoupper($raw);
    }

    /**
     * Halaman verifikasi publik (tanpa login) untuk scan QR Code dari kamera HP di jaringan LAN / Tailscale.
     */
    public function publicVerify(string $kode)
    {
        $normalized = $this->extractSignatureCode($kode);
        $matched = null;

        if ($normalized !== '') {
            $approved = BillingRecommendation::with('opd')
                ->where('status', BillingRecommendation::STATUS_APPROVED)
                ->orderByDesc('reviewed_at')
                ->get();

            foreach ($approved as $rec) {
                if (hash_equals($rec->signatureCode(), $normalized)) {
                    $matched = $rec;
                    break;
                }
            }
        }

        $inspekturUser = \App\Models\User::role('inspektur')->orderBy('id')->first();
        $inspekturName = $inspekturUser?->name ?? 'Inspektur Daerah Kabupaten Puncak Jaya';

        return view('billing-recommendations.verify-public', [
            'kode' => $normalized,
            'valid' => $matched !== null,
            'recommendation' => $matched,
            'inspekturName' => $inspekturName,
            'inspekturNip' => trim((string) ($inspekturUser?->nip ?: config('esign.inspektur_nip', ''))),
        ]);
    }

    /**
     * Verifikasi keaslian kode tanda tangan elektronik (KWL-XXXX-...) secara timing-safe.
     */
    public function verifyCode(Request $request)
    {
        $kode = $this->extractSignatureCode((string) $request->query('kode', ''));
        if ($kode === '') {
            return response()->json([
                'valid' => false,
                'message' => 'Masukkan kode otentikasi surat (contoh: KWL-XXXX-XXXX-XXXX-XXXX-XXXX).',
            ]);
        }

        $approved = BillingRecommendation::with('opd')
            ->where('status', BillingRecommendation::STATUS_APPROVED)
            ->orderByDesc('reviewed_at')
            ->get();

        $inspekturName = \App\Models\User::role('inspektur')->orderBy('id')->first()?->name
            ?? 'Inspektur Daerah Kabupaten Puncak Jaya';

        foreach ($approved as $rec) {
            if (hash_equals($rec->signatureCode(), $kode)) {
                return response()->json([
                    'valid' => true,
                    'kode' => $rec->signatureCode(),
                    'nomor_surat' => $rec->nomor_surat,
                    'opd_nama' => $rec->opd?->nama_opd ?? '-',
                    'periode' => $rec->periodeLabel() . ' ' . $rec->tahun,
                    'tanggal_terbit' => $rec->reviewed_at?->format('d/m/Y H:i:s') . ' WIT',
                    'penandatangan' => $inspekturName,
                    'pdf_url' => route('billing-recommendations.pdf', $rec),
                ]);
            }
        }

        return response()->json([
            'valid' => false,
            'message' => 'Kode otentikasi tidak ditemukan atau tidak valid. Pastikan kode sesuai dengan yang tertera pada surat.',
        ]);
    }
}
