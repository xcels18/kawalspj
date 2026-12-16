<style>
    .spj-stats { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); padding: 18px 0; }
    .spj-stats > div { position: relative; padding: 0 10px 0 80px; --tone: #1d4ed8; --tint: #eaf2ff; }
    .spj-stats > div + div { border-left: 1px solid #e2e8f0; }
    .spj-stats > div:nth-child(2) { --tone: #475569; --tint: #eef2f7; }
    .spj-stats > div:nth-child(3) { --tone: #a14b06; --tint: #fff4db; }
    .spj-stats > div:nth-child(4) { --tone: #047857; --tint: #dcf8ed; }
    .spj-stats dt { font-size: 13px; font-weight: 500; color: #506279; }
    .spj-stats svg { position: absolute; left: 24px; top: 50%; transform: translateY(-50%); width: 42px; height: 42px; padding: 10px; border-radius: 12px; background: var(--tint); color: var(--tone); }
    .spj-stats dd { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; font-size: 25px; line-height: 1.25; font-weight: 700; }
    .spj-stats small { font-size: 12px; border-radius: 6px; padding: 3px 6px; color: var(--tone); background: var(--tint); }
    .spj-ledger-head { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 22px; padding: 0 20px; border-bottom: 1px solid #dee6ee; }
    .spj-ledger-head h2 { font-size: 17px; font-weight: 700; padding-block: 15px; }
    .spj-tabs { display: flex; flex-wrap: wrap; gap: 0 16px; flex: 1; }
    .spj-tabs a { display: flex; align-items: center; min-height: 56px; font-size: 13px; font-weight: 550; color: #52647a; }
    .spj-tabs a:hover, .spj-tabs a[aria-current] { color: #1d4ed8; box-shadow: inset 0 -3px currentColor; }
    .spj-tabs a[aria-current] { font-weight: 700; }
    .spj-ledger .spj-filter-bar { background: #f8fafc; padding: 14px 20px; }
    .spj-ledger .spj-filter-label { text-transform: none; }
    .spj-ledger :is(.spj-filter-actions, .spj-entry) button { display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
    .spj-key { display: flex; flex-wrap: wrap; align-items: center; font-size: 12px; gap: 6px 16px; padding: 12px 20px; color: #465971; }
    .spj-key span { display: inline-flex; align-items: center; gap: 6px; }
    .spj-key i { width: 8px; height: 8px; border-radius: 50%; }
    .spj-ledger .table :is(td,th) { padding: 14px 16px; }
    .spj-ledger .table th.text-center { text-align: center; }
    .spj-ledger .table th.text-right { text-align: right; }
    .spj-entry .spj-number { font-weight: 600; overflow-wrap: anywhere; min-width: 150px; }
    .spj-entry td:nth-child(3) { font-weight: 600; white-space: nowrap; }
    .spj-entry td:nth-child(4) > span { white-space: nowrap; font-size: 12px; }
    .spj-breakdown > div:last-child { font-size: 12px; gap: 10px; }
    .spj-breakdown [title] > span { width: 7px; height: 7px; }
    .spj-entry button { min-width: 82px; }
    @container (max-width: 980px) {
        .spj-stats > div { padding-left: 60px; }
        .spj-stats svg { left: 14px; width: 36px; height: 36px; padding: 8px; }
        .spj-ledger-head { gap: 0 16px; }
        .spj-ledger-head h2 { padding-bottom: 6px; }
        .spj-tabs { order: 3; flex-basis: 100%; }
        .spj-tabs a { min-height: 40px; }
        .spj-ledger-head > a { margin: 8px 0 0 auto; }
        .spj-ledger .table :is(td,th) { padding-inline: 10px; }
    }
    @container (max-width: 850px) {
        .spj-ledger table, .spj-ledger tbody { display: block; }
        .spj-ledger thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
        .spj-ledger .spj-entry { display: grid; grid-template-columns: minmax(0,1fr) auto; align-items: center; gap: 10px; padding: 16px; border-top: 1px solid #dce5ef; }
        body.simbebas-app .spj-ledger .spj-entry td { display: block; padding: 0; border: 0 !important; text-align: left; }
        .spj-entry td:nth-child(2), .spj-entry td:nth-child(4), .spj-entry td:nth-child(6) { justify-self: end; }
        .spj-entry td:nth-child(5)::before { content: 'Akun belanja'; display: block; color: #52647a; font-size: 12px; margin-bottom: 5px; }
        .spj-entry .spj-breakdown { width: min(145px,100%); }
        .spj-ledger .spj-entry td:nth-child(3) { white-space: normal; overflow-wrap: anywhere; }
        .spj-entry button { min-height: 42px; }
        .spj-stats { grid-template-columns: repeat(2,minmax(0,1fr)); row-gap: 18px; }
        .spj-stats > div:nth-child(3) { border-left: 0; }
    }
    @container (max-width: 680px) {
        .spj-tabs { gap: 4px 12px; }
        .spj-tabs a { min-height: 36px; font-size: 12px; }
        .spj-key, .spj-ledger-head, .spj-ledger .spj-filter-bar { padding-inline: 14px; }
        .spj-key strong { width: 100%; }
    }
    @container (max-width: 480px) {
        .spj-stats > div { padding-left: 14px; }
        .spj-stats svg { display: none; }
        .spj-stats dd { font-size: 22px; gap: 6px; }
        .spj-ledger .spj-entry { grid-template-columns: minmax(0,1fr) auto; }
        .spj-entry .spj-number { grid-column: 1 / -1; }
        .spj-entry td:nth-child(2) { grid-row: 2; justify-self: start; }
        .spj-entry td:nth-child(3) { grid-row: 2; justify-self: end; max-width: 48cqi; }
        .spj-entry td:nth-child(4) { grid-column: 1 / -1; justify-self: start; }
        .spj-breakdown > div:last-child { gap: 6px; }
    }
</style>
