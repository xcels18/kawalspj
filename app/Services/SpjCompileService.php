<?php

namespace App\Services;

use App\Models\Sp2d;
use App\Models\Sp2dBudgetCode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;
use ZipArchive;

class SpjCompileService
{
    /**
     * Gabungkan file scan SP2D dengan bukti akun belanja yang dipilih menjadi
     * satu file PDF. Mengembalikan path absolut file sementara, atau null jika
     * tidak ada file yang bisa digabungkan.
     */
    public function compileSp2d(Sp2d $sp2d, array $selectedBudgetCodeIds): ?string
    {
        $spj = $sp2d->spj()->with('documents')->first();

        if (!$spj) {
            return null;
        }

        $documents = $spj->documents;

        $filesToMerge = $documents->where('document_type', 'sp2d_scan')->values();

        $gabunganDocs = $documents->where('document_type', 'bukti_belanja')
            ->whereNull('sp2d_budget_code_id')->values();
        $gabunganDitambahkan = false;

        // Id "0" adalah item virtual untuk SP2D tanpa akun belanja terdaftar
        // yang dipilih langsung agar bukti belanja gabungannya ikut dikompilasi.
        $normalizedIds = array_map('intval', $selectedBudgetCodeIds);
        $gabunganDipilihLangsung = in_array(0, $normalizedIds, true);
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
            return null;
        }

        $pdf = new Fpdi();
        $adaKonten = false;

        foreach ($filesToMerge as $doc) {
            $disk = Storage::disk('local')->exists($doc->file_path) ? 'local' : 'public';

            if (!Storage::disk($disk)->exists($doc->file_path)) {
                continue;
            }

            $absolutePath = Storage::disk($disk)->path($doc->file_path);
            $extension = strtolower(pathinfo($doc->file_name, PATHINFO_EXTENSION));

            if ($extension === 'pdf') {
                if ($this->appendPdf($pdf, $absolutePath)) {
                    $adaKonten = true;
                }
            } elseif (in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                if ($this->appendImage($pdf, $absolutePath)) {
                    $adaKonten = true;
                }
            }
        }

        if (!$adaKonten) {
            return null;
        }

        $outputDir = storage_path('app/compile-tmp');
        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $outputPath = $outputDir . '/' . Str::random(12) . '_' . Str::slug($sp2d->nomor_sp2d) . '.pdf';
        $pdf->Output($outputPath, 'F');

        // Lepaskan objek PDF (beserta seluruh halaman/gambar sumber yang
        // dimuatnya) sesegera mungkin. Penting saat mengompilasi banyak SP2D
        // sekaligus dalam satu request supaya penggunaan memori tidak terus
        // menumpuk dari satu SP2D ke SP2D berikutnya.
        unset($pdf);
        gc_collect_cycles();

        return $outputPath;
    }

    protected function appendPdf(Fpdi $pdf, string $path): bool
    {
        try {
            $pageCount = $pdf->setSourceFile($path);
        } catch (\Throwable $e) {
            return false;
        }

        for ($i = 1; $i <= $pageCount; $i++) {
            $tplId = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($tplId);
            $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
            $pdf->AddPage($orientation, [$size['width'], $size['height']]);
            $pdf->useTemplate($tplId);
        }

        return $pageCount > 0;
    }

    protected function appendImage(Fpdi $pdf, string $path): bool
    {
        $info = @getimagesize($path);

        if (!$info) {
            return false;
        }

        [$pxWidth, $pxHeight] = $info;

        // Muat gambar ke halaman A4, menjaga rasio, dengan margin kecil.
        $pageWidth = 210;
        $pageHeight = 297;
        $margin = 10;
        $maxWidth = $pageWidth - ($margin * 2);
        $maxHeight = $pageHeight - ($margin * 2);

        $ratio = min($maxWidth / $pxWidth, $maxHeight / $pxHeight);
        $imgWidth = $pxWidth * $ratio;
        $imgHeight = $pxHeight * $ratio;

        $x = ($pageWidth - $imgWidth) / 2;
        $y = ($pageHeight - $imgHeight) / 2;

        $pdf->AddPage('P', [$pageWidth, $pageHeight]);
        $pdf->Image($path, $x, $y, $imgWidth, $imgHeight);

        return true;
    }

    /**
     * Buat file ZIP kosong untuk menampung hasil kompilasi. Dipakai bersama
     * addCompiledFileToZip() agar tiap SP2D langsung ditambahkan ke ZIP dan
     * file sementaranya langsung dihapus begitu selesai diproses -- bukan
     * menumpuk semua file PDF hasil kompilasi di disk dulu baru dibungkus di
     * akhir. Ini menjaga penggunaan disk tetap kecil (kurang lebih hanya 1
     * file PDF sementara aktif dalam satu waktu) walau memilih banyak SP2D.
     * Mengembalikan [ZipArchive $zip, string $zipPath, string $opdFolder].
     */
    public function createZip(string $opdName): array
    {
        $zipDir = storage_path('app/compile-tmp');
        if (!is_dir($zipDir)) {
            mkdir($zipDir, 0755, true);
        }

        $zipPath = $zipDir . '/' . Str::slug($opdName) . '_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.zip';

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat membuat file ZIP sementara.');
        }

        return [$zip, $zipPath, $this->sanitizeFolderName($opdName)];
    }

    /**
     * Tambahkan satu file PDF hasil kompilasi ke dalam ZIP yang sedang
     * dibangun, ke struktur folder {NamaDinas}/{NomorSP2D}/{file}.pdf.
     */
    public function addCompiledFileToZip(ZipArchive $zip, string $opdFolder, string $nomorSp2d, string $filePath): void
    {
        $sp2dFolder = $this->sanitizeFolderName($nomorSp2d);
        $zip->addFile($filePath, "{$opdFolder}/{$sp2dFolder}/{$sp2dFolder}.pdf");
    }

    protected function sanitizeFolderName(string $name): string
    {
        $name = str_replace(['/', '\\'], '-', $name);
        $name = preg_replace('/[^A-Za-z0-9\-_. ]/', '', $name);

        return trim($name) ?: 'Tanpa_Nama';
    }
}
