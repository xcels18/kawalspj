<?php
namespace App\Services;
use App\Models\Sp2d;
use App\Models\Sp2dBudgetCode;
use App\Models\SpjDocument;
use Illuminate\Support\Facades\Storage;
class SpjCompileService
{
    public function selectedDocuments(Sp2d $sp2d, array $selectedBudgetCodeIds): \Illuminate\Support\Collection
    {
        $spj = $sp2d->spj()->with('documents')->first();

        if (!$spj) {
            return collect();
        }

        $documents = $spj->documents;

        $filesToMerge = $documents->where('document_type', 'sp2d_scan')->values();

        $gabunganDocs = $documents->where('document_type', 'bukti_belanja')
            ->whereNull('sp2d_budget_code_id')->values();
        $gabunganDitambahkan = false;

        // Id "0" adalah item virtual untuk SP2D tanpa akun belanja terdaftar
        // yang dipilih langsung agar bukti belanja gabungannya ikut dikompilasi.
        $normalizedIds = array_map('intval', $selectedBudgetCodeIds);
        $gabunganDipilihLangsung = in_array(0, $normalizedIds, true) && !$sp2d->budgetCodes()->exists();
        $realBudgetCodeIds = array_filter($normalizedIds, fn ($id) => $id !== 0);

        $budgetCodes = Sp2dBudgetCode::whereIn('id', $realBudgetCodeIds)
            ->where('sp2d_id', $sp2d->id)
            ->get();

        foreach ($budgetCodes as $code) {
            $perKode = $documents->where('document_type', 'bukti_belanja')
                ->where('sp2d_budget_code_id', $code->id)->values();

            if ($perKode->isNotEmpty()) {
                $filesToMerge = $filesToMerge->merge($perKode);
            } elseif ($gabunganDocs->isNotEmpty() && !$gabunganDitambahkan) {
                $filesToMerge = $filesToMerge->merge($gabunganDocs);
                $gabunganDitambahkan = true;
            }
        }

        if ($gabunganDipilihLangsung && $gabunganDocs->isNotEmpty() && !$gabunganDitambahkan) {
            $filesToMerge = $filesToMerge->merge($gabunganDocs);
            $gabunganDitambahkan = true;
        }

        if ($filesToMerge->isEmpty()) {
            return collect();
        }

        return $filesToMerge->unique('id')->values();
    }
    public function archiveEntries(Sp2d $sp2d, array $selectedBudgetCodeIds): \Illuminate\Support\Collection
    {
        $documents = $this->selectedDocuments($sp2d, $selectedBudgetCodeIds);
        $accounts = $sp2d->budgetCodes()->whereIn('id', $selectedBudgetCodeIds)->get()->keyBy('id');
        $entries = collect();
        $usedNames = [];
        foreach ($documents as $document) {
            if ($document->document_type === 'sp2d_scan') {
                $labels = ['SP2D-' . $this->shortSp2dName($sp2d->nomor_sp2d)];
            } elseif ($document->sp2d_budget_code_id) {
                $labels = ['Bukti - ' . $accounts->get($document->sp2d_budget_code_id)->uraian];
            } else {
                // Bukti yang diunggah bersama tetap disertakan untuk akun yang menggunakannya.
                $labels = $accounts->filter(fn ($account) => !$documents->contains('sp2d_budget_code_id', $account->id))
                    ->map(fn ($account) => 'Bukti - ' . $account->uraian)->values()->all();
                if (!$labels) $labels = ['Bukti - Tanpa Rincian Akun'];
            }
            foreach ($labels as $label) {
                $stem = $this->safeName($label, 70);
                $extension = pathinfo($document->file_name, PATHINFO_EXTENSION);
                $extension = $extension !== '' ? '.' . $this->safeName($extension, 8) : '';
                $name = $this->uniqueName($stem, $usedNames, 80, $extension);
                $entries->push(['document' => $document, 'name' => $name]);
            }
        }
        return $entries;
    }

    public function documentDisk(SpjDocument $document): string
    {
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($document->file_path)) return $disk;
        }
        abort(422, 'Berkas tidak ditemukan: ' . $document->file_name);
    }
    public function shortSp2dName(string $number): string
    {
        $parts = explode('/', $number);
        // Nomor/jenis/tahun cukup membedakan SP2D dalam satu folder OPD.
        if (count($parts) >= 4) {
            $year = end($parts);
            $type = ($parts[1] === 'SP2D' && count($parts) >= 5) ? $parts[2] : $parts[1];
            return $this->safeName($parts[0] . '-' . $type . '-' . $year, 32);
        }
        return $this->safeName($number, 32);
    }

    public function uniqueName(string $stem, array &$used, int $limit, string $extension = ''): string
    {
        $number = 1;
        do {
            $suffix = $number === 1 ? '' : ' (' . $number . ')';
            $name = $this->safeName($stem, $limit - mb_strlen($suffix . $extension)) . $suffix . $extension;
            $number++;
        } while (isset($used[mb_strtolower($name)]));
        $used[mb_strtolower($name)] = true;
        return $name;
    }

    public function safeName(string $name, int $limit = 120): string
    {
        $name = str_replace(['/', chr(92)], '-', $name);
        $name = preg_replace('/[\x00-\x1f<>:"|?*]/u', '-', $name);
        return rtrim(mb_substr(trim($name, " ."), 0, $limit), " .") ?: 'Tanpa_Nama';
    }
}
