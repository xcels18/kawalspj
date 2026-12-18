<style>
.bk{--ink:#142f50;--blue:#174fc5;--line:#d9e2ee;--pad:clamp(18px,2vw,28px);display:grid;grid-template-columns:minmax(0,1.28fr) minmax(315px,1fr);gap:22px;max-width:1150px;margin:auto;padding:var(--pad);align-items:start;color:#50647a;font-size:14px;line-height:1.6}
.bk-panel{background:white;border:1px solid var(--line);border-radius:14px;min-width:0;overflow:hidden}
.bk :is(h2,strong){color:var(--ink);font-weight:700}
.bk h2{font-size:18px;letter-spacing:-.03em;line-height:1.35}
.bk :is(button,summary){cursor:pointer}
.bk :is(button,summary,a):focus-visible{outline:3px solid #76adff;outline-offset:2px}
.bk-body,.bk-guide,.bk-banner{padding:var(--pad)}
.bk-banner{position:relative;background:#13355f;padding-right:132px;color:#e1edff}
.bk-banner h2{color:white;font-size:21px;margin-bottom:8px}
.bk-art{position:absolute;width:100px;right:18px;top:50%;transform:translateY(-50%)}
.bk-note{padding:14px;background:#fff6de;border-radius:8px}
.bk-note,.bk-note strong{color:#714307}
.bk-submit{display:flex;align-items:center;gap:9px;justify-content:center;background:var(--blue);color:white;width:100%;min-height:48px;border-radius:8px;font-weight:700;margin:20px 0 10px}
.bk-submit svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.bk-submit:hover{background:#103e9f}
.bk-submit:disabled{background:#425a7a;cursor:wait}
.bk-help{text-align:center;font-size:13px}
.bk-help a{text-decoration:underline}
.bk-error{color:#ac1834;margin-bottom:12px}
.bk-meta,.bk details{border-top:1px solid var(--line);margin-top:20px;padding-top:14px;font-size:13px}
.bk-meta p,.bk-guide p{margin-top:5px}
.bk summary{color:var(--blue);font-weight:700;padding:12px 0}
.bk code{font-size:13px;background:#edf3fa;color:var(--ink);padding:2px 4px;border-radius:4px;white-space:nowrap}
.bk-guide ol{margin-top:20px;counter-reset:step}
.bk-guide li{position:relative;padding-left:40px;counter-increment:step}
.bk-guide li:not(:last-child){padding-bottom:18px}
.bk-guide li::before{content:counter(step);position:absolute;left:0;top:0;display:grid;place-items:center;width:28px;height:28px;background:#e9f1ff;color:#164cae;font-weight:700;border-radius:50%;font-size:13px}
.bk-guide li:not(:last-child)::after{content:"";position:absolute;left:13px;top:32px;bottom:4px;border-left:1px solid #c6d7ef}
@media(max-width:1100px){.bk-art{width:68px;right:12px}.bk-banner{padding-right:88px}}
@media(max-width:820px){.bk{grid-template-columns:minmax(0,1fr);max-width:680px;gap:16px}}
@media(max-width:480px){.bk{padding:12px;--pad:16px}.bk-banner h2{font-size:18px}.bk-art{display:none}.bk-banner{padding-right:16px}}
.bk .bk-note strong{display:block;margin-bottom:4px}
.bk-device,.bk dl div{display:flex;align-items:center;justify-content:space-between;gap:6px 16px;flex-wrap:wrap;padding:10px 0;overflow-wrap:anywhere}
.bk-device{font-size:16px;padding-top:0}
.bk dl div{border-bottom:1px solid var(--line);font-size:13px}
.bk dd{font-weight:700;color:var(--ink)}
.bk-success,.bk-ok{color:#09624d;font-weight:700}
.bk-success{background:#e5f6f1;padding:12px;border-radius:8px;margin-bottom:14px}
.bk-check{display:inline-flex;align-items:center;min-height:44px;margin-top:8px;color:var(--blue);font-weight:700}
.bk-check:hover{text-decoration:underline}
.bk select{width:100%;border:1px solid #aabbd0;border-radius:7px;padding:10px 36px 10px 12px;min-height:46px;font-size:16px;margin:8px 0}
.bk-point{padding:8px 0;border-bottom:1px solid var(--line)}
</style>
