<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.fonts')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Rekomendasi Tagihan — Bidang AKLAP BPKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden;
            background: #f8fafc;
            color: #24364a;
            font-family: var(--app-font);
        }
        .tv-shell {
            position: relative;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .tv-header {
            position: relative;
            overflow: hidden;
            background: #1e3a5f;
            color: #ffffff;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-shrink: 0;
            border-bottom: 3px solid #a1bdb2;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.12);
            z-index: 10;
        }
        .tv-body {
            position: relative;
            z-index: 10;
            flex: 1 1 0%;
            min-height: 0;
            display: flex;
            flex-direction: column;
            padding: 18px 32px 14px;
            gap: 12px;
            max-width: 1920px;
            width: 100%;
            margin: 0 auto;
        }
        .tv-col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 10px 26px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(203, 213, 225, 0.7);
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            flex-shrink: 0;
            backdrop-filter: blur(6px);
        }
        .roll-viewport {
            position: relative;
            flex: 1 1 0%;
            min-height: 0;
            overflow: hidden;
            mask-image: linear-gradient(to bottom, transparent 0%, #000 4%, #000 96%, transparent 100%);
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 4%, #000 96%, transparent 100%);
        }
        @keyframes tvRollUp {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(0, -50%, 0); }
        }
        .roll-track {
            display: flex;
            flex-direction: column;
            will-change: transform;
            animation: tvRollUp var(--roll-duration, 95s) linear infinite;
        }
        .roll-viewport:hover .roll-track,
        .roll-track.is-paused {
            animation-play-state: paused;
        }
        .opd-row {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            padding: 15px 26px;
            border-radius: 13px;
            background: #ffffff;
            border: 1px solid #e6ebf0;
            box-shadow: 0 8px 28px rgba(30, 58, 95, 0.03);
        }
        .opd-row::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 12px;
            bottom: 12px;
            width: 4px;
            border-radius: 9999px;
        }
        .opd-row-terbit {
            background: linear-gradient(90deg, rgba(236, 253, 245, 0.85) 0%, rgba(255, 255, 255, 0.98) 30%);
            border-color: rgba(167, 243, 208, 0.8);
        }
        .opd-row-terbit::before {
            background: linear-gradient(180deg, #10b981, #059669);
        }
        .opd-row-proses {
            background: linear-gradient(90deg, rgba(255, 251, 235, 0.9) 0%, rgba(255, 255, 255, 0.98) 30%);
            border-color: rgba(253, 230, 138, 0.85);
        }
        .opd-row-proses::before {
            background: linear-gradient(180deg, #f59e0b, #d97706);
        }
        .opd-row-belum::before {
            background: linear-gradient(180deg, #ef4444, #dc2626);
        }
        .opd-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex: 1 1 0%;
            min-width: 0;
            padding-left: 8px;
        }
        .opd-no {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 15px;
            font-weight: 800;
            flex-shrink: 0;
        }
        .opd-no-terbit {
            background: #d1fae5;
            color: #065f46;
        }
        .opd-no-proses {
            background: #fef3c7;
            color: #92400e;
        }
        .opd-no-belum {
            background: #f1f5f9;
            color: #64748b;
        }
        .opd-info {
            flex: 1 1 0%;
            min-width: 0;
        }
        .opd-name {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            letter-spacing: -0.01em;
            line-height: 1.3;
        }
        .opd-nomor {
            font-size: 12px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: #047857;
            font-weight: 600;
            margin-top: 2px;
        }
        .status-pill {
            flex-shrink: 0;
            min-width: 240px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .status-terbit {
            background: #438268;
            color: #ffffff;
        }
        .status-proses {
            background: #d97706;
            color: #ffffff;
        }
        .status-belum {
            background: #dc2626;
            color: #ffffff;
        }
        .kpi-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(6px);
        }
        .ctrl-btn {
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 13px;
            cursor: pointer;
            transition: opacity 0.15s ease, transform 0.15s ease;
        }
        .ctrl-btn:hover { opacity: 0.9; }

        /* =================================================================
           [TEMA ORNAMEN: NATAL] CSS MULAI
           Ganti atau hapus blok ini jika ingin mengubah tema musiman
           (mis. Idul Fitri, HUT RI, Tahun Baru, atau Tema Netral).
           ================================================================= */
        .theme-ornament-snow {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 25;
            overflow: hidden;
        }
        @keyframes snowfallDrift {
            0% { transform: translate3d(0, -10vh, 0) rotate(0deg); opacity: 0; }
            10% { opacity: 0.9; }
            90% { opacity: 0.8; }
            100% { transform: translate3d(40px, 105vh, 0) rotate(220deg); opacity: 0; }
        }
        .snowflake {
            position: absolute;
            top: -28px;
            color: #93c5fd;
            text-shadow: 0 0 6px rgba(255, 255, 255, 0.95);
            user-select: none;
            animation: snowfallDrift linear infinite;
        }
        /* Lampu Natal Kelap-Kelip (Kabel Melengkung Natural / Festoon) */
        .theme-lights-bar {
            position: relative;
            z-index: 20;
            width: 100%;
            height: 36px;
            margin-top: -2px;
            margin-bottom: -10px;
            flex-shrink: 0;
            pointer-events: none;
            overflow: visible;
        }
        .theme-lights-svg {
            width: 100%;
            height: 38px;
            display: block;
            overflow: visible;
        }
        @keyframes bulbGlowSoft {
            0%, 100% { opacity: 1; filter: drop-shadow(0 0 6px currentColor); }
            50% { opacity: 0.42; filter: drop-shadow(0 0 1px currentColor); }
        }
        .festoon-bulb {
            animation: bulbGlowSoft 2.4s ease-in-out infinite;
        }
        .fb-1 { color: #ef4444; animation-delay: 0s; }
        .fb-2 { color: #facc15; animation-delay: 0.6s; }
        .fb-3 { color: #22c55e; animation-delay: 1.2s; }
        .fb-4 { color: #38bdf8; animation-delay: 1.8s; }

        .theme-header-garland {
            position: absolute;
            top: 0;
            right: 0;
            width: 420px;
            height: 100%;
            pointer-events: none;
            opacity: 0.42;
            z-index: 1;
        }
        .theme-greeting-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 12px;
            border-radius: 9999px;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.85), rgba(185, 28, 28, 0.85));
            border: 1px solid rgba(253, 224, 71, 0.7);
            color: #fef08a;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.03em;
            box-shadow: 0 2px 10px rgba(220, 38, 38, 0.35);
        }
        @keyframes gentleBob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .theme-corner-santa {
            position: fixed;
            left: 14px;
            bottom: 28px;
            width: 112px;
            height: auto;
            z-index: 30;
            pointer-events: none;
            filter: drop-shadow(0 8px 16px rgba(15, 23, 42, 0.25));
            animation: gentleBob 4.2s ease-in-out infinite;
        }
        .theme-corner-snowman {
            position: fixed;
            right: 14px;
            bottom: 28px;
            width: 108px;
            height: auto;
            z-index: 30;
            pointer-events: none;
            filter: drop-shadow(0 8px 16px rgba(15, 23, 42, 0.25));
            animation: gentleBob 4.8s ease-in-out infinite 0.8s;
        }
        /* ========== [TEMA ORNAMEN: NATAL] CSS SELESAI ========== */
    </style>
</head>
<body class="antialiased">
    <div class="tv-shell">

        {{-- =================================================================
             [TEMA ORNAMEN: NATAL] EFEK SALJU + SINTERKLAS + BONEKA SALJU MULAI
             Hapus/ganti blok ini untuk mengganti tema musiman.
             ================================================================= --}}
        <div class="theme-ornament-snow" aria-hidden="true">
            <span class="snowflake" style="left: 4%;  font-size: 18px; animation-duration: 16s; animation-delay: 0s;">❄</span>
            <span class="snowflake" style="left: 12%; font-size: 14px; animation-duration: 21s; animation-delay: 3s;">✦</span>
            <span class="snowflake" style="left: 22%; font-size: 20px; animation-duration: 19s; animation-delay: 1s;">❄</span>
            <span class="snowflake" style="left: 33%; font-size: 15px; animation-duration: 24s; animation-delay: 6s;">❄</span>
            <span class="snowflake" style="left: 46%; font-size: 17px; animation-duration: 18s; animation-delay: 2s;">✦</span>
            <span class="snowflake" style="left: 58%; font-size: 19px; animation-duration: 22s; animation-delay: 4s;">❄</span>
            <span class="snowflake" style="left: 70%; font-size: 15px; animation-duration: 17s; animation-delay: 7s;">❄</span>
            <span class="snowflake" style="left: 82%; font-size: 20px; animation-duration: 20s; animation-delay: 1.5s;">❄</span>
            <span class="snowflake" style="left: 92%; font-size: 16px; animation-duration: 23s; animation-delay: 5s;">✦</span>
        </div>

        {{-- Sinterklas (Sudut Kiri Bawah) --}}
        <svg class="theme-corner-santa" viewBox="0 0 140 155" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Pohon Natal Kecil di Belakang --}}
            <polygon points="24,64 6,104 42,104" fill="#15803d"/>
            <polygon points="24,84 4,126 44,126" fill="#166534"/>
            <rect x="20" y="126" width="8" height="14" rx="2" fill="#78350f"/>
            <polygon points="24,52 26,58 32,58 27,62 29,68 24,64 19,68 21,62 16,58 22,58" fill="#facc15"/>
            <circle cx="18" cy="96" r="3" fill="#ef4444"/>
            <circle cx="30" cy="112" r="3" fill="#facc15"/>
            {{-- Badan Sinterklas --}}
            <ellipse cx="86" cy="122" rx="34" ry="26" fill="#dc2626"/>
            <rect x="53" y="116" width="66" height="9" rx="3" fill="#1e293b"/>
            <rect x="80" y="114" width="12" height="13" rx="2" fill="#facc15" stroke="#b45309" stroke-width="1.5"/>
            {{-- Tangan Melambai --}}
            <path d="M112 108 C126 102, 132 88, 126 78" stroke="#dc2626" stroke-width="11" stroke-linecap="round"/>
            <circle cx="126" cy="76" r="6" fill="#ffffff"/>
            {{-- Wajah & Jenggot --}}
            <circle cx="86" cy="76" r="22" fill="#fed7aa"/>
            <path d="M62 78 C62 106, 110 106, 110 78 C100 84, 72 84, 62 78 Z" fill="#ffffff"/>
            <ellipse cx="78" cy="84" rx="7" ry="4" fill="#ffffff"/>
            <ellipse cx="94" cy="84" rx="7" ry="4" fill="#ffffff"/>
            <circle cx="86" cy="80" r="4" fill="#ef4444"/>
            <circle cx="77" cy="72" r="2.6" fill="#0f172a"/>
            <circle cx="95" cy="72" r="2.6" fill="#0f172a"/>
            <circle cx="71" cy="79" r="3.5" fill="#fca5a5" opacity="0.7"/>
            <circle cx="101" cy="79" r="3.5" fill="#fca5a5" opacity="0.7"/>
            {{-- Topi Sinterklas --}}
            <path d="M62 62 C66 34, 108 32, 116 54 L126 62 L62 62 Z" fill="#dc2626"/>
            <rect x="58" y="57" width="56" height="10" rx="5" fill="#ffffff"/>
            <circle cx="126" cy="62" r="7" fill="#ffffff"/>
        </svg>

        {{-- Boneka Salju (Sudut Kanan Bawah) --}}
        <svg class="theme-corner-snowman" viewBox="0 0 140 155" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            {{-- Kado Natal Kecil di Samping --}}
            <rect x="96" y="114" width="30" height="28" rx="4" fill="#dc2626"/>
            <rect x="108" y="114" width="6" height="28" fill="#facc15"/>
            <rect x="96" y="125" width="30" height="6" fill="#facc15"/>
            {{-- Tangan Ranting --}}
            <path d="M36 96 L14 82 M22 87 L16 74" stroke="#78350f" stroke-width="4" stroke-linecap="round"/>
            <path d="M88 96 L112 82 M102 87 L108 74" stroke="#78350f" stroke-width="4" stroke-linecap="round"/>
            {{-- Badan Boneka Salju --}}
            <circle cx="62" cy="118" r="28" fill="#ffffff" stroke="#cbd5e1" stroke-width="2"/>
            <circle cx="62" cy="78" r="21" fill="#ffffff" stroke="#cbd5e1" stroke-width="2"/>
            {{-- Kancing --}}
            <circle cx="62" cy="108" r="3" fill="#1e293b"/>
            <circle cx="62" cy="120" r="3" fill="#1e293b"/>
            <circle cx="62" cy="132" r="3" fill="#1e293b"/>
            {{-- Syal Merah --}}
            <rect x="43" y="92" width="38" height="9" rx="4.5" fill="#dc2626"/>
            <path d="M70 98 L76 118 L66 118 L63 98 Z" fill="#b91c1c"/>
            {{-- Wajah --}}
            <circle cx="54" cy="73" r="2.6" fill="#0f172a"/>
            <circle cx="70" cy="73" r="2.6" fill="#0f172a"/>
            <polygon points="62,77 80,81 62,84" fill="#f97316"/>
            <path d="M54 85 Q62 91 70 85" stroke="#0f172a" stroke-width="2" stroke-linecap="round" fill="none"/>
            {{-- Topi Hitam + Pita Merah --}}
            <rect x="40" y="54" width="44" height="6" rx="3" fill="#1e293b"/>
            <rect x="47" y="30" width="30" height="25" rx="4" fill="#1e293b"/>
            <rect x="47" y="47" width="30" height="6" fill="#dc2626"/>
            <circle cx="71" cy="49" r="3" fill="#22c55e"/>
        </svg>
        {{-- ========== [TEMA ORNAMEN: NATAL] EFEK SALJU + SINTERKLAS + BONEKA SALJU SELESAI ========== --}}

        {{-- Executive Header --}}
        <header class="tv-header">
            {{-- =================================================================
                 [TEMA ORNAMEN: NATAL] GARLAND & BOLA NATAL HEADER MULAI
                 Ganti SVG ini sesuai tema berikutnya (ketupat, bendera, dll).
                 ================================================================= --}}
            <svg class="theme-header-garland" viewBox="0 0 340 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M10 0 C85 34, 170 36, 240 12 C280 0, 315 16, 340 6" stroke="#d4af37" stroke-width="2" stroke-dasharray="4 4"/>
                <line x1="88" y1="22" x2="88" y2="54" stroke="#d4af37" stroke-width="1.2"/>
                <circle cx="88" cy="64" r="11" fill="#d4af37"/>
                <circle cx="84" cy="60" r="3" fill="#fef3c7"/>
                <line x1="172" y1="25" x2="172" y2="48" stroke="#d4af37" stroke-width="1.2"/>
                <circle cx="172" cy="56" r="8.5" fill="#dc2626"/>
                <circle cx="169" cy="53" r="2.2" fill="#fecaca"/>
                <line x1="256" y1="10" x2="256" y2="42" stroke="#d4af37" stroke-width="1.2"/>
                <path d="M256 42 L259 50 L268 50 L261 55 L263 63 L256 58 L249 63 L251 55 L244 50 L253 50 Z" fill="#fde68a"/>
            </svg>
            {{-- ========== [TEMA ORNAMEN: NATAL] GARLAND & BOLA NATAL HEADER SELESAI ========== --}}

            <div style="position:relative; z-index:2; display:flex; align-items:center; gap:16px; min-width:0;">
                @if (file_exists(public_path('images/logo-puncak-jaya.png')))
                    <img src="{{ asset('images/logo-puncak-jaya.png') }}" alt="Logo" style="width:52px; height:52px; object-fit:contain; flex-shrink:0; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.25));">
                @endif
                <div style="min-width:0;">
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <span style="display:inline-flex; align-items:center; gap:6px; font-size:11px; font-weight:800; letter-spacing:0.1em; text-transform:uppercase; color:#6ee7b7;">
                            <span style="width:8px; height:8px; border-radius:9999px; background:#34d399; display:inline-block;"></span>
                            LIVE • BIDANG AKLAP BPKAD
                        </span>
                        <span style="color:rgba(255,255,255,0.3);">•</span>
                        <span style="font-size:12px; font-weight:700; color:#e2e8f0; text-transform:uppercase; letter-spacing:0.04em;">
                            {{ $periodeLabel }} {{ $tahun }}
                        </span>

                        {{-- [TEMA ORNAMEN: NATAL] UCAPAN MUSIMAN MULAI --}}
                        <span class="theme-greeting-pill">
                            <span>🎄</span>
                            <span>Selamat Hari Natal &amp; Tahun Baru</span>
                        </span>
                        {{-- [TEMA ORNAMEN: NATAL] UCAPAN MUSIMAN SELESAI --}}
                    </div>
                    <h1 style="margin:4px 0 0; font-size:24px; font-weight:800; letter-spacing:-0.015em; color:#ffffff; line-height:1.2;">
                        Status Rekomendasi Tagihan OPD
                    </h1>
                </div>
            </div>

            <div style="position:relative; z-index:2; display:flex; align-items:center; gap:12px; flex-wrap:wrap; flex-shrink:0;">
                {{-- 3 Ringkasan Status --}}
                <div class="kpi-chip">
                    <span style="width:10px; height:10px; border-radius:9999px; background:#34d399; box-shadow:0 0 8px #34d399;"></span>
                    <div>
                        <div id="countTerbit" style="font-size:21px; font-weight:900; line-height:1; color:#ffffff;">{{ $summary['terbit'] }}</div>
                        <div style="font-size:10px; font-weight:700; text-transform:uppercase; color:#a7f3d0; letter-spacing:0.06em; margin-top:2px;">Terbit</div>
                    </div>
                </div>
                <div class="kpi-chip">
                    <span style="width:10px; height:10px; border-radius:9999px; background:#fbbf24; box-shadow:0 0 8px #fbbf24;"></span>
                    <div>
                        <div id="countProses" style="font-size:21px; font-weight:900; line-height:1; color:#ffffff;">{{ $summary['pending'] }}</div>
                        <div style="font-size:10px; font-weight:700; text-transform:uppercase; color:#fde68a; letter-spacing:0.06em; margin-top:2px;">On Proses</div>
                    </div>
                </div>
                <div class="kpi-chip">
                    <span style="width:10px; height:10px; border-radius:9999px; background:#f87171; box-shadow:0 0 8px #f87171;"></span>
                    <div>
                        <div id="countBelum" style="font-size:21px; font-weight:900; line-height:1; color:#ffffff;">{{ $summary['total_opd'] - $summary['terbit'] - $summary['pending'] }}</div>
                        <div style="font-size:10px; font-weight:700; text-transform:uppercase; color:#fecaca; letter-spacing:0.06em; margin-top:2px;">Belum Terbit</div>
                    </div>
                </div>

                {{-- Filter Periode --}}
                <form method="GET" action="{{ route('aklap.display') }}" style="display:flex; align-items:center; gap:6px;">
                    <select name="tahun" onchange="this.form.submit()" style="border-radius:10px; background:#ffffff; color:#0f172a; font-size:12px; font-weight:700; padding:8px 10px; border:none;">
                        @foreach ($availableYears as $y)
                            <option value="{{ $y }}" @selected((int) $y === (int) $tahun)>{{ $y }}</option>
                        @endforeach
                    </select>
                    <select name="target_triwulan" onchange="this.form.submit()" style="border-radius:10px; background:#ffffff; color:#0f172a; font-size:12px; font-weight:700; padding:8px 10px; border:none;">
                        <option value="2" @selected($targetTriwulan === 2)>Awal Trw II</option>
                        <option value="3" @selected($targetTriwulan === 3)>Awal Trw III</option>
                        <option value="4" @selected($targetTriwulan === 4)>Awal Trw IV</option>
                    </select>
                </form>

                <button type="button" id="btnToggleRoll" class="ctrl-btn"
                    style="background:rgba(255,255,255,0.12); color:#ffffff; border:1px solid rgba(255,255,255,0.2);">
                    Pause
                </button>
                <button type="button" id="btnFullscreen" class="ctrl-btn"
                    style="background:linear-gradient(135deg, #d4af37, #eab308); color:#0f172a; border:none;">
                    Fullscreen
                </button>

                @if (auth()->user()->hasRole('aklap') && !auth()->user()->hasRole('admin') && !auth()->user()->hasRole('inspektur'))
                    <a href="{{ route('aklap.register') }}" class="ctrl-btn"
                        style="background:rgba(255,255,255,0.12); color:#ffffff; border:1px solid rgba(255,255,255,0.2); text-decoration:none;">
                        Rekap Register
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="ctrl-btn"
                            style="background:rgba(220,38,38,0.88); color:#ffffff; border:none;">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('dashboard') }}" class="ctrl-btn"
                        style="background:rgba(255,255,255,0.12); color:#ffffff; border:1px solid rgba(255,255,255,0.2); text-decoration:none;">
                        Dashboard
                    </a>
                @endif

                <div style="padding-left:14px; border-left:1px solid rgba(255,255,255,0.2); text-align:right; min-width:88px;">
                    <div id="liveClock" style="font-size:19px; font-weight:800; font-family:ui-monospace,monospace; color:#fde68a; line-height:1;">--:--:--</div>
                    <div id="liveDate" style="font-size:11px; color:#cbd5e1; margin-top:3px;"></div>
                </div>
            </div>
        </header>

        {{-- =================================================================
             [TEMA ORNAMEN: NATAL] LAMPU KELAP-KELIP MELENGKUNG (FESTOON) MULAI
             Hapus blok ini untuk mengganti tema musiman.
             ================================================================= --}}
        <div class="theme-lights-bar" aria-hidden="true">
            <svg class="theme-lights-svg" viewBox="0 0 1440 38" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Kabel melengkung natural (6 lengkungan) --}}
                <path d="M0,2 Q120,26 240,2 Q360,26 480,2 Q600,26 720,2 Q840,26 960,2 Q1080,26 1200,2 Q1320,26 1440,2"
                      fill="none" stroke="#334155" stroke-width="2.2" opacity="0.75"/>
                @php
                    $colors = ['#ef4444', '#facc15', '#22c55e', '#38bdf8'];
                    $classes = ['fb-1', 'fb-2', 'fb-3', 'fb-4'];
                    $bulbIndex = 0;
                @endphp
                @for ($arc = 0; $arc < 6; $arc++)
                    @php $x0 = $arc * 240; @endphp
                    @foreach ([0.18, 0.38, 0.5, 0.62, 0.82] as $t)
                        @php
                            $bx = $x0 + (240 * $t);
                            // Kurva Bezier kuadratik: y(t) = (1-t)^2*2 + 2(1-t)t*26 + t^2*2
                            $by = ((1 - $t) * (1 - $t) * 2) + (2 * (1 - $t) * $t * 26) + ($t * $t * 2);
                            $c = $colors[$bulbIndex % 4];
                            $cls = $classes[$bulbIndex % 4];
                            $bulbIndex++;
                        @endphp
                        <g class="festoon-bulb {{ $cls }}">
                            <rect x="{{ round($bx - 2.2, 1) }}" y="{{ round($by - 1, 1) }}" width="4.4" height="4" rx="1" fill="#1e293b"/>
                            <ellipse cx="{{ round($bx, 1) }}" cy="{{ round($by + 8, 1) }}" rx="4.6" ry="6.5" fill="{{ $c }}"/>
                            <ellipse cx="{{ round($bx - 1.3, 1) }}" cy="{{ round($by + 6, 1) }}" rx="1.4" ry="2.2" fill="#ffffff" opacity="0.65"/>
                        </g>
                    @endforeach
                @endfor
            </svg>
        </div>
        {{-- ========== [TEMA ORNAMEN: NATAL] LAMPU KELAP-KELIP SELESAI ========== --}}

        {{-- Main Clean Content --}}
        <div class="tv-body">
            {{-- Header Kolom --}}
            <div class="tv-col-header">
                <div style="display:flex; align-items:center; gap:18px; flex:1; min-width:0; padding-left:8px;">
                    <div style="width:40px; text-align:center;">No</div>
                    <div>Nama Perangkat Daerah (OPD)</div>
                </div>
                <div style="min-width:260px; text-align:center;">Status Rekomendasi</div>
            </div>

            {{-- Rolling Viewport (Bawah ke Atas, Halus & Terus Menerus) --}}
            <main class="roll-viewport">
                <div id="rollTrack" class="roll-track" style="--roll-duration: {{ max(38, count($standings) * 2.0) }}s;">
                    @for ($copy = 0; $copy < 2; $copy++)
                        <div style="display:flex; flex-direction:column; gap:11px; padding-bottom:11px;" @if($copy === 1) aria-hidden="true" @endif>
                            @foreach ($standings as $row)
                                @php
                                    $isTerbit = $row['status'] === 'approved';
                                    $isProses = $row['status'] === 'pending';
                                    $rowClass = $isTerbit ? 'opd-row-terbit' : ($isProses ? 'opd-row-proses' : 'opd-row-belum');
                                    $noClass = $isTerbit ? 'opd-no-terbit' : ($isProses ? 'opd-no-proses' : 'opd-no-belum');
                                    $pillClass = $isTerbit ? 'status-terbit' : ($isProses ? 'status-proses' : 'status-belum');
                                @endphp
                                <div class="opd-row {{ $rowClass }}">
                                    <div class="opd-left">
                                        <div class="opd-no {{ $noClass }}">
                                            {{ $row['rank'] }}
                                        </div>
                                        <div class="opd-info">
                                            <div class="opd-name">{{ $row['opd_nama'] }}</div>
                                            @if ($isTerbit && !empty($row['nomor_surat']))
                                                <div class="opd-nomor">No. Surat: {{ $row['nomor_surat'] }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="status-pill {{ $pillClass }}">
                                        @if ($isTerbit)
                                            <span>✓</span>
                                            <span>REKOMENDASI TERBIT</span>
                                        @elseif ($isProses)
                                            <span>⏳</span>
                                            <span>ON PROSES</span>
                                        @else
                                            <span>●</span>
                                            <span>BELUM TERBIT</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </main>

            {{-- Footer Ringkas --}}
            <footer style="display:flex; align-items:center; justify-content:space-between; font-size:12px; color:#64748b; padding-top:6px; border-top:1px solid rgba(203, 213, 225, 0.8); flex-shrink:0;">
                <span>Inspektorat Daerah &amp; Bidang AKLAP BPKAD Kabupaten Puncak Jaya</span>
                <span id="lastUpdateText">Update terakhir: {{ $updatedAt }} • Auto-refresh setiap 30 detik</span>
            </footer>
        </div>
    </div>

    <script>
        (function () {
            const track = document.getElementById('rollTrack');
            const btnToggle = document.getElementById('btnToggleRoll');
            const btnFullscreen = document.getElementById('btnFullscreen');
            const clockEl = document.getElementById('liveClock');
            const dateEl = document.getElementById('liveDate');
            const countTerbitEl = document.getElementById('countTerbit');
            const countProsesEl = document.getElementById('countProses');
            const countBelumEl = document.getElementById('countBelum');
            const lastUpdateEl = document.getElementById('lastUpdateText');

            const tahun = @json($tahun);
            const targetTriwulan = @json($targetTriwulan);
            const dataUrl = @json(route('aklap.display.data'));

            function updateClock() {
                const now = new Date();
                clockEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
                dateEl.textContent = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            }
            updateClock();
            setInterval(updateClock, 1000);

            btnToggle.addEventListener('click', function () {
                const paused = track.classList.toggle('is-paused');
                btnToggle.textContent = paused ? 'Jalan' : 'Pause';
            });

            btnFullscreen.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.();
                } else {
                    document.exitFullscreen?.();
                }
            });

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderListHtml(standings) {
                return standings.map(function (row) {
                    const isTerbit = row.status === 'approved';
                    const isProses = row.status === 'pending';
                    const rowClass = isTerbit ? 'opd-row-terbit' : (isProses ? 'opd-row-proses' : 'opd-row-belum');
                    const noClass = isTerbit ? 'opd-no-terbit' : (isProses ? 'opd-no-proses' : 'opd-no-belum');
                    const pillClass = isTerbit ? 'status-terbit' : (isProses ? 'status-proses' : 'status-belum');
                    const nomorHtml = (isTerbit && row.nomor_surat)
                        ? `<div class="opd-nomor">No. Surat: ${escapeHtml(row.nomor_surat)}</div>`
                        : '';
                    const pillInner = isTerbit
                        ? '<span>✓</span><span>REKOMENDASI TERBIT</span>'
                        : (isProses
                            ? '<span>⏳</span><span>ON PROSES</span>'
                            : '<span>●</span><span>BELUM TERBIT</span>');

                    return `
                        <div class="opd-row ${rowClass}">
                            <div class="opd-left">
                                <div class="opd-no ${noClass}">${row.rank}</div>
                                <div class="opd-info">
                                    <div class="opd-name">${escapeHtml(row.opd_nama)}</div>
                                    ${nomorHtml}
                                </div>
                            </div>
                            <div class="status-pill ${pillClass}">${pillInner}</div>
                        </div>`;
                }).join('');
            }

            async function refreshData() {
                try {
                    const res = await fetch(`${dataUrl}?tahun=${tahun}&target_triwulan=${targetTriwulan}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();

                    countTerbitEl.textContent = data.summary.terbit;
                    if (countProsesEl) countProsesEl.textContent = data.summary.pending;
                    countBelumEl.textContent = data.summary.total_opd - data.summary.terbit - data.summary.pending;
                    lastUpdateEl.textContent = `Update terakhir: ${data.updated_at} • Auto-refresh setiap 30 detik`;

                    const listHtml = renderListHtml(data.standings);
                    track.style.setProperty('--roll-duration', Math.max(38, data.standings.length * 2.0) + 's');
                    track.innerHTML =
                        `<div style="display:flex; flex-direction:column; gap:11px; padding-bottom:11px;">${listHtml}</div>` +
                        `<div style="display:flex; flex-direction:column; gap:11px; padding-bottom:11px;" aria-hidden="true">${listHtml}</div>`;
                } catch (e) {}
            }

            setInterval(refreshData, 30000);
        })();
    </script>
</body>
</html>
