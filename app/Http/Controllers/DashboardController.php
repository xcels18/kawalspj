<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\AuditorOpdAssignment;
use App\Models\BillingRecommendation;
use App\Models\Opd;
use App\Models\Sp2d;
use App\Models\Spj;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public const SETTING_KEY_EXCLUDED_OPDS = 'dashboard_excluded_opd_ids';

    protected function getExcludedOpdIds(): array
    {
        $raw = AppSetting::getValue(self::SETTING_KEY_EXCLUDED_OPDS, '[]');
        $decoded = json_decode((string) $raw, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_unique(array_map('intval', array_filter($decoded, 'is_numeric'))));
    }

    public function updateExcludedOpds(Request $request)
    {
        $user = auth()->user();
        abort_unless($user->hasRole('admin') || $user->hasRole('inspektur'), 403);

        $validated = $request->validate([
            'excluded_opd_ids' => 'nullable|array',
            'excluded_opd_ids.*' => 'integer|exists:opds,id',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['excluded_opd_ids'] ?? [])));

        AppSetting::setValue(self::SETTING_KEY_EXCLUDED_OPDS, json_encode($ids), $user->id);

        ActivityLogger::log(
            'update',
            'dashboard_setting',
            'Memperbarui pengecualian OPD pada Dashboard (' . count($ids) . ' OPD dikecualikan)'
        );

        return redirect()->route('dashboard')
            ->with('success', count($ids) > 0
                ? count($ids) . ' OPD berhasil dikecualikan dari perhitungan Dashboard.'
                : 'Semua OPD kembali dimasukkan ke dalam perhitungan Dashboard.');
    }

    public function index(SpjProgressService $progressService)
    {
        $user = auth()->user();

        if ($user->hasRole('aklap') && !$user->hasRole('admin') && !$user->hasRole('inspektur')) {
            return redirect()->route('aklap.register');
        }

        $isAdminInspektorat = $user->hasRole('admin') || $user->hasRole('inspektur');
        $isIrban = $user->isIrbanLike();

        $assignedOpdIds = [];
        if ($isIrban) {
            $assignedOpdIds = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())->pluck('opd_id')->toArray();
        }

        $allOpdsForExclusion = $isAdminInspektorat
            ? Opd::orderBy('nama_opd')->get(['id', 'nama_opd', 'singkatan'])
            : collect();
        $excludedOpdIds = $this->getExcludedOpdIds();

        // Batasan wilayah kerja: admin & inspektur melihat seluruh OPD (dikurangi pengecualian),
        // irban hanya OPD yang menjadi wilayah kerjanya (dikurangi pengecualian), opd_admin/kepala_opd hanya OPD-nya sendiri.
        if ($isAdminInspektorat) {
            if (!empty($excludedOpdIds)) {
                $opdScope = $allOpdsForExclusion->pluck('id')
                    ->reject(fn ($id) => in_array((int) $id, $excludedOpdIds, true))
                    ->values()
                    ->all();
            } else {
                $opdScope = null; // tanpa batasan
            }
        } elseif ($isIrban) {
            $opdScope = array_values(array_diff($assignedOpdIds, $excludedOpdIds));
        } else {
            $opdScope = $user->opd_id ? [$user->opd_id] : [];
        }

        $opdsForRanking = ($opdScope === null
            ? Opd::orderBy('nama_opd')->get(['id', 'nama_opd', 'singkatan'])
            : Opd::whereIn('id', $opdScope ?: [0])->orderBy('nama_opd')->get(['id', 'nama_opd', 'singkatan']));

        $totalOpd = $opdsForRanking->count();

        $spjBase = DB::table('spj');
        if ($opdScope !== null) {
            $spjBase->whereIn('opd_id', $opdScope ?: [0]);
        }

        $totalSpjUploaded = (clone $spjBase)->distinct()->count('sp2d_id');

        // SP2D yang belum diupload SPJ-nya (menggunakan NOT EXISTS agar tanpa WHERE NOT IN ribuan ID)
        $sp2dBelumQuery = DB::table('sp2d')
            ->whereNotExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('spj')
                    ->whereColumn('spj.sp2d_id', 'sp2d.id');
            });
        if ($opdScope !== null) {
            $sp2dBelumQuery->whereIn('sp2d.opd_id', $opdScope ?: [0]);
        }
        $sp2dBelumUpload = $sp2dBelumQuery->count();

        // SPJ yang sudah mendapat catatan reviu (temuan)
        $spjWithFindings = Spj::query()
            ->when($opdScope !== null, fn ($q) => $q->whereIn('opd_id', $opdScope ?: [0]))
            ->whereHas('findings')
            ->count();

        // Agregasi SP2D, akun belanja, dan kelengkapan bukti per OPD dalam satu pass
        $statsByOpd = $progressService->aggregateByOpd($opdScope);

        $totalSp2d = 0;
        $totalAkunBelanja = 0;
        $akunBelanjaDenganBukti = 0;
        $totalAnggaran = 0.0;
        $totalAkunAnggaran = 0.0;
        $anggaranLengkap = 0.0;
        $anggaranTidakLengkap = 0.0;
        $anggaranBelumDinilai = 0.0;
        $anggaranBelumAdaBukti = 0.0;
        $akunLengkap = 0;
        $akunTidakLengkap = 0;
        $akunBelumDinilai = 0;
        $akunBelumAdaBukti = 0;

        foreach ($statsByOpd as $s) {
            $totalSp2d += $s['total_sp2d'];
            $totalAkunBelanja += $s['total_akun'];
            $akunBelanjaDenganBukti += $s['akun_dengan_bukti'];
            $totalAnggaran += $s['total_anggaran'];
            $totalAkunAnggaran += $s['total_akun_anggaran'];
            $anggaranLengkap += $s['anggaran_lengkap'] + $s['anggaran_belum_dibelanjakan'];
            $anggaranTidakLengkap += $s['anggaran_perlu_perbaikan'];
            $anggaranBelumDinilai += $s['anggaran_belum_dinilai'];
            $anggaranBelumAdaBukti += $s['anggaran_belum_ada_bukti'];
            $akunLengkap += $s['akun_lengkap'];
            $akunTidakLengkap += $s['akun_tidak_lengkap'];
            $akunBelumDinilai += $s['akun_belum_dinilai'];
            $akunBelumAdaBukti += $s['akun_belum_ada_bukti'];
        }

        $persentaseBukti = $totalAkunBelanja > 0
            ? round(($akunBelanjaDenganBukti / $totalAkunBelanja) * 100, 1)
            : 0;

        // Rata-rata sederhana persentase per OPD (seluruh OPD dalam scope, termasuk yang 0%)
        $opdPercentages = $opdsForRanking->map(function ($opd) use ($statsByOpd) {
            $s = $statsByOpd[$opd->id] ?? null;
            if (!$s || $s['total_akun'] === 0) {
                return 0.0;
            }
            return round(($s['akun_dengan_bukti'] / $s['total_akun']) * 100, 1);
        });
        $rataPersentaseOpd = $opdPercentages->count() > 0 ? round($opdPercentages->avg(), 1) : 0.0;

        // Ringkasan Rekomendasi Tagihan
        $recQuery = BillingRecommendation::query();
        if ($opdScope !== null) {
            $recQuery->whereIn('opd_id', $opdScope ?: [0]);
        }
        $recCounts = (clone $recQuery)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $recSummary = (object) [
            'pending' => (int) ($recCounts[BillingRecommendation::STATUS_PENDING] ?? 0),
            'approved' => (int) ($recCounts[BillingRecommendation::STATUS_APPROVED] ?? 0),
            'rejected' => (int) ($recCounts[BillingRecommendation::STATUS_REJECTED] ?? 0),
            'min_percent_label' => BillingRecommendation::formatThreshold(BillingRecommendation::currentMinEligibilityPercent()),
        ];

        // Ranking seluruh OPD yang memiliki SP2D
        $rankedOpds = $opdsForRanking->map(function ($opd) use ($statsByOpd) {
            $s = $statsByOpd[$opd->id] ?? null;
            if (!$s || $s['total_sp2d'] === 0) {
                return null;
            }

            $totalAkunOpd = $s['total_akun'];
            $akunBuktiOpd = $s['akun_dengan_bukti'];
            $pct = $totalAkunOpd > 0 ? round(($akunBuktiOpd / $totalAkunOpd) * 100, 1) : 0;

            return (object) [
                'opd' => $opd,
                'total_sp2d' => $s['total_sp2d'],
                'total_anggaran' => $s['total_anggaran'],
                'anggaran_belum_ada_bukti' => $s['anggaran_belum_ada_bukti'],
                'total_akun' => $totalAkunOpd,
                'akun_dengan_bukti' => $akunBuktiOpd,
                'akun_belum_ada_bukti' => $s['akun_belum_ada_bukti'],
                'akun_tidak_lengkap' => $s['akun_tidak_lengkap'],
                'persentase' => $pct,
            ];
        })->filter();

        // Top 5 OPD Kinerja Terbaik
        $topOpds = $rankedOpds
            ->sort(function ($a, $b) {
                if ($a->persentase !== $b->persentase) {
                    return $b->persentase <=> $a->persentase;
                }
                if ($a->akun_dengan_bukti !== $b->akun_dengan_bukti) {
                    return $b->akun_dengan_bukti <=> $a->akun_dengan_bukti;
                }
                return $b->total_sp2d <=> $a->total_sp2d;
            })
            ->take(5)
            ->values();

        // 5 OPD Perlu Perhatian (Capaian Terendah)
        $bottomOpds = $rankedOpds
            ->sort(function ($a, $b) {
                if ($a->persentase !== $b->persentase) {
                    return $a->persentase <=> $b->persentase;
                }
                return $b->anggaran_belum_ada_bukti <=> $a->anggaran_belum_ada_bukti;
            })
            ->take(5)
            ->values();

        // Rekap per Wilayah Irban (khusus Admin & Inspektur)
        $irbanSummaries = collect();
        if ($isAdminInspektorat) {
            $irbans = User::role('irban')
                ->with('auditorOpdAssignments:user_id,opd_id')
                ->orderBy('jabatan')
                ->orderBy('name')
                ->get(['id', 'name', 'jabatan']);

            foreach ($irbans as $irban) {
                $ids = $irban->auditorOpdAssignments->pluck('opd_id')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->reject(fn ($id) => in_array($id, $excludedOpdIds, true))
                    ->values()
                    ->all();
                $iSp2d = 0;
                $iAnggaran = 0.0;
                $iBelumBukti = 0.0;
                $iTotalAkun = 0;
                $iAkunBukti = 0;
                $iOpdPcts = [];

                foreach ($ids as $oid) {
                    if (!isset($statsByOpd[$oid])) {
                        $iOpdPcts[] = 0.0;
                        continue;
                    }
                    $st = $statsByOpd[$oid];
                    $iSp2d += $st['total_sp2d'];
                    $iAnggaran += $st['total_anggaran'];
                    $iBelumBukti += $st['anggaran_belum_ada_bukti'];
                    $iTotalAkun += $st['total_akun'];
                    $iAkunBukti += $st['akun_dengan_bukti'];
                    $iOpdPcts[] = $st['total_akun'] > 0
                        ? round(($st['akun_dengan_bukti'] / $st['total_akun']) * 100, 1)
                        : 0.0;
                }

                $irbanSummaries->push((object) [
                    'id' => $irban->id,
                    'label' => $irban->jabatan ?: $irban->name,
                    'nama' => $irban->name,
                    'total_opd' => count($ids),
                    'total_sp2d' => $iSp2d,
                    'total_anggaran' => $iAnggaran,
                    'anggaran_belum_ada_bukti' => $iBelumBukti,
                    'total_akun' => $iTotalAkun,
                    'akun_dengan_bukti' => $iAkunBukti,
                    'persentase' => $iTotalAkun > 0 ? round(($iAkunBukti / $iTotalAkun) * 100, 1) : 0.0,
                    'rata_opd' => count($iOpdPcts) > 0 ? round(array_sum($iOpdPcts) / count($iOpdPcts), 1) : 0.0,
                ]);
            }
        }

        // Rekap SP2D UP (Uang Persediaan) terpisah karena UP tidak memiliki rincian akun belanja
        $upBaseQuery = DB::table('sp2d')
            ->join('opds', 'opds.id', '=', 'sp2d.opd_id')
            ->where('sp2d.nomor_sp2d', 'like', '%/SP2D/UP/%');
        if ($opdScope !== null) {
            $upBaseQuery->whereIn('sp2d.opd_id', $opdScope ?: [0]);
        }

        $upRows = $upBaseQuery
            ->select(
                'sp2d.id',
                'sp2d.opd_id',
                'sp2d.nomor_sp2d',
                'sp2d.tanggal',
                'sp2d.tahun',
                'sp2d.jumlah_total',
                'opds.nama_opd',
                'opds.singkatan'
            )
            ->orderByDesc('sp2d.jumlah_total')
            ->get();

        $upSp2dIds = $upRows->pluck('id')->all();
        $upOpdIds = $upRows->pluck('opd_id')->unique()->values()->all();

        $upSpjBySp2d = !empty($upSp2dIds)
            ? DB::table('spj')
                ->whereIn('sp2d_id', $upSp2dIds)
                ->select('sp2d_id', DB::raw('MAX(status) as status'), DB::raw('COUNT(*) as total_spj'))
                ->groupBy('sp2d_id')
                ->get()
                ->keyBy('sp2d_id')
            : collect();

        $upFindingBySp2d = !empty($upSp2dIds)
            ? DB::table('spj_findings as f')
                ->join('spj', 'spj.id', '=', 'f.spj_id')
                ->whereIn('spj.sp2d_id', $upSp2dIds)
                ->whereNotNull('f.status_bukti')
                ->orderBy('f.id')
                ->pluck('f.status_bukti', 'spj.sp2d_id')
            : collect();

        $guByOpd = !empty($upOpdIds)
            ? DB::table('sp2d')
                ->whereIn('opd_id', $upOpdIds)
                ->where('nomor_sp2d', 'like', '%/SP2D/GU/%')
                ->select('opd_id', DB::raw('COUNT(*) as gu_count'), DB::raw('COALESCE(SUM(jumlah_total), 0) as gu_total'))
                ->groupBy('opd_id')
                ->get()
                ->keyBy('opd_id')
            : collect();

        $upSp2dList = $upRows->map(function ($row) use ($upSpjBySp2d, $upFindingBySp2d, $guByOpd) {
            $spjInfo = $upSpjBySp2d->get($row->id);
            $guInfo = $guByOpd->get($row->opd_id);
            $hasSpj = $spjInfo !== null;
            $guCount = (int) ($guInfo->gu_count ?? 0);

            return (object) [
                'id' => (int) $row->id,
                'opd_id' => (int) $row->opd_id,
                'nama_opd' => $row->nama_opd,
                'singkatan' => $row->singkatan,
                'nomor_sp2d' => $row->nomor_sp2d,
                'tanggal' => $row->tanggal,
                'jumlah_total' => (float) $row->jumlah_total,
                'has_spj' => $hasSpj,
                'spj_status' => $spjInfo->status ?? null,
                'status_bukti' => $upFindingBySp2d->get($row->id),
                'gu_count' => $guCount,
                'gu_total' => (float) ($guInfo->gu_total ?? 0),
            ];
        })->sort(function ($a, $b) {
            // Prioritaskan yang belum upload SPJ UP, lalu yang belum ada GU, lalu nominal terbesar
            if ($a->has_spj !== $b->has_spj) {
                return $a->has_spj <=> $b->has_spj;
            }
            if (($a->gu_count === 0) !== ($b->gu_count === 0)) {
                return ($b->gu_count === 0) <=> ($a->gu_count === 0);
            }
            return $b->jumlah_total <=> $a->jumlah_total;
        })->values();

        $upSummary = (object) [
            'total_sp2d' => $upSp2dList->count(),
            'total_dana' => (float) $upSp2dList->sum('jumlah_total'),
            'belum_spj_count' => $upSp2dList->where('has_spj', false)->count(),
            'belum_spj_dana' => (float) $upSp2dList->where('has_spj', false)->sum('jumlah_total'),
            'sudah_spj_count' => $upSp2dList->where('has_spj', true)->count(),
            'belum_gu_count' => $upSp2dList->where('gu_count', 0)->count(),
        ];

        // Tren pencairan SP2D per bulan (Total & per OPD untuk dropdown diagram garis)
        $monthlyQuery = DB::table('sp2d')
            ->whereNotNull('tanggal')
            ->selectRaw('opd_id, MONTH(tanggal) as bulan, COALESCE(SUM(jumlah_total), 0) as total, COUNT(*) as jumlah_sp2d')
            ->groupBy('opd_id', DB::raw('MONTH(tanggal)'));
        if ($opdScope !== null) {
            $monthlyQuery->whereIn('opd_id', $opdScope ?: [0]);
        }
        $monthlyRows = $monthlyQuery->get();

        $monthlyTotal = array_fill(0, 12, 0.0);
        $monthlyTotalCount = array_fill(0, 12, 0);
        $monthlyByOpd = [];

        foreach ($monthlyRows as $mRow) {
            $monthIdx = (int) $mRow->bulan - 1;
            if ($monthIdx < 0 || $monthIdx > 11) {
                continue;
            }
            $opdIdKey = (string) $mRow->opd_id;
            $val = (float) $mRow->total;
            $cnt = (int) $mRow->jumlah_sp2d;

            $monthlyTotal[$monthIdx] += $val;
            $monthlyTotalCount[$monthIdx] += $cnt;

            if (!isset($monthlyByOpd[$opdIdKey])) {
                $monthlyByOpd[$opdIdKey] = [
                    'totals' => array_fill(0, 12, 0.0),
                    'counts' => array_fill(0, 12, 0),
                ];
            }
            $monthlyByOpd[$opdIdKey]['totals'][$monthIdx] += $val;
            $monthlyByOpd[$opdIdKey]['counts'][$monthIdx] += $cnt;
        }

        $monthlyChartData = [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'all' => [
                'totals' => $monthlyTotal,
                'counts' => $monthlyTotalCount,
            ],
            'byOpd' => $monthlyByOpd,
            'opds' => $opdsForRanking->map(fn ($o) => [
                'id' => (string) $o->id,
                'nama' => $o->nama_opd,
            ])->values()->all(),
        ];

        // Analisis Akun Belanja yang paling banyak ditagihkan per bulan
        $akunMonthQuery = DB::table('sp2d_budget_codes as bc')
            ->join('sp2d', 'sp2d.id', '=', 'bc.sp2d_id')
            ->whereNotNull('sp2d.tanggal')
            ->selectRaw('MONTH(sp2d.tanggal) as bulan, bc.kode_belanja, MAX(bc.uraian) as uraian, COALESCE(SUM(bc.jumlah), 0) as total_nilai, COUNT(*) as frekuensi, COUNT(DISTINCT sp2d.opd_id) as jumlah_opd')
            ->groupBy(DB::raw('MONTH(sp2d.tanggal)'), 'bc.kode_belanja');
        if ($opdScope !== null) {
            $akunMonthQuery->whereIn('sp2d.opd_id', $opdScope ?: [0]);
        }
        $akunMonthRows = $akunMonthQuery->get();

        $akunByMonthRaw = [];
        $akunAllMap = [];
        $monthNilaiTotals = array_fill(1, 12, 0.0);
        $monthFrekTotals = array_fill(1, 12, 0);
        $allNilaiTotal = 0.0;
        $allFrekTotal = 0;

        foreach ($akunMonthRows as $ar) {
            $m = (int) $ar->bulan;
            if ($m < 1 || $m > 12) {
                continue;
            }
            $kode = trim((string) $ar->kode_belanja);
            $uraian = trim((string) ($ar->uraian ?: $kode));
            $nilai = (float) $ar->total_nilai;
            $frek = (int) $ar->frekuensi;
            $opdCnt = (int) $ar->jumlah_opd;

            $monthNilaiTotals[$m] += $nilai;
            $monthFrekTotals[$m] += $frek;
            $allNilaiTotal += $nilai;
            $allFrekTotal += $frek;

            $akunByMonthRaw[$m][] = [
                'kode' => $kode,
                'uraian' => $uraian,
                'total' => $nilai,
                'frekuensi' => $frek,
                'jumlah_opd' => $opdCnt,
            ];

            if (!isset($akunAllMap[$kode])) {
                $akunAllMap[$kode] = [
                    'kode' => $kode,
                    'uraian' => $uraian,
                    'total' => 0.0,
                    'frekuensi' => 0,
                    'jumlah_opd' => 0,
                ];
            }
            $akunAllMap[$kode]['total'] += $nilai;
            $akunAllMap[$kode]['frekuensi'] += $frek;
            $akunAllMap[$kode]['jumlah_opd'] = max($akunAllMap[$kode]['jumlah_opd'], $opdCnt);
        }

        $formatTopAccounts = function (array $items, float $totalNilai, int $totalFrek): array {
            $byNominal = $items;
            usort($byNominal, fn ($a, $b) => $b['total'] <=> $a['total']);
            $byNominal = array_slice($byNominal, 0, 10);

            $byFrek = $items;
            usort($byFrek, fn ($a, $b) => $b['frekuensi'] !== $a['frekuensi']
                ? ($b['frekuensi'] <=> $a['frekuensi'])
                : ($b['total'] <=> $a['total']));
            $byFrek = array_slice($byFrek, 0, 10);

            $enrich = fn ($list) => array_map(fn ($it) => array_merge($it, [
                'pct_nilai' => $totalNilai > 0 ? round(($it['total'] / $totalNilai) * 100, 1) : 0.0,
                'pct_frek' => $totalFrek > 0 ? round(($it['frekuensi'] / $totalFrek) * 100, 1) : 0.0,
            ]), $list);

            return [
                'total_nilai' => $totalNilai,
                'total_frek' => $totalFrek,
                'by_nominal' => $enrich($byNominal),
                'by_frekuensi' => $enrich($byFrek),
            ];
        };

        $budgetAccountAnalysis = [
            'all' => $formatTopAccounts(array_values($akunAllMap), $allNilaiTotal, $allFrekTotal),
            'byMonth' => [],
        ];
        for ($m = 1; $m <= 12; $m++) {
            $budgetAccountAnalysis['byMonth'][(string) $m] = $formatTopAccounts(
                $akunByMonthRaw[$m] ?? [],
                $monthNilaiTotals[$m],
                $monthFrekTotals[$m]
            );
        }

        return view('dashboard', compact(
            'totalOpd',
            'totalSp2d',
            'totalSpjUploaded',
            'sp2dBelumUpload',
            'spjWithFindings',
            'totalAkunBelanja',
            'akunBelanjaDenganBukti',
            'persentaseBukti',
            'rataPersentaseOpd',
            'totalAnggaran',
            'totalAkunAnggaran',
            'anggaranLengkap',
            'anggaranTidakLengkap',
            'anggaranBelumDinilai',
            'anggaranBelumAdaBukti',
            'akunLengkap',
            'akunTidakLengkap',
            'akunBelumDinilai',
            'akunBelumAdaBukti',
            'recSummary',
            'topOpds',
            'bottomOpds',
            'irbanSummaries',
            'isAdminInspektorat',
            'allOpdsForExclusion',
            'excludedOpdIds',
            'upSp2dList',
            'upSummary',
            'monthlyChartData',
            'budgetAccountAnalysis'
        ));
    }
}
