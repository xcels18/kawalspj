<?php

namespace App\Http\Controllers\Opd;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $opds = Opd::orderBy('nama_opd')->paginate(15);
        return view('opd.index', compact('opds'));
    }

    public function create()
    {
        return view('opd.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_opd'  => 'required|string|max:255',
            'singkatan' => 'nullable|string|max:50',
        ]);

        $opd = Opd::create($validated);
        ActivityLogger::log('create', 'opd', "Menambahkan OPD: {$opd->nama_opd}", $opd);

        return redirect()->route('opd.index')->with('success', 'OPD berhasil ditambahkan.');
    }

    public function show(Opd $opd)
    {
        $opd->load(['sp2d' => function ($q) {
            $q->orderBy('tanggal', 'desc');
        }]);

        return view('opd.show', compact('opd'));
    }

    public function edit(Opd $opd)
    {
        return view('opd.edit', compact('opd'));
    }

    public function update(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'nama_opd'  => 'required|string|max:255',
            'singkatan' => 'nullable|string|max:50',
        ]);

        $opd->update($validated);
        ActivityLogger::log('update', 'opd', "Memperbarui OPD: {$opd->nama_opd}", $opd);

        return redirect()->route('opd.index')->with('success', 'OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd)
    {
        ActivityLogger::log('delete', 'opd', "Menghapus OPD: {$opd->nama_opd}", $opd);
        $opd->delete();

        return redirect()->route('opd.index')->with('success', 'OPD berhasil dihapus.');
    }
}
