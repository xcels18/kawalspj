<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.fonts')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Keaslian Surat Rekomendasi</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: radial-gradient(ellipse at 50% 35%, #edf3ef 0%, #f8fafc 62%);
            font-family: var(--app-font);
            color: #24364a;
        }
        .card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 8px #1e3a5f03, 0 24px 70px -24px #1e3a5f25;
            border: 1px solid #e6ebf0;
        }
        .header {
            background: #1e3a5f;
            color: #ffffff;
            padding: 22px 24px;
            text-align: center;
            border-bottom: 3px solid #a1bdb2;
        }
        .header-sub {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #a1bdb2;
        }
        .header-title {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin: 6px 0 0;
        }
        .body {
            padding: 24px;
        }
        .status-valid {
            background: #edf3f0;
            border: 1px solid #a1bdb2;
            color: #366c57;
            border-radius: 10px;
            padding: 14px 16px;
            text-align: center;
            margin-bottom: 18px;
        }
        .status-invalid {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 10px;
            padding: 16px;
            text-align: center;
        }
        .status-title {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        .info-list {
            display: grid;
            gap: 10px;
            font-size: 13px;
        }
        .info-item {
            padding-bottom: 8px;
            border-bottom: 1px solid #e6ebf0;
        }
        .info-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #6f8196;
        }
        .info-value {
            font-weight: 600;
            color: #1e3a5f;
            margin-top: 3px;
        }
        .footer {
            padding: 14px 22px;
            background: #f8fafc;
            border-top: 1px solid #e2e8ee;
            font-size: 11px;
            color: #738194;
            text-align: center;
        }
        @media (max-width: 600px) {
            .card { border-radius: 14px; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div class="header-sub">Inspektorat Daerah Kabupaten Puncak Jaya</div>
            <div class="header-title">Verifikasi Surat Rekomendasi</div>
        </div>

        <div class="body">
            @if ($valid && $recommendation)
                <div class="status-valid">
                    <div class="status-title">✓ SURAT ASLI &amp; TERDAFTAR</div>
                    <div style="font-size: 12px; margin-top: 3px;">Terverifikasi pada Sistem KawalSPJ</div>
                </div>

                <div class="info-list">
                    <div class="info-item">
                        <div class="info-label">Perangkat Daerah (OPD)</div>
                        <div class="info-value">{{ $recommendation->opd->nama_opd }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Nomor Surat</div>
                        <div class="info-value" style="font-family: ui-monospace, monospace;">{{ $recommendation->nomor_surat }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Periode Rekomendasi</div>
                        <div class="info-value">{{ $recommendation->periodeLabel() }} Tahun {{ $recommendation->tahun }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tanggal Pengesahan</div>
                        <div class="info-value">{{ $recommendation->reviewed_at?->format('d/m/Y H:i:s') }} WIT</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Penandatangan</div>
                        <div class="info-value">{{ $inspekturName }}</div>
                        @if ($inspekturNip)
                            <div style="font-size: 12px; color: #475569;">NIP. {{ $inspekturNip }}</div>
                        @endif
                    </div>
                    <div class="info-item" style="border-bottom: none; padding-bottom: 0;">
                        <div class="info-label">Kode Otentikasi</div>
                        <div class="info-value" style="font-family: ui-monospace, monospace; font-size: 12px; color: #047857;">{{ $kode }}</div>
                    </div>
                </div>
            @else
                <div class="status-invalid">
                    <div class="status-title">✕ SURAT TIDAK VALID</div>
                    <div style="font-size: 13px; margin-top: 6px;">
                        Kode otentikasi <strong style="font-family: ui-monospace, monospace;">{{ $kode ?: '-' }}</strong> tidak ditemukan pada Register Rekomendasi Terbit.
                    </div>
                </div>
            @endif
        </div>

        <div class="footer">
            Sistem Informasi KawalSPJ • Inspektorat Daerah &amp; Bidang AKLAP BPKAD
        </div>
    </div>
</body>
</html>
