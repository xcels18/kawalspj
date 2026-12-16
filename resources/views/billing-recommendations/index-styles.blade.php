<style>
    .billing-overview .billing-rule { max-width: 76ch; color: #e0efff; font-size: 13px; line-height: 1.6; }
    .billing-overview .billing-rule strong { color: white; }
    .billing-overview form :is(input, button) { min-height: 36px; font-size: 13px; }
    .billing-overview form input { width: 84px; background: white; color: #123d60; }
    .billing-filters { display: grid; grid-template-columns: minmax(110px, .55fr) 1.6fr 1.1fr; gap: 14px; padding: 16px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .billing-filters > div { min-width: 0; }
    .billing-filters label { display: block; color: #40546d; font-size: 12px; font-weight: 600; margin-bottom: 5px; }
    .billing-filters select { width: 100%; border: 1px solid #cbd5e1; background-color: white; border-radius: 9px; min-height: 40px; font-size: 14px; padding-inline: 10px 30px; }
    .simbebas-tabbar { display: flex; flex-wrap: wrap; gap: 0 20px; padding-inline: 20px; border-bottom: 1px solid #dae3ed; }
    .simbebas-tab { display: inline-flex; align-items: center; min-height: 54px; gap: 7px; color: #52647a; font-size: 13px; font-weight: 550; }
    .simbebas-tab:hover, .simbebas-tab[aria-pressed=true] { color: #1d4ed8; box-shadow: inset 0 -3px currentColor; }
    .billing-ledger .simbebas-tab-intro { color: #465971; font-size: 13px; }
    .billing-ledger .simbebas-table th { white-space: normal; }
    .billing-ledger .simbebas-table td { overflow-wrap: anywhere; }
    .billing-ledger .simbebas-table tr:hover td { background: #eff6ff; }
    .billing-ledger [class*="simbebas-btn-"] { min-height: 36px; border-radius: 8px; font-size: 13px; }
    .billing-ledger .simbebas-btn-primary { background: #1d4ed8; }
    .billing-ledger .simbebas-btn-primary:hover { background: #1e40af; }
    @container (max-width: 930px) {
        .simbebas-tab { min-height: 44px; }
        .simbebas-tabbar { gap: 0 14px; padding: 6px 14px; }
        .billing-ledger :is(table, tbody) { display: block; }
        .billing-ledger thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
        .billing-ledger tbody tr { display: grid; gap: 10px; padding: 16px; border-bottom: 1px solid #dae3ed; }
        .billing-ledger .simbebas-table tbody td { display: block; padding: 0; border: 0; white-space: normal; text-align: right; }
        .billing-ledger .simbebas-table td[data-label] { display: grid; grid-template-columns: minmax(90px,32%) minmax(0,1fr); gap: 2px 10px; align-items: center; justify-items: end; }
        .billing-ledger td[data-label]::before { content: attr(data-label); font-size: 12px; color: #52647a; text-align: left; justify-self: start; grid-row: 1 / span 2; }
        .billing-ledger td[data-label] > * { grid-column: 2; min-width: 0; max-width: 100%; }
        .billing-ledger td[data-label] > .flex { flex-wrap: wrap; }
        .billing-ledger td[data-label="Aksi"] > *, .billing-ledger td[data-label="Status / Aksi"] > * { flex-wrap: wrap; }
        .billing-ledger td[data-label="Nama OPD"] { font-size: 15px; }
        .billing-ledger td[data-label="Capaian Kumulatif"] > div { width: 100%; }
        .billing-ledger [class*="simbebas-btn-"] { min-height: 42px; }
    }
    @container (max-width: 700px) {
        .billing-filters { grid-template-columns: 1fr 2fr; padding: 14px; gap: 12px; }
        .billing-filters > div:nth-child(2) { grid-row: 2; grid-column: 1 / -1; }
        .billing-filters select { font-size: 13px; }
        .billing-ledger .simbebas-tab-intro { padding: 14px; }
    }
    @container (max-width: 380px) {
        .billing-filters { grid-template-columns: minmax(0, 1fr); }
    }
</style>
