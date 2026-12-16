{{--
    Tema Musiman Halaman Login: NATAL
    ------------------------------------------------------------------
    File ini bersifat plug-and-play (overlay & aksen CSS saja) tanpa
    mengubah struktur halaman login default di layouts/guest.blade.php.

    Untuk mengganti tema di masa depan:
    1. Buat file baru di resources/views/auth/themes/<nama_tema>.blade.php
    2. Ubah LOGIN_THEME=<nama_tema> di .env (atau LOGIN_THEME=none untuk default)
--}}

<style>
    /* Aksen latar Natal lembut tanpa mengubah layout default */
    .kspj-portal {
        position: relative;
        background:
            radial-gradient(ellipse 75% 45% at 50% -5%, rgba(22, 83, 58, 0.14) 0%, rgba(248, 250, 252, 0) 65%),
            radial-gradient(ellipse 50% 35% at 0% 100%, rgba(185, 28, 28, 0.08) 0%, rgba(248, 250, 252, 0) 70%),
            radial-gradient(ellipse 50% 35% at 100% 100%, rgba(22, 83, 58, 0.09) 0%, rgba(248, 250, 252, 0) 70%),
            #f8faf9 !important;
    }

    /* Pastikan konten utama selalu di atas ornamen latar */
    .kspj-header,
    .kspj-main,
    .kspj-footer {
        position: relative;
        z-index: 5;
    }

    /* Ornamen Sudut Daun Cemara & Holly Simetris Kiri & Kanan */
    .xmas-corner-garland {
        position: fixed;
        top: 0;
        width: 150px;
        height: 150px;
        pointer-events: none;
        z-index: 35;
        opacity: 0.9;
    }
    .xmas-corner-left { left: 0; }
    .xmas-corner-right { right: 0; transform: scaleX(-1); }

    /* Salju Turun Lembut (Pure CSS, ringan & tidak mengganggu klik) */
    .xmas-snow-layer {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 30;
        overflow: hidden;
    }
    @keyframes xmasSnowFall {
        0% {
            transform: translate3d(0, -10vh, 0) rotate(0deg);
            opacity: 0;
        }
        12% { opacity: 0.75; }
        88% { opacity: 0.65; }
        100% {
            transform: translate3d(24px, 108vh, 0) rotate(360deg);
            opacity: 0;
        }
    }
    .xmas-flake {
        position: absolute;
        top: -24px;
        color: #cbd5e1;
        text-shadow: 0 0 6px rgba(255, 255, 255, 0.9);
        user-select: none;
        animation: xmasSnowFall linear infinite;
    }

    /* Siluet Bukit Salju & Pohon Cemara Simetris di Bawah Layar */
    .xmas-bottom-scene {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        height: 92px;
        pointer-events: none;
        z-index: 1;
        overflow: hidden;
    }
    .xmas-bottom-scene svg {
        width: 100%;
        height: 100%;
        display: block;
    }

    @media (max-width: 1320px) {
        .xmas-corner-garland { width: 52px; height: 52px; opacity: 0.75; }
    }
    @media (max-width: 768px) {
        .xmas-corner-garland { width: 36px; height: 36px; }
        .xmas-bottom-scene { height: 56px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .xmas-flake { animation: none !important; }
    }
</style>

{{-- Ornamen Sudut Cemara & Holly Simetris Kiri & Kanan --}}
<svg class="xmas-corner-garland xmas-corner-left" viewBox="0 0 150 150" fill="none" aria-hidden="true">
    <path d="M0 0 C40 6 72 20 96 42 C68 42 40 34 18 18 Z" fill="#16533a" opacity="0.85"/>
    <path d="M0 0 C6 40 20 72 42 96 C42 68 34 40 18 18 Z" fill="#1e6b4b" opacity="0.85"/>
    <path d="M6 6 C32 22 52 44 64 68 C44 54 24 34 6 6 Z" fill="#2d7a58" opacity="0.8"/>
    <circle cx="24" cy="24" r="5" fill="#dc2626"/>
    <circle cx="34" cy="20" r="4" fill="#ef4444"/>
    <circle cx="20" cy="34" r="4" fill="#b91c1c"/>
    <circle cx="52" cy="30" r="3" fill="#f5d88e"/>
    <circle cx="30" cy="52" r="3" fill="#f5d88e"/>
</svg>
<svg class="xmas-corner-garland xmas-corner-right" viewBox="0 0 150 150" fill="none" aria-hidden="true">
    <path d="M0 0 C40 6 72 20 96 42 C68 42 40 34 18 18 Z" fill="#16533a" opacity="0.85"/>
    <path d="M0 0 C6 40 20 72 42 96 C42 68 34 40 18 18 Z" fill="#1e6b4b" opacity="0.85"/>
    <path d="M6 6 C32 22 52 44 64 68 C44 54 24 34 6 6 Z" fill="#2d7a58" opacity="0.8"/>
    <circle cx="24" cy="24" r="5" fill="#dc2626"/>
    <circle cx="34" cy="20" r="4" fill="#ef4444"/>
    <circle cx="20" cy="34" r="4" fill="#b91c1c"/>
    <circle cx="52" cy="30" r="3" fill="#f5d88e"/>
    <circle cx="30" cy="52" r="3" fill="#f5d88e"/>
</svg>

{{-- 3. Salju Turun Lembut --}}
<div class="xmas-snow-layer" aria-hidden="true">
    <span class="xmas-flake" style="left: 6%; font-size: 13px; animation-duration: 13s; animation-delay: 0s;">&#10052;</span>
    <span class="xmas-flake" style="left: 16%; font-size: 10px; animation-duration: 16s; animation-delay: 3s;">&#10053;</span>
    <span class="xmas-flake" style="left: 28%; font-size: 14px; animation-duration: 14s; animation-delay: 1.5s;">&#10052;</span>
    <span class="xmas-flake" style="left: 42%; font-size: 11px; animation-duration: 17s; animation-delay: 5s;">&#10054;</span>
    <span class="xmas-flake" style="left: 58%; font-size: 12px; animation-duration: 15s; animation-delay: 2s;">&#10052;</span>
    <span class="xmas-flake" style="left: 72%; font-size: 14px; animation-duration: 13.5s; animation-delay: 4s;">&#10053;</span>
    <span class="xmas-flake" style="left: 84%; font-size: 10px; animation-duration: 16.5s; animation-delay: 1s;">&#10052;</span>
    <span class="xmas-flake" style="left: 94%; font-size: 13px; animation-duration: 14.5s; animation-delay: 3.5s;">&#10054;</span>
</div>

{{-- 4. Siluet Bukit Salju & Pohon Natal Simetris di Bagian Bawah --}}
<div class="xmas-bottom-scene" aria-hidden="true">
    <svg viewBox="0 0 1440 92" preserveAspectRatio="none" fill="none">
        <path d="M0 92 L0 58 Q180 28 360 54 T720 48 T1080 54 T1440 58 L1440 92 Z" fill="#e6f0eb" opacity="0.72"/>
        <path d="M0 92 L0 70 Q240 48 480 68 T960 68 T1440 70 L1440 92 Z" fill="#ffffff" opacity="0.88"/>
        {{-- Pohon Cemara Kiri --}}
        <polygon points="70,18 52,58 88,58" fill="#16533a" opacity="0.22"/>
        <polygon points="70,34 46,74 94,74" fill="#16533a" opacity="0.26"/>
        <polygon points="116,32 102,64 130,64" fill="#1e6b4b" opacity="0.2"/>
        {{-- Pohon Cemara Kanan (Simetris) --}}
        <polygon points="1370,18 1352,58 1388,58" fill="#16533a" opacity="0.22"/>
        <polygon points="1370,34 1346,74 1394,74" fill="#16533a" opacity="0.26"/>
        <polygon points="1324,32 1310,64 1338,64" fill="#1e6b4b" opacity="0.2"/>
    </svg>
</div>
