<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.fonts')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal AKLAP BPKAD — Rekap Register Rekomendasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* SIMBEBAS Clean Institutional / Modern GovTech Design System */
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
            font-family: var(--app-font);
            color: #24364a;
        }
        button, a, input, select { outline-offset: 4px; }
        button { cursor: pointer; }
        button:disabled { cursor: not-allowed; }

        /* Topbar Institutional Navy (#1e3a5f) + Sage Accent (#a1bdb2) */
        .aklap-header {
            background: #1e3a5f;
            color: #ffffff;
            border-bottom: 3px solid #a1bdb2;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.08);
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .aklap-header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 16px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .aklap-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .aklap-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }
        .aklap-brand-sub {
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #a1bdb2;
        }
        .aklap-brand-title {
            margin: 3px 0 0;
            font-size: 19px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: -0.6px;
            line-height: 1.2;
        }
        .aklap-nav-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            transition: background 0.15s ease, opacity 0.15s ease;
        }
        .nav-btn-active {
            background: #ffffff;
            color: #1e3a5f;
        }
        .nav-btn-tv {
            background: #438268;
            color: #ffffff;
        }
        .nav-btn-tv:hover { background: #366c57; }
        .nav-btn-ghost {
            background: rgba(255, 255, 255, 0.08);
            color: #c3cfdd;
            border-color: rgba(255, 255, 255, 0.16);
        }
        .nav-btn-ghost:hover { background: rgba(255, 255, 255, 0.16); color: #ffffff; }
        .nav-btn-logout {
            background: rgba(220, 38, 38, 0.9);
            color: #ffffff;
        }
        .nav-btn-logout:hover { background: #b91c1c; }

        /* Main Container */
        .aklap-main {
            flex: 1 1 auto;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Top Grid: 3 KPI + Filter Periode */
        .aklap-top-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr) 320px;
            gap: 16px;
        }
        @media (max-width: 1024px) {
            .aklap-top-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .aklap-top-grid { grid-template-columns: 1fr; }
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.03);
        }
        .kpi-card-green { border-left: 3px solid #438268; }
        .kpi-card-red   { border-left: 3px solid #dc2626; }
        .kpi-card-navy  { border-left: 3px solid #1e3a5f; }
        .kpi-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: #6f8196;
        }
        .kpi-sub {
            font-size: 12px;
            color: #718091;
            margin-top: 4px;
        }
        .kpi-num {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1;
        }
        .filter-card {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            padding: 14px 16px;
            display: grid;
            grid-template-columns: 96px 1fr;
            gap: 10px;
            align-items: end;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.03);
        }
        .filter-label {
            display: block;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: #6f8196;
            margin-bottom: 5px;
        }
        .filter-select {
            width: 100%;
            border-radius: 7px;
            border: 1px solid #d9e1e9;
            background: #fcfdfd;
            color: #24364a;
            font-size: 12.5px;
            font-weight: 600;
            padding: 8px 10px;
        }

        /* Table Panel */
        .table-panel {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 16px 50px rgba(30, 58, 95, 0.03);
        }
        .table-toolbar {
            padding: 16px 20px;
            border-bottom: 1px solid #e6ebf0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
        }
        .tab-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f0f4f8;
            padding: 4px;
            border-radius: 9px;
            border: 1px solid #e1e9f1;
        }
        .tab-pill {
            padding: 7px 14px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            background: transparent;
            color: #68788a;
            transition: all 0.15s ease;
        }
        .tab-pill-all-active    { background: #1e3a5f; color: #ffffff; }
        .tab-pill-terbit-active { background: #438268; color: #ffffff; }
        .tab-pill-belum-active  { background: #dc2626; color: #ffffff; }
        .search-input {
            width: 300px;
            max-width: 100%;
            border-radius: 7px;
            border: 1px solid #d9e1e9;
            background: #fcfdfd;
            color: #24364a;
            font-size: 13px;
            padding: 8px 13px;
        }
        .search-input:focus {
            outline: 2px solid #759ccc;
            border-color: #759ccc;
            background: #ffffff;
        }

        .aklap-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .aklap-table thead th {
            background: #f0f4f8;
            color: #6f8196;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            padding: 13px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8ee;
        }
        .aklap-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #e6ebf0;
            vertical-align: middle;
        }
        .aklap-table tbody tr:hover {
            background: #f8fafc;
        }
        .row-terbit {
            background: #f7faf8;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 196px;
            padding: 6px 14px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .badge-terbit {
            background: #438268;
            color: #ffffff;
        }
        .badge-belum {
            background: #dc2626;
            color: #ffffff;
        }
        .btn-pdf {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            background: #1e3a5f;
            color: #ffffff;
            text-decoration: none;
        }
        .btn-pdf:hover { background: #2d517b; }

        .aklap-footer {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 16px 28px 24px;
            font-size: 11px;
            color: #738194;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border-top: 1px solid #e2e8ee;
        }
    </style>
</head>
<body>

    {{-- Header Portal AKLAP BPKAD --}}
    <header class="aklap-header">
        <div class="aklap-header-inner">
            <div class="aklap-brand">
                @if (file_exists(public_path('images/logo-puncak-jaya.png')))
                    <img src="{{ asset('images/logo-puncak-jaya.png') }}" alt="Logo">
                @endif
                <div>
                    <div class="aklap-brand-sub">Portal Bidang AKLAP • BPKAD Kabupaten Puncak Jaya</div>
                    <h1 class="aklap-brand-title">Rekap Register Rekomendasi Tagihan OPD</h1>
                </div>
            </div>

            <div class="aklap-nav-actions">
                <a href="{{ route('aklap.register', ['tahun' => $tahun, 'target_triwulan' => $targetTriwulan]) }}" class="nav-btn nav-btn-active">
                    Rekap Register
                </a>
                <a href="{{ route('aklap.display', ['tahun' => $tahun, 'target_triwulan' => $targetTriwulan]) }}" class="nav-btn nav-btn-tv">
                    Layar TV Klasemen
                </a>
                <button type="button" id="btnOpenVerify" class="nav-btn nav-btn-ghost">
                    Cek Keaslian Surat
                </button>

                @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('inspektur'))
                    <a href="{{ route('dashboard') }}" class="nav-btn nav-btn-ghost">&larr; Dashboard</a>
                @else
                    <span style="font-size:12px; color:#cbd5e1; padding:0 6px; border-left:1px solid rgba(255,255,255,0.2);">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="nav-btn nav-btn-logout">Keluar</button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="aklap-main" x-data="{ search: '', statusTab: 'all' }">

        {{-- 3 KPI + Filter Periode Sejajar Rapi --}}
        <section class="aklap-top-grid">
            <div class="kpi-card kpi-card-navy">
                <div>
                    <div class="kpi-label">Total OPD</div>
                    <div class="kpi-sub">{{ $periodeLabel }} {{ $tahun }}</div>
                </div>
                <div class="kpi-num" style="color:#0c2240;">{{ $totalOpd }}</div>
            </div>

            <div class="kpi-card kpi-card-green">
                <div>
                    <div class="kpi-label" style="color:#047857;">Rekomendasi Terbit</div>
                    <div class="kpi-sub">Siap proses penagihan</div>
                </div>
                <div class="kpi-num" style="color:#059669;">{{ $terbitCount }}</div>
            </div>

            <div class="kpi-card kpi-card-red">
                <div>
                    <div class="kpi-label" style="color:#b91c1c;">Belum Terbit</div>
                    <div class="kpi-sub">Belum ada rekomendasi</div>
                </div>
                <div class="kpi-num" style="color:#dc2626;">{{ $belumCount }}</div>
            </div>

            <form method="GET" action="{{ route('aklap.register') }}" class="filter-card">
                <div>
                    <label class="filter-label">Tahun</label>
                    <select name="tahun" onchange="this.form.submit()" class="filter-select">
                        @foreach ($availableYears as $y)
                            <option value="{{ $y }}" @selected((int) $y === (int) $tahun)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="filter-label">Periode</label>
                    <select name="target_triwulan" onchange="this.form.submit()" class="filter-select">
                        <option value="2" @selected($targetTriwulan === 2)>Awal Triwulan II</option>
                        <option value="3" @selected($targetTriwulan === 3)>Awal Triwulan III</option>
                        <option value="4" @selected($targetTriwulan === 4)>Awal Triwulan IV</option>
                    </select>
                </div>
            </form>
        </section>

        {{-- Tabel Register Seluruh OPD --}}
        <section class="table-panel">
            <div class="table-toolbar">
                <div class="tab-group">
                    <button type="button" @click="statusTab = 'all'"
                        :class="statusTab === 'all' ? 'tab-pill tab-pill-all-active' : 'tab-pill'">
                        Semua ({{ $totalOpd }})
                    </button>
                    <button type="button" @click="statusTab = 'terbit'"
                        :class="statusTab === 'terbit' ? 'tab-pill tab-pill-terbit-active' : 'tab-pill'">
                        Terbit ({{ $terbitCount }})
                    </button>
                    <button type="button" @click="statusTab = 'belum'"
                        :class="statusTab === 'belum' ? 'tab-pill tab-pill-belum-active' : 'tab-pill'">
                        Belum Terbit ({{ $belumCount }})
                    </button>
                </div>

                <input type="text" x-model="search" placeholder="Cari nama OPD atau nomor surat..." class="search-input">
            </div>

            <div style="overflow-x:auto;">
                <table class="aklap-table">
                    <thead>
                        <tr>
                            <th style="width:60px; text-align:center;">No</th>
                            <th>Nama Perangkat Daerah (OPD)</th>
                            <th style="width:220px;">Nomor Surat</th>
                            <th style="width:170px;">Tanggal Terbit</th>
                            <th style="width:230px; text-align:center;">Status Rekomendasi</th>
                            <th style="width:120px; text-align:right;">Surat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $idx => $row)
                            @php
                                $rec = $row->recommendation;
                                $isTerbit = $row->is_terbit;
                                $searchKey = mb_strtolower(($row->opd->nama_opd ?? '') . ' ' . ($rec?->nomor_surat ?? ''));
                            @endphp
                            <tr class="{{ $isTerbit ? 'row-terbit' : '' }}"
                                data-search="{{ $searchKey }}"
                                x-show="(statusTab === 'all' || (statusTab === 'terbit' && {{ $isTerbit ? 'true' : 'false' }}) || (statusTab === 'belum' && {{ $isTerbit ? 'false' : 'true' }})) && (search === '' || $el.dataset.search.includes(search.toLowerCase()))">
                                <td style="text-align:center; font-family:ui-monospace,monospace; font-weight:800; color:{{ $isTerbit ? '#059669' : '#94a3b8' }};">
                                    {{ $idx + 1 }}
                                </td>
                                <td style="font-weight:700; color:#0f172a;">
                                    {{ $row->opd->nama_opd }}
                                </td>
                                <td style="font-family:ui-monospace,monospace; font-size:12.5px; white-space:nowrap; color:{{ $isTerbit ? '#065f46' : '#94a3b8' }}; font-weight:{{ $isTerbit ? '700' : '400' }};">
                                    {{ $isTerbit ? $rec->nomor_surat : '—' }}
                                </td>
                                <td style="font-size:12.5px; white-space:nowrap; color:#475569;">
                                    @if ($isTerbit && $rec->reviewed_at)
                                        <div style="font-weight:700; color:#0f172a;">{{ $rec->reviewed_at->format('d/m/Y H:i') }}</div>
                                        <div style="font-size:11px; color:#94a3b8;">{{ $rec->reviewer?->name ?? 'Inspektur Daerah' }}</div>
                                    @else
                                        <span style="color:#94a3b8;">—</span>
                                    @endif
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    @if ($isTerbit)
                                        <span class="status-badge badge-terbit">✓ REKOMENDASI TERBIT</span>
                                    @else
                                        <span class="status-badge badge-belum">● REKOMENDASI BELUM TERBIT</span>
                                    @endif
                                </td>
                                <td style="text-align:right; white-space:nowrap;">
                                    @if ($isTerbit)
                                        <a href="{{ route('billing-recommendations.pdf', $rec) }}" target="_blank" class="btn-pdf">
                                            Cetak PDF
                                        </a>
                                    @else
                                        <span style="color:#cbd5e1;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="aklap-footer">
        <span>Portal Bidang AKLAP BPKAD • Terintegrasi dengan Inspektorat Daerah Kabupaten Puncak Jaya</span>
        <span>Periode Aktif: {{ $periodeLabel }} {{ $tahun }}</span>
    </footer>

    {{-- Modal Verifikasi Keaslian Surat via Webcam Barcode Scanner --}}
    <div id="verifyModalBackdrop"
        style="display:none; position:fixed; inset:0; z-index:60; background:rgba(15,23,42,0.65); backdrop-filter:blur(5px); align-items:center; justify-content:center; padding:16px;">
        <div id="verifyModalBox" style="background:#ffffff; border-radius:18px; max-width:540px; width:100%; overflow:hidden; box-shadow:0 20px 50px rgba(15,23,42,0.35); border:1px solid #e2e8f0;">
            <div style="background:linear-gradient(125deg, #0c2240, #153864); color:#ffffff; padding:16px 22px; display:flex; align-items:center; justify-content:space-between;">
                <div>
                    <div style="font-size:11px; font-weight:800; letter-spacing:0.08em; text-transform:uppercase; color:#fde68a;">Webcam QR Code Verifier</div>
                    <div style="font-size:16px; font-weight:800; margin-top:2px;">Scan QR Code Keaslian Surat</div>
                </div>
                <button type="button" id="btnCloseVerify" style="background:transparent; border:none; color:#cbd5e1; font-size:24px; line-height:1; cursor:pointer;">&times;</button>
            </div>

            <div style="padding:18px 22px; display:flex; flex-direction:column; gap:14px;">
                {{-- Area Kamera Webcam --}}
                <div id="cameraWrapper" style="position:relative; width:100%; aspect-ratio:16/10; background:#0f172a; border-radius:14px; overflow:hidden; border:2px solid #cbd5e1;">
                    <video id="verifyVideo" autoplay playsinline muted style="width:100%; height:100%; object-fit:cover;"></video>
                    {{-- Kotak Bidik QR Code --}}
                    <div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; pointer-events:none;">
                        <div style="width:200px; height:200px; border:3px solid #34d399; border-radius:14px; box-shadow:0 0 0 9999px rgba(15,23,42,0.45);"></div>
                    </div>
                    <div id="cameraStatusBadge" style="position:absolute; bottom:10px; left:50%; transform:translateX(-50%); background:rgba(15,23,42,0.82); color:#f8fafc; font-size:11.5px; font-weight:700; padding:5px 12px; border-radius:9999px; white-space:nowrap;">
                        Arahkan QR Code surat ke dalam kotak hijau...
                    </div>
                </div>

                <div id="verifyResultBox" style="display:none;"></div>

                <div id="rescanWrap" style="display:none; text-align:right;">
                    <button type="button" id="btnRescan"
                        style="background:#0c2240; color:#ffffff; border:none; border-radius:10px; padding:9px 16px; font-size:12.5px; font-weight:700; cursor:pointer;">
                        Scan Surat Lain
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const backdrop = document.getElementById('verifyModalBackdrop');
            const btnOpen = document.getElementById('btnOpenVerify');
            const btnClose = document.getElementById('btnCloseVerify');
            const btnRescan = document.getElementById('btnRescan');
            const rescanWrap = document.getElementById('rescanWrap');
            const cameraWrapper = document.getElementById('cameraWrapper');
            const video = document.getElementById('verifyVideo');
            const statusBadge = document.getElementById('cameraStatusBadge');
            const resultBox = document.getElementById('verifyResultBox');
            const verifyUrl = @json(route('billing-recommendations.verify'));

            let stream = null;
            let scanLoopId = null;
            let isVerifying = false;

            function esc(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function stopCamera() {
                if (scanLoopId) {
                    cancelAnimationFrame(scanLoopId);
                    scanLoopId = null;
                }
                if (stream) {
                    stream.getTracks().forEach(t => t.stop());
                    stream = null;
                }
                video.srcObject = null;
            }

            async function startCameraAndScan() {
                isVerifying = false;
                resultBox.style.display = 'none';
                resultBox.innerHTML = '';
                rescanWrap.style.display = 'none';
                cameraWrapper.style.display = 'block';
                statusBadge.textContent = 'Membuka kamera webcam...';

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    showError('Kamera diblokir browser karena akses masih HTTP non-HTTPS. Buka lewat https:// (Tailscale HTTPS) atau localhost agar webcam aktif.');
                    return;
                }

                if (!('BarcodeDetector' in window)) {
                    showError('Browser ini belum mendukung BarcodeDetector bawaan. Gunakan Google Chrome atau Microsoft Edge versi terbaru.');
                    return;
                }

                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } },
                        audio: false
                    });
                    video.srcObject = stream;
                    await video.play();
                    statusBadge.textContent = 'Arahkan QR Code surat ke dalam kotak hijau...';

                    const detector = new BarcodeDetector({ formats: ['qr_code'] });

                    const scanFrame = async () => {
                        if (!stream || isVerifying) return;
                        try {
                            if (video.readyState >= 2) {
                                const barcodes = await detector.detect(video);
                                if (barcodes && barcodes.length > 0) {
                                    const rawValue = (barcodes[0].rawValue || '').trim();
                                    if (rawValue) {
                                        isVerifying = true;
                                        statusBadge.textContent = 'Barcode terbaca, memverifikasi...';
                                        await verifyCode(rawValue);
                                        return;
                                    }
                                }
                            }
                        } catch (e) {}
                        scanLoopId = requestAnimationFrame(scanFrame);
                    };

                    scanLoopId = requestAnimationFrame(scanFrame);
                } catch (err) {
                    showError('Tidak dapat mengakses webcam. Pastikan izin kamera diizinkan dan kamera tidak sedang dipakai aplikasi lain.');
                }
            }

            function showError(msg) {
                stopCamera();
                cameraWrapper.style.display = 'none';
                resultBox.style.display = 'block';
                rescanWrap.style.display = 'block';
                resultBox.innerHTML = `
                    <div style="background:#fef2f2; border:1px solid #fca5a5; border-radius:12px; padding:14px 16px; font-size:13px; color:#991b1b;">
                        <div style="font-weight:800; margin-bottom:4px;">✕ KAMERA / SCAN TIDAK TERSEDIA</div>
                        <div style="font-size:12.5px;">${esc(msg)}</div>
                    </div>`;
            }

            async function verifyCode(kode) {
                stopCamera();
                cameraWrapper.style.display = 'none';
                resultBox.style.display = 'block';
                rescanWrap.style.display = 'block';
                resultBox.innerHTML = `<div style="padding:12px; text-align:center; font-size:13px; color:#475569;">Memverifikasi kode <strong>${esc(kode)}</strong>...</div>`;

                try {
                    const res = await fetch(`${verifyUrl}?kode=${encodeURIComponent(kode)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (data.valid) {
                        resultBox.innerHTML = `
                            <div style="background:#ecfdf5; border:1px solid #6ee7b7; border-radius:12px; padding:16px; font-size:13px; color:#064e3b;">
                                <div style="font-weight:900; font-size:14px; color:#047857; margin-bottom:8px;">✓ SURAT ASLI &amp; TERDAFTAR</div>
                                <div style="display:grid; gap:4px; font-size:12.5px;">
                                    <div><strong>OPD:</strong> ${esc(data.opd_nama)}</div>
                                    <div><strong>Nomor Surat:</strong> <span style="font-family:ui-monospace,monospace;">${esc(data.nomor_surat)}</span></div>
                                    <div><strong>Periode:</strong> ${esc(data.periode)}</div>
                                    <div><strong>Disahkan:</strong> ${esc(data.tanggal_terbit)}</div>
                                    <div><strong>Penandatangan:</strong> ${esc(data.penandatangan)}</div>
                                </div>
                                <div style="margin-top:12px;">
                                    <a href="${esc(data.pdf_url)}" target="_blank" class="btn-pdf">Buka Surat PDF Asli</a>
                                </div>
                            </div>`;
                    } else {
                        resultBox.innerHTML = `
                            <div style="background:#fef2f2; border:1px solid #fca5a5; border-radius:12px; padding:16px; font-size:13px; color:#991b1b;">
                                <div style="font-weight:900; font-size:14px; margin-bottom:4px;">✕ SURAT TIDAK VALID / TIDAK TERDAFTAR</div>
                                <div style="font-size:12.5px;">${esc(data.message || 'Kode barcode tidak ditemukan pada register.')}</div>
                            </div>`;
                    }
                } catch (err) {
                    resultBox.innerHTML = `
                        <div style="background:#fef2f2; border:1px solid #fca5a5; border-radius:12px; padding:16px; font-size:13px; color:#991b1b;">
                            <div style="font-weight:800; margin-bottom:4px;">✕ GAGAL VERIFIKASI</div>
                            <div style="font-size:12.5px;">Tidak dapat menghubungi server verifikasi.</div>
                        </div>`;
                }
            }

            function openModal() {
                backdrop.style.display = 'flex';
                startCameraAndScan();
            }

            function closeModal() {
                stopCamera();
                backdrop.style.display = 'none';
            }

            btnOpen?.addEventListener('click', openModal);
            btnClose?.addEventListener('click', closeModal);
            btnRescan?.addEventListener('click', startCameraAndScan);
            backdrop?.addEventListener('click', function (e) {
                if (e.target === backdrop) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && backdrop.style.display === 'flex') closeModal();
            });
        })();
    </script>

</body>
</html>
