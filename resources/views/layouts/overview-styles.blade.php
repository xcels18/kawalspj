<style>
    .spj-overview, .spj-ledger {
        container-type: inline-size;
        border: 1px solid #dae3ed;
        border-radius: 16px;
        background: white;
        color: #122e4c;
        box-shadow: 0 3px 10px #163b6509;
        overflow: hidden;
        font-variant-numeric: tabular-nums;
    }
    .spj-overview { margin-bottom: 18px; }
    .spj-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 22px 26px;
        color: white;
        background:
            repeating-radial-gradient(ellipse 390px 225px at 88% 170%, transparent 0 15px, #91dded12 16px, transparent 17px),
            linear-gradient(110deg, #102d52 24%, #144574 66%, #09646e);
    }
    .spj-identity { min-width: 0; overflow-wrap: anywhere; }
    .spj-banner :is(h2,h3) { color: white; }
    .spj-identity h2 { font-size: clamp(20px, 2.6cqi, 26px); line-height: 1.25; font-weight: 700; margin: 10px 0; text-wrap: balance; }
    .spj-context, .spj-meta, .spj-context a, .spj-meta span, .spj-progress {
        display: flex; align-items: center; gap: 7px;
    }
    .spj-context, .spj-meta { flex-wrap: wrap; gap: 8px 18px; font-size: 13px; color: #d7e9fd; }
    .spj-meta svg, .spj-meta i { flex: none; }
    .spj-meta i { width: 7px; height: 7px; background: #5eead4; border-radius: 50%; box-shadow: 0 0 0 3px #5eead41f; }
    .spj-context a { font-weight: 600; }
    .spj-context a:hover { color: white; text-decoration: underline; }
    .spj-context .spj-short-name { font-size: 11px; font-weight: 700; letter-spacing: .07em; padding: 2px 8px; background: #ffffff14; border: 1px solid #ffffff36; border-radius: 5px; }
    .spj-progress { flex: none; gap: 18px; padding: 4px 12px 4px 28px; border-left: 1px solid #ffffff38; }
    .spj-progress h3 { font-size: 16px; font-weight: 650; }
    .spj-progress p { color: #e0f2fe; font-size: 13px; margin: 3px 0; }
    .spj-progress span { font-size: 12px; color: #fef3c7; }
    .spj-dial { width: 82px; aspect-ratio: 1; border-radius: 50%; padding: 7px; background: conic-gradient(#5eead4 var(--done), #ffffff30 0); }
    .spj-dial strong { display: grid; place-items: center; height: 100%; border-radius: 50%; font-size: clamp(15px, 2cqi, 20px); background: #123d60; }
    .overview-caption { padding: 16px 22px 0; font-weight: 600; font-size: 14px; }
    .overview-metrics { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); padding-block: 18px; row-gap: 18px; }
    .overview-metrics > div { padding: 0 22px; border-left: 1px solid #e2e8f0; overflow-wrap: anywhere; }
    .overview-metrics > div:first-child { border: 0; }
    .overview-metrics [data-tone=green] { --tone: #047857; }
    .overview-metrics [data-tone=blue] { --tone: #1d4ed8; }
    .overview-metrics [data-tone=amber] { --tone: #b45309; }
    .overview-metrics [data-tone=slate] { --tone: #475569; }
    .overview-metrics [data-tone=rose] { --tone: #be123c; }
    .overview-metrics dt { display: flex; align-items: center; gap: 7px; color: #465971; font-size: 13px; font-weight: 550; }
    .overview-metrics dt::before { content: ''; flex: none; width: 8px; height: 8px; border-radius: 50%; background: var(--tone); }
    .overview-metrics dd { font-size: 26px; font-weight: 700; color: var(--tone); margin-top: 3px; }
    .overview-metrics small { display: block; font-weight: 500; font-size: 13px; color: #465971; }
    .overview-track { margin-top: 10px; background: #eef2f7; border-radius: 4px; overflow: hidden; }
    .overview-track i { display: block; height: 4px; background: var(--tone); }
    @container (max-width: 840px) {
        .overview-metrics { grid-template-columns: repeat(2,minmax(0,1fr)); }
        .overview-metrics > div { padding-inline: 14px; }
        .overview-metrics > div:nth-child(3) { border: 0; }
        .overview-caption { padding-inline: 14px; }
    }
    @container (max-width: 680px) {
        .spj-banner { flex-direction: column; align-items: stretch; gap: 14px; padding: 18px; }
        .spj-progress { padding: 14px 0 0; border-left: 0; border-top: 1px solid #ffffff38; gap: 12px; }
        .spj-progress p { margin: 0; }
        .spj-dial { width: 64px; padding: 5px; }
        .spj-dial strong { font-size: 16px; }
        .overview-metrics small { font-size: 12px; }
        .overview-metrics dd { font-size: 21px; }
    }
</style>
