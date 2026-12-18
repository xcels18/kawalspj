<?php

namespace App\Http\Controllers\ReviewGuide;

use App\Http\Controllers\Controller;
use App\Imports\ReviewGuideImport;
use App\Models\ReviewGuide;
use App\Models\Sp2dBudgetCode;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReviewGuideController extends Controller
{
    public function index()
    {
        $guides = ReviewGuide::orderBy('kode_rekening')->paginate(15);
        return view('review-guides.index', compact('guides'));
    }

    public function create()
    {
        $accounts = Sp2dBudgetCode::query()
            ->whereNotIn('kode_belanja', ReviewGuide::select('kode_rekening'))
            ->selectRaw('kode_belanja, MIN(uraian) AS uraian')
            ->groupBy('kode_belanja')->orderBy('kode_belanja')->get();

        return view('review-guides.create', compact('accounts'));
    }

    private function documentList(string $input): string
    {
        $documents = ReviewGuide::documents($input);
        if (!$documents) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'required_documents' => 'Isi minimal satu jenis bukti.',
            ]);
        }

        return json_encode($documents, JSON_THROW_ON_ERROR);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rekening' => 'required|string|max:50|unique:review_guides,kode_rekening',
            'nama_belanja' => 'required|string|max:255',
            'required_documents' => 'required|string',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['required_documents'] = $this->documentList($validated['required_documents']);
        $validated['created_by'] = auth()->id();

        $reviewGuide = ReviewGuide::create($validated);
        ActivityLogger::log('create', 'review_guide', "Menambahkan panduan reviu: {$reviewGuide->kode_rekening}", $reviewGuide);

        return redirect()->route('review-guides.index')->with('success', 'Panduan reviu berhasil ditambahkan.');
    }

    public function edit(ReviewGuide $reviewGuide)
    {
        return view('review-guides.edit', compact('reviewGuide'));
    }

    public function update(Request $request, ReviewGuide $reviewGuide)
    {
        $validated = $request->validate([
            'kode_rekening' => 'required|string|max:50|unique:review_guides,kode_rekening,' . $reviewGuide->id,
            'nama_belanja' => 'required|string|max:255',
            'required_documents' => 'required|string',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['required_documents'] = $this->documentList($validated['required_documents']);

        $reviewGuide->update($validated);
        ActivityLogger::log('update', 'review_guide', "Memperbarui panduan reviu: {$reviewGuide->kode_rekening}", $reviewGuide);

        return redirect()->route('review-guides.index')->with('success', 'Panduan reviu berhasil diperbarui.');
    }

    public function destroy(ReviewGuide $reviewGuide)
    {
        ActivityLogger::log('delete', 'review_guide', "Menghapus panduan reviu: {$reviewGuide->kode_rekening}", $reviewGuide);
        $reviewGuide->delete();

        return redirect()->route('review-guides.index')->with('success', 'Panduan reviu berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new ReviewGuideImport, $request->file('file'));
            ActivityLogger::log('import', 'review_guide', 'Import panduan reviu dari file Excel');
            return back()->with('success', 'Panduan berhasil diimport.');
        } catch (\Exception $e) {
            report($e);
            return back()->with('error', 'Gagal import: terjadi kesalahan saat memproses file. Periksa kembali format file dan coba lagi.');
        }
    }

    public function export()
    {
        return Excel::download(new \App\Exports\ReviewGuideExport, 'panduan-reviu-' . date('Ymd') . '.xlsx');
    }
}