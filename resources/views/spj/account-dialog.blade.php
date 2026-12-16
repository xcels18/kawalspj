<dialog class="account-dialog" aria-labelledby="account-heading" aria-describedby="account-category"
    x-effect="if (open && !$el.open) { $el.showModal(); $refs.accountBody.scrollTop = 0 } else if (!open && $el.open) { $el.close() }"
    @cancel.prevent="closeModal()" @click.self="closeModal()">
    <div class="account-frame">
        <header class="account-heading">
            <div>
                <div class="account-context">
                    <span>Rincian akun belanja</span>
                    <span id="account-category" :style="statusHeaderBadgeStyle(data?.status)"
                        x-text="data?.status_label || (loading ? 'Memuat…' : 'Tidak tersedia')"></span>
                </div>
                <h2 id="account-heading" x-text="data?.opd_nama || (loading ? 'Memuat data OPD…' : 'Rincian tidak tersedia')"></h2>
            </div>
            <button type="button" autofocus @click="closeModal()" aria-label="Tutup rincian">
                <svg width="20" height="20" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M6 18 18 6"/></svg>
            </button>
        </header>
        <div x-ref="accountBody" class="account-content" :aria-busy="loading">
            <template x-if="loading">
                <p class="account-message" role="status">Memuat rincian akun belanja…</p>
            </template>
            <template x-if="!loading && error">
                <p class="account-message" role="alert" x-text="error"></p>
            </template>
            <template x-if="!loading && !error && data">
                <div>
                    <dl class="account-summary">
                        <div>
                            <dt>Jumlah akun</dt>
                            <dd><strong x-text="data.total_akun"></strong> dalam <span x-text="data.total_sp2d"></span> SP2D</dd>
                        </div>
                        <div>
                            <dt>Nilai akun kategori ini</dt>
                            <dd><strong x-text="formatRupiah(data.total_nilai_akun)"></strong></dd>
                        </div>
                        <div>
                            <dt>Nilai penuh SP2D terkait</dt>
                            <dd><strong x-text="formatRupiah(data.total_nilai_sp2d)"></strong></dd>
                        </div>
                    </dl>
                    <template x-if="!data.groups.length">
                        <p class="account-message">Tidak ada akun belanja pada kategori ini.</p>
                    </template>
                    <template x-for="(group, gIdx) in data.groups" :key="gIdx">
                        <section class="account-group">
                            <header>
                                <span class="account-index" x-text="gIdx + 1"></span>
                                <div>
                                    <a :href="group.review_url" title="Buka reviu SP2D">
                                        <span x-text="group.nomor_sp2d"></span>
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg>
                                    </a>
                                    <p x-text="group.tanggal"></p>
                                </div>
                                <div class="account-document-value">
                                    Nilai SP2D
                                    <strong x-text="formatRupiah(group.nilai_sp2d)"></strong>
                                </div>
                            </header>
                            <table :aria-label="'Akun belanja SP2D ' + group.nomor_sp2d">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Kode belanja</th>
                                        <th scope="col">Uraian akun belanja</th>
                                        <th scope="col">Nilai akun</th>
                                        <th scope="col" x-show="data.status === 'perlu_perbaikan'">Catatan reviu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item, iIdx) in group.items" :key="iIdx">
                                        <tr>
                                            <td x-text="iIdx + 1"></td>
                                            <td x-text="item.kode_belanja"></td>
                                            <td x-text="item.uraian"></td>
                                            <td x-text="formatRupiah(item.nilai)"></td>
                                            <td x-show="data.status === 'perlu_perbaikan'">
                                                <span class="account-note" x-text="item.catatan_reviu || 'Tidak ada catatan'"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            <div class="account-subtotal">
                                Subtotal akun
                                <strong x-text="formatRupiah(group.subtotal_akun)"></strong>
                            </div>
                        </section>
                    </template>
                </div>
            </template>
        </div>
        <footer>
            <span>Pilih nomor SP2D untuk membuka reviu.</span>
            <button type="button" @click="closeModal()" class="btn-secondary">Tutup</button>
        </footer>
    </div>
</dialog>

<style>
    body:has(.account-dialog[open]) { overflow: hidden; }
    .opd-record .account-trigger {
        min-width: 46px; min-height: 32px; border-radius: 9px; gap: 5px; font-size: 13px;
    }
    .account-trigger::after { content: '›'; font-size: 16px; line-height: 1; }
    .account-dialog {
        margin: auto; padding: 0; border: 0; width: min(1080px, 96vw); max-width: none; max-height: none;
        color: #153351; border-radius: 18px; box-shadow: 0 26px 86px #0a1f4050;
        font-variant-numeric: tabular-nums; overflow-wrap: anywhere;
    }
    .account-dialog::backdrop { background: #0c1f38a8; backdrop-filter: blur(4px); }
    .account-frame { display: flex; flex-direction: column; max-height: 90vh; max-height: 90dvh; }
    .account-heading, .account-frame footer, .account-group header, .account-subtotal, .account-context {
        display: flex; align-items: center; gap: 12px;
    }
    .account-heading {
        justify-content: space-between; padding: 20px 24px; color: white;
        background: linear-gradient(112deg,#102d52,#144574 68%,#09646e);
    }
    .account-heading h2 { margin-top: 7px; font-size: 21px; font-weight: 700; line-height: 1.3; color: white; }
    .account-context { flex-wrap: wrap; font-size: 13px; color: #d5e7fa; gap: 6px 12px; }
    #account-category { padding: 3px 10px; border-radius: 20px; font-weight: 650; font-size: 12px; }
    .account-heading button { flex: none; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 10px; background: #ffffff1c; }
    .account-heading button:hover { background: #ffffff36; }
    .account-heading button:focus-visible { outline-color: #99f6e4 !important; }
    .account-content { overflow-y: auto; overscroll-behavior: contain; background: #f4f7fb; padding: 20px; }
    .account-message { text-align: center; padding: 40px 16px; }
    .account-message[role=alert] { color: #be123c; }
    .account-summary, .account-group { background: white; border: 1px solid #dbe5ef; border-radius: 12px; overflow: hidden; }
    .account-summary { display: grid; grid-template-columns: .8fr 1fr 1fr; padding: 16px 0; }
    .account-summary > div { padding: 0 18px; }
    .account-summary > div + div { border-left: 1px solid #dae3ed; }
    .account-summary dt, .account-frame footer, .account-group header { color: #506279; font-size: 13px; }
    .account-summary dd { margin-top: 4px; }
    .account-summary strong { font-size: clamp(16px,1.5vw,21px); font-weight: 700; }
    .account-summary > div:nth-child(2) strong { color: #1d4ed8; }
    .account-group { margin-top: 16px; }
    .account-group header { padding: 14px 16px; }
    .account-index { background: #e7f0ff; color: #1d4ed8; font-weight: 700; border-radius: 9px; padding: 7px 11px; }
    .account-group a { display: inline-flex; align-items: center; gap: 6px; color: #1d4ed8; font-weight: 650; font-size: 14px; }
    .account-group a:hover { text-decoration: underline; }
    .account-group a svg { flex: none; }
    .account-document-value { margin-left: auto; text-align: right; }
    .account-document-value strong { display: block; font-size: 14px; color: #143559; }
    .account-group table { width: 100%; font-size: 13px; }
    .account-group :is(th,td) { text-align: left; padding: 12px; border-top: 1px solid #e4ecf3; }
    .account-group th { font-weight: 600; color: #41566d; background: #eef4fa; font-size: 12px; }
    .account-group :is(th,td):first-child { width: 44px; text-align: center; color: #597087; }
    .account-group td:nth-child(2) { font-family: ui-monospace, monospace; }
    .account-group :is(th,td):nth-child(4) { text-align: right; white-space: nowrap; font-weight: 600; }
    .account-group :is(th,td):nth-child(5) { width: 25%; }
    .account-note { display: block; padding: 8px 10px; background: #fff7e5; color: #85420e; border-radius: 7px; white-space: pre-line; }
    .account-subtotal { justify-content: flex-end; flex-wrap: wrap; background: #f0f8f8; border-top: 1px solid #d7ebe8; color: #115e59; padding: 12px 16px; font-size: 13px; }
    .account-frame footer { padding: 12px 22px; border-top: 1px solid #dbe5ef; justify-content: space-between; }
    @media (max-width: 780px) {
        .account-dialog { width: calc(100vw - 16px); border-radius: 14px; }
        .account-frame { max-height: calc(100dvh - 16px); }
        .account-heading, .account-frame footer { padding: 12px 14px; }
        .account-heading h2 { font-size: 17px; }
        .account-content { padding: 10px; }
        .account-summary { grid-template-columns: 1fr; padding: 8px 0; }
        .account-summary > div { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 4px; padding: 6px 12px; }
        .account-summary dd { margin: 0; }
        .account-group header { flex-wrap: wrap; gap: 8px; padding: 12px; }
        .account-group header > div:first-of-type { flex: 1; min-width: 0; }
        .account-document-value { width: 100%; display: flex; justify-content: space-between; gap: 8px; }
        .account-group :is(table,tbody) { display: block; }
        .account-group thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
        .account-group tbody tr { display: grid; grid-template-columns: auto minmax(0,1fr); gap: 6px; padding: 12px; border-top: 1px solid #dae3ed; }
        .account-group tbody tr td:nth-child(n) { display: block; width: auto; padding: 0; border: 0; white-space: normal; }
        .account-group td:first-child::after { content: '.'; }
        .account-group td:nth-child(n+3) { grid-column: 1 / -1; }
        .account-group td:nth-child(4)::before { content: 'Nilai akun'; float: left; color: #52647a; font-weight: 500; }
        .account-note::before { content: 'Catatan reviu'; display: block; font-weight: 700; }
        .account-frame footer { font-size: 12px; }
        .opd-record .account-trigger { min-height: 40px; }
    }
    @media (max-height: 490px) {
        .account-frame { overflow-y: auto; }
        .account-content { flex: none; overflow: visible; }
    }
</style>
