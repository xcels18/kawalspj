<?php

namespace App\Http\Controllers\SpjCompile;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Sp2d;
use App\Services\ActivityLogger;
use App\Services\SpjCompileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Cookie;

class SpjCompileController extends Controller
{
    public function index()
    {
        $opds = Opd::orderBy('nama_opd')->get();

        return view('spj-compile.index', ['opds' => $opds]);
    }

    /**
     * Daftar SP2D milik satu OPD yang sudah memiliki SPJ terupload (untuk step 2).
     */
    public function getSp2dList(Opd $opd)
    {
        $sp2ds = Sp2d::where('opd_id', $opd->id)
            ->whereHas('spj')
            ->with('budgetCodes')
            ->orderBy('nomor_sp2d')
            ->get()
            ->map(function ($sp2d) {
                return [
                    'id' => $sp2d->id,
                    'nomor_sp2d' => $sp2d->nomor_sp2d,
                    'tanggal' => optional($sp2d->tanggal)->format('d-m-Y'),
                    'jumlah_total' => (float) $sp2d->jumlah_total,
                    'total_akun' => $sp2d->budgetCodes->count(),
                ];
            })
            ->values();

        return response()->json(['sp2ds' => $sp2ds]);
    }

    /**
     * Daftar akun belanja (yang sudah memiliki bukti belanja) untuk tiap SP2D
     * terpilih (untuk step 3).
     */
    public function getBudgetCodes(Request $request)
    {
        $validated = $request->validate([
            'sp2d_ids' => 'required|array|min:1',
            'sp2d_ids.*' => 'integer|exists:sp2d,id',
        ]);

        $sp2ds = Sp2d::whereIn('id', $validated['sp2d_ids'])
            ->with(['budgetCodes', 'spj.documents'])
            ->orderBy('nomor_sp2d')
            ->get();

        $result = $sp2ds->map(function ($sp2d) {
            $spj = $sp2d->spj->first();
            $documents = $spj ? $spj->documents : collect();
            $hasScan = $documents->where('document_type', 'sp2d_scan')->isNotEmpty();
            $hasGabungan = $documents->where('document_type', 'bukti_belanja')
                ->whereNull('sp2d_budget_code_id')->isNotEmpty();

            $akun = $sp2d->budgetCodes->map(function ($code) use ($documents, $hasGabungan) {
                $hasPerKode = $documents->where('document_type', 'bukti_belanja')
                    ->where('sp2d_budget_code_id', $code->id)->isNotEmpty();

                return [
                    'id' => $code->id,
                    'kode_belanja' => $code->kode_belanja,
                    'uraian' => $code->uraian,
                    'jumlah' => (float) $code->jumlah,
                    'has_bukti' => $hasPerKode || $hasGabungan,
                ];
            })->filter(fn ($item) => $item['has_bukti'])->values();

            // SP2D tanpa akun belanja terdaftar, namun sudah punya bukti belanja
            // gabungan terupload (mis. data lama tanpa rincian akun). Tampilkan
            // sebagai satu item virtual (id: 0) agar tetap bisa dipilih & dikompilasi.
            if ($sp2d->budgetCodes->isEmpty() && $hasGabungan) {
                $akun = collect([[
                    'id' => 0,
                    'kode_belanja' => '-',
                    'uraian' => 'Bukti Belanja (tanpa rincian akun)',
                    'jumlah' => (float) $sp2d->jumlah_total,
                    'has_bukti' => true,
                ]]);
            }

            return [
                'sp2d_id' => $sp2d->id,
                'nomor_sp2d' => $sp2d->nomor_sp2d,
                'has_scan' => $hasScan,
                'akun' => $akun,
            ];
        })->values();

        return response()->json(['data' => $result]);
    }

    /**
     * Kompilasi file SP2D + bukti akun belanja terpilih menjadi PDF gabungan
     * per SP2D, susun dalam folder Nama Dinas/Nomor SP2D, lalu unduh sebagai ZIP.
     */
    public function generate(Request $request, SpjCompileService $service)
    {
        // Kompilasi bisa memakan waktu cukup lama & butuh memori lebih besar
        // untuk banyak SP2D/berkas berukuran besar; jangan biarkan PHP
        // menghentikannya lebih awal karena batas waktu/memori eksekusi default.
        set_time_limit(0);
        $this->ensureMemoryLimit('1024M');

        // Terima sp2d_ids & budget_codes sebagai payload JSON tunggal (bukan
        // ratusan/ribuan field individual sp2d_ids[]/budget_codes[x][]) supaya
        // tidak terpotong diam-diam oleh batas max_input_vars PHP saat memilih
        // banyak SP2D + akun belanja sekaligus.
        $sp2dIds = json_decode($request->input('sp2d_ids_json', '[]'), true) ?: [];
        $budgetCodesInput = json_decode($request->input('budget_codes_json', '{}'), true) ?: [];

        $validated = validator(
            [
                'opd_id' => $request->input('opd_id'),
                'sp2d_ids' => $sp2dIds,
                'budget_codes' => $budgetCodesInput,
            ],
            [
                'opd_id' => 'required|exists:opds,id',
                'sp2d_ids' => 'required|array|min:1',
                'sp2d_ids.*' => 'integer|exists:sp2d,id',
                'budget_codes' => 'required|array|min:1',
                'budget_codes.*' => 'array',
                'budget_codes.*.*' => 'integer',
            ]
        )->validate();

        $opd = Opd::findOrFail($validated['opd_id']);

        $sp2ds = Sp2d::whereIn('id', $validated['sp2d_ids'])
            ->where('opd_id', $opd->id)
            ->orderBy('nomor_sp2d')
            ->get();

        $downloadToken = $request->input('download_token');
        $progressKey = $downloadToken ? "spj_compile_progress_{$downloadToken}" : null;
        $totalSp2d = $sp2ds->count();

        $updateProgress = function (array $data) use ($progressKey) {
            if ($progressKey) {
                Cache::put($progressKey, $data, now()->addMinutes(15));
            }
        };

        $updateProgress(['stage' => 'compiling', 'current' => 0, 'total' => $totalSp2d]);

        // Setiap SP2D langsung dikompilasi & dimasukkan ke ZIP satu per satu,
        // lalu file PDF sementaranya langsung dihapus. Dengan begitu, memilih
        // banyak SP2D sekaligus tidak membuat puluhan/ratusan file PDF hasil
        // kompilasi menumpuk di disk & memori sebelum proses zip dimulai.
        [$zip, $zipPath, $opdFolder] = $service->createZip($opd->nama_opd);

        $processed = 0;
        $compiledCount = 0;

        try {
            foreach ($sp2ds as $sp2d) {
                $budgetCodeIds = $validated['budget_codes'][$sp2d->id] ?? [];

                if (!empty($budgetCodeIds)) {
                    $path = $service->compileSp2d($sp2d, $budgetCodeIds);

                    if ($path) {
                        $service->addCompiledFileToZip($zip, $opdFolder, $sp2d->nomor_sp2d, $path);
                        @unlink($path);
                        $compiledCount++;
                    }
                }

                $processed++;
                $updateProgress(['stage' => 'compiling', 'current' => $processed, 'total' => $totalSp2d]);

                // Bebaskan memori setelah tiap SP2D agar penggunaan memori
                // tetap terkendali walau memilih banyak SP2D sekaligus.
                gc_collect_cycles();
            }
        } catch (\Throwable $e) {
            $zip->close();
            @unlink($zipPath);

            $updateProgress([
                'stage' => 'error',
                'current' => $processed,
                'total' => $totalSp2d,
                'message' => 'Terjadi kesalahan saat mengompilasi berkas. Coba lagi atau pilih SP2D yang lebih sedikit.',
            ]);

            throw $e;
        }

        if ($compiledCount === 0) {
            $zip->close();
            @unlink($zipPath);

            $message = 'Tidak ada file yang dapat dikompilasi dari pilihan tersebut.';
            $updateProgress(['stage' => 'error', 'current' => $processed, 'total' => $totalSp2d, 'message' => $message]);
            $response = response()->json(['message' => $message], 422);

            if ($downloadToken) {
                $response->headers->setCookie(
                    Cookie::create('spj_compile_download_' . $downloadToken, '1', 0, '/', null, false, false)
                );
            }

            return $response;
        }

        $updateProgress(['stage' => 'zipping', 'current' => $processed, 'total' => $totalSp2d]);

        $zip->close();

        ActivityLogger::log('compile', 'spj_compile', "Compile SPJ untuk OPD {$opd->nama_opd}, {$compiledCount} SP2D", $opd);

        $updateProgress(['stage' => 'done', 'current' => $processed, 'total' => $totalSp2d]);

        $zipName = 'Compile_SPJ_' . str_replace(' ', '_', $opd->nama_opd) . '_' . now()->format('Ymd_His') . '.zip';
        $zipSize = filesize($zipPath);

        // Streaming manual dengan flush per-chunk kecil supaya lebih tahan
        // terhadap server pengembangan single-thread (php artisan serve) yang
        // kadang memutus koneksi lebih awal untuk respons biner berukuran
        // besar bila dikirim sekaligus lewat response()->download().
        $response = response()->streamDownload(function () use ($zipPath) {
            ignore_user_abort(true);

            $stream = fopen($zipPath, 'rb');

            while (!feof($stream)) {
                echo fread($stream, 512 * 1024);
                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();
                usleep(1000);
            }

            fclose($stream);
            @unlink($zipPath);
        }, $zipName, [
            'Content-Type' => 'application/zip',
            'Content-Length' => $zipSize,
        ]);

        // Cookie penanda unduhan selesai. Header (termasuk Set-Cookie) sampai
        // ke browser segera setelah response mulai dikirim, jauh lebih dulu
        // dan lebih dapat diandalkan daripada event onload pada iframe untuk
        // respons attachment. Dipakai JS di sisi klien untuk menutup indikator
        // proses secara akurat (lihat submitForm() di spj-compile/index.blade.php).
        if ($downloadToken) {
            $response->headers->setCookie(
                Cookie::create('spj_compile_download_' . $downloadToken, '1', 0, '/', null, false, false)
            );
        }

        return $response;
    }

    /**
     * Status progres kompilasi (dipoll dari frontend) untuk menampilkan
     * persentase proses yang sedang berjalan di sisi server.
     */
    public function progress(string $token)
    {
        $data = Cache::get("spj_compile_progress_{$token}");

        if (!$data) {
            return response()->json(['stage' => 'pending', 'current' => 0, 'total' => 0]);
        }

        return response()->json($data);
    }

    /**
     * Naikkan memory_limit runtime bila konfigurasi saat ini lebih kecil dari
     * $minLimit, agar kompilasi banyak SP2D/berkas besar sekaligus tidak
     * gagal dengan "Allowed memory size exhausted". Tidak melakukan apa-apa
     * bila limit saat ini sudah tidak terbatas (-1) atau sudah >= $minLimit.
     */
    private function ensureMemoryLimit(string $minLimit): void
    {
        $current = ini_get('memory_limit');

        if ($current === '-1') {
            return;
        }

        if ($this->memoryLimitToBytes($current) < $this->memoryLimitToBytes($minLimit)) {
            ini_set('memory_limit', $minLimit);
        }
    }

    private function memoryLimitToBytes(string $value): int
    {
        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => (int) $value,
        };
    }
}
