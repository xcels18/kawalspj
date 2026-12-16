<?php

namespace App\Http\Controllers\Aklap;

use App\Http\Controllers\Controller;
use App\Models\BillingRecommendation;
use App\Models\Opd;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;

class AklapDisplayController extends Controller
{
    public function index(Request $request, SpjProgressService $progressService)
    {
        $payload = $this->buildPayload($request, $progressService);

        return view('aklap.display', $payload);
    }

    public function data(Request $request, SpjProgressService $progressService)
    {
        $payload = $this->buildPayload($request, $progressService);

        return response()->json([
            'tahun' => $payload['tahun'],
            'target_triwulan' => $payload['targetTriwulan'],
            'periode_label' => $payload['periodeLabel'],
            'cakupan_label' => $payload['cakupanLabel'],
            'updated_at' => $payload['updatedAt'],
            'summary' => $payload['summary'],
            'podium' => $payload['podium'],
            'standings' => $payload['standings'],
        ])->header('Cache-Control', 'no-store');
    }

    /**
     * Portal Khusus AKLAP BPKAD: Rekap Register Rekomendasi seluruh OPD
     * (menampilkan baik OPD dengan Rekomendasi Terbit maupun Belum Terbit).
     */
    public function register(Request $request, SpjProgressService $progressService)
    {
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

        $opds = Opd::orderBy('nama_opd')->get(['id', 'nama_opd', 'singkatan']);

        $approvedByOpd = BillingRecommendation::with('reviewer')
            ->where('tahun', $tahun)
            ->where('target_triwulan', $targetTriwulan)
            ->where('status', BillingRecommendation::STATUS_APPROVED)
            ->orderBy('reviewed_at')
            ->orderBy('id')
            ->get()
            ->keyBy('opd_id');

        $terbitRows = [];
        $belumRows = [];

        foreach ($opds as $opd) {
            $rec = $approvedByOpd->get($opd->id);
            if ($rec) {
                $terbitRows[] = (object) [
                    'opd' => $opd,
                    'is_terbit' => true,
                    'recommendation' => $rec,
                    'reviewed_ts' => $rec->reviewed_at?->timestamp ?? 0,
                    'rec_id' => $rec->id,
                ];
            } else {
                $belumRows[] = (object) [
                    'opd' => $opd,
                    'is_terbit' => false,
                    'recommendation' => null,
                    'reviewed_ts' => PHP_INT_MAX,
                    'rec_id' => PHP_INT_MAX,
                ];
            }
        }

        usort($terbitRows, function ($a, $b) {
            if ($a->reviewed_ts !== $b->reviewed_ts) {
                return $a->reviewed_ts <=> $b->reviewed_ts;
            }
            return $a->rec_id <=> $b->rec_id;
        });

        $rows = array_merge($terbitRows, $belumRows);

        return view('aklap.register', [
            'rows' => $rows,
            'terbitCount' => count($terbitRows),
            'belumCount' => count($belumRows),
            'totalOpd' => count($rows),
            'availableYears' => $availableYears->isNotEmpty() ? $availableYears : collect([(string) $tahun]),
            'tahun' => $tahun,
            'targetTriwulan' => $targetTriwulan,
            'periodeLabel' => BillingRecommendation::labelForTargetTriwulan($targetTriwulan),
        ]);
    }

    /**
     * Susun data klasemen balapan seluruh OPD untuk layar TV Bidang AKLAP BPKAD.
     *
     * @return array<string, mixed>
     */
    protected function buildPayload(Request $request, SpjProgressService $progressService): array
    {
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

        $maxTriwulan = $targetTriwulan - 1;

        $opds = Opd::orderBy('nama_opd')->get(['id', 'nama_opd', 'singkatan']);
        $statsByOpd = $progressService->aggregateByOpd(
            null,
            (string) $tahun,
            null,
            null,
            false,
            $maxTriwulan
        );

        // Ambil rekomendasi untuk periode ini, prioritaskan approved > pending > rejected
        $recsByOpd = BillingRecommendation::where('tahun', $tahun)
            ->where('target_triwulan', $targetTriwulan)
            ->get()
            ->sortBy(function ($rec) {
                $rank = match ($rec->status) {
                    BillingRecommendation::STATUS_APPROVED => 0,
                    BillingRecommendation::STATUS_PENDING => 1,
                    default => 2,
                };
                return sprintf('%d-%010d', $rank, 9999999999 - $rec->id);
            })
            ->groupBy('opd_id')
            ->map(fn ($g) => $g->first());

        $rows = [];
        $terbitCount = 0;
        $pendingCount = 0;
        $layakBelumAjukanCount = 0;
        $belumLayakCount = 0;

        foreach ($opds as $opd) {
            $s = $statsByOpd[$opd->id] ?? $progressService->emptyOpdStats();
            $persentase = $s['total_akun'] > 0
                ? round(($s['akun_dengan_bukti'] / $s['total_akun']) * 100, 1)
                : 0.0;

            $isEligible = $s['total_sp2d'] > 0
                && $s['total_akun'] > 0
                && $persentase > BillingRecommendation::MIN_ELIGIBILITY_PERCENT;

            $rec = $recsByOpd->get($opd->id);

            if ($rec && $rec->status === BillingRecommendation::STATUS_APPROVED) {
                $raceStatus = 'approved';
                $sortTier = 0;
                $terbitCount++;
            } elseif ($rec && $rec->status === BillingRecommendation::STATUS_PENDING) {
                $raceStatus = 'pending';
                $sortTier = 1;
                $pendingCount++;
            } elseif ($isEligible) {
                $raceStatus = 'eligible';
                $sortTier = 2;
                $layakBelumAjukanCount++;
            } else {
                $raceStatus = 'ineligible';
                $sortTier = 3;
                $belumLayakCount++;
            }

            $rows[] = [
                'opd_id' => $opd->id,
                'opd_nama' => $opd->nama_opd,
                'opd_singkatan' => $opd->singkatan,
                'persentase' => $persentase,
                'total_sp2d' => $s['total_sp2d'],
                'total_anggaran' => $s['total_anggaran'],
                'akun_dengan_bukti' => $s['akun_dengan_bukti'],
                'total_akun' => $s['total_akun'],
                'status' => $raceStatus,
                'sort_tier' => $sortTier,
                'nomor_surat' => ($rec && $rec->status === BillingRecommendation::STATUS_APPROVED) ? $rec->nomor_surat : null,
                'reviewed_at' => ($rec && $rec->status === BillingRecommendation::STATUS_APPROVED && $rec->reviewed_at)
                    ? $rec->reviewed_at->format('d/m/Y H:i')
                    : null,
                'reviewed_ts' => ($rec && $rec->status === BillingRecommendation::STATUS_APPROVED && $rec->reviewed_at)
                    ? $rec->reviewed_at->timestamp
                    : PHP_INT_MAX,
                'rec_id' => $rec?->id ?? PHP_INT_MAX,
            ];
        }

        // Urutan klasemen balapan:
        // 1. Rekomendasi Terbit (tercepat disetujui berada di Podium teratas)
        // 2. Menunggu Telaah Inspektur (capaian tertinggi dulu)
        // 3. Layak > 80% belum diajukan (capaian tertinggi dulu)
        // 4. Belum Layak <= 80% (capaian tertinggi dulu)
        usort($rows, function ($a, $b) {
            if ($a['sort_tier'] !== $b['sort_tier']) {
                return $a['sort_tier'] <=> $b['sort_tier'];
            }
            if ($a['sort_tier'] === 0) {
                if ($a['reviewed_ts'] !== $b['reviewed_ts']) {
                    return $a['reviewed_ts'] <=> $b['reviewed_ts'];
                }
                return $a['rec_id'] <=> $b['rec_id'];
            }
            if ($a['persentase'] !== $b['persentase']) {
                return $b['persentase'] <=> $a['persentase'];
            }
            return strcmp($a['opd_nama'], $b['opd_nama']);
        });

        $standings = [];
        foreach ($rows as $i => $r) {
            unset($r['sort_tier'], $r['reviewed_ts'], $r['rec_id']);
            $r['rank'] = $i + 1;
            $standings[] = $r;
        }

        $podium = array_values(array_slice(
            array_filter($standings, fn ($r) => $r['status'] === 'approved'),
            0,
            3
        ));

        return [
            'availableYears' => $availableYears->isNotEmpty() ? $availableYears : collect([(string) $tahun]),
            'tahun' => $tahun,
            'targetTriwulan' => $targetTriwulan,
            'periodeLabel' => BillingRecommendation::labelForTargetTriwulan($targetTriwulan),
            'cakupanLabel' => BillingRecommendation::cakupanForTargetTriwulan($targetTriwulan),
            'updatedAt' => now()->format('d/m/Y H:i:s'),
            'summary' => [
                'total_opd' => count($standings),
                'terbit' => $terbitCount,
                'pending' => $pendingCount,
                'eligible' => $layakBelumAjukanCount,
                'ineligible' => $belumLayakCount,
            ],
            'podium' => $podium,
            'standings' => $standings,
        ];
    }
}
