<?php

namespace App\Imports;

use App\Models\ReviewGuide;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ReviewGuideImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $requiredDocs = ReviewGuide::documents((string) ($row['dokumen_wajib'] ?? ''));

        return new ReviewGuide([
            'kode_rekening' => $row['kode_rekening'] ?? '',
            'nama_belanja' => $row['nama_belanja'] ?? '',
            'required_documents' => json_encode($requiredDocs),
            'notes' => $row['catatan'] ?? null,
            'is_active' => strtolower(trim((string) ($row['status'] ?? ''))) !== 'nonaktif',
            'created_by' => auth()->id(),
        ]);
    }
}
