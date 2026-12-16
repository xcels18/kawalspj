<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class PdfCertificateSignerService
{
    /**
     * Baca metadata sertifikat X.509 dari file .pem (jika tersedia).
     *
     * @return array{available: bool, has_private_key: bool, subject_cn: ?string, issuer_cn: ?string, serial: ?string, valid_to: ?string}
     */
    public function inspectCertificate(): array
    {
        $pemPath = $this->resolvePemPath();
        if (!$pemPath || !is_file($pemPath) || !is_readable($pemPath)) {
            return [
                'available' => false,
                'has_private_key' => false,
                'subject_cn' => null,
                'issuer_cn' => null,
                'serial' => null,
                'valid_to' => null,
            ];
        }

        $content = (string) file_get_contents($pemPath);
        $hasPrivateKey = str_contains($content, 'PRIVATE KEY');

        $certData = @openssl_x509_parse($content);
        if (!is_array($certData)) {
            return [
                'available' => false,
                'has_private_key' => $hasPrivateKey,
                'subject_cn' => null,
                'issuer_cn' => null,
                'serial' => null,
                'valid_to' => null,
            ];
        }

        return [
            'available' => true,
            'has_private_key' => $hasPrivateKey,
            'subject_cn' => $certData['subject']['CN'] ?? null,
            'issuer_cn' => $certData['issuer']['CN'] ?? ($certData['issuer']['O'] ?? null),
            'serial' => $certData['serialNumberHex'] ?? ($certData['serialNumber'] ?? null),
            'valid_to' => isset($certData['validTo_time_t']) ? date('d/m/Y', (int) $certData['validTo_time_t']) : null,
        ];
    }

    /**
     * Tandatangani binary PDF secara kriptografis (PKCS#7 / detached) jika file .pem
     * memiliki CERTIFICATE dan PRIVATE KEY yang valid. Jika belum ada private key,
     * kembalikan PDF asli tanpa error.
     */
    public function signPdfIfPossible(string $pdfBytes, array $meta = []): string
    {
        if (!function_exists('openssl_pkcs7_sign')) {
            return $pdfBytes;
        }

        $pemPath = $this->resolvePemPath();
        if (!$pemPath || !is_file($pemPath) || !is_readable($pemPath)) {
            return $pdfBytes;
        }

        $pemContent = (string) file_get_contents($pemPath);
        if (!str_contains($pemContent, 'CERTIFICATE') || !str_contains($pemContent, 'PRIVATE KEY')) {
            return $pdfBytes;
        }

        $passphrase = (string) config('esign.passphrase', '');
        $pkey = @openssl_pkey_get_private($pemContent, $passphrase);
        $cert = @openssl_x509_read($pemContent);

        if (!$pkey || !$cert) {
            Log::warning('PdfCertificateSignerService: gagal memuat private key / certificate dari PEM (cek passphrase atau format PEM).');
            return $pdfBytes;
        }

        try {
            return $this->embedPkcs7Signature($pdfBytes, $cert, $pkey, $meta);
        } catch (\Throwable $e) {
            Log::warning('PdfCertificateSignerService: gagal menandatangani PDF: ' . $e->getMessage());
            return $pdfBytes;
        }
    }

    protected function resolvePemPath(): ?string
    {
        $configured = trim((string) config('esign.pem_path', ''));
        if ($configured === '') {
            $default = storage_path('app/certs/inspektur.pem');
            return is_file($default) ? $default : null;
        }

        if (is_file($configured)) {
            return $configured;
        }

        $relative = base_path($configured);
        return is_file($relative) ? $relative : null;
    }

    /**
     * Sisipkan PKCS#7 detached signature ke dalam PDF menggunakan incremental update
     * sesuai spesifikasi ISO 32000 (ByteRange + Contents hex).
     */
    protected function embedPkcs7Signature(string $pdfBytes, $cert, $pkey, array $meta): string
    {
        // Cari posisi startxref dan trailer untuk incremental update
        if (!preg_match('/startxref\s+(\d+)\s+%%EOF\s*$/s', $pdfBytes, $mStart)) {
            return $pdfBytes;
        }
        $prevXref = (int) $mStart[1];

        if (!preg_match('/\/Root\s+(\d+)\s+0\s+R/', $pdfBytes, $mRoot)) {
            return $pdfBytes;
        }
        $rootObjNum = (int) $mRoot[1];

        if (!preg_match('/\/Size\s+(\d+)/', $pdfBytes, $mSize)) {
            return $pdfBytes;
        }
        $size = (int) $mSize[1];
        $sigObjNum = $size;
        $newSize = $size + 1;

        $sigDate = 'D:' . gmdate('YmdHis') . "Z";
        $signerName = $this->pdfEscape((string) ($meta['name'] ?? 'Inspektur Daerah'));
        $reason = $this->pdfEscape((string) ($meta['reason'] ?? 'Pengesahan Surat Rekomendasi Penagihan'));
        $location = $this->pdfEscape((string) ($meta['location'] ?? 'Mulia, Kabupaten Puncak Jaya'));

        $placeholderLen = 16384; // 8KB DER -> 16384 hex chars
        $hexPlaceholder = str_repeat('0', $placeholderLen);
        $byteRangePlaceholder = '/ByteRange [0 0000000000 0000000000 0000000000]';

        $sigObj = "\n{$sigObjNum} 0 obj\n"
            . "<< /Type /Sig /Filter /Adobe.PPKLite /SubFilter /adbe.pkcs7.detached "
            . "{$byteRangePlaceholder} "
            . "/Contents <{$hexPlaceholder}> "
            . "/M ({$sigDate}) /Name ({$signerName}) /Reason ({$reason}) /Location ({$location}) >>\n"
            . "endobj\n";

        $sigOffset = strlen($pdfBytes) + 1;
        $updated = $pdfBytes . $sigObj;

        $xrefOffset = strlen($updated);
        $xref = "xref\n{$sigObjNum} 1\n" . sprintf("%010d 00000 n \n", $sigOffset);
        $trailer = "trailer\n<< /Size {$newSize} /Root {$rootObjNum} 0 R /Prev {$prevXref} >>\nstartxref\n{$xrefOffset}\n%%EOF\n";
        $updated .= $xref . $trailer;

        $contentsPos = strpos($updated, "<{$hexPlaceholder}>");
        if ($contentsPos === false) {
            return $pdfBytes;
        }

        $range1Len = $contentsPos;
        $range2Start = $contentsPos + strlen($hexPlaceholder) + 2; // skip '<' and '>'
        $range2Len = strlen($updated) - $range2Start;

        $actualByteRange = sprintf('/ByteRange [0 %010d %010d %010d]', $range1Len, $range2Start, $range2Len);
        $updated = str_replace($byteRangePlaceholder, $actualByteRange, $updated);

        $dataToSign = substr($updated, 0, $range1Len) . substr($updated, $range2Start, $range2Len);

        $tmpIn = tempnam(sys_get_temp_dir(), 'pdf_in_');
        $tmpOut = tempnam(sys_get_temp_dir(), 'pdf_sig_');

        try {
            file_put_contents($tmpIn, $dataToSign);
            $ok = @openssl_pkcs7_sign(
                $tmpIn,
                $tmpOut,
                $cert,
                $pkey,
                [],
                PKCS7_BINARY | PKCS7_DETACHED
            );

            if (!$ok || !is_file($tmpOut)) {
                return $pdfBytes;
            }

            $signedRaw = (string) file_get_contents($tmpOut);
            // Ekstrak blok DER dari output S/MIME PKCS7
            $parts = preg_split("/\r?\n\r?\n/", $signedRaw);
            $b64 = trim((string) ($parts[1] ?? ''));
            $der = base64_decode($b64, true);

            if ($der === false) {
                return $pdfBytes;
            }

            $hexSig = bin2hex($der);
            if (strlen($hexSig) > $placeholderLen) {
                return $pdfBytes;
            }

            $paddedHex = str_pad($hexSig, $placeholderLen, '0');
            return substr($updated, 0, $contentsPos + 1) . $paddedHex . substr($updated, $contentsPos + 1 + $placeholderLen);
        } finally {
            @unlink($tmpIn);
            @unlink($tmpOut);
        }
    }

    protected function pdfEscape(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    }
}
