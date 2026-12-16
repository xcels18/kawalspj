<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SPJ OPD') }}</title>

        @include('layouts.fonts')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @if (request()->routeIs('login'))
        <style>
            .kspj-portal {
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
                font-family: var(--app-font);
                color: #24364a;
                background:
                    radial-gradient(ellipse 80% 50% at 50% -10%, #eaf3ee 0%, rgba(248, 250, 252, 0) 68%),
                    #f8fafc;
            }
            .kspj-portal *, .kspj-portal *::before, .kspj-portal *::after {
                box-sizing: border-box;
            }

            /* Top Header */
            .kspj-header {
                width: 100%;
                max-width: 1184px;
                margin: 0 auto;
                padding: 26px 32px 0;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
            }
            .kspj-brand {
                display: flex;
                align-items: center;
                gap: 14px;
            }
            .kspj-emblems {
                position: relative;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 6px 12px;
                border-radius: 11px;
                background: linear-gradient(180deg, #ffffff 0%, #f6f9fc 100%);
                border: 1px solid #dde5ee;
                box-shadow:
                    0 2px 0 #d5dfe9,
                    0 8px 20px -6px rgba(30, 58, 95, 0.14),
                    inset 0 1px 0 rgba(255, 255, 255, 0.9);
                overflow: visible;
                transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 220ms ease;
            }
            .kspj-emblems:hover {
                transform: translateY(-2px);
                box-shadow:
                    0 4px 0 #d5dfe9,
                    0 14px 26px -8px rgba(30, 58, 95, 0.18),
                    inset 0 1px 0 rgba(255, 255, 255, 0.95);
            }
            .kspj-logo-santa {
                position: relative;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .kspj-santa-hat {
                position: absolute;
                top: -14px;
                left: -6px;
                width: 31px;
                height: 24px;
                transform: rotate(-16deg);
                filter: drop-shadow(0 2px 3px rgba(30, 58, 95, 0.18));
                pointer-events: none;
                z-index: 4;
            }
            .kspj-christmas-bow {
                width: clamp(64px, 6vw, 80px);
                height: auto;
                flex: none;
                margin-right: -6px;
                transform: rotate(-8deg);
                filter: drop-shadow(0 3px 3px rgb(102 15 29 / 20%));
                pointer-events: none;
            }
            @media (max-width: 639px) {
                .kspj-header:has(.kspj-christmas-bow) { flex-wrap: wrap; gap: 12px; }
                .kspj-brand:has(.kspj-christmas-bow) { gap: 10px; }
                .kspj-christmas-bow { width: clamp(48px, 14vw, 62px); margin-right: -3px; }
                .kspj-brand:has(.kspj-christmas-bow) .kspj-emblems { padding-inline: 7px; gap: 6px; }
                .kspj-header:has(.kspj-christmas-bow) .kspj-header-actions { margin-left: auto; }
            }
            .kspj-emblems img {
                width: 30px;
                height: 34px;
                object-fit: contain;
                display: block;
            }
            .kspj-emblems-sep {
                width: 1px;
                height: 22px;
                background: #e2e8ee;
            }
            .kspj-brand-name {
                font-size: 19px;
                font-weight: 700;
                letter-spacing: -0.5px;
                color: #1e3a5f;
                line-height: 1.1;
            }
            .kspj-brand-sub {
                font-size: 11px;
                color: #68788a;
                margin-top: 2px;
            }
            .kspj-header-actions {
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .kspj-status-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 6px 13px;
                border-radius: 999px;
                background: linear-gradient(180deg, #ffffff 0%, #f5faf7 100%);
                border: 1px solid #d5e2db;
                box-shadow: 0 2px 0 #dce7e1, 0 4px 10px -4px rgba(30, 58, 95, 0.08);
                font-size: 11px;
                font-weight: 600;
                color: #366c57;
            }
            .kspj-status-dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #439575;
                box-shadow: 0 0 0 2px rgba(67, 149, 117, 0.22);
                flex-shrink: 0;
            }
            .kspj-info-trigger {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 13px;
                border-radius: 7px;
                background: linear-gradient(180deg, #ffffff 0%, #eef3f8 100%);
                border: 1px solid #cddae7;
                box-shadow: 0 2px 0 #c9d6e4, 0 5px 12px -4px rgba(30, 58, 95, 0.12);
                color: #1e3a5f;
                font-size: 11.5px;
                font-weight: 600;
                cursor: pointer;
                transition: transform 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
            }
            .kspj-info-trigger:hover {
                transform: translateY(-1px);
                box-shadow: 0 3px 0 #c9d6e4, 0 8px 16px -4px rgba(30, 58, 95, 0.16);
            }
            .kspj-info-trigger:active {
                transform: translateY(1px);
                box-shadow: 0 1px 0 #c9d6e4;
            }

            /* Main 2-Column Landing Grid */
            .kspj-main {
                width: 100%;
                max-width: 1184px;
                margin: 0 auto;
                padding: 44px 32px 32px;
                flex: 1;
                display: grid;
                grid-template-columns: 1.15fr 0.95fr;
                align-items: center;
                gap: 48px 88px;
            }

            /* Left Editorial Copy */
            .kspj-kicker {
                font-size: 10.5px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 2px;
                color: #438268;
                margin-bottom: 14px;
            }
            .kspj-hero-title {
                font-size: clamp(36px, 4.3vw, 56px);
                font-weight: 600;
                line-height: 1.09;
                letter-spacing: -2.2px;
                color: #1e3a5f;
                margin: 0 0 18px;
            }
            .kspj-hero-title em {
                font-style: normal;
                color: #729386;
            }
            .kspj-hero-lead {
                font-size: 14.5px;
                line-height: 1.85;
                color: #68788a;
                max-width: 460px;
                margin: 0 0 28px;
            }
            .kspj-meta-row {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 24px;
                padding-top: 20px;
                border-top: 1px solid #e2e8ee;
                max-width: 460px;
            }
            .kspj-meta-item strong {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: #1e3a5f;
            }
            .kspj-meta-item span {
                display: block;
                font-size: 11.5px;
                color: #738194;
                margin-top: 2px;
            }

            /* Right Elevated 3D Login Card */
            .kspj-card-col {
                display: flex;
                justify-content: flex-end;
                perspective: 1200px;
            }
            .kspj-auth-card {
                position: relative;
                width: 100%;
                max-width: 420px;
                background: linear-gradient(180deg, #ffffff 0%, #fcfdfe 100%);
                border: 1px solid #dde5ee;
                border-radius: 16px;
                padding: 34px 32px 28px;
                transform-style: preserve-3d;
                will-change: transform;
                transition: transform 260ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 260ms ease;
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.95),
                    0 3px 0 #e2e8f0,
                    0 12px 24px -8px rgba(30, 58, 95, 0.10),
                    0 32px 72px -24px rgba(30, 58, 95, 0.22);
            }
            .kspj-auth-card::before {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: 16px;
                background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 20%), rgba(161, 189, 178, 0.16), transparent 65%);
                opacity: 0;
                transition: opacity 250ms ease;
                pointer-events: none;
            }
            .kspj-auth-card:hover::before {
                opacity: 1;
            }
            .kspj-auth-card > * {
                position: relative;
                z-index: 1;
            }
            .kspj-card-eyebrow {
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1.6px;
                color: #6e887a;
                margin-bottom: 6px;
            }
            .kspj-auth-card h2 {
                font-size: 24px;
                font-weight: 600;
                letter-spacing: -0.8px;
                line-height: 1.25;
                color: #1e3a5f;
                margin: 0;
            }
            .kspj-auth-intro {
                font-size: 13px;
                line-height: 1.65;
                color: #68788a;
                margin: 6px 0 0;
            }
            .kspj-field-label {
                display: block;
                font-size: 12px;
                font-weight: 600;
                color: #24364a;
                margin-bottom: 6px;
            }
            .kspj-input-wrap {
                position: relative;
                display: flex;
                align-items: center;
            }
            .kspj-input-icon {
                position: absolute;
                left: 13px;
                color: #738194;
                pointer-events: none;
                display: flex;
                align-items: center;
            }
            .kspj-input {
                width: 100%;
                background: #f9fbfd;
                border: 1px solid #d5dfe9;
                border-radius: 7px;
                padding: 10.5px 14px 10.5px 40px;
                font-size: 13px;
                color: #24364a;
                box-shadow: inset 0 2px 4px rgba(30, 58, 95, 0.05);
                transition: border-color 150ms ease, background-color 150ms ease, box-shadow 150ms ease;
            }
            .kspj-input:focus {
                background: #ffffff;
                border-color: #759ccc;
                outline: none;
                box-shadow:
                    inset 0 1px 2px rgba(30, 58, 95, 0.03),
                    0 0 0 3px rgba(117, 156, 204, 0.22);
            }
            .kspj-input.border-red-400 {
                border-color: #e11d48;
            }
            .kspj-input-pw {
                padding-right: 42px;
            }
            .kspj-pw-toggle {
                position: absolute;
                right: 9px;
                background: transparent;
                border: 0;
                color: #738194;
                padding: 5px;
                border-radius: 6px;
                cursor: pointer;
                display: flex;
                align-items: center;
                transition: color 150ms ease, background-color 150ms ease;
            }
            .kspj-pw-toggle:hover {
                color: #1e3a5f;
                background: #f0f4f8;
            }
            .kspj-submit {
                width: 100%;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                background: linear-gradient(180deg, #274873 0%, #1e3a5f 100%);
                color: #ffffff;
                border: 0;
                border-radius: 8px;
                padding: 12px 18px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.22),
                    0 3px 0 #132742,
                    0 12px 24px -8px rgba(30, 58, 95, 0.42);
                transition: transform 140ms ease, box-shadow 140ms ease, filter 140ms ease;
            }
            .kspj-submit:hover {
                filter: brightness(1.06);
                transform: translateY(-1px);
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.25),
                    0 4px 0 #132742,
                    0 16px 28px -8px rgba(30, 58, 95, 0.48);
            }
            .kspj-submit:active {
                transform: translateY(2px);
                box-shadow:
                    inset 0 1px 0 rgba(255, 255, 255, 0.14),
                    0 1px 0 #132742,
                    0 4px 10px -4px rgba(30, 58, 95, 0.35);
            }
            .kspj-card-note {
                margin-top: 20px;
                padding-top: 14px;
                border-top: 1px solid #edf1f5;
                text-align: center;
                font-size: 11px;
                line-height: 1.65;
                color: #738194;
            }

            /* Full-Width Process Strip (SIMBEBAS pattern) */
            .kspj-process-strip {
                grid-column: 1 / -1;
                border-top: 1px solid #e2e8ee;
                padding-top: 26px;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 32px;
            }
            .kspj-process-item {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                transition: transform 200ms ease;
            }
            .kspj-process-item:hover {
                transform: translateY(-2px);
            }
            .kspj-process-num {
                width: 30px;
                height: 30px;
                border-radius: 8px;
                background: linear-gradient(180deg, #ffffff 0%, #edf3f0 100%);
                border: 1px solid #d1e0d8;
                box-shadow: 0 2px 0 #c9dad1, 0 6px 14px -4px rgba(30, 58, 95, 0.1);
                font-size: 11px;
                font-weight: 700;
                font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
                color: #366c57;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                transition: transform 200ms ease, box-shadow 200ms ease;
            }
            .kspj-process-item:hover .kspj-process-num {
                transform: translateY(-1px);
                box-shadow: 0 3px 0 #c9dad1, 0 10px 18px -4px rgba(30, 58, 95, 0.16);
            }
            .kspj-process-item strong {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: #1e3a5f;
                margin-bottom: 3px;
            }
            .kspj-process-item p {
                margin: 0;
                font-size: 12px;
                line-height: 1.6;
                color: #68788a;
            }

            /* Public Footer */
            .kspj-footer {
                width: 100%;
                max-width: 1184px;
                margin: 0 auto;
                padding: 16px 32px 24px;
                border-top: 1px solid #e2e8ee;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                font-size: 11px;
                color: #738194;
            }

            @media screen {
                .kspj-portal .kspj-input {
                    min-height: 46px;
                    border-radius: 10px;
                    font-size: 15px;
                    padding-right: 46px;
                }
                .kspj-portal .kspj-pw-toggle {
                    width: 40px;
                    height: 40px;
                    right: 3px;
                    justify-content: center;
                    color: #475e78;
                }
                .kspj-portal .kspj-submit { min-height: 46px; font-size: 15px; border-radius: 10px; }
                .kspj-portal :is(button, a, input):focus-visible { outline: 3px solid #2563eb; outline-offset: 2px; }
            }
            @media screen and (max-width: 639px) {
                .kspj-portal .kspj-input { font-size: 16px; }
                .kspj-portal .kspj-main { padding: 20px 14px; gap: 22px; }
                .kspj-portal .kspj-auth-card { padding: 22px 18px; }
                .kspj-portal .kspj-hero-title { font-size: clamp(24px, 7vw, 32px); }
            }
            @media (max-width: 900px) {
                .kspj-header { padding: 20px 20px 0; }
                .kspj-status-pill { display: none; }
                .kspj-main {
                    grid-template-columns: 1fr;
                    padding: 28px 20px;
                    gap: 32px;
                }
                .kspj-card-col { justify-content: center; }
                .kspj-auth-card { max-width: 100%; padding: 28px 22px 24px; }
                .kspj-process-strip {
                    grid-template-columns: 1fr;
                    gap: 18px;
                    padding-top: 22px;
                }
                .kspj-footer {
                    padding: 16px 20px 22px;
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>

        <div class="kspj-portal">
            @includeIf('auth.themes.' . config('app.login_theme', 'natal'))
            <header class="kspj-header">
                <div class="kspj-brand">
                    @if (config('app.login_theme', 'natal') === 'natal')
                        @include('auth.themes.christmas-bow')
                    @endif
                    <div class="kspj-emblems">
                        <img src="{{ asset('images/logo-puncak-jaya.png') }}" alt="Logo Kabupaten Puncak Jaya">
                        <span class="kspj-emblems-sep" aria-hidden="true"></span>
                        <img src="{{ asset('images/logo-inspektorat.png') }}" alt="Logo Inspektorat Anggaraksa Dharma">
                    </div>
                    <div>
                        <div class="kspj-brand-name">KawalSPJ</div>
                        <div class="kspj-brand-sub">Inspektorat Daerah Kabupaten Puncak Jaya</div>
                    </div>
                </div>

                <div class="kspj-header-actions">
                    <span class="kspj-status-pill">
                        <span class="kspj-status-dot" aria-hidden="true"></span>
                        Sistem Reviu SPJ OPD &middot; TA {{ date('Y') }}
                    </span>
                    <button type="button" class="kspj-info-trigger" onclick="document.getElementById('spjAnnouncement')?.showModal()">
                        Info Pembaruan
                    </button>
                </div>
            </header>

            <main class="kspj-main">
                <section aria-label="Ringkasan aplikasi KawalSPJ">
                    <div class="kspj-kicker">Portal Pengawasan &amp; Reviu SPJ</div>
                    <h1 class="kspj-hero-title">Dokumen tertata.<br><em>Reviu lebih terarah.</em></h1>
                    <p class="kspj-hero-lead">
                        Kelola pertanggungjawaban belanja, pantau kelengkapan bukti per SP2D, dan ajukan rekomendasi penagihan OPD secara transparan dan terintegrasi.
                    </p>
                    <div class="kspj-meta-row">
                        <div class="kspj-meta-item">
                            <strong>Berbasis SP2D</strong>
                            <span>Tracking bukti per akun belanja</span>
                        </div>
                        <div class="kspj-meta-item">
                            <strong>Rekomendasi Digital</strong>
                            <span>Register &amp; QR verifikasi resmi</span>
                        </div>
                    </div>
                </section>

                <section class="kspj-card-col" aria-label="Masuk ke aplikasi">
                    <div class="kspj-auth-card" id="kspjAuthCard">
                        <div class="kspj-card-eyebrow">Akses Portal Instansi</div>
                        {{ $slot }}
                        <p class="kspj-card-note">
                            Gunakan akun resmi yang terdaftar pada instansi Anda.<br>
                            Inspektorat Daerah Kabupaten Puncak Jaya
                        </p>
                    </div>
                </section>

                <section class="kspj-process-strip" aria-label="Alur penggunaan KawalSPJ">
                    <div class="kspj-process-item">
                        <span class="kspj-process-num">01</span>
                        <div>
                            <strong>Unggah Bukti SPJ</strong>
                            <p>OPD melengkapi bukti pertanggungjawaban belanja sesuai data pencairan SP2D.</p>
                        </div>
                    </div>
                    <div class="kspj-process-item">
                        <span class="kspj-process-num">02</span>
                        <div>
                            <strong>Reviu Berjenjang</strong>
                            <p>Irban memverifikasi kelengkapan dokumen dan memantau capaian kumulatif.</p>
                        </div>
                    </div>
                    <div class="kspj-process-item">
                        <span class="kspj-process-num">03</span>
                        <div>
                            <strong>Terbit Rekomendasi</strong>
                            <p>Inspektur menelaah dan menerbitkan surat rekomendasi penagihan resmi.</p>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="kspj-footer">
                <span>&copy; {{ date('Y') }} Inspektorat Daerah Kabupaten Puncak Jaya</span>
                <span>KawalSPJ &middot; Sistem Pengawasan &amp; Reviu SPJ OPD</span>
            </footer>
        </div>
        <script>
            (() => {
                const card = document.getElementById('kspjAuthCard');
                if (!card || window.matchMedia('(prefers-reduced-motion: reduce)').matches || window.matchMedia('(pointer: coarse)').matches) {
                    return;
                }
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width;
                    const y = (e.clientY - rect.top) / rect.height;
                    const rotateY = (x - 0.5) * 6;
                    const rotateX = (0.5 - y) * 6;
                    card.style.setProperty('--mx', `${(x * 100).toFixed(1)}%`);
                    card.style.setProperty('--my', `${(y * 100).toFixed(1)}%`);
                    card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateY(-2px)`;
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });
            })();
        </script>
        @else
        <div class="min-h-screen flex">
            <!-- Left branding panel -->
            <div class="hidden lg:flex lg:w-1/2 bg-brand-900 relative overflow-hidden flex-col justify-between p-12">
                <!-- Background photo -->
                <img src="{{ asset('images/login-bg.jpg') }}" alt="" aria-hidden="true"
                    class="absolute inset-0 w-full h-full object-cover">
                <!-- Color overlay -->
                <div class="absolute inset-0 bg-gradient-to-br from-brand-950/95 via-brand-900/90 to-brand-800/80"></div>
                <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-brand-950/70 to-transparent"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-puncak-jaya.png') }}" alt="Logo Kabupaten Puncak Jaya" class="w-12 h-12 shrink-0 object-contain">
                        <img src="{{ asset('images/logo-inspektorat.png') }}" alt="Logo Inspektorat Anggaraksa Dharma" class="w-12 h-12 shrink-0 object-contain">
                        <span class="text-white font-bold text-xl tracking-tight">KawalSPJ</span>
                    </div>
                    <div class="mt-16">
                        <div class="w-10 h-1 bg-gold-400 rounded-full mb-5"></div>
                        <h1 class="text-4xl font-bold text-white leading-tight">Sistem Reviu<br>SPJ Inspektorat</h1>
                        <p class="mt-4 text-brand-200 text-base leading-relaxed max-w-sm">Sistem Pengawasan dan Reviu Dokumen Pertanggungjawaban Belanja OPD.</p>
                    </div>
                    <div class="mt-12 grid grid-cols-1 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-brand-200 text-sm">Upload & tracking dokumen SPJ</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-brand-200 text-sm">Reviu terstruktur berbasis panduan</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/10 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-gold-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <span class="text-brand-200 text-sm">Laporan temuan otomatis & ekspor</span>
                        </div>
                    </div>
                </div>
                <p class="text-brand-300 text-xs relative z-10">&copy; {{ date('Y') }} Inspektorat Puncak Jaya. Hak cipta dilindungi.</p>
            </div>

            <!-- Right form panel -->
            <div class="flex-1 flex items-center justify-center px-6 py-12 bg-slate-50">
                <div class="w-full max-w-md">
                    <!-- Mobile logo -->
                    <div class="lg:hidden flex items-center gap-2.5 mb-10">
                        <img src="{{ asset('images/logo-puncak-jaya.png') }}" alt="Logo Kabupaten Puncak Jaya" class="w-10 h-10 shrink-0 object-contain">
                        <img src="{{ asset('images/logo-inspektorat.png') }}" alt="Logo Inspektorat Anggaraksa Dharma" class="w-10 h-10 shrink-0 object-contain">
                        <span class="font-bold text-base text-slate-900">SPJ <span class="text-brand-700">OPD</span></span>
                    </div>

                    <div class="bg-white rounded-3xl shadow-card-lg border border-slate-100 px-8 py-10">
                        {{ $slot }}
                    </div>

                    <p class="text-center text-xs text-slate-400 mt-6">&copy; {{ date('Y') }} Inspektorat Puncak Jaya</p>
                </div>
            </div>
        </div>
        @endif
    </body>
</html>
