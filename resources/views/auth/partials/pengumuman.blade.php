@php($announcement = $previewContent ?? \App\Models\AppSetting::loginAnnouncement())
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">

<style>
    @keyframes spjDialogIn {
        from {
            opacity: 0;
            transform: translateY(14px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    @keyframes spjTwinkle {
        0%, 100% { opacity: 0.45; transform: scale(0.92); }
        50% { opacity: 1; transform: scale(1.08); }
    }
    .spj-announcement {
        width: min(640px, calc(100% - 32px));
        max-height: calc(100dvh - 36px);
        padding: 0;
        border: 1.5px solid #d4b06a;
        border-radius: 20px;
        background: #fffdf9;
        color: #1f2e28;
        box-shadow:
            0 0 0 4px rgba(212, 176, 106, 0.16),
            0 24px 64px -16px rgba(15, 28, 22, 0.55);
        overflow: auto;
        margin: auto;
        font-family: var(--app-font);
    }
    .spj-announcement[open] {
        animation: spjDialogIn 320ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .spj-announcement::backdrop {
        background: rgba(12, 24, 19, 0.62);
        backdrop-filter: blur(5px);
    }
    .spj-announcement *, .spj-announcement *::before, .spj-announcement *::after {
        box-sizing: border-box;
    }

    /* Symmetrical festive top ribbon */
    .spj-announcement-top {
        height: 5px;
        background: linear-gradient(90deg, #8b1e24 0%, #c89d4c 25%, #16533a 50%, #c89d4c 75%, #8b1e24 100%);
    }

    /* Symmetrical Christmas Hero Header */
    .spj-announcement-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 32px 24px;
        text-align: center;
        background:
            radial-gradient(circle at 50% 0%, rgba(236, 197, 114, 0.22) 0%, rgba(236, 197, 114, 0) 62%),
            linear-gradient(180deg, #103325 0%, #174532 58%, #1d513b 100%);
        color: #ffffff;
        border-bottom: 2px solid #d4b06a;
    }

    /* Mirrored hanging ornaments (left & right symmetrical) */
    .spj-ornament-side {
        position: absolute;
        top: 0;
        width: 52px;
        pointer-events: none;
        opacity: 0.92;
    }
    .spj-ornament-left {
        left: 22px;
    }
    .spj-ornament-right {
        right: 22px;
        transform: scaleX(-1);
    }

    .spj-snow-star {
        position: absolute;
        color: #f5d88e;
        pointer-events: none;
        font-size: 11px;
        animation: spjTwinkle 3.2s ease-in-out infinite;
    }
    .spj-snow-star.s1 { top: 52px; left: 86px; animation-delay: 0s; }
    .spj-snow-star.s2 { top: 52px; right: 86px; animation-delay: 0s; }
    .spj-snow-star.s3 { bottom: 26px; left: 48px; font-size: 9px; animation-delay: 1.4s; }
    .spj-snow-star.s4 { bottom: 26px; right: 48px; font-size: 9px; animation-delay: 1.4s; }

    .spj-announcement-close {
        position: absolute;
        right: 16px;
        top: 16px;
        z-index: 5;
        display: grid;
        place-items: center;
        width: 30px;
        height: 30px;
        border: 1px solid rgba(245, 216, 142, 0.35);
        border-radius: 9999px;
        background: rgba(16, 51, 37, 0.55);
        color: #f5d88e;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }
    .spj-announcement-close:hover {
        background: #991b1b;
        border-color: #f5d88e;
        color: #ffffff;
    }

    .spj-xmas-crest {
        display: flex;
        justify-content: center;
        margin-bottom: 6px;
    }
    .spj-xmas-calligraphy {
        margin: 0;
        font-family: 'Great Vibes', cursive;
        font-size: clamp(32px, 6vw, 44px);
        font-weight: 400;
        line-height: 1.15;
        letter-spacing: 0.4px;
        color: #f8dfa0;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.32);
    }
    .spj-xmas-wish {
        margin: 6px auto 0;
        max-width: 440px;
        font-size: 12px;
        line-height: 1.55;
        color: #d7e8df;
    }

    .spj-gold-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 16px auto 14px;
        max-width: 260px;
    }
    .spj-gold-divider::before,
    .spj-gold-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(245, 216, 142, 0.65), transparent);
    }
    .spj-gold-divider span {
        color: #f5d88e;
        font-size: 11px;
        line-height: 1;
    }

    .spj-announcement-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 9999px;
        background: rgba(153, 27, 27, 0.72);
        border: 1px solid rgba(245, 216, 142, 0.42);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.4px;
        text-transform: uppercase;
        color: #fdf1d0;
    }
    .spj-announcement-hero h2 {
        margin: 10px auto 4px;
        font-size: 18px;
        line-height: 1.3;
        font-weight: 700;
        letter-spacing: -0.3px;
        color: #ffffff;
    }
    .spj-announcement-sub {
        margin: 0;
        font-size: 11.5px;
        color: #c2ddd0;
    }

    /* Symmetrical Body */
    .spj-announcement-body {
        padding: 22px 28px 20px;
        background: #fffdf9;
        text-align: center;
    }
    .spj-announcement-intro {
        margin: 0 auto 18px;
        max-width: 500px;
        font-size: 12.5px;
        line-height: 1.65;
        color: #4a5d55;
    }
    .spj-announcement-intro strong {
        color: #164431;
        font-weight: 700;
    }

    /* Symmetrical 3-Column Card Grid */
    .spj-update-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .spj-update-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 16px 12px 14px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e6decb;
        box-shadow: 0 4px 14px -8px rgba(16, 51, 37, 0.14);
    }
    .spj-update-num {
        width: 30px;
        height: 30px;
        border-radius: 9999px;
        background: linear-gradient(180deg, #b91c1c 0%, #8b1e24 100%);
        border: 2px solid #e8c77b;
        color: #fff9ec;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
        box-shadow: 0 3px 8px -2px rgba(139, 30, 36, 0.35);
    }
    .spj-update-card strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.35;
        color: #143a2b;
        margin-bottom: 6px;
    }
    .spj-update-card span {
        display: block;
        font-size: 11.5px;
        line-height: 1.55;
        color: #5b6d66;
    }

    .spj-announcement-note {
        margin: 16px auto 0;
        max-width: 480px;
        font-size: 11.5px;
        line-height: 1.6;
        color: #6b7d76;
    }

    /* Symmetrical Footer */
    .spj-announcement-footer {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 16px 28px 20px;
        background: #f8f4ea;
        border-top: 1px solid #e8dfc9;
        text-align: center;
    }
    .spj-announcement-dismiss {
        min-width: 220px;
        padding: 10px 24px;
        border: 1px solid #e5c271;
        border-radius: 9999px;
        background: linear-gradient(180deg, #b91c1c 0%, #8b1e24 100%);
        color: #ffffff;
        font: inherit;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.2px;
        cursor: pointer;
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.25),
            0 6px 16px -6px rgba(139, 30, 36, 0.45);
        transition: transform 140ms ease, box-shadow 140ms ease, filter 140ms ease;
    }
    .spj-announcement-dismiss:hover {
        filter: brightness(1.07);
        transform: translateY(-1px);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.3),
            0 10px 20px -6px rgba(139, 30, 36, 0.52);
    }
    .spj-announcement-dismiss:active {
        transform: translateY(1px);
    }
    .spj-announcement-sign {
        font-size: 11px;
        font-weight: 600;
        color: #6b7a73;
    }
    .spj-announcement button:focus-visible {
        outline: 2px solid #d4b06a;
        outline-offset: 3px;
    }
    body:has(.spj-announcement[open]) {
        overflow: hidden;
    }

    @media (max-width: 600px) {
        .spj-announcement { border-radius: 16px; }
        .spj-announcement-hero { padding: 24px 18px 20px; }
        .spj-ornament-side { width: 38px; opacity: 0.7; }
        .spj-ornament-left { left: 10px; }
        .spj-ornament-right { right: 10px; }
        .spj-snow-star { display: none; }
        .spj-announcement-body { padding: 18px 18px 16px; }
        .spj-update-grid { grid-template-columns: 1fr; }
        .spj-announcement-footer { padding: 14px 18px 18px; }
        .spj-announcement-dismiss { width: 100%; }
    }
</style>

<dialog id="spjAnnouncement" class="spj-announcement" aria-labelledby="spjAnnouncementTitle" aria-describedby="spjAnnouncementSummary">
    <div class="spj-announcement-top" aria-hidden="true"></div>

    <header class="spj-announcement-hero">
        {{-- Ornamen Bola Natal Gantung Simetris Kiri & Kanan --}}
        <svg class="spj-ornament-side spj-ornament-left" viewBox="0 0 52 104" fill="none" aria-hidden="true">
            <line x1="16" y1="0" x2="16" y2="38" stroke="#e8c77b" stroke-width="1.4"/>
            <rect x="12.5" y="37" width="7" height="4" rx="1" fill="#e8c77b"/>
            <circle cx="16" cy="51" r="11" fill="#b91c1c" stroke="#f5d88e" stroke-width="1.4"/>
            <path d="M9 48C13 51 19 51 23 48" stroke="#f5d88e" stroke-width="1.2" stroke-linecap="round"/>
            <circle cx="12.5" cy="46.5" r="2" fill="rgba(255,255,255,0.35)"/>

            <line x1="38" y1="0" x2="38" y2="20" stroke="#e8c77b" stroke-width="1.2"/>
            <rect x="35" y="19" width="6" height="3.5" rx="1" fill="#e8c77b"/>
            <circle cx="38" cy="30" r="8" fill="#d97706" stroke="#f5d88e" stroke-width="1.2"/>
            <circle cx="35.5" cy="27" r="1.5" fill="rgba(255,255,255,0.4)"/>
        </svg>
        <svg class="spj-ornament-side spj-ornament-right" viewBox="0 0 52 104" fill="none" aria-hidden="true">
            <line x1="16" y1="0" x2="16" y2="38" stroke="#e8c77b" stroke-width="1.4"/>
            <rect x="12.5" y="37" width="7" height="4" rx="1" fill="#e8c77b"/>
            <circle cx="16" cy="51" r="11" fill="#b91c1c" stroke="#f5d88e" stroke-width="1.4"/>
            <path d="M9 48C13 51 19 51 23 48" stroke="#f5d88e" stroke-width="1.2" stroke-linecap="round"/>
            <circle cx="12.5" cy="46.5" r="2" fill="rgba(255,255,255,0.35)"/>

            <line x1="38" y1="0" x2="38" y2="20" stroke="#e8c77b" stroke-width="1.2"/>
            <rect x="35" y="19" width="6" height="3.5" rx="1" fill="#e8c77b"/>
            <circle cx="38" cy="30" r="8" fill="#d97706" stroke="#f5d88e" stroke-width="1.2"/>
            <circle cx="35.5" cy="27" r="1.5" fill="rgba(255,255,255,0.4)"/>
        </svg>

        <span class="spj-snow-star s1" aria-hidden="true">&#10022;</span>
        <span class="spj-snow-star s2" aria-hidden="true">&#10022;</span>
        <span class="spj-snow-star s3" aria-hidden="true">&#10052;</span>
        <span class="spj-snow-star s4" aria-hidden="true">&#10052;</span>

        <button type="button" class="spj-announcement-close" aria-label="Tutup pengumuman" data-close-announcement autofocus>&times;</button>

        {{-- Crest Daun Holly & Bintang Natal Simetris di Tengah --}}
        <div class="spj-xmas-crest" aria-hidden="true">
            <svg width="84" height="30" viewBox="0 0 84 30" fill="none">
                <path d="M36 16C28 10 18 10 10 16C18 22 28 22 36 16Z" fill="#2e7d57" stroke="#f5d88e" stroke-width="1"/>
                <path d="M48 16C56 10 66 10 74 16C66 22 56 22 48 16Z" fill="#2e7d57" stroke="#f5d88e" stroke-width="1"/>
                <path d="M42 3L44.6 10.2L52 10.8L46.2 15.5L48 23L42 18.8L36 23L37.8 15.5L32 10.8L39.4 10.2L42 3Z" fill="#f5d88e"/>
                <circle cx="36" cy="18" r="2.6" fill="#dc2626"/>
                <circle cx="48" cy="18" r="2.6" fill="#dc2626"/>
                <circle cx="42" cy="21" r="2.6" fill="#ef4444"/>
            </svg>
        </div>

        <p class="spj-xmas-calligraphy" data-announcement-field="salam">{{ $announcement['salam'] }}</p>
        <p class="spj-xmas-wish" data-announcement-field="pesan_pembuka">
            {{ $announcement['pesan_pembuka'] }}
        </p>

        <div class="spj-gold-divider" aria-hidden="true"><span>&#10022;</span></div>

        <div class="spj-announcement-eyebrow" data-announcement-field="label_pengumuman">{{ $announcement['label_pengumuman'] }}</div>
        <h2 id="spjAnnouncementTitle" data-announcement-field="judul_utama">{{ $announcement['judul_utama'] }}</h2>
        <p class="spj-announcement-sub" data-announcement-field="keterangan_instansi">{{ str_replace('{tahun}', date('Y'), $announcement['keterangan_instansi']) }}</p>
    </header>

    <div class="spj-announcement-body">
        <p id="spjAnnouncementSummary" class="spj-announcement-intro" data-announcement-field="pengantar">
            {!! preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', e($announcement['pengantar'])) !!}
        </p>

        <ul class="spj-update-grid">
            <li class="spj-update-card">
                <span class="spj-update-num">01</span>
                <strong data-announcement-field="judul_kartu_1">{{ $announcement['judul_kartu_1'] }}</strong>
                <span data-announcement-field="isi_kartu_1">{{ $announcement['isi_kartu_1'] }}</span>
            </li>
            <li class="spj-update-card">
                <span class="spj-update-num">02</span>
                <strong data-announcement-field="judul_kartu_2">{{ $announcement['judul_kartu_2'] }}</strong>
                <span data-announcement-field="isi_kartu_2">{{ $announcement['isi_kartu_2'] }}</span>
            </li>
            <li class="spj-update-card">
                <span class="spj-update-num">03</span>
                <strong data-announcement-field="judul_kartu_3">{{ $announcement['judul_kartu_3'] }}</strong>
                <span data-announcement-field="isi_kartu_3">{{ $announcement['isi_kartu_3'] }}</span>
            </li>
        </ul>

        <p class="spj-announcement-note" data-announcement-field="catatan">
            {{ $announcement['catatan'] }}
        </p>
    </div>

    <footer class="spj-announcement-footer">
        <button type="button" class="spj-announcement-dismiss" data-close-announcement data-announcement-field="teks_tombol">{{ $announcement['teks_tombol'] }}</button>
        <span class="spj-announcement-sign" data-announcement-field="penanda_pengirim">{{ $announcement['penanda_pengirim'] }}</span>
    </footer>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('spjAnnouncement');
        const openAnnouncement = () => {
            if (!dialog.open) dialog.showModal();
        };
        dialog.querySelectorAll('[data-close-announcement]').forEach(button => {
            button.addEventListener('click', () => dialog.close());
        });
        @isset($previewContent)
        document.getElementById('preview-announcement').addEventListener('click', () => {
            const form = document.getElementById('announcement-editor');
            dialog.querySelectorAll('[data-announcement-field]').forEach(node => {
                const key = node.dataset.announcementField;
                const value = form.elements.namedItem(key).value.trim();
                node.textContent = key === 'keterangan_instansi' ? value.replaceAll('{tahun}', "{{ date('Y') }}") : value;
                if (key === 'pengantar') {
                    node.replaceChildren();
                    value.split(/\*\*(.+?)\*\*/gs).forEach((part, index) => {
                        const child = index % 2 ? document.createElement('strong') : document.createTextNode('');
                        child.textContent = part;
                        node.append(child);
                    });
                }
            });
            openAnnouncement();
        });
        @else
        dialog.addEventListener('close', () => document.getElementById('email')?.focus());
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', openAnnouncement, { once: true });
        } else {
            openAnnouncement();
        }
        window.addEventListener('pageshow', event => {
            if (event.persisted) openAnnouncement();
        });
        @endisset
    })();
</script>
