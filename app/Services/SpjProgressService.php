<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class SpjProgressService
{
    /** @var array<string, array> */
    private array $lookupCache = [];

    /**
     * Terapkan filter standar SP2D (opd_ids, tahun, bulan, triwulan) secara sargable.
     *
     * @param  array<int, int>|null  $opdIds  null = tanpa batasan OPD; [] = tidak ada OPD
     */
    protected function applySp2dFilters(
        Builder $query,
        ?array $opdIds = null,
        ?string $tahun = null,
        ?string $bulan = null,
        ?string $triwulan = null,
        string $alias = 'sp2d',
        ?int $maxTriwulan = null
    ): Builder {
        if ($opdIds !== null) {
            if (empty($opdIds)) {
                $query->whereRaw('1 = 0');
                return $query;
            }
            $query->whereIn("{$alias}.opd_id", $opdIds);
        }

        if ($tahun !== null && $tahun !== '') {
            $yearInt = (int) $tahun;
            if ($bulan !== null && $bulan !== '') {
                $monthInt = (int) $bulan;
                $start = sprintf('%04d-%02d-01', $yearInt, $monthInt);
                $end = date('Y-m-t', strtotime($start));
                $query->whereBetween("{$alias}.tanggal", [$start, $end]);
            } else {
                $query->where("{$alias}.tahun", $yearInt);
            }
        } elseif ($bulan !== null && $bulan !== '') {
            $query->whereMonth("{$alias}.tanggal", (int) $bulan);
        }

        if ($triwulan !== null && $triwulan !== '') {
            $query->where("{$alias}.triwulan", (int) $triwulan);
        } elseif ($maxTriwulan !== null) {
            $query->where("{$alias}.triwulan", '<=', $maxTriwulan);
        }

        return $query;
    }

    /**
     * Hitung seluruh metrik SP2D, SPJ, kelengkapan bukti, status akun, dan nilai anggaran
     * per OPD dalam satu pass (tanpa N+1 dan tanpa Eloquent hydration ribuan baris).
     *
     * @param  array<int, int>|null  $opdIds
     * @return array<int, array<string, mixed>>  Keyed by opd_id
     */
    public function aggregateByOpd(
        ?array $opdIds = null,
        ?string $tahun = null,
        ?string $bulan = null,
        ?string $triwulan = null,
        bool $includeSpjCounts = false,
        ?int $maxTriwulan = null
    ): array {
        if ($opdIds !== null && empty($opdIds)) {
            return [];
        }

        $stats = [];

        // 1. Agregasi SP2D per OPD
        $sp2dRows = $this->applySp2dFilters(
            DB::table('sp2d')->select(
                'sp2d.opd_id',
                DB::raw('COUNT(*) as total_sp2d'),
                DB::raw('COALESCE(SUM(sp2d.jumlah_total), 0) as total_anggaran')
            )->groupBy('sp2d.opd_id'),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->get();

        if ($sp2dRows->isEmpty()) {
            return [];
        }

        foreach ($sp2dRows as $row) {
            $stats[(int) $row->opd_id] = $this->emptyOpdStats(
                (int) $row->total_sp2d,
                (float) $row->total_anggaran
            );
        }

        // 2. Agregasi SPJ per OPD (opsional, untuk ReportController::index)
        if ($includeSpjCounts) {
            $spjRows = $this->applySp2dFilters(
                DB::table('spj')
                    ->join('sp2d', 'sp2d.id', '=', 'spj.sp2d_id')
                    ->select(
                        'sp2d.opd_id',
                        DB::raw('COUNT(*) as total_spj'),
                        DB::raw("SUM(CASE WHEN spj.status = 'reviewed' THEN 1 ELSE 0 END) as spj_reviewed"),
                        DB::raw("SUM(CASE WHEN spj.status IN ('submitted', 'in_review') THEN 1 ELSE 0 END) as spj_proses")
                    )
                    ->groupBy('sp2d.opd_id'),
                $opdIds,
                $tahun,
                $bulan,
                $triwulan,
                'sp2d',
                $maxTriwulan
            )->get();

            foreach ($spjRows as $row) {
                $oid = (int) $row->opd_id;
                if (isset($stats[$oid])) {
                    $stats[$oid]['total_spj'] = (int) $row->total_spj;
                    $stats[$oid]['spj_reviewed'] = (int) $row->spj_reviewed;
                    $stats[$oid]['spj_proses'] = (int) $row->spj_proses;
                    $stats[$oid]['sp2d_belum_upload'] = max($stats[$oid]['total_sp2d'] - (int) $row->total_spj, 0);
                }
            }
        }

        // 3. Lookup set bukti & temuan (4 query ringan via JOIN, tanpa WHERE IN ribuan ID)
        [$buktiKodeSet, $gabunganSp2dSet, $findingsPerKode, $findingsGabungan] =
            $this->fetchBuktiAndFindingsLookups($opdIds, $tahun, $bulan, $triwulan, $maxTriwulan);

        // 4. Single pass atas seluruh akun belanja terfilter (raw stdClass, hemat RAM & CPU)
        $budgetCodes = $this->applySp2dFilters(
            DB::table('sp2d_budget_codes as bc')
                ->join('sp2d', 'sp2d.id', '=', 'bc.sp2d_id')
                ->select('bc.id', 'bc.sp2d_id', 'bc.jumlah', 'sp2d.opd_id'),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->get();

        foreach ($budgetCodes as $code) {
            $oid = (int) $code->opd_id;
            if (!isset($stats[$oid])) {
                continue;
            }

            $s = &$stats[$oid];
            $codeId = (int) $code->id;
            $sp2dId = (int) $code->sp2d_id;
            $nilai = (float) $code->jumlah;

            $s['total_akun']++;
            $s['total_akun_anggaran'] += $nilai;

            $hasBukti = isset($buktiKodeSet[$codeId]) || isset($gabunganSp2dSet[$sp2dId]);
            $status = $findingsPerKode[$codeId] ?? ($findingsGabungan[$sp2dId] ?? null);

            // Untuk Dashboard: hanya hitung akun yang benar-benar punya bukti_belanja
            if ($hasBukti) {
                $s['akun_dengan_bukti_only']++;
            }

            // Untuk Upload SPJ & Rekap Capaian: belum_dibelanjakan dianggap tuntas
            if ($hasBukti || $status === 'belum_dibelanjakan') {
                $s['akun_dengan_bukti']++;
            }

            // Status akun (hitungStatusAkunBelanja) & Nilai anggaran (hitungAnggaranPerStatus)
            if ($status === 'belum_dibelanjakan') {
                $s['akun_lengkap']++;
                $s['akun_belum_dibelanjakan']++;
                $s['anggaran_belum_dibelanjakan'] += $nilai;
                continue;
            }

            if (!$hasBukti) {
                $s['akun_belum_ada_bukti']++;
                $s['anggaran_belum_ada_bukti'] += $nilai;
                continue;
            }

            if ($status === 'lengkap') {
                $s['akun_lengkap']++;
                $s['anggaran_lengkap'] += $nilai;
            } elseif ($status === 'tidak_lengkap') {
                $s['akun_tidak_lengkap']++;
                $s['anggaran_tidak_lengkap'] += $nilai;
                $s['anggaran_perlu_perbaikan'] += $nilai;
            } else {
                $s['akun_belum_dinilai']++;
                // Pada anggaran per status lama, belum_dinilai digabung ke tidak_lengkap
                $s['anggaran_tidak_lengkap'] += $nilai;
                $s['anggaran_belum_dinilai'] += $nilai;
            }
        }
        unset($s);

        return $stats;
    }

    /**
     * Susun matriks status kelengkapan bukti per OPD x Bulan (Januari-Desember)
     * tanpa Eloquent chunking maupun variabel static di dalam closure.
     *
     * @param  array<int, int>|null  $opdIds
     * @return array<int, array<int, object>>  opd_id => [bulan => (object)['status' => ...]]
     */
    public function buildMonthlyMatrix(?array $opdIds, ?string $tahun = null): array
    {
        if ($opdIds !== null && empty($opdIds)) {
            return [];
        }

        $sp2ds = $this->applySp2dFilters(
            DB::table('sp2d')->select('sp2d.id', 'sp2d.opd_id', 'sp2d.tanggal'),
            $opdIds,
            $tahun
        )->get();

        if ($sp2ds->isEmpty()) {
            return [];
        }

        [$buktiKodeSet, $gabunganSp2dSet, $findingsPerKode, $findingsGabungan] =
            $this->fetchBuktiAndFindingsLookups($opdIds, $tahun);

        $budgetCodes = $this->applySp2dFilters(
            DB::table('sp2d_budget_codes as bc')
                ->join('sp2d', 'sp2d.id', '=', 'bc.sp2d_id')
                ->select('bc.id', 'bc.sp2d_id'),
            $opdIds,
            $tahun
        )->get();

        $sp2dStatus = [];
        foreach ($budgetCodes as $code) {
            $sp2dId = (int) $code->sp2d_id;
            $codeId = (int) $code->id;

            if (!isset($sp2dStatus[$sp2dId])) {
                $sp2dStatus[$sp2dId] = ['total' => 0, 'lengkap' => 0, 'belum_ada_bukti' => 0];
            }

            $sp2dStatus[$sp2dId]['total']++;
            $status = $findingsPerKode[$codeId] ?? ($findingsGabungan[$sp2dId] ?? null);

            if ($status === 'belum_dibelanjakan') {
                $sp2dStatus[$sp2dId]['lengkap']++;
                continue;
            }

            $hasBukti = isset($buktiKodeSet[$codeId]) || isset($gabunganSp2dSet[$sp2dId]);
            if (!$hasBukti) {
                $sp2dStatus[$sp2dId]['belum_ada_bukti']++;
                continue;
            }

            if ($status === 'lengkap') {
                $sp2dStatus[$sp2dId]['lengkap']++;
            }
        }

        $sp2dLevelByMonth = [];
        foreach ($sp2ds as $sp2d) {
            if (empty($sp2d->tanggal)) {
                continue;
            }

            // Format DATE di MySQL/SQLite adalah YYYY-MM-DD
            $month = (int) substr((string) $sp2d->tanggal, 5, 2);
            if ($month < 1 || $month > 12) {
                continue;
            }

            $st = $sp2dStatus[(int) $sp2d->id] ?? ['total' => 0, 'lengkap' => 0, 'belum_ada_bukti' => 0];

            if ($st['total'] === 0 || $st['belum_ada_bukti'] === $st['total']) {
                $sp2dLevelStatus = 'belum_upload';
            } elseif ($st['lengkap'] === $st['total']) {
                $sp2dLevelStatus = 'lengkap';
            } else {
                $sp2dLevelStatus = 'tidak_lengkap';
            }

            $sp2dLevelByMonth[(int) $sp2d->opd_id][$month][] = $sp2dLevelStatus;
        }

        $matrix = [];
        foreach ($sp2dLevelByMonth as $opdId => $months) {
            foreach ($months as $month => $statuses) {
                $unique = array_unique($statuses);
                $monthStatus = count($unique) === 1 ? $unique[0] : 'tidak_lengkap';
                $matrix[$opdId][$month] = (object) ['status' => $monthStatus];
            }
        }

        return $matrix;
    }

    /**
     * Ambil daftar tahun SP2D unik secara efisien (tanpa memuat seluruh kolom tanggal).
     *
     * @return \Illuminate\Support\Collection<int, string>
     */
    public function availableYears(?int $opdId = null): \Illuminate\Support\Collection
    {
        $query = DB::table('sp2d')->whereNotNull('tahun');
        if ($opdId !== null) {
            $query->where('opd_id', $opdId);
        }

        return $query->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($y) => (string) $y)
            ->values();
    }

    /**
     * Kembalikan array kosong default untuk satu OPD.
     *
     * @return array<string, mixed>
     */
    public function emptyOpdStats(int $totalSp2d = 0, float $totalAnggaran = 0.0): array
    {
        return [
            'total_sp2d' => $totalSp2d,
            'total_anggaran' => $totalAnggaran,
            'total_spj' => 0,
            'spj_reviewed' => 0,
            'spj_proses' => 0,
            'sp2d_belum_upload' => $totalSp2d,
            'total_akun' => 0,
            'akun_dengan_bukti_only' => 0,
            'akun_dengan_bukti' => 0,
            'akun_lengkap' => 0,
            'akun_belum_dibelanjakan' => 0,
            'akun_tidak_lengkap' => 0,
            'akun_belum_ada_bukti' => 0,
            'akun_belum_dinilai' => 0,
            'anggaran_lengkap' => 0.0,
            'anggaran_tidak_lengkap' => 0.0,
            'anggaran_perlu_perbaikan' => 0.0,
            'anggaran_belum_dinilai' => 0.0,
            'anggaran_belum_dibelanjakan' => 0.0,
            'anggaran_belum_ada_bukti' => 0.0,
            'total_akun_anggaran' => 0.0,
        ];
    }

    /**
     * Ambil 4 lookup map (bukti per kode, bukti gabungan, temuan per kode, temuan gabungan)
     * untuk seluruh SP2D terfilter dalam 4 query JOIN.
     *
     * @param  array<int, int>|null  $opdIds
     * @return array{0: array<int, int>, 1: array<int, int>, 2: array<int, ?string>, 3: array<int, ?string>}
     */
    protected function fetchBuktiAndFindingsLookups(
        ?array $opdIds = null,
        ?string $tahun = null,
        ?string $bulan = null,
        ?string $triwulan = null,
        ?int $maxTriwulan = null
    ): array {
        $cacheKey = md5(json_encode([$opdIds, $tahun, $bulan, $triwulan, $maxTriwulan]));
        if (isset($this->lookupCache[$cacheKey])) {
            return $this->lookupCache[$cacheKey];
        }

        $buktiKodeIds = $this->applySp2dFilters(
            DB::table('spj_documents')
                ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
                ->join('sp2d', 'sp2d.id', '=', 'spj.sp2d_id')
                ->where('spj_documents.document_type', 'bukti_belanja')
                ->whereNotNull('spj_documents.sp2d_budget_code_id')
                ->distinct(),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->pluck('spj_documents.sp2d_budget_code_id')->all();

        $gabunganSp2dIds = $this->applySp2dFilters(
            DB::table('spj_documents')
                ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
                ->join('sp2d', 'sp2d.id', '=', 'spj.sp2d_id')
                ->where('spj_documents.document_type', 'bukti_belanja')
                ->whereNull('spj_documents.sp2d_budget_code_id')
                ->distinct(),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->pluck('spj.sp2d_id')->all();

        $findingsPerKode = $this->applySp2dFilters(
            DB::table('spj_findings')
                ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
                ->join('sp2d', 'sp2d.id', '=', 'spj.sp2d_id')
                ->whereNotNull('spj_findings.sp2d_budget_code_id'),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->pluck('spj_findings.status_bukti', 'spj_findings.sp2d_budget_code_id')->all();

        $findingsGabungan = $this->applySp2dFilters(
            DB::table('spj_findings')
                ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
                ->join('sp2d', 'sp2d.id', '=', 'spj.sp2d_id')
                ->whereNull('spj_findings.sp2d_budget_code_id'),
            $opdIds,
            $tahun,
            $bulan,
            $triwulan,
            'sp2d',
            $maxTriwulan
        )->pluck('spj_findings.status_bukti', 'spj.sp2d_id')->all();

        return $this->lookupCache[$cacheKey] = [
            array_flip($buktiKodeIds),
            array_flip($gabunganSp2dIds),
            $findingsPerKode,
            $findingsGabungan,
        ];
    }
}
