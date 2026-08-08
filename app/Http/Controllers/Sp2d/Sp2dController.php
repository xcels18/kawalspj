<?php

namespace App\Http\Controllers\Sp2d;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Models\Sp2d;
use App\Models\Sp2dBudgetCode;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class Sp2dController extends Controller
{
    public function index()
    {
        $sp2dQuery = Sp2d::with('opd');

        if (request('opd_id')) {
            $sp2dQuery->where('opd_id', request('opd_id'));
        }

        if (request('tahun')) {
            $sp2dQuery->where('tahun', request('tahun'));
        }

        $totalCount = (clone $sp2dQuery)->count();
        $totalNilai = (clone $sp2dQuery)->sum('jumlah_total');

        $sp2ds = $sp2dQuery->orderBy('tanggal', 'desc')->paginate(15);
        $opds = Opd::orderBy('nama_opd')->get();
        $availableYears = Sp2d::whereNotNull('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('sp2d.index', compact('sp2ds', 'opds', 'totalCount', 'totalNilai', 'availableYears'));
    }

    public function create()
    {
        $opds = Opd::orderBy('nama_opd')->get();
        return view('sp2d.create', compact('opds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'opd_id' => 'required|exists:opds,id',
            'nomor_sp2d' => 'required|string|max:100|unique:sp2d,nomor_sp2d',
            'tanggal' => 'required|date',
            'tahun' => 'required|integer|min:2020|max:2100',
            'triwulan' => 'required|integer|min:1|max:4',
            'jumlah_total' => 'required|numeric|min:0',
        ]);

        $validated['created_by'] = auth()->id();
        $sp2d = Sp2d::create($validated);
        ActivityLogger::log('create', 'sp2d', "Menambahkan SP2D: {$sp2d->nomor_sp2d}", $sp2d);

        // Handle budget codes if provided
        if ($request->has('budget_codes')) {
            foreach ($request->budget_codes as $code) {
                if (!empty($code['kode_belanja'])) {
                    Sp2dBudgetCode::create([
                        'sp2d_id' => $sp2d->id,
                        'kode_belanja' => $code['kode_belanja'],
                        'uraian' => $code['uraian'] ?? '',
                        'jumlah' => $code['jumlah'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('sp2d.show', $sp2d)->with('success', 'SP2D berhasil ditambahkan.');
    }

    public function show(Sp2d $sp2d)
    {
        $sp2d->load(['opd', 'budgetCodes', 'creator']);
        return view('sp2d.show', compact('sp2d'));
    }

    public function edit(Sp2d $sp2d)
    {
        $opds = Opd::orderBy('nama_opd')->get();
        $sp2d->load('budgetCodes');
        return view('sp2d.edit', compact('sp2d', 'opds'));
    }

    public function update(Request $request, Sp2d $sp2d)
    {
        $validated = $request->validate([
            'opd_id' => 'required|exists:opds,id',
            'nomor_sp2d' => 'required|string|max:100|unique:sp2d,nomor_sp2d,' . $sp2d->id,
            'tanggal' => 'required|date',
            'tahun' => 'required|integer|min:2020|max:2100',
            'triwulan' => 'required|integer|min:1|max:4',
            'jumlah_total' => 'required|numeric|min:0',
        ]);

        $sp2d->update($validated);
        ActivityLogger::log('update', 'sp2d', "Memperbarui SP2D: {$sp2d->nomor_sp2d}", $sp2d);

        // Update budget codes
        if ($request->has('budget_codes')) {
            $sp2d->budgetCodes()->delete();
            foreach ($request->budget_codes as $code) {
                if (!empty($code['kode_belanja'])) {
                    Sp2dBudgetCode::create([
                        'sp2d_id' => $sp2d->id,
                        'kode_belanja' => $code['kode_belanja'],
                        'uraian' => $code['uraian'] ?? '',
                        'jumlah' => $code['jumlah'] ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('sp2d.show', $sp2d)->with('success', 'SP2D berhasil diperbarui.');
    }

    public function destroy(Sp2d $sp2d)
    {
        ActivityLogger::log('delete', 'sp2d', "Menghapus SP2D: {$sp2d->nomor_sp2d}", $sp2d);
        $sp2d->delete();
        return redirect()->route('sp2d.index')->with('success', 'SP2D berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            $rows = Excel::toArray([], $request->file('file'))[0] ?? [];

            if (empty($rows)) {
                return back()->with('error', 'File kosong atau format tidak dikenali.');
            }

            $header = array_map(fn ($h) => strtoupper(trim((string) $h)), array_shift($rows));

            $requiredColumns = ['KDUNIT', 'NMUNIT', 'KDPER', 'NMPER', 'NOSP2D', 'TGL_SP2D', 'NILAI_SP2D'];
            $col = [];
            foreach ($requiredColumns as $name) {
                $idx = array_search($name, $header, true);
                if ($idx === false) {
                    return back()->with('error', "Format file tidak sesuai (format SP2D BKU), kolom $name tidak ditemukan.");
                }
                $col[$name] = $idx;
            }

            // Group detail rows by nomor SP2D (satu SP2D bisa memiliki beberapa baris rincian belanja)
            $groups = [];
            foreach ($rows as $row) {
                $nomor = trim((string) ($row[$col['NOSP2D']] ?? ''));
                if ($nomor === '') continue;

                $groups[$nomor]['kdunit'] = trim((string) ($row[$col['KDUNIT']] ?? ''));
                $groups[$nomor]['nmunit'] = trim((string) ($row[$col['NMUNIT']] ?? ''));
                $groups[$nomor]['tanggal_excel'] = $row[$col['TGL_SP2D']] ?? null;
                $groups[$nomor]['details'][] = [
                    'kode_belanja' => trim((string) ($row[$col['KDPER']] ?? '')),
                    'uraian' => trim((string) ($row[$col['NMPER']] ?? '')),
                    'jumlah' => is_numeric($row[$col['NILAI_SP2D']] ?? null) ? (float) $row[$col['NILAI_SP2D']] : 0,
                ];
            }

            DB::beginTransaction();

            $count = 0;
            $skipped = 0;

            foreach ($groups as $nomor => $data) {
                if (Sp2d::where('nomor_sp2d', $nomor)->exists()) {
                    $skipped++;
                    continue;
                }

                $kdunit = $data['kdunit'];
                $nmunit = $data['nmunit'];

                // Cari OPD berdasarkan kode unit (identitas stabil dari template)
                $opd = $kdunit !== '' ? Opd::where('kode_unit', $kdunit)->first() : null;

                // Fallback untuk data lama yang belum memiliki kode_unit
                if (!$opd && $nmunit !== '') {
                    $opd = Opd::whereRaw('LOWER(nama_opd) = ?', [mb_strtolower($nmunit)])->first();
                }

                if ($opd) {
                    // Nama OPD selalu disinkronkan otomatis dari data template
                    $opd->fill([
                        'nama_opd' => $nmunit !== '' ? $nmunit : $opd->nama_opd,
                        'kode_unit' => $kdunit !== '' ? $kdunit : $opd->kode_unit,
                    ])->save();
                } elseif ($nmunit !== '') {
                    $opd = Opd::create([
                        'nama_opd' => $nmunit,
                        'kode_unit' => $kdunit !== '' ? $kdunit : null,
                    ]);
                }

                if (!$opd) {
                    $skipped++;
                    continue;
                }


                $tanggalExcel = $data['tanggal_excel'];
                $tanggal = is_numeric($tanggalExcel)
                    ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalExcel)
                    : \Carbon\Carbon::parse($tanggalExcel);

                $jumlahTotal = array_sum(array_column($data['details'], 'jumlah'));

                $sp2d = Sp2d::create([
                    'opd_id' => $opd->id,
                    'nomor_sp2d' => $nomor,
                    'tanggal' => $tanggal->format('Y-m-d'),
                    'tahun' => (int) $tanggal->format('Y'),
                    'triwulan' => (int) ceil($tanggal->format('n') / 3),
                    'jumlah_total' => $jumlahTotal,
                    'created_by' => auth()->id(),
                ]);

                foreach ($data['details'] as $detail) {
                    if ($detail['kode_belanja'] === '') continue;

                    Sp2dBudgetCode::create([
                        'sp2d_id' => $sp2d->id,
                        'kode_belanja' => $detail['kode_belanja'],
                        'uraian' => $detail['uraian'],
                        'jumlah' => $detail['jumlah'],
                    ]);
                }

                $count++;
            }

            DB::commit();

            $message = "Berhasil mengimport $count SP2D.";
            if ($skipped > 0) {
                $message .= " $skipped dilewati (nomor SP2D sudah ada atau OPD tidak ditemukan).";
            }

            ActivityLogger::log('import', 'sp2d', "Import SP2D: {$count} berhasil, {$skipped} dilewati");

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return back()->with('error', 'Gagal import: terjadi kesalahan saat memproses file. Periksa kembali format file dan coba lagi.');
        }
    }

    public function budgetCodes(Sp2d $sp2d)
    {
        return response()->json($sp2d->budgetCodes);
    }

    public function downloadTemplate()
    {
        return Excel::download(new \App\Exports\Sp2dTemplateExport, 'template-sp2d.xlsx');
    }
}