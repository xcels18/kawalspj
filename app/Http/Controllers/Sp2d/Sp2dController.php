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

        if (in_array((string) request('triwulan'), ['1', '2', '3', '4'], true)) {
            $sp2dQuery->where('triwulan', request('triwulan'));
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

        $currentRows = [];
        $currentNomor = null;
        $transactionStarted = false;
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
            $issues = [];
            foreach ($rows as $index => $row) {
                $line = $index + 2; // Baris pertama adalah header Excel.
                if (!array_filter($row, fn ($value) => trim((string) $value) !== '')) continue;
                $nomor = trim((string) ($row[$col['NOSP2D']] ?? ''));
                $values = [];
                foreach ($col as $name => $position) {
                    $values[$name] = trim((string) ($row[$position] ?? ''));
                }
                $validator = Validator::make($values, [
                    'NOSP2D' => 'required|string|max:100',
                    'KDUNIT' => 'nullable|string|max:255',
                    'NMUNIT' => 'nullable|string|max:255',
                    'KDPER' => 'nullable|string|max:50',
                    'NMPER' => 'nullable|string|max:255',
                    'TGL_SP2D' => 'required',
                    'NILAI_SP2D' => 'required|numeric|min:0|max:9999999999999.99',
                ], [
                    'required' => ':attribute wajib diisi.',
                    'numeric' => ':attribute harus berupa angka.',
                    'min' => ':attribute tidak boleh kurang dari :min.',
                    'max.string' => ':attribute maksimal :max karakter.',
                    'max.numeric' => ':attribute melebihi batas nilai yang dapat disimpan (:max).',
                ]);
                $reasons = $validator->errors()->all();
                try {
                    if ($values['TGL_SP2D'] === '') throw new \InvalidArgumentException();
                    $date = is_numeric($values['TGL_SP2D'])
                        ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($values['TGL_SP2D'])
                        : \Carbon\Carbon::parse($values['TGL_SP2D']);
                    if ((int) $date->format('Y') < 1901 || (int) $date->format('Y') > 2155) {
                        throw new \InvalidArgumentException();
                    }
                } catch (\Throwable $e) {
                    $reasons[] = 'TGL_SP2D tidak valid: "'.$values['TGL_SP2D'].'". Gunakan tanggal Excel atau YYYY-MM-DD (tahun 1901–2155).';
                }
                if ($reasons) {
                    $issues[] = ['rows' => [$line], 'nomor' => $nomor ?: '(kosong)', 'reason' => implode(' ', $reasons)];
                    continue;
                }

                $groups[$nomor]['rows'][] = $line;
                $groups[$nomor]['kdunit'] = trim((string) ($row[$col['KDUNIT']] ?? ''));
                $groups[$nomor]['nmunit'] = trim((string) ($row[$col['NMUNIT']] ?? ''));
                $groups[$nomor]['tanggal_excel'] = $row[$col['TGL_SP2D']] ?? null;
                $groups[$nomor]['details'][] = [
                    'kode_belanja' => trim((string) ($row[$col['KDPER']] ?? '')),
                    'uraian' => trim((string) ($row[$col['NMPER']] ?? '')),
                    'jumlah' => is_numeric($row[$col['NILAI_SP2D']] ?? null) ? (float) $row[$col['NILAI_SP2D']] : 0,
                ];
            }

            if ($issues) {
                return back()->with('error', 'Import dibatalkan karena data tidak valid. Tidak ada SP2D yang disimpan.')->with('sp2d_import_issues', $issues);
            }
            if (!$groups) {
                return back()->with('error', 'File tidak memiliki baris data SP2D.');
            }
            DB::beginTransaction();
            $transactionStarted = true;

            $count = 0;
            $skipped = 0;

            // Prefetch nomor SP2D yang sudah ada & seluruh OPD agar tidak N+1 di dalam loop
            $existingNomors = Sp2d::whereIn('nomor_sp2d', array_keys($groups))
                ->pluck('nomor_sp2d')
                ->flip()
                ->all();

            $allOpds = Opd::all();
            $opdByKode = [];
            $opdByNama = [];
            foreach ($allOpds as $existingOpd) {
                if (!empty($existingOpd->kode_unit)) {
                    $opdByKode[$existingOpd->kode_unit] = $existingOpd;
                }
                if (!empty($existingOpd->nama_opd)) {
                    $opdByNama[mb_strtolower($existingOpd->nama_opd)] = $existingOpd;
                }
            }

            $now = now();
            $userId = auth()->id();

            foreach ($groups as $nomor => $data) {
                $currentRows = $data['rows'];
                $currentNomor = $nomor;
                if (isset($existingNomors[$nomor])) {
                    $skipped++;
                    $issues[] = ['rows' => $currentRows, 'nomor' => $nomor, 'reason' => 'Dilewati: nomor SP2D sudah ada.'];
                    continue;
                }

                $kdunit = $data['kdunit'];
                $nmunit = $data['nmunit'];

                // Cari OPD berdasarkan kode unit (identitas stabil dari template)
                $opd = $kdunit !== '' ? ($opdByKode[$kdunit] ?? null) : null;

                // Fallback untuk data lama yang belum memiliki kode_unit
                if (!$opd && $nmunit !== '') {
                    $opd = $opdByNama[mb_strtolower($nmunit)] ?? null;
                }

                if ($opd) {
                    // Nama OPD selalu disinkronkan otomatis dari data template
                    $newNama = $nmunit !== '' ? $nmunit : $opd->nama_opd;
                    $newKode = $kdunit !== '' ? $kdunit : $opd->kode_unit;
                    if ($opd->nama_opd !== $newNama || $opd->kode_unit !== $newKode) {
                        $opd->fill([
                            'nama_opd' => $newNama,
                            'kode_unit' => $newKode,
                        ])->save();
                        if (!empty($newKode)) {
                            $opdByKode[$newKode] = $opd;
                        }
                        if (!empty($newNama)) {
                            $opdByNama[mb_strtolower($newNama)] = $opd;
                        }
                    }
                } elseif ($nmunit !== '') {
                    $opd = Opd::create([
                        'nama_opd' => $nmunit,
                        'kode_unit' => $kdunit !== '' ? $kdunit : null,
                    ]);
                    if ($kdunit !== '') {
                        $opdByKode[$kdunit] = $opd;
                    }
                    $opdByNama[mb_strtolower($nmunit)] = $opd;
                }

                if (!$opd) {
                    $skipped++;
                    $issues[] = ['rows' => $currentRows, 'nomor' => $nomor, 'reason' => 'Dilewati: OPD tidak ditemukan melalui KDUNIT dan NMUNIT kosong.'];
                    continue;
                }


                $tanggalExcel = $data['tanggal_excel'];
                $tanggal = is_numeric($tanggalExcel)
                    ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalExcel)
                    : \Carbon\Carbon::parse($tanggalExcel);

                $jumlahTotal = array_sum(array_column($data['details'], 'jumlah'));
                if ($jumlahTotal > 9999999999999.99) {
                    throw new \InvalidArgumentException('Total NILAI_SP2D untuk nomor ini melebihi batas 9999999999999.99.');
                }

                $sp2d = Sp2d::create([
                    'opd_id' => $opd->id,
                    'nomor_sp2d' => $nomor,
                    'tanggal' => $tanggal->format('Y-m-d'),
                    'tahun' => (int) $tanggal->format('Y'),
                    'triwulan' => (int) ceil($tanggal->format('n') / 3),
                    'jumlah_total' => $jumlahTotal,
                    'created_by' => $userId,
                ]);
                $existingNomors[$nomor] = true;

                $budgetCodeBatch = [];
                foreach ($data['details'] as $detail) {
                    if ($detail['kode_belanja'] === '') continue;

                    $budgetCodeBatch[] = [
                        'sp2d_id' => $sp2d->id,
                        'kode_belanja' => $detail['kode_belanja'],
                        'uraian' => $detail['uraian'],
                        'jumlah' => $detail['jumlah'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
                if (!empty($budgetCodeBatch)) {
                    foreach (array_chunk($budgetCodeBatch, 500) as $chunk) {
                        Sp2dBudgetCode::insert($chunk);
                    }
                }

                $count++;
            }

            ActivityLogger::log('import', 'sp2d', "Import SP2D: {$count} berhasil, {$skipped} dilewati");
            DB::commit();
            $transactionStarted = false;

            $message = "Berhasil mengimport $count SP2D.";
            if ($skipped > 0) {
                $message .= " $skipped dilewati (nomor SP2D sudah ada atau OPD tidak ditemukan).";
            }

            return back()->with('success', $message)->with('sp2d_import_issues', $issues);
        } catch (\Throwable $e) {
            if ($transactionStarted) DB::rollBack();
            report($e);
            $reason = $e instanceof \InvalidArgumentException
                ? $e->getMessage()
                : ($e instanceof \Illuminate\Database\QueryException
                    ? 'Gagal menyimpan ke database: data melanggar batas kolom, relasi, atau keunikan, atau database tidak tersedia. Detail teknis dicatat di log aplikasi.'
                    : 'File atau data tidak dapat diproses. Pastikan file tidak rusak dan sesuai template. Detail teknis dicatat di log aplikasi.');
            return back()->with('error', 'Gagal import. Tidak ada perubahan dari upload ini yang disimpan.')->with('sp2d_import_issues', [[
                'rows' => $currentRows,
                'nomor' => $currentNomor ?? '(file)',
                'reason' => $reason,
            ]]);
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
