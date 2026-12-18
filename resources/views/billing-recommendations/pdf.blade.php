<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Rekomendasi Penagihan — {{ $recommendation->opd->nama_opd }}</title>
    <style>
        @page { size: A4 portrait; margin: 16mm 22mm 16mm 25mm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #111827;
            line-height: 1.45;
            margin: 0;
        }

        /* Kop Surat Dinas */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px double #111827;
            margin-bottom: 16px;
        }
        .kop-table td {
            padding-bottom: 8px;
            vertical-align: middle;
        }
        .kop-pemda {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-instansi {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .kop-alamat {
            font-size: 9pt;
            color: #374151;
            margin-top: 3px;
        }

        /* Judul & Nomor */
        .judul {
            text-align: center;
            margin: 12px 0 18px;
        }
        .judul h3 {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin: 0;
        }
        .judul .nomor {
            font-size: 11pt;
            margin-top: 3px;
        }

        /* Isi Surat */
        .paragraph {
            text-align: justify;
            text-indent: 28px;
            margin: 0 0 11px;
        }

        table.info {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 14px;
            padding-left: 28px;
        }
        table.info td {
            padding: 3px 2px;
            vertical-align: top;
            font-size: 11pt;
        }
        table.info td.indent { width: 28px; }
        table.info td.lbl { width: 168px; }
        table.info td.sep { width: 14px; text-align: center; }
        table.info td.val { text-align: justify; }

        /* Tanda Tangan */
        .ttd-wrap {
            width: 100%;
            margin-top: 24px;
        }
        .ttd-box {
            width: 235px;
            margin-left: auto;
            text-align: left;
        }
        .ttd-date {
            font-size: 10.5pt;
            margin-bottom: 2px;
        }
        .ttd-jabatan {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .esign-stamp {
            display: inline-block;
            padding: 2px 0;
            margin: 0 0 8px;
            text-align: left;
            font-family: Arial, sans-serif;
        }
        .esign-label {
            font-size: 6.2pt;
            color: #374151;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .esign-code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 7.4pt;
            font-weight: bold;
            color: #111827;
            margin-top: 1px;
        }
        .esign-time {
            font-size: 5.8pt;
            color: #6b7280;
            margin-top: 1px;
        }
        .ttd-name {
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
        }
        .ttd-nip {
            font-size: 10pt;
            margin-top: 1px;
        }

        /* Tembusan di Bawah Kiri TTD */
        .tembusan {
            margin-top: 22px;
            font-size: 9.5pt;
            color: #1f2937;
            text-align: left;
        }
        .tembusan ol {
            margin: 3px 0 0 18px;
            padding: 0;
        }
        .tembusan li {
            margin-bottom: 1px;
        }
    </style>
</head>
<body>
    @php
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $tglObj = $recommendation->reviewed_at ?? now();
        $tanggalFormal = $tglObj->format('d') . ' ' . $bulanIndo[(int) $tglObj->format('n')] . ' ' . $tglObj->format('Y');
        $thresholdPercent = $recommendation->effectiveMinEligibilityPercent();
        $thresholdLabel = \App\Models\BillingRecommendation::formatThreshold($thresholdPercent);
        $isDiskresi = $recommendation->isDiscretion();

        // Format nama OPD ke Proper Case (Title Case), pertahankan singkatan baku & kata hubung
        $rawNamaOpd = trim((string) ($recommendation->opd->nama_opd ?? ''));
        $acronyms = ['OPD', 'RSUD', 'BPKAD', 'BAPPEDA', 'BKPSDM', 'DPMPTSP', 'DPRD', 'BPBD', 'UPTD', 'PP', 'KB', 'PMD', 'SDM', 'IT', 'PAUD', 'SD', 'SMP', 'SMA', 'SMK', 'BKD', 'BAPENDA', 'DISDUKCAPIL', 'DUKCAPIL', 'KOMINFO', 'PUPR', 'PERKIM'];
        $smallWords = ['dan', 'di', 'ke', 'dari', 'yang', 'pada', 'untuk', 'atas', 'serta'];
        $words = preg_split('/\s+/', mb_strtolower($rawNamaOpd, 'UTF-8')) ?: [];
        $namaOpdProper = implode(' ', array_map(function ($w, $idx) use ($acronyms, $smallWords) {
            $upper = mb_strtoupper($w, 'UTF-8');
            if (in_array($upper, $acronyms, true)) {
                return $upper;
            }
            if ($idx > 0 && in_array($w, $smallWords, true)) {
                return $w;
            }
            return mb_convert_case($w, MB_CASE_TITLE, 'UTF-8');
        }, $words, array_keys($words)));
    @endphp

    {{-- Kop Surat Resmi --}}
    <table class="kop-table">
        <tr>
            <td style="width: 68px; text-align: center;">
                @if ($logo)
                    <img src="{{ $logo }}" style="width: 54px; height: auto;">
                @endif
            </td>
            <td style="text-align: center;">
                <div class="kop-pemda">Pemerintah Kabupaten Puncak Jaya</div>
                <div class="kop-instansi">Inspektorat Daerah</div>
                <div class="kop-alamat">Mulia, Kabupaten Puncak Jaya, Provinsi Papua Tengah</div>
            </td>
            <td style="width: 68px;"></td>
        </tr>
    </table>

    {{-- Judul & Nomor --}}
    <div class="judul">
        <h3>Surat Rekomendasi Penagihan</h3>
        <div class="nomor">Nomor: {{ $recommendation->nomor_surat }}</div>
    </div>

    {{-- Paragraf Pembuka --}}
    <p class="paragraph">
        Berdasarkan hasil pengawasan dan evaluasi kelengkapan dokumen Surat Pertanggungjawaban (SPJ)
        pada Sistem Informasi KawalSPJ untuk {{ $recommendation->cakupanLabel() }} Tahun Anggaran {{ $recommendation->tahun }},
        Inspektur Daerah Kabupaten Puncak Jaya dengan ini menerangkan bahwa:
    </p>

    {{-- Daftar Identitas Rapi --}}
    <table class="info">
        <tr>
            <td class="indent"></td>
            <td class="lbl">Nama Perangkat Daerah</td>
            <td class="sep">:</td>
            <td><strong>{{ $namaOpdProper }}</strong></td>
        </tr>
        <tr>
            <td class="indent"></td>
            <td class="lbl">Periode Rekomendasi</td>
            <td class="sep">:</td>
            <td>{{ $recommendation->periodeLabel() }} Tahun Anggaran {{ $recommendation->tahun }}</td>
        </tr>
        <tr>
            <td class="indent"></td>
            <td class="lbl">Dasar Evaluasi</td>
            <td class="sep">:</td>
            <td>{{ $recommendation->cakupanLabel() }} ({{ $recommendation->total_sp2d }} SP2D, senilai Rp {{ number_format($recommendation->total_anggaran, 0, ',', '.') }})</td>
        </tr>
        @unless ($isDiskresi)
        <tr>
            <td class="indent"></td>
            <td class="lbl">Capaian Kelengkapan SPJ</td>
            <td class="sep">:</td>
            <td>{{ number_format($recommendation->persentase_capaian, 1) }}% ({{ $recommendation->akun_lengkap }} dari {{ $recommendation->total_akun }} akun belanja)</td>
        </tr>
        @endunless
        <tr>
            <td class="indent"></td>
            <td class="lbl">Keterangan</td>
            <td class="sep">:</td>
            <td class="val">{{ $isDiskresi ? 'Disetujui berdasarkan diskresi Inspektur Daerah' : 'Layak / Memenuhi syarat kelengkapan (minimal ' . $thresholdLabel . '%)' }}</td>
        </tr>
        @if ($recommendation->catatan_inspektur)
        <tr>
            <td class="indent"></td>
            <td class="lbl">{{ $isDiskresi ? 'Dasar Pertimbangan' : 'Catatan Inspektur' }}</td>
            <td class="sep">:</td>
            <td class="val">{!! nl2br(e(trim($recommendation->catatan_inspektur))) !!}</td>
        </tr>
        @endif
    </table>

    {{-- Paragraf Rekomendasi --}}
    <p class="paragraph">
        Sehubungan dengan hal tersebut di atas, kepada {{ $namaOpdProper }}
        diberikan rekomendasi untuk dapat mengajukan proses penagihan anggaran pada periode
        {{ $recommendation->periodeLabel() }} Tahun Anggaran {{ $recommendation->tahun }}
        melalui Badan Pengelola Keuangan dan Aset Daerah (BPKAD) Kabupaten Puncak Jaya c.q. Bidang Akuntansi dan Pelaporan (AKLAP),
        sesuai ketentuan peraturan perundang-undangan yang berlaku.
    </p>

    <p class="paragraph">
        Demikian Surat Rekomendasi Penagihan ini dibuat untuk dipergunakan sebagaimana mestinya.
    </p>

    {{-- Blok Tanda Tangan (Kanan) --}}
    <div class="ttd-wrap">
        <div class="ttd-box">
            <div class="ttd-date">Mulia, {{ $tanggalFormal }}</div>
            <div class="ttd-jabatan">Inspektur Daerah</div>

            <div class="esign-stamp">
                @if (!empty($qrDataUri))
                    <img src="{{ $qrDataUri }}" alt="QR Code" style="width: 68px; height: 68px; display: block; margin: 0 0 3px 0;">
                @endif
                <div class="esign-code">{{ $signatureCode }}</div>
                <div class="esign-time">{{ $tglObj->format('d/m/Y H:i') }} WIT</div>
            </div>

            <div class="ttd-name">{{ $inspekturName }}</div>
            <div class="ttd-nip">NIP. {{ !empty($inspekturNip) ? $inspekturNip : '................................' }}</div>
        </div>
    </div>

    {{-- Tembusan (Bawah Kiri dari TTD) --}}
    <div class="tembusan">
        Tembusan disampaikan kepada Yth.:
        <ol>
            <li>Bupati Puncak Jaya (sebagai laporan);</li>
            <li>Kepala BPKAD Kab. Puncak Jaya c.q. Bidang AKLAP;</li>
            <li>Arsip.</li>
        </ol>
    </div>
</body>
</html>
