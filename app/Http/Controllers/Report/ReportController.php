<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\AuditorOpdAssignment;
use App\Models\Opd;
use App\Models\Sp2d;
use App\Models\Sp2dBudgetCode;
use App\Models\Spj;
use App\Models\SpjFinding;
use App\Models\User;
use App\Services\SpjProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Scoping wilayah kerja laporan:
     * - admin, inspektur & sekretaris: null (tidak dibatasi, dapat melihat seluruh OPD)
     * - irban: array id OPD yang menjadi wilayah kerjanya (auditor_opd_assignments)
     * - user OPD lainnya (opd_admin/kepala_opd): array berisi OPD miliknya sendiri
     */
    protected function scopedOpdIds(): ?array
    {
        $user = auth()->user();

        if ($user->canViewAllOpds()) {
            return null;
        }

        if ($user->hasRole('irban')) {
            return AuditorOpdAssignment::where('user_id', $user->id)->pluck('opd_id')->toArray();
        }

        return $user->opd_id ? [$user->opd_id] : [];
    }

    public function index(Request $request)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        $opdQuery = $assignedOpdIds === null
            ? Opd::query()
            : Opd::whereIn('id', $assignedOpdIds ?: [0]);

        if ($request->filled('search')) {
            $opdQuery->where('nama_opd', 'like', '%' . $request->input('search') . '%');
        }

        $opds = $opdQuery->orderBy('nama_opd')->get();

        // Halaman Laporan kini hanya memiliki satu tampilan: fokus per bulan
        // (tampilan "Ringkasan OPD" lama sudah dihapus agar tidak membingungkan).
        $view = 'bulanan';
        $tahun = $request->input('tahun');
        // Defaultnya TIDAK memfilter bulan (kosong / "Semua Bulan") saat
        // halaman pertama kali dibuka, bukan bulan berjalan. Pengguna bisa
        // memilih bulan atau triwulan tertentu secara eksplisit lewat form.
        $triwulan = $request->filled('triwulan') ? $request->input('triwulan') : null;
        $bulan = $triwulan ? null : ($request->input('bulan') ?: null);

        // Tetap dihitung untuk kebutuhan cetak PDF/Excel (lihat exportLaporanRingkasan).
        $progressService = app(SpjProgressService::class);
        $opdIds = $opds->pluck('id')->all();

        $monthlyMatrix = $progressService->buildMonthlyMatrix($opdIds, $tahun);
        $statsByOpd = $progressService->aggregateByOpd($opdIds, $tahun, $bulan, $triwulan, true);

        $opdReports = $opds->map(function ($opd) use ($statsByOpd, $progressService) {
            $s = $statsByOpd[$opd->id] ?? $progressService->emptyOpdStats();

            $totalAkun = $s['total_akun'];
            $lengkap = $s['akun_lengkap'];
            $persentaseLengkap = $totalAkun > 0 ? round(($lengkap / $totalAkun) * 100, 1) : 0;
            $persentaseLengkapAnggaran = $s['total_akun_anggaran'] > 0
                ? round(($s['anggaran_lengkap'] / $s['total_akun_anggaran']) * 100, 1)
                : 0;

            return (object) [
                'opd' => $opd,
                'total_sp2d' => $s['total_sp2d'],
                'total_anggaran' => $s['total_anggaran'],
                'sp2d_belum_upload' => $s['sp2d_belum_upload'],
                'spj_proses' => $s['spj_proses'],
                'spj_reviewed' => $s['spj_reviewed'],
                'total_akun' => $totalAkun,
                'akun_lengkap' => $lengkap,
                'akun_tidak_lengkap' => $s['akun_tidak_lengkap'],
                'akun_belum_dinilai' => $s['akun_belum_dinilai'],
                'akun_belum_ada_bukti' => $s['akun_belum_ada_bukti'],
                'persentase_lengkap' => $persentaseLengkap,
                'anggaran_lengkap' => $s['anggaran_lengkap'],
                'anggaran_tidak_lengkap' => $s['anggaran_tidak_lengkap'],
                'anggaran_belum_dibelanjakan' => $s['anggaran_belum_dibelanjakan'],
                'anggaran_belum_ada_bukti' => $s['anggaran_belum_ada_bukti'],
                'total_akun_anggaran' => $s['total_akun_anggaran'],
                'persentase_lengkap_anggaran' => $persentaseLengkapAnggaran,
            ];
        });

        // Prioritaskan OPD dengan persentase kelengkapan (nilai anggaran) paling
        // rendah di bagian atas tabel agar keputusan bisa diambil lebih cepat.
        $opdReports = $opdReports->sortBy('persentase_lengkap_anggaran')->values();

        $summary = (object) [
            'total_opd' => $opdReports->count(),
            'total_sp2d' => $opdReports->sum('total_sp2d'),
            'total_anggaran' => $opdReports->sum('total_anggaran'),
            'spj_proses' => $opdReports->sum('spj_proses'),
            'spj_reviewed' => $opdReports->sum('spj_reviewed'),
            'total_akun' => $opdReports->sum('total_akun'),
            'akun_lengkap' => $opdReports->sum('akun_lengkap'),
            'akun_tidak_lengkap' => $opdReports->sum('akun_tidak_lengkap'),
            'akun_belum_dinilai' => $opdReports->sum('akun_belum_dinilai'),
            'akun_belum_ada_bukti' => $opdReports->sum('akun_belum_ada_bukti'),
            'anggaran_lengkap' => $opdReports->sum('anggaran_lengkap'),
            'anggaran_tidak_lengkap' => $opdReports->sum('anggaran_tidak_lengkap'),
            'anggaran_belum_dibelanjakan' => $opdReports->sum('anggaran_belum_dibelanjakan'),
            'anggaran_belum_ada_bukti' => $opdReports->sum('anggaran_belum_ada_bukti'),
            'total_akun_anggaran' => $opdReports->sum('total_akun_anggaran'),
        ];

        $availableYears = app(SpjProgressService::class)->availableYears();

        if ($request->filled('export')) {
            return $this->exportLaporanRingkasan($request, $view, $opdReports, $summary, $monthlyMatrix, $tahun, $bulan, $triwulan);
        }

        return view('reports.index', [
            'opdReports' => $opdReports,
            'summary' => $summary,
            'availableYears' => $availableYears,
            'view' => $view,
            'monthlyMatrix' => $monthlyMatrix,
            'bulan' => $bulan,
            'triwulan' => $triwulan,
        ]);
    }

    /**
     * Nama bulan (Januari-Desember) untuk keperluan label kolom/laporan.
     */
    protected function bulanLabel(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }

    /**
     * Cetak laporan cepat (PDF/Excel) dari halaman Laporan, mengikuti
     * tampilan yang sedang aktif (Ringkasan OPD atau Per Bulan) beserta
     * filter yang sedang diterapkan (tahun/bulan/pencarian).
     */
    protected function exportLaporanRingkasan(
        Request $request,
        string $view,
        $opdReports,
        $summary,
        array $monthlyMatrix,
        ?string $tahun,
        ?string $bulan,
        ?string $triwulan = null
    ) {
        $bulanLabel = $this->bulanLabel();

        $meta = [
            'tahun' => $tahun,
            'periode' => $tahun ? 'Tahun ' . $tahun : 'Semua Tahun',
            'bulan_label' => $bulan ? ($bulanLabel[(int) $bulan] ?? null) : null,
            'triwulan_label' => $triwulan ? 'Triwulan ' . $triwulan : null,
            'dicetak_oleh' => auth()->user()->name,
        ];

        $export = $request->input('export');
        $isBulanan = $view === 'bulanan';
        $slug = $isBulanan ? 'laporan-kelengkapan-bukti-per-bulan' : 'laporan-ringkasan-opd';

        if ($export === 'pdf') {
            $viewName = $isBulanan ? 'reports.bulanan-pdf' : 'reports.ringkasan-opd-pdf';
            $data = $isBulanan
                ? ['opdReports' => $opdReports, 'monthlyMatrix' => $monthlyMatrix, 'bulanLabel' => $bulanLabel, 'meta' => $meta, 'logo' => $this->logoBase64()]
                : ['opdReports' => $opdReports, 'summary' => $summary, 'meta' => $meta, 'logo' => $this->logoBase64()];

            $pdf = Pdf::loadView($viewName, $data)->setPaper('a4', 'landscape');

            return $pdf->stream($slug . '-' . date('Ymd') . '.pdf');
        }

        if ($export === 'excel') {
            $exportClass = $isBulanan
                ? new \App\Exports\LaporanBulananExport($opdReports, $monthlyMatrix, $bulanLabel, $meta)
                : new \App\Exports\LaporanRingkasanOpdExport($opdReports, $summary, $meta);

            return Excel::download($exportClass, $slug . '-' . date('Ymd') . '.xlsx');
        }

        abort(400, 'Format cetak tidak dikenali.');
    }

    /**
     * Susun matriks status kelengkapan bukti per OPD x Bulan (Januari-Desember)
     * untuk tampilan "Per Bulan" pada halaman Laporan. Status per sel:
     * - lengkap: seluruh akun belanja pada SP2D bulan tsb sudah lengkap
     * - tidak_lengkap: sudah ada SPJ diupload namun ada akun yang tidak lengkap/belum dinilai
     * - belum_upload: belum ada SPJ yang diupload sama sekali pada bulan tsb
     * - (tidak ada entri): tidak ada SP2D pada bulan tsb untuk OPD tersebut
     *
     * @param \Illuminate\Support\Collection $opds
     * @param string|null $tahun
     * @return array<int, array<int, object>> opd_id => [bulan => status object]
     */
    protected function buildMonthlyMatrix($opds, ?string $tahun): array
    {
        $opdIds = $opds->pluck('id')->all();

        if (empty($opdIds)) {
            return [];
        }

        $sp2dQuery = Sp2d::whereIn('opd_id', $opdIds)->select('id', 'opd_id', 'tanggal');

        if ($tahun) {
            $sp2dQuery->whereYear('tanggal', $tahun);
        }

        $sp2ds = $sp2dQuery->get();

        if ($sp2ds->isEmpty()) {
            return [];
        }

        $sp2dIds = $sp2ds->pluck('id')->all();

        // Status kelengkapan per akun belanja, diagregasi ke level SP2D.
        $sp2dStatus = [];

        Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds)
            ->select('id', 'sp2d_id')
            ->orderBy('id')
            ->chunk(1000, function ($codes) use (&$sp2dStatus, $sp2dIds) {
                static $budgetCodeIdsWithBukti = null;
                static $sp2dIdsWithGabunganBukti = null;
                static $findingsPerKode = null;
                static $findingsGabungan = null;

                if ($budgetCodeIdsWithBukti === null) {
                    $budgetCodeIdsWithBukti = DB::table('spj_documents')
                        ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
                        ->where('spj_documents.document_type', 'bukti_belanja')
                        ->whereNotNull('spj_documents.sp2d_budget_code_id')
                        ->whereIn('spj.sp2d_id', $sp2dIds)
                        ->distinct()
                        ->pluck('spj_documents.sp2d_budget_code_id')
                        ->flip();

                    $sp2dIdsWithGabunganBukti = DB::table('spj_documents')
                        ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
                        ->where('spj_documents.document_type', 'bukti_belanja')
                        ->whereNull('spj_documents.sp2d_budget_code_id')
                        ->whereIn('spj.sp2d_id', $sp2dIds)
                        ->distinct()
                        ->pluck('spj.sp2d_id')
                        ->flip();

                    $findingsPerKode = DB::table('spj_findings')
                        ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
                        ->whereNotNull('spj_findings.sp2d_budget_code_id')
                        ->whereIn('spj.sp2d_id', $sp2dIds)
                        ->pluck('spj_findings.status_bukti', 'spj_findings.sp2d_budget_code_id');

                    $findingsGabungan = DB::table('spj_findings')
                        ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
                        ->whereNull('spj_findings.sp2d_budget_code_id')
                        ->whereIn('spj.sp2d_id', $sp2dIds)
                        ->pluck('spj_findings.status_bukti', 'spj.sp2d_id');
                }

                foreach ($codes as $code) {
                    if (!isset($sp2dStatus[$code->sp2d_id])) {
                        $sp2dStatus[$code->sp2d_id] = ['total' => 0, 'lengkap' => 0, 'belum_ada_bukti' => 0];
                    }

                    $sp2dStatus[$code->sp2d_id]['total']++;

                    $status = $findingsPerKode->get($code->id) ?? $findingsGabungan->get($code->sp2d_id);

                    // Dana belum dibelanjakan dianggap tuntas, tidak memerlukan bukti upload.
                    if ($status === 'belum_dibelanjakan') {
                        $sp2dStatus[$code->sp2d_id]['lengkap']++;
                        continue;
                    }

                    $hasBukti = $budgetCodeIdsWithBukti->has($code->id) || $sp2dIdsWithGabunganBukti->has($code->sp2d_id);

                    if (!$hasBukti) {
                        $sp2dStatus[$code->sp2d_id]['belum_ada_bukti']++;
                        continue;
                    }

                    if ($status === 'lengkap') {
                        $sp2dStatus[$code->sp2d_id]['lengkap']++;
                    }
                }
            });

        // Tentukan status tiap SP2D secara individual terlebih dahulu, baru
        // gabungkan ke level OPD+bulan:
        // - "lengkap"      : SEMUA SP2D pada bulan tsb sudah lengkap buktinya
        // - "belum_upload" : SEMUA SP2D pada bulan tsb belum diupload sama sekali
        // - "tidak_lengkap": campuran (ada yang sudah upload/lengkap, ada yang
        //   belum, atau ada yang uploadnya belum lengkap)
        $sp2dLevelByMonth = [];

        foreach ($sp2ds as $sp2d) {
            if (!$sp2d->tanggal) {
                continue;
            }

            $month = (int) $sp2d->tanggal->format('n');
            $status = $sp2dStatus[$sp2d->id] ?? ['total' => 0, 'lengkap' => 0, 'belum_ada_bukti' => 0];

            if ($status['total'] === 0 || $status['belum_ada_bukti'] === $status['total']) {
                $sp2dLevelStatus = 'belum_upload';
            } elseif ($status['lengkap'] === $status['total']) {
                $sp2dLevelStatus = 'lengkap';
            } else {
                $sp2dLevelStatus = 'tidak_lengkap';
            }

            $sp2dLevelByMonth[$sp2d->opd_id][$month][] = $sp2dLevelStatus;
        }

        $matrix = [];

        foreach ($sp2dLevelByMonth as $opdId => $months) {
            foreach ($months as $month => $statuses) {
                $unique = array_unique($statuses);

                if (count($unique) === 1) {
                    $monthStatus = $unique[0];
                } else {
                    $monthStatus = 'tidak_lengkap';
                }

                $matrix[$opdId][$month] = (object) ['status' => $monthStatus];
            }
        }

        return $matrix;
    }

    /**
     * Hitung status kelengkapan bukti akun belanja untuk sekumpulan sp2d_id:
     * - lengkap: ada bukti & pemeriksa menandai "lengkap"
     * - tidak_lengkap: ada bukti & pemeriksa menandai "tidak lengkap"
     * - belum_dinilai: sudah ada bukti tapi pemeriksa belum menentukan status
     * - belum_ada_bukti: belum ada file bukti belanja yang diupload sama sekali
     */
    protected function hitungStatusAkunBelanja(array $sp2dIds): array
    {
        if (empty($sp2dIds)) {
            return [0, 0, 0, 0, 0];
        }

        $totalAkun = Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds)->count();

        if ($totalAkun === 0) {
            return [0, 0, 0, 0, 0];
        }

        $budgetCodeIdsWithBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNotNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj_documents.sp2d_budget_code_id')
            ->flip();

        $sp2dIdsWithGabunganBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj.sp2d_id')
            ->flip();

        $findingsPerKode = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNotNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->pluck('spj_findings.status_bukti', 'spj_findings.sp2d_budget_code_id');

        $findingsGabungan = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->pluck('spj_findings.status_bukti', 'spj.sp2d_id');

        $lengkap = 0;
        $tidakLengkap = 0;
        $belumAdaBukti = 0;
        $belumDinilai = 0;

        Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds)
            ->select('id', 'sp2d_id')
            ->orderBy('id')
            ->chunk(1000, function ($codes) use (
                &$lengkap, &$tidakLengkap, &$belumAdaBukti, &$belumDinilai,
                $budgetCodeIdsWithBukti, $sp2dIdsWithGabunganBukti, $findingsPerKode, $findingsGabungan
            ) {
                foreach ($codes as $code) {
                    $status = $findingsPerKode->get($code->id) ?? $findingsGabungan->get($code->sp2d_id);

                    // Dana belum dibelanjakan dianggap tuntas (tidak ada bukti yang
                    // perlu diunggah), disatukan ke hitungan "lengkap".
                    if ($status === 'belum_dibelanjakan') {
                        $lengkap++;
                        continue;
                    }

                    $hasBukti = $budgetCodeIdsWithBukti->has($code->id) || $sp2dIdsWithGabunganBukti->has($code->sp2d_id);

                    if (!$hasBukti) {
                        $belumAdaBukti++;
                        continue;
                    }

                    if ($status === 'lengkap') {
                        $lengkap++;
                    } elseif ($status === 'tidak_lengkap') {
                        $tidakLengkap++;
                    } else {
                        $belumDinilai++;
                    }
                }
            });

        return [$totalAkun, $lengkap, $tidakLengkap, $belumAdaBukti, $belumDinilai];
    }

    /**
     * Hitung total nilai anggaran (Rupiah) akun belanja per status kelengkapan
     * bukti. Dipakai pada tabel ringkasan "Per Bulan" agar yang ditampilkan
     * adalah besaran nilai anggaran per status, bukan sekadar jumlah akun,
     * sehingga lebih akurat untuk pengambilan keputusan.
     *
     * Berbeda dengan hitungStatusAkunBelanja(), status "belum_dibelanjakan"
     * di sini TIDAK digabung ke "lengkap" melainkan menjadi kolom tersendiri.
     * Status "belum dinilai" (bukti sudah ada namun pemeriksa belum menentukan
     * status) digabungkan ke "tidak_lengkap" karena belum bisa dianggap tuntas.
     *
     * @param array $sp2dIds
     * @return array{lengkap: float, tidak_lengkap: float, belum_dibelanjakan: float, belum_ada_bukti: float, total: float}
     */
    protected function hitungAnggaranPerStatus(array $sp2dIds): array
    {
        $result = [
            'lengkap' => 0.0,
            'tidak_lengkap' => 0.0,
            'belum_dibelanjakan' => 0.0,
            'belum_ada_bukti' => 0.0,
            'total' => 0.0,
        ];

        if (empty($sp2dIds)) {
            return $result;
        }

        $budgetCodeIdsWithBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNotNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj_documents.sp2d_budget_code_id')
            ->flip();

        $sp2dIdsWithGabunganBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj.sp2d_id')
            ->flip();

        $findingsPerKode = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNotNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->pluck('spj_findings.status_bukti', 'spj_findings.sp2d_budget_code_id');

        $findingsGabungan = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->pluck('spj_findings.status_bukti', 'spj.sp2d_id');

        Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds)
            ->select('id', 'sp2d_id', 'jumlah')
            ->orderBy('id')
            ->chunk(1000, function ($codes) use (
                &$result, $budgetCodeIdsWithBukti, $sp2dIdsWithGabunganBukti, $findingsPerKode, $findingsGabungan
            ) {
                foreach ($codes as $code) {
                    $nilai = (float) $code->jumlah;
                    $result['total'] += $nilai;

                    $status = $findingsPerKode->get($code->id) ?? $findingsGabungan->get($code->sp2d_id);

                    if ($status === 'belum_dibelanjakan') {
                        $result['belum_dibelanjakan'] += $nilai;
                        continue;
                    }

                    $hasBukti = $budgetCodeIdsWithBukti->has($code->id) || $sp2dIdsWithGabunganBukti->has($code->sp2d_id);

                    if (!$hasBukti) {
                        $result['belum_ada_bukti'] += $nilai;
                        continue;
                    }

                    if ($status === 'lengkap') {
                        $result['lengkap'] += $nilai;
                    } else {
                        // 'tidak_lengkap' maupun belum dinilai pemeriksa (null)
                        // dianggap belum tuntas.
                        $result['tidak_lengkap'] += $nilai;
                    }
                }
            });

        return $result;
    }

    /**
     * Daftar SP2D milik satu OPD untuk keperluan pemantauan reviu (dibuka dari
     * tombol "Detail" pada halaman Laporan). Menampilkan status SPJ & ringkasan
     * kelengkapan bukti per akun belanja untuk setiap SP2D.
     */
    public function sp2dList(Request $request, Opd $opd)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        if ($assignedOpdIds !== null && !in_array($opd->id, $assignedOpdIds, true)) {
            abort(403);
        }

        $sp2dQuery = Sp2d::where('opd_id', $opd->id)->with(['budgetCodes', 'spj.documents', 'spj.findings']);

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

        // Ringkasan kelengkapan bukti dihitung dari seluruh SP2D yang sesuai
        // filter (bukan hanya SP2D pada halaman aktif) agar kartu ringkasan
        // selalu mencerminkan keseluruhan data yang sedang ditampilkan.
        $summary = (object) [
            'sp2d_count' => 0, 'sp2d_jumlah' => 0,
            'total' => 0, 'total_jumlah' => 0,
            'lengkap' => 0, 'lengkap_jumlah' => 0,
            'tidak_lengkap' => 0, 'tidak_lengkap_jumlah' => 0,
            'belum_ada_bukti' => 0, 'belum_ada_bukti_jumlah' => 0,
            'belum_dinilai' => 0, 'belum_dinilai_jumlah' => 0,
            'belum_dibelanjakan' => 0, 'belum_dibelanjakan_jumlah' => 0,
        ];

        $allSp2ds = (clone $sp2dQuery)->orderBy('tanggal', 'desc')->get();
        foreach ($allSp2ds as $sp2dItem) {
            $spjItem = $sp2dItem->spj->first();
            [
                $lengkap, $tidakLengkap, $belumAdaBukti, $belumDinilai, $belumDibelanjakan,
                $lengkapJumlah, $tidakLengkapJumlah, $belumAdaBuktiJumlah, $belumDinilaiJumlah, $belumDibelanjakanJumlah,
            ] = $this->hitungRincianAkunPerSp2d($sp2dItem, $spjItem);

            $summary->sp2d_count++;
            $summary->sp2d_jumlah += $sp2dItem->jumlah_total;
            $summary->total += $sp2dItem->budgetCodes->count();
            $summary->total_jumlah += $sp2dItem->budgetCodes->sum('jumlah');
            $summary->lengkap += $lengkap;
            $summary->lengkap_jumlah += $lengkapJumlah;
            $summary->tidak_lengkap += $tidakLengkap;
            $summary->tidak_lengkap_jumlah += $tidakLengkapJumlah;
            $summary->belum_ada_bukti += $belumAdaBukti;
            $summary->belum_ada_bukti_jumlah += $belumAdaBuktiJumlah;
            $summary->belum_dinilai += $belumDinilai;
            $summary->belum_dinilai_jumlah += $belumDinilaiJumlah;
            $summary->belum_dibelanjakan += $belumDibelanjakan;
            $summary->belum_dibelanjakan_jumlah += $belumDibelanjakanJumlah;
        }

        // Versi ringkas untuk modal "Detail" pada halaman /reports: tanpa
        // paginasi (agar seluruh SP2D sesuai filter langsung terlihat dalam
        // satu tabel kecil di dalam modal) dan tanpa daftar tahun tersedia
        // (tidak relevan untuk tampilan ringkas).
        if ($request->boolean('modal')) {
            $sp2dList = $allSp2ds;

            $modalRows = $sp2dList->map(function ($sp2d) {
                $spj = $sp2d->spj->first();
                [$lengkap, $tidakLengkap, $belumAdaBukti, , $belumDibelanjakan] = $this->hitungRincianAkunPerSp2d($sp2d, $spj);
                $totalAkun = $lengkap + $tidakLengkap + $belumAdaBukti + $belumDibelanjakan;
                $tuntas = $lengkap + $belumDibelanjakan;

                return (object) [
                    'sp2d' => $sp2d,
                    'spj' => $spj,
                    'total_akun' => $totalAkun,
                    'lengkap' => $lengkap,
                    'tidak_lengkap' => $tidakLengkap,
                    'belum_ada_bukti' => $belumAdaBukti,
                    'belum_dibelanjakan' => $belumDibelanjakan,
                    'persentase_lengkap' => $totalAkun > 0 ? round(($tuntas / $totalAkun) * 100, 1) : 0,
                    'sp2d_files' => $sp2d->spj->flatMap(fn ($s) => $s->documents)->where('document_type', 'sp2d_scan')->values(),
                    'akun_list' => $this->buildAkunList($sp2d),
                ];
            });

            return view('reports.sp2d-list-modal', [
                'opd' => $opd,
                'rows' => $modalRows,
                'summary' => $summary,
                'tahun' => $request->input('tahun'),
                'bulan' => $request->input('bulan'),
                'triwulan' => $request->input('triwulan'),
            ]);
        }

        $sp2dsPaginator = $sp2dQuery->orderBy('tanggal', 'desc')->paginate(20)->withQueryString();

        $rows = $sp2dsPaginator->getCollection()->map(function ($sp2d) {
            $spj = $sp2d->spj->first();
            [$lengkap, $tidakLengkap, $belumAdaBukti, $belumDinilai, $belumDibelanjakan] = $this->hitungRincianAkunPerSp2d($sp2d, $spj);
            $totalAkun = $lengkap + $tidakLengkap + $belumAdaBukti + $belumDibelanjakan;
            $tuntas = $lengkap + $belumDibelanjakan;

            return (object) [
                'sp2d' => $sp2d,
                'spj' => $spj,
                'total_akun' => $totalAkun,
                'lengkap' => $lengkap,
                'tidak_lengkap' => $tidakLengkap,
                'belum_ada_bukti' => $belumAdaBukti,
                'belum_dinilai' => $belumDinilai,
                'belum_dibelanjakan' => $belumDibelanjakan,
                'persentase_lengkap' => $totalAkun > 0 ? round(($tuntas / $totalAkun) * 100, 1) : 0,
            ];
        });

        $availableYears = app(SpjProgressService::class)->availableYears($opd->id);

        return view('reports.sp2d-list', [
            'opd' => $opd,
            'rows' => $rows,
            'sp2dsPaginator' => $sp2dsPaginator,
            'availableYears' => $availableYears,
            'summary' => $summary,
        ]);
    }

    /**
     * Detail satu SP2D: rincian akun belanja mana saja yang belum ada bukti,
     * bukti tidak lengkap, dan bukti lengkap, agar pemeriksa dapat memantau
     * perkembangan reviu SPJ tanpa perlu masuk ke alur upload/reviu.
     */
    public function sp2dDetail(Sp2d $sp2d)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        if ($assignedOpdIds !== null && !in_array($sp2d->opd_id, $assignedOpdIds, true)) {
            abort(403);
        }

        $sp2d->load(['opd', 'budgetCodes', 'spj.documents', 'spj.findings']);

        $spj = $sp2d->spj->first();
        $akunList = $this->buildAkunList($sp2d);

        $summary = (object) [
            'total' => $akunList->count(),
            'total_jumlah' => $akunList->sum('jumlah'),
            'lengkap' => $akunList->where('status', 'lengkap')->count(),
            'lengkap_jumlah' => $akunList->where('status', 'lengkap')->sum('jumlah'),
            'tidak_lengkap' => $akunList->where('status', 'tidak_lengkap')->count(),
            'tidak_lengkap_jumlah' => $akunList->where('status', 'tidak_lengkap')->sum('jumlah'),
            'belum_ada_bukti' => $akunList->where('status', 'belum_ada_bukti')->count(),
            'belum_ada_bukti_jumlah' => $akunList->where('status', 'belum_ada_bukti')->sum('jumlah'),
            'belum_dinilai' => $akunList->where('status', 'belum_dinilai')->count(),
            'belum_dinilai_jumlah' => $akunList->where('status', 'belum_dinilai')->sum('jumlah'),
            'belum_dibelanjakan' => $akunList->where('status', 'belum_dibelanjakan')->count(),
            'belum_dibelanjakan_jumlah' => $akunList->where('status', 'belum_dibelanjakan')->sum('jumlah'),
        ];

        return view('reports.sp2d-detail', [
            'sp2d' => $sp2d,
            'spj' => $spj,
            'akunList' => $akunList,
            'summary' => $summary,
        ]);
    }

    /**
     * Susun daftar akun belanja (lengkap dengan status bukti & catatan reviu)
     * untuk satu SP2D. Dipakai pada halaman Detail SP2D maupun modal detail
     * status bulanan di halaman Laporan.
     */
    protected function buildAkunList(Sp2d $sp2d)
    {
        // Satu SP2D bisa memiliki banyak baris "spj" (satu baris per akun
        // belanja/sp2d_budget_code_id, lihat migration create_spj_table).
        // Dokumen & temuan harus dikumpulkan dari SEMUA baris spj tersebut,
        // bukan hanya baris pertama, agar konsisten dengan buildMonthlyMatrix().
        $documents = $sp2d->spj->flatMap(fn ($spj) => $spj->documents);
        $findings = $sp2d->spj->flatMap(fn ($spj) => $spj->findings);

        $hasGabunganBukti = $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->isNotEmpty();
        $findingGabungan = $findings->firstWhere('sp2d_budget_code_id', null);
        $buktiGabungan = $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->values();

        // SP2D tanpa rincian akun belanja (data lama/kurang lengkap saat import,
        // mis. SP2D/UP yang bukti & catatan reviunya memang gabungan untuk
        // seluruh SP2D): tetap tampilkan 1 baris ringkasan berdasarkan bukti &
        // hasil reviu gabungan, agar status, file, dan catatan reviu tetap
        // terlihat alih-alih halaman terlihat kosong.
        if ($sp2d->budgetCodes->isEmpty()) {
            $statusBukti = $findingGabungan->status_bukti ?? null;

            if ($statusBukti === 'belum_dibelanjakan') {
                $status = 'belum_dibelanjakan';
            } elseif (!$hasGabunganBukti) {
                $status = 'belum_ada_bukti';
            } elseif ($statusBukti === 'lengkap') {
                $status = 'lengkap';
            } elseif ($statusBukti === 'tidak_lengkap') {
                $status = 'tidak_lengkap';
            } else {
                $status = 'belum_dinilai';
            }

            return collect([(object) [
                'kode_belanja' => '-',
                'uraian' => 'Seluruh SP2D (tanpa rincian akun belanja)',
                'jumlah' => $sp2d->jumlah_total,
                'status' => $status,
                'catatan' => $findingGabungan->description ?? '',
                'bukti' => $buktiGabungan,
            ]]);
        }

        return $sp2d->budgetCodes->map(function ($code) use ($documents, $findings, $hasGabunganBukti, $findingGabungan, $buktiGabungan) {
            $buktiKode = $documents->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $code->id)->values();
            $hasBukti = $buktiKode->isNotEmpty() || $hasGabunganBukti;

            $finding = $findings->firstWhere('sp2d_budget_code_id', $code->id) ?? $findingGabungan;
            $statusBukti = $finding->status_bukti ?? null;

            if ($statusBukti === 'belum_dibelanjakan') {
                $status = 'belum_dibelanjakan';
            } elseif (!$hasBukti) {
                $status = 'belum_ada_bukti';
            } elseif ($statusBukti === 'lengkap') {
                $status = 'lengkap';
            } elseif ($statusBukti === 'tidak_lengkap') {
                $status = 'tidak_lengkap';
            } else {
                $status = 'belum_dinilai';
            }

            return (object) [
                'kode_belanja' => $code->kode_belanja,
                'uraian' => $code->uraian,
                'jumlah' => $code->jumlah,
                'status' => $status,
                'catatan' => $finding->description ?? '',
                'bukti' => $buktiKode->isNotEmpty() ? $buktiKode : $buktiGabungan,
            ];
        });
    }

    /**
     * Tentukan status gabungan satu SP2D ('lengkap'/'tidak_lengkap'/'belum_upload')
     * dari daftar akun belanjanya. Logika ini harus konsisten dengan
     * buildMonthlyMatrix() agar status pada badge tabel "Per Bulan" sinkron
     * dengan isi modal detailnya.
     */
    protected function tentukanStatusSp2d($akunList): string
    {
        $total = $akunList->count();

        if ($total === 0) {
            return 'belum_upload';
        }

        $belumAdaBukti = $akunList->where('status', 'belum_ada_bukti')->count();

        if ($belumAdaBukti === $total) {
            return 'belum_upload';
        }

        $lengkapBucket = $akunList->whereIn('status', ['lengkap', 'belum_dibelanjakan'])->count();

        if ($lengkapBucket === $total) {
            return 'lengkap';
        }

        return 'tidak_lengkap';
    }

    /**
     * Detail SP2D & akun belanja untuk satu OPD pada satu bulan+status
     * tertentu, ditampilkan sebagai modal saat badge status pada tabel
     * "Per Bulan" di halaman Laporan diklik.
     */
    public function monthlyDetail(Request $request)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        $opdId = (int) $request->input('opd_id');
        $bulan = (int) $request->input('bulan');
        $tahun = $request->input('tahun');
        $status = $request->input('status');

        if ($assignedOpdIds !== null && !in_array($opdId, $assignedOpdIds, true)) {
            abort(403);
        }

        if (!in_array($status, ['lengkap', 'tidak_lengkap', 'belum_upload'], true) || $bulan < 1 || $bulan > 12) {
            abort(400, 'Parameter tidak valid.');
        }

        $opd = Opd::findOrFail($opdId);

        $sp2dQuery = Sp2d::where('opd_id', $opdId)
            ->with(['budgetCodes', 'spj.documents', 'spj.findings']);

        if ($tahun) {
            $start = sprintf('%04d-%02d-01', (int) $tahun, $bulan);
            $end = date('Y-m-t', strtotime($start));
            $sp2dQuery->whereBetween('tanggal', [$start, $end]);
        } else {
            $sp2dQuery->whereMonth('tanggal', $bulan);
        }

        $groups = $sp2dQuery->orderBy('tanggal')->get()
            ->map(function ($sp2d) {
                $akunList = $this->buildAkunList($sp2d);

                return (object) [
                    'sp2d' => $sp2d,
                    'status' => $this->tentukanStatusSp2d($akunList),
                    'akun_list' => $akunList,
                ];
            })
            ->filter(fn ($group) => $group->status === $status)
            ->values();

        return view('reports.monthly-detail', [
            'opd' => $opd,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'status' => $status,
            'groups' => $groups,
        ]);
    }

    /**
     * Hitung rincian status kelengkapan bukti per akun belanja untuk satu SP2D
     * (dipakai pada daftar SP2D di halaman pemantauan reviu).
     */
    protected function hitungRincianAkunPerSp2d(Sp2d $sp2d, ?Spj $spj): array
    {
        $documents = $spj ? $spj->documents : collect();
        $findings = $spj ? $spj->findings : collect();

        $hasGabunganBukti = $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->isNotEmpty();
        $findingGabungan = $findings->firstWhere('sp2d_budget_code_id', null);

        $lengkap = 0;
        $tidakLengkap = 0;
        $belumAdaBukti = 0;
        $belumDinilai = 0;
        $belumDibelanjakan = 0;
        $lengkapJumlah = 0;
        $tidakLengkapJumlah = 0;
        $belumAdaBuktiJumlah = 0;
        $belumDinilaiJumlah = 0;
        $belumDibelanjakanJumlah = 0;

        foreach ($this->rincianAkunUntukDihitung($sp2d) as $code) {
            $finding = ($code ? $findings->firstWhere('sp2d_budget_code_id', $code->id) : null) ?? $findingGabungan;
            $status = $finding->status_bukti ?? null;
            $jumlahAkun = $code->jumlah ?? $sp2d->jumlah_total;

            // Dana belum dibelanjakan: tidak perlu bukti, dihitung terpisah dari
            // "belum ada bukti" agar tidak terlihat seolah reviu terhambat.
            if ($status === 'belum_dibelanjakan') {
                $belumDibelanjakan++;
                $belumDibelanjakanJumlah += $jumlahAkun;
                continue;
            }

            $hasBuktiKode = $code && $documents->where('document_type', 'bukti_belanja')->where('sp2d_budget_code_id', $code->id)->isNotEmpty();
            $hasBukti = $hasBuktiKode || $hasGabunganBukti;

            if (!$hasBukti) {
                $belumAdaBukti++;
                $belumAdaBuktiJumlah += $jumlahAkun;
                continue;
            }

            if ($status === 'lengkap') {
                $lengkap++;
                $lengkapJumlah += $jumlahAkun;
            } elseif ($status === 'tidak_lengkap') {
                $tidakLengkap++;
                $tidakLengkapJumlah += $jumlahAkun;
            } else {
                // Bukti sudah ada namun status belum ditentukan pemeriksa:
                // disatukan ke "Belum Ada Bukti" agar konsisten dengan standar
                // 4 status di seluruh aplikasi (Lengkap/Tidak Lengkap/
                // Belum Ada Bukti/Belum Dibelanjakan).
                $belumAdaBukti++;
                $belumAdaBuktiJumlah += $jumlahAkun;
            }
        }

        return [
            $lengkap, $tidakLengkap, $belumAdaBukti, $belumDinilai, $belumDibelanjakan,
            $lengkapJumlah, $tidakLengkapJumlah, $belumAdaBuktiJumlah, $belumDinilaiJumlah, $belumDibelanjakanJumlah,
        ];
    }

    /**
     * SP2D tanpa rincian akun belanja (data lama/kurang lengkap saat import)
     * tetap dihitung sebagai 1 baris berdasarkan hasil reviu gabungan, agar
     * konsisten dengan halaman Upload SPJ dan cetakan laporan.
     */
    protected function rincianAkunUntukDihitung(Sp2d $sp2d)
    {
        return $sp2d->budgetCodes->isNotEmpty() ? $sp2d->budgetCodes : collect([null]);
    }

    public function spjReport(Request $request)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        $query = Spj::with(['opd', 'sp2d', 'budgetCode', 'reviewer']);

        if ($assignedOpdIds !== null) {
            $query->whereIn('opd_id', $assignedOpdIds ?: [0]);
        }

        if ($request->filled('opd_id') && ($assignedOpdIds === null || in_array((int) $request->opd_id, $assignedOpdIds, true))) {
            $query->where('opd_id', $request->opd_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->tahun) {
            $query->whereHas('sp2d', fn ($q) => $q->where('tahun', $request->tahun));
        }

        $spjs = $query->orderBy('created_at', 'desc')->get();

        $opdQuery = $assignedOpdIds === null ? Opd::query() : Opd::whereIn('id', $assignedOpdIds ?: [0]);
        $opds = $opdQuery->orderBy('nama_opd')->get();

        if ($request->export == 'pdf') {
            $logo = $this->logoBase64();
            $pdf = Pdf::loadView('reports.spj-pdf', compact('spjs', 'logo'));
            return $pdf->download('laporan-spj-' . date('Ymd') . '.pdf');
        }

        if ($request->export == 'excel') {
            return Excel::download(new \App\Exports\SpjExport($spjs), 'laporan-spj-' . date('Ymd') . '.xlsx');
        }

        return view('reports.spj', compact('spjs', 'opds'));
    }

    public function findingsReport(Request $request)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        $query = SpjFinding::with(['spj.opd', 'creator']);

        if ($assignedOpdIds !== null) {
            $query->whereHas('spj', fn ($q) => $q->whereIn('opd_id', $assignedOpdIds ?: [0]));
        }

        if ($request->filled('opd_id') && ($assignedOpdIds === null || in_array((int) $request->opd_id, $assignedOpdIds, true))) {
            $query->whereHas('spj', fn ($q) => $q->where('opd_id', $request->opd_id));
        }

        if ($request->finding_type) {
            $query->where('finding_type', $request->finding_type);
        }

        $findings = $query->orderBy('created_at', 'desc')->get();

        $opdQuery = $assignedOpdIds === null ? Opd::query() : Opd::whereIn('id', $assignedOpdIds ?: [0]);
        $opds = $opdQuery->orderBy('nama_opd')->get();

        if ($request->export == 'pdf') {
            $logo = $this->logoBase64();
            $pdf = Pdf::loadView('reports.findings-pdf', compact('findings', 'logo'));
            return $pdf->download('laporan-temuan-' . date('Ymd') . '.pdf');
        }

        return view('reports.findings', compact('findings', 'opds'));
    }

    public function cetakLaporan(Request $request)
    {
        $assignedOpdIds = $this->scopedOpdIds();

        $opdQuery = $assignedOpdIds === null ? Opd::query() : Opd::whereIn('id', $assignedOpdIds ?: [0]);
        $opds = $opdQuery->orderBy('nama_opd')->get();

        $request->validate([
            'opd_id' => 'nullable|integer|min:1',
            'tahun' => 'nullable|digits:4',
            'triwulan' => 'nullable|in:all,1,2,3,4',
            'export' => 'nullable|in:pdf,excel',
        ]);
        $tahun = $request->input('tahun') ?: null;
        $triwulan = (string) ($request->input('triwulan') ?: 'all');
        $selectedOpd = $opds->firstWhere('id', $request->integer('opd_id'));
        abort_if($request->filled('opd_id') && !$selectedOpd, 403);

        $groups = $selectedOpd
            ? $this->buildLaporanReviuGroups($selectedOpd->id, $tahun, $triwulan)
            : [];
        $items = collect($groups)->flatMap(fn ($group) => $group->items);
        $totalAkun = $items->where('is_account', true)->count();
        $period = ($tahun ?: 'semua-tahun') . '-' . ($triwulan === 'all' ? 'semua-triwulan' : 'tw-' . $triwulan);
        $filename = 'laporan-reviu-' . \Illuminate\Support\Str::slug($selectedOpd?->nama_opd ?? '') . '-' . $period . '-' . date('Ymd');

        $meta = [
            'opd' => $selectedOpd,
            'tahun' => $tahun,
            'triwulan' => $triwulan,
            'triwulan_label' => $triwulan === 'all' ? 'Seluruh Triwulan' : 'Triwulan ' . $triwulan,
            'dicetak_oleh' => auth()->user()->name,
            'total_akun' => $totalAkun,
            'total_sp2d' => count($groups),
            'nilai_sp2d' => collect($groups)->sum('nilai_sp2d'),
            'nilai_akun' => $items->sum('nilai_akun'),
            'statuses' => $items->where('is_account', true)->countBy('status'),
            'colors' => [
                'Lengkap' => ['#ecfdf5', '#047857'],
                'Perlu Perbaikan' => ['#fff8d6', '#916600'],
                'Belum Dinilai' => ['#f1f5f9', '#566170'],
                'Belum Ada Bukti' => ['#fff1f2', '#bd2026'],
                'Belum Dibelanjakan' => ['#eff6ff', '#28558a'],
            ],
        ];

        if ($selectedOpd && $groups && $request->input('export') === 'pdf') {
            $pdf = Pdf::loadView('reports.cetak-pdf', ['groups' => $groups, 'meta' => $meta, 'logo' => $this->logoBase64()])
                ->setPaper('a4', 'landscape');
            // Buka dulu di tab baru (preview) alih-alih langsung memaksa download.
            return $pdf->stream($filename . '.pdf');
        }

        if ($selectedOpd && $groups && $request->input('export') === 'excel') {
            return Excel::download(
                new \App\Exports\LaporanReviuExport($groups, $meta),
                $filename . '.xlsx'
            );
        }

        $perPage = 20;
        $page = min(max(1, $request->integer('page', 1)), max(1, (int) ceil(count($groups) / $perPage)));
        $preview = new \Illuminate\Pagination\LengthAwarePaginator(
            array_slice($groups, ($page - 1) * $perPage, $perPage), count($groups), $perPage, $page,
            ['path' => route('reports.cetak'), 'query' => $request->only('opd_id', 'tahun', 'triwulan'), 'fragment' => 'preview']
        );

        return view('reports.cetak', [
            'opds' => $opds,
            'availableYears' => app(SpjProgressService::class)->availableYears(),
            'selectedOpd' => $selectedOpd,
            'groups' => $preview,
            'meta' => $meta,
        ]);
    }

    /**
     * Susun laporan cetak dalam bentuk pivot per SP2D (satu grup = satu SP2D)
     * agar data No SP2D/Tanggal/Nilai SP2D tidak berulang untuk tiap akun belanja.
     * Setiap grup berisi daftar item akun belanja: Akun Belanja, Nilai Akun Belanja, Status, Catatan Reviu.
     */
    protected function buildLaporanReviuGroups(int $opdId, ?string $tahun, string $triwulan): array
    {
        $sp2dQuery = Sp2d::where('opd_id', $opdId)->with(['budgetCodes', 'spj.documents', 'spj.findings']);

        if ($tahun) {
            $sp2dQuery->where('tahun', (int) $tahun);
        }

        if ($triwulan !== 'all') {
            $sp2dQuery->where('triwulan', (int) $triwulan);
        }

        $sp2ds = $sp2dQuery->orderBy('tanggal')->orderBy('id')->lazy(200);

        $groups = [];
        $no = 1;

        foreach ($sp2ds as $sp2d) {
            $spj = $sp2d->spj->first();
            $documents = $spj ? $spj->documents : collect();
            $findings = $spj ? $spj->findings : collect();

            $buktiPerKode = $documents->where('document_type', 'bukti_belanja')->whereNotNull('sp2d_budget_code_id')->pluck('sp2d_budget_code_id')->flip();
            $hasGabunganBukti = $documents->where('document_type', 'bukti_belanja')->whereNull('sp2d_budget_code_id')->isNotEmpty();

            $findingPerKode = $findings->whereNotNull('sp2d_budget_code_id')->keyBy('sp2d_budget_code_id');
            $findingGabungan = $findings->whereNull('sp2d_budget_code_id')->first();

            $items = [];

            foreach ($sp2d->budgetCodes as $code) {
                $hasBukti = $buktiPerKode->has($code->id) || $hasGabunganBukti;

                $finding = $findingPerKode->get($code->id) ?? $findingGabungan;
                $statusBukti = $finding->status_bukti ?? null;
                $catatan = $finding->description ?? '';

                if ($statusBukti === 'belum_dibelanjakan') {
                    $status = 'Belum Dibelanjakan';
                } elseif (!$hasBukti) {
                    $status = 'Belum Ada Bukti';
                    $catatan = '';
                } elseif ($statusBukti === 'lengkap') {
                    $status = 'Lengkap';
                } elseif ($statusBukti === 'tidak_lengkap') {
                    $status = 'Perlu Perbaikan';
                } else {
                    $status = 'Belum Dinilai';
                }

                $items[] = (object) [
                    'is_account' => true,
                    'akun_belanja' => trim($code->kode_belanja . ' - ' . $code->uraian),
                    'nilai_akun' => $code->jumlah,
                    'status' => $status,
                    'catatan_reviu' => $catatan,
                ];
            }

            // SP2D tanpa rincian akun belanja (mis. data lama/kurang lengkap
            // saat import) tetap ditampilkan agar konsisten dengan daftar SP2D
            // di halaman Upload SPJ, alih-alih hilang begitu saja dari cetak.
            // Status & catatan tetap mengikuti hasil reviu gabungan yang
            // sesungguhnya (bukan di-hardcode "Belum Ada Bukti"), agar sinkron
            // dengan status yang tampil di halaman Upload & Reviu SPJ.
            if (empty($items)) {
                $statusBuktiGabungan = $findingGabungan->status_bukti ?? null;
                $catatanGabungan = $findingGabungan->description ?? '';

                if ($statusBuktiGabungan === 'belum_dibelanjakan') {
                    $statusGabungan = 'Belum Dibelanjakan';
                } elseif (!$hasGabunganBukti) {
                    $statusGabungan = 'Belum Ada Bukti';
                    $catatanGabungan = '';
                } elseif ($statusBuktiGabungan === 'lengkap') {
                    $statusGabungan = 'Lengkap';
                } elseif ($statusBuktiGabungan === 'tidak_lengkap') {
                    $statusGabungan = 'Perlu Perbaikan';
                } else {
                    $statusGabungan = 'Belum Dinilai';
                }

                $items[] = (object) [
                    'is_account' => false,
                    'akun_belanja' => '(Tidak ada rincian akun belanja)',
                    'nilai_akun' => 0,
                    'status' => $statusGabungan,
                    'catatan_reviu' => $catatanGabungan,
                ];
            }

            $groups[] = (object) [
                'no' => $no++,
                'nomor_sp2d' => $sp2d->nomor_sp2d,
                'tanggal_sp2d' => $sp2d->tanggal,
                'nilai_sp2d' => $sp2d->jumlah_total,
                'items' => $items,
            ];
        }

        return $groups;
    }

    /**
     * Halaman & Cetak Rekap Capaian Kelengkapan Bukti per OPD
     * (serupa dengan halaman utama Upload SPJ, mendukung pengurutan
     * capaian tertinggi ke terendah maupun sebaliknya).
     */
    public function rekapCapaian(Request $request)
    {
        $user = auth()->user();
        $isAdminInspektorat = $user->canViewAllOpds();
        $isIrban = $user->isIrbanLike();
        $showIrbanFilter = $user->hasRole('admin');
        $irbanUsers = $showIrbanFilter ? User::role('irban')->orderBy('jabatan')->orderBy('name')->get(['id', 'name', 'jabatan']) : collect();

        $selectedIrbanName = null;
        if ($showIrbanFilter && $request->filled('irban_id')) {
            $request->validate(['irban_id' => 'integer']);
            $selectedIrban = $irbanUsers->firstWhere('id', (int) $request->input('irban_id'));
            abort_unless($selectedIrban !== null, 422, 'Irban tidak valid.');
            $selectedIrbanName = $selectedIrban->jabatan ?: $selectedIrban->name;
        }

        if ($isAdminInspektorat) {
            $opdQuery = Opd::query();
        } elseif ($isIrban) {
            $assignedOpdIds = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())->pluck('opd_id')->toArray();
            $opdQuery = Opd::whereIn('id', $assignedOpdIds ?: [0]);
        } else {
            $opdQuery = Opd::whereIn('id', $user->opd_id ? [$user->opd_id] : [0]);
        }

        if ($isAdminInspektorat || $isIrban) {
            $opdQuery->includedInProgress();
        }

        if ($showIrbanFilter && $request->filled('irban_id')) {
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

        $export = $request->input('export');
        $byBudget = in_array($export, ['pdf', 'excel'], true) && $request->input('basis') === 'anggaran';
        if ($byBudget) {
            foreach ($opdSummaries as $row) {
                $this->calculateBudgetCoverage($row);
            }
        }

        $sortDirection = $request->input('sort_kelengkapan', 'desc');
        if (!in_array($sortDirection, ['asc', 'desc', 'nama'], true)) {
            $sortDirection = 'desc';
        }

        if ($sortDirection === 'desc' || $sortDirection === 'asc') {
            $opdSummaries = $opdSummaries
                ->sortBy('persentase', SORT_NUMERIC, $sortDirection === 'desc')
                ->values();
        }

        $totalAnggaranSemua = $opdSummaries->sum('total_anggaran');
        $totalSp2dSemua = $opdSummaries->sum('total_sp2d');
        $totalAkunSemua = $opdSummaries->sum('total_akun');
        $totalAkunDenganBuktiSemua = $opdSummaries->sum('akun_dengan_bukti');
        $totalAkunLengkapSemua = $opdSummaries->sum('akun_lengkap');
        $totalAkunPerluPerbaikanSemua = $opdSummaries->sum('akun_perlu_perbaikan');
        $totalAkunBelumDinilaiSemua = $opdSummaries->sum('akun_belum_dinilai');
        $totalAkunTidakAdaBuktiSemua = $opdSummaries->sum('akun_tidak_ada_bukti');
        $rataPersentase = $opdSummaries->count() > 0 ? round($opdSummaries->avg('persentase'), 1) : 0;
        $capaianAktual = $totalAkunSemua > 0 ? round(($totalAkunDenganBuktiSemua / $totalAkunSemua) * 100, 1) : 0;

        $sortLabel = match ($sortDirection) {
            'desc' => 'Capaian Tertinggi ke Terendah',
            'asc' => 'Capaian Terendah ke Tertinggi',
            default => 'Nama OPD (A-Z)',
        };

        $meta = [
            'by_budget' => $byBudget,
            'urutan' => $sortLabel,
            'irban' => $selectedIrbanName ?? 'Semua Irban',
            'show_irban' => $showIrbanFilter,
            'search' => $request->input('search'),
            'dicetak_oleh' => $user->name,
        ];

        $totals = (object) [
            'jumlah_opd' => $opdSummaries->count(),
            'total_sp2d' => $totalSp2dSemua,
            'total_anggaran' => $totalAnggaranSemua,
            'total_akun' => $totalAkunSemua,
            'akun_dengan_bukti' => $totalAkunDenganBuktiSemua,
            'akun_lengkap' => $totalAkunLengkapSemua,
            'akun_perlu_perbaikan' => $totalAkunPerluPerbaikanSemua,
            'akun_belum_dinilai' => $totalAkunBelumDinilaiSemua,
            'akun_tidak_ada_bukti' => $totalAkunTidakAdaBuktiSemua,
            'anggaran_lengkap' => $opdSummaries->sum('anggaran_lengkap'),
            'anggaran_perlu_perbaikan' => $opdSummaries->sum('anggaran_perlu_perbaikan'),
            'anggaran_belum_dinilai' => $opdSummaries->sum('anggaran_belum_dinilai'),
            'anggaran_tidak_ada_bukti' => $opdSummaries->sum('anggaran_tidak_ada_bukti'),
            'capaian_aktual' => $capaianAktual,
            'rata_persentase' => $rataPersentase,
        ];

        if ($byBudget) {
            $this->calculateBudgetCoverage($totals);
            $totals->capaian_aktual = $totals->persentase;
        }
        $filename = 'rekap-capaian-spj-' . ($byBudget ? 'anggaran-' : '') . date('Ymd');
        if ($export === 'pdf') {
            $pdf = Pdf::loadView($byBudget ? 'reports.rekap-capaian-anggaran' : 'reports.rekap-capaian-pdf', [
                'opdSummaries' => $opdSummaries,
                'totals' => $totals,
                'meta' => $meta,
                'logo' => $this->logoBase64(),
            ])->setPaper('a4', 'landscape');

            return $pdf->stream($filename . '.pdf');
        }

        if ($export === 'excel') {
            return Excel::download(
                new \App\Exports\RekapCapaianExport($opdSummaries, $totals, $meta),
                $filename . '.xlsx'
            );
        }

        return view('reports.rekap-capaian', [
            'opdSummaries' => $opdSummaries,
            'totals' => $totals,
            'sortDirection' => $sortDirection,
            'totalAnggaranSemua' => $totalAnggaranSemua,
            'totalSp2dSemua' => $totalSp2dSemua,
            'rataPersentase' => $rataPersentase,
            'capaianAktual' => $capaianAktual,
            'showIrbanFilter' => $showIrbanFilter,
            'irbanUsers' => $irbanUsers,
        ]);
    }

    private function calculateBudgetCoverage(object $row): void
    {
        // Status bukti melekat pada nilai akun belanja, bukan nilai bruto SP2D.
        $row->nilai_tercakup = $row->anggaran_lengkap + $row->anggaran_perlu_perbaikan + $row->anggaran_belum_dinilai;
        $row->total_nilai_akun = $row->nilai_tercakup + $row->anggaran_tidak_ada_bukti;
        $row->persentase = $row->total_nilai_akun > 0
            ? round(100 * $row->nilai_tercakup / $row->total_nilai_akun, 1)
            : 0;
    }

    /**
     * Endpoint JSON rincian akun belanja per OPD berdasarkan status
     * (perlu_perbaikan, belum_dinilai, tidak_ada_bukti, lengkap) untuk modal
     * pada halaman Cetak Rekap Capaian.
     */
    public function rekapCapaianAccounts(Request $request, Opd $opd)
    {
        $user = auth()->user();
        $isAdminInspektorat = $user->canViewAllOpds();
        $isIrban = $user->isIrbanLike();

        if (!$isAdminInspektorat) {
            if ($isIrban) {
                $allowed = AuditorOpdAssignment::where('user_id', $user->irbanScopeUserId())
                    ->where('opd_id', $opd->id)
                    ->exists();
                abort_unless($allowed, 403, 'Anda tidak memiliki akses ke OPD ini.');
            } else {
                abort_unless((int) $user->opd_id === (int) $opd->id, 403, 'Anda tidak memiliki akses ke OPD ini.');
            }
        }

        $statusFilter = $request->input('status');
        $allowedStatuses = [
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'belum_dinilai' => 'Belum Dinilai',
            'tidak_ada_bukti' => 'Tidak Ada Bukti',
            'lengkap' => 'Lengkap',
        ];
        abort_unless(isset($allowedStatuses[$statusFilter]), 422, 'Status tidak valid.');

        $sp2ds = Sp2d::where('opd_id', $opd->id)
            ->orderBy('tanggal')
            ->orderBy('nomor_sp2d')
            ->get(['id', 'nomor_sp2d', 'tanggal', 'jumlah_total']);

        $sp2dIds = $sp2ds->pluck('id')->all();

        if (empty($sp2dIds)) {
            return response()->json([
                'opd_nama' => $opd->nama_opd,
                'status' => $statusFilter,
                'status_label' => $allowedStatuses[$statusFilter],
                'total_sp2d' => 0,
                'total_akun' => 0,
                'total_nilai_sp2d' => 0,
                'total_nilai_akun' => 0,
                'groups' => [],
            ]);
        }

        $budgetCodeIdsWithBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNotNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj_documents.sp2d_budget_code_id')
            ->flip();

        $sp2dIdsWithGabunganBukti = DB::table('spj_documents')
            ->join('spj', 'spj.id', '=', 'spj_documents.spj_id')
            ->where('spj_documents.document_type', 'bukti_belanja')
            ->whereNull('spj_documents.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->distinct()
            ->pluck('spj.sp2d_id')
            ->flip();

        $findingsPerKode = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNotNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->select('spj_findings.sp2d_budget_code_id', 'spj_findings.status_bukti', 'spj_findings.description')
            ->get()
            ->keyBy('sp2d_budget_code_id');

        $findingsGabungan = DB::table('spj_findings')
            ->join('spj', 'spj.id', '=', 'spj_findings.spj_id')
            ->whereNull('spj_findings.sp2d_budget_code_id')
            ->whereIn('spj.sp2d_id', $sp2dIds)
            ->select('spj.sp2d_id', 'spj_findings.status_bukti', 'spj_findings.description')
            ->get()
            ->keyBy('sp2d_id');

        $budgetCodesBySp2d = Sp2dBudgetCode::whereIn('sp2d_id', $sp2dIds)
            ->orderBy('kode_belanja')
            ->orderBy('id')
            ->get(['id', 'sp2d_id', 'kode_belanja', 'uraian', 'jumlah'])
            ->groupBy('sp2d_id');

        $groups = [];
        $totalAkun = 0;
        $totalNilaiAkun = 0;
        $totalNilaiSp2d = 0;

        foreach ($sp2ds as $sp2d) {
            $codes = $budgetCodesBySp2d->get($sp2d->id, collect());
            $matchedItems = [];

            foreach ($codes as $code) {
                $finding = $findingsPerKode->get($code->id) ?? $findingsGabungan->get($sp2d->id);
                $statusBukti = $finding->status_bukti ?? null;

                if ($statusBukti === 'belum_dibelanjakan') {
                    $resolvedStatus = 'lengkap';
                } else {
                    $hasBukti = $budgetCodeIdsWithBukti->has($code->id) || $sp2dIdsWithGabunganBukti->has($sp2d->id);
                    if (!$hasBukti) {
                        $resolvedStatus = 'tidak_ada_bukti';
                    } elseif ($statusBukti === 'lengkap') {
                        $resolvedStatus = 'lengkap';
                    } elseif ($statusBukti === 'tidak_lengkap') {
                        $resolvedStatus = 'perlu_perbaikan';
                    } else {
                        $resolvedStatus = 'belum_dinilai';
                    }
                }

                if ($resolvedStatus !== $statusFilter) {
                    continue;
                }

                $nilaiAkun = (float) $code->jumlah;
                $matchedItems[] = [
                    'kode_belanja' => $code->kode_belanja ?: '-',
                    'uraian' => $code->uraian ?: '-',
                    'nilai' => $nilaiAkun,
                    'catatan_reviu' => trim((string) ($finding->description ?? '')),
                ];

                $totalAkun++;
                $totalNilaiAkun += $nilaiAkun;
            }

            if (!empty($matchedItems)) {
                $nilaiSp2d = (float) $sp2d->jumlah_total;
                $totalNilaiSp2d += $nilaiSp2d;

                $groups[] = [
                    'sp2d_id' => $sp2d->id,
                    'nomor_sp2d' => $sp2d->nomor_sp2d,
                    'review_url' => route('spj.upload', [
                        'opd_id' => $opd->id,
                        'search' => $sp2d->nomor_sp2d,
                        'open_review' => $sp2d->id,
                    ]),
                    'tanggal' => $sp2d->tanggal ? $sp2d->tanggal->format('d/m/Y') : '-',
                    'nilai_sp2d' => $nilaiSp2d,
                    'subtotal_akun' => collect($matchedItems)->sum('nilai'),
                    'items' => $matchedItems,
                ];
            }
        }

        return response()->json([
            'opd_nama' => $opd->nama_opd,
            'status' => $statusFilter,
            'status_label' => $allowedStatuses[$statusFilter],
            'total_sp2d' => count($groups),
            'total_akun' => $totalAkun,
            'total_nilai_sp2d' => $totalNilaiSp2d,
            'total_nilai_akun' => $totalNilaiAkun,
            'groups' => $groups,
        ]);
    }

    /**
     * Hitung kelengkapan bukti belanja per kumpulan SP2D (sama dengan halaman utama Upload SPJ).
     *
     * @param  array<int, int>  $sp2dIds
     * @return array{0: int, 1: int, 2: float}
     */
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

    /**
     * Logo Kabupaten Puncak Jaya sebagai data URI base64 untuk kop surat pada laporan PDF.
     */
    private function logoBase64(): string
    {
        static $logo = null;

        if ($logo === null) {
            $path = public_path('images/logo-puncak-jaya.png');
            $logo = is_file($path)
                ? 'data:image/png;base64,' . base64_encode(file_get_contents($path))
                : '';
        }

        return $logo;
    }
}
