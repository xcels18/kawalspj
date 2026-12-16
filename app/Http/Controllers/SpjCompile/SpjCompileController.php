<?php

namespace App\Http\Controllers\SpjCompile;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Sp2d;
use App\Services\ActivityLogger;
use App\Services\SpjCompileService;
use Illuminate\Http\Request;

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
            ->withCount('budgetCodes')
            ->orderBy('nomor_sp2d')
            ->get()
            ->map(function ($sp2d) {
                return [
                    'id' => $sp2d->id,
                    'nomor_sp2d' => $sp2d->nomor_sp2d,
                    'tanggal' => optional($sp2d->tanggal)->format('d-m-Y'),
                    'jumlah_total' => (float) $sp2d->jumlah_total,
                    'total_akun' => $sp2d->budget_codes_count,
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

    /** Prepare metadata only; the browser builds the archive. */
    public function generate(Request $request, SpjCompileService $service)
    {
        $validated = $request->validate([
            'opd_id' => 'required|integer|exists:opds,id',
            'sp2d_ids' => 'required|array|min:1',
            'sp2d_ids.*' => 'required|integer|distinct|exists:sp2d,id',
            'budget_codes' => 'required|array|min:1',
            'budget_codes.*' => 'array',
            'budget_codes.*.*' => 'integer|min:0',
        ]);
        $opd = Opd::findOrFail($validated['opd_id']);
        $sp2ds = Sp2d::whereIn('id', $validated['sp2d_ids'])->where('opd_id', $opd->id)->orderBy('nomor_sp2d')->get();
        abort_unless($sp2ds->count() === count($validated['sp2d_ids']), 422, 'SP2D tidak sesuai OPD terpilih.');
        $files = [];
        $usedFolders = [];
        $opdFolder = $service->safeName($opd->singkatan ?: $opd->nama_opd, 24);
        foreach ($sp2ds as $sp2d) {
            $ids = $validated['budget_codes'][$sp2d->id] ?? [];
            if (!$ids) continue;
            $validIds = $sp2d->budgetCodes()->pluck('id')->all();
            if (!$validIds) $validIds = [0];
            abort_if((bool) array_diff($ids, $validIds), 422, 'Akun belanja tidak sesuai SP2D terpilih.');
            $folderName = $service->shortSp2dName($sp2d->nomor_sp2d);
            $uniqueFolder = $service->uniqueName($folderName, $usedFolders, 32);
            $folder = $opdFolder . '/' . $uniqueFolder;
            foreach ($service->archiveEntries($sp2d, $ids) as $entry) {
                $document = $entry['document'];
                $disk = $service->documentDisk($document);
                $files[] = [
                    'name' => $folder . '/' . $entry['name'],
                    'size' => \Illuminate\Support\Facades\Storage::disk($disk)->size($document->file_path),
                    'url' => route('spj-compile.document', $document),
                ];
            }
        }
        abort_if(!$files, 422, 'Tidak ada berkas dari pilihan tersebut.');
        ActivityLogger::log('compile', 'spj_compile', "Menyiapkan compile lokal OPD {$opd->nama_opd}, " . count($files) . ' berkas', $opd);
        return response()->json([
            'name' => 'SPJ_' . $opdFolder . '_' . now()->format('Ymd_His') . '.zip',
            'files' => $files,
        ])->header('Cache-Control', 'no-store');
    }
    public function document(\App\Models\SpjDocument $document, SpjCompileService $service)
    {
        $disk = $service->documentDisk($document);
        return \Illuminate\Support\Facades\Storage::disk($disk)->download($document->file_path, $document->file_name, [
            'Cache-Control' => 'private, no-store',
            'Content-Type' => 'application/octet-stream',
        ]);
    }
}
