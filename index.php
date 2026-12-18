<?php
// api.json safai: har ~30 min me ek baar, response ke baad (delete.php dekho)
require_once __DIR__ . '/delete.php'; cleanupDeals();
// Updater ka backup trigger: agar deals table me direct insert hui ho (get.php ke bina), to bhi 3 min ke andar uthayega (sirf FPM me, visitor ko roke bina)
if (function_exists('fastcgi_finish_request') && time() - (int)@file_get_contents(__DIR__ . '/amazon_updater.tick') >= 180) { require_once __DIR__ . '/amazon_updater.php'; syncAmazonDeals(false, 0, true); }
// index.php - Fast e-commerce style deals store (selectors + modals + home sections + show more)
ini_set('display_errors', 0);
if (!ob_start('ob_gzhandler')) { ob_start(); }          // gzip HTML if available
header('Cache-Control: no-cache, must-revalidate');     // PHP page always fresh

define("ASSET_V_IDX","20261123");
$page_title = "Discounted Products - Live Amazon Deals & Loots";
// version = api.json ka modified time -> JSON badle to browser turant nayi file le, na badle to cache se instant
$ver = file_exists(__DIR__ . '/api.json') ? filemtime(__DIR__ . '/api.json') : time();

// ===== FOOTER SETTINGS (apne links yahan badlein) =====
$footer_links = [
    ['Privacy Policy',       '/privacy-policy'],
    ['Amazon Deal Finder',   '/amazon-deal-finder'],
    ['Discounted Products',  '/discounted-products'],
    ['Amazon Discounted Products', '/amazon-discounted-products'],
    ['Developer API',        '/developer-api'],
];
$social = [   // [icon class, naam, link]  - link khali ('') rakhoge to wo icon hide ho jayega
    ['fa-telegram',   'Telegram',  'https://t.me/'],
    ['fa-whatsapp',   'WhatsApp',  'https://whatsapp.com/channel/'],
    ['fa-instagram',  'Instagram', 'https://instagram.com/'],
    ['fa-facebook-f', 'Facebook',  'https://facebook.com/'],
    ['fa-youtube',    'YouTube',   'https://youtube.com/'],
    ['fa-x-twitter',  'X',         'https://x.com/'],
];
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title); ?></title>
<meta name="theme-color" content="#0e2a30">
<meta name="keywords" content="discounted products, amazon discounted products, amazon deals today, loot deals, coupons, prime deals, price drop india">
<meta name="description" content="Live Amazon discounted products in India: today's deals, coupons, bank offers and Prime deals. Filter by price, discount, rating, brand and category. Updated daily.">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="https://discounted-products.liveblog365.com/">
<link rel="alternate" hreflang="en-IN" href="https://discounted-products.liveblog365.com/">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32.png">
<link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta property="og:type" content="website"><meta property="og:site_name" content="Discounted Products"><meta property="og:locale" content="en_IN">
<meta property="og:title" content="<?= htmlspecialchars($page_title); ?>">
<meta property="og:description" content="Live Amazon discounted products in India with filters for price, discount, rating, brand and category.">
<meta property="og:url" content="https://discounted-products.liveblog365.com/">
<meta property="og:image" content="https://discounted-products.liveblog365.com/images/og-default.jpg">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://discounted-products.liveblog365.com/"},{"@type":"ListItem","position":2,"name":"Shop by Category","item":"https://discounted-products.liveblog365.com/#catgridBox"},{"@type":"ListItem","position":3,"name":"About Our Facilities","item":"https://discounted-products.liveblog365.com/#about-site"}]}</script>
<script type="application/ld+json">{"@context":"https://schema.org","@type":"WebSite","name":"Discounted Products","url":"https://discounted-products.liveblog365.com/","inLanguage":"en-IN","potentialAction":{"@type":"SearchAction","target":"https://discounted-products.liveblog365.com/?q={search_term_string}","query-input":"required name=search_term_string"}}</script>
<link rel="preload" href="/images/logo-mark.png" as="image">
<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
<script>
// JSON download HTML parse hote hi shuru (parallel) - isse load time kam hota hai
window.__deals = fetch('api.json?v=<?= (int)$ver ?>').then(function(r){ if(!r.ok) throw new Error('HTTP '+r.status); return r.json(); });
</script>
<style>
:root{--dark:#131921;--yellow:#febd69;--bg:#f4f6fa;--card:#fff;--ink:#0f172a;--mut:#64748b;--bd:#e2e8f0;--blue:#0284c7;--red:#dc2626;--hh:58px}
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;max-width:100%;}
body{overflow-x:clip;font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--ink)}
body{display:flex;flex-direction:column;min-height:100vh;min-height:100dvh}
html{scroll-padding-top:70px}
button{font-family:inherit;cursor:pointer}
[hidden]{display:none!important}

/* Header */
.hdr{position:sticky;top:0;flex:none;height:var(--hh);background:linear-gradient(90deg,#131921,#232f3e);z-index:1000;display:flex;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,.25)}
.hdr-in{width:100%;max-width:1600px;margin:0 auto;padding:0 14px;display:flex;align-items:center;gap:12px}
.burger{display:none;background:none;border:0;color:#fff;font-size:22px;padding:4px 6px}
.logo{flex:none}.logo img{height:36px;width:auto;max-width:150px;display:block}
.search{flex:1;min-width:0;max-width:640px;position:relative}
.search input{width:100%;padding:10px 34px 10px 14px;border:0;border-radius:8px;font-size:14px;outline:none}
.search .x{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--mut);font-size:16px}
.homebtn{color:#fff;background:none;border:0;font-size:13px;font-weight:700;margin-left:auto}

/* Layout */
.work{flex:1;width:100%;max-width:1600px;margin:0 auto;display:flex;align-items:flex-start;position:relative}
.ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1001}
.side{width:262px;flex:none;position:sticky;top:var(--hh);height:calc(100vh - var(--hh));height:calc(100dvh - var(--hh));overscroll-behavior:contain;background:#fff;border-right:1px solid var(--bd);overflow-y:auto;padding:10px 10px calc(80px + env(safe-area-inset-bottom));z-index:1002;scrollbar-width:thin;-webkit-overflow-scrolling:touch}
.dr-h{display:none}.dr-h+.sec{border-top:0;margin-top:0}
.sb.sub{padding-left:22px}
a.sb{text-decoration:none}
a.sb.tool{background:linear-gradient(90deg,#fef3c7,#fde68a);border-color:#fcd34d;color:#92400e;font-weight:800;box-shadow:0 0 14px rgba(254,189,105,.6)}
.sec{font-size:11px;text-transform:uppercase;letter-spacing:.4px;color:var(--mut);font-weight:800;padding:14px 8px 5px;border-top:1px solid var(--bd);margin-top:6px}
.sec:first-child{border-top:0;margin-top:0}
.sb{display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;background:none;border:1px solid transparent;border-radius:8px;font-size:13px;font-weight:600;color:var(--ink);text-align:left}
.sb:hover{background:#f1f5f9}
.sb.on{background:linear-gradient(90deg,#0f172a,#1e3a5f);color:#fff;box-shadow:0 2px 6px rgba(15,23,42,.25)}
.sb .t{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sb.wrap .t{white-space:normal;overflow:visible;line-height:1.35;word-break:break-word}
.sb.wrap{align-items:flex-start;padding:10px 12px;border-bottom:1px solid #f1f5f9;border-radius:8px}
.sb.wrap .c{flex:none;margin-top:1px}
.sb .c{font-size:10px;background:#e2e8f0;color:#475569;padding:2px 7px;border-radius:10px;font-weight:700}
.sb.on .c{background:#334155;color:#fff}
.sb.more{color:var(--blue)}
.main{flex:1;min-width:0;overflow:visible;padding:0 18px 20px;-webkit-overflow-scrolling:touch}

/* View header */
.vh{padding:16px 0 10px;position:static;background:var(--bg)}
.vt{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.vt h1{font-size:19px;font-weight:800;flex:1;min-width:0;word-break:break-word}
.cnt{font-size:12px;font-weight:700;color:var(--mut);background:#e2e8f0;padding:4px 10px;border-radius:99px}
.sort{padding:6px 8px;border:1px solid #cbd5e1;border-radius:8px;font-size:12px;font-weight:600;background:#fff}
.chips{display:flex;flex-wrap:wrap;gap:6px;padding:8px 0 2px}
.chip{max-width:100%;background:#fff;border:1px solid #cbd5e1;color:#334155;font-size:12px;font-weight:700;padding:5px 12px;border-radius:99px;white-space:normal;text-align:left;word-break:break-word;line-height:1.3}
.chip.act{background:#0ea5e9;border-color:#0284c7;color:#fff}
.chip.clr{background:#fee2e2;border-color:#fecaca;color:#b91c1c}

/* Home sections */
.hs{margin:6px 0 22px}
.hs-h{display:flex;align-items:center;justify-content:space-between;gap:10px;margin:10px 0 12px;padding:10px 14px;border-radius:12px;color:#fff;box-shadow:0 4px 12px rgba(15,23,42,.15);background:linear-gradient(90deg,var(--c1),var(--c2))}
.hs-h h2{font-size:16px;font-weight:800;color:#fff;text-shadow:0 1px 2px rgba(0,0,0,.2);min-width:0;word-break:break-word}
.hs-more{flex:none;background:rgba(255,255,255,.22);color:#fff;border:1px solid rgba(255,255,255,.5);border-radius:99px;padding:5px 13px;font-weight:700;font-size:12px;white-space:nowrap}
.hs-more:hover{background:rgba(255,255,255,.35)}
.hc0{--c1:#f97316;--c2:#dc2626}.hc1{--c1:#0ea5e9;--c2:#1d4ed8}.hc2{--c1:#22c55e;--c2:#15803d}.hc3{--c1:#a855f7;--c2:#6d28d9}
.hc4{--c1:#14b8a6;--c2:#0f766e}.hc5{--c1:#ec4899;--c2:#be185d}.hc6{--c1:#f59e0b;--c2:#b45309}.hc7{--c1:#64748b;--c2:#1e293b}

/* Category grid (static - scroll ke saath jaata hai, fixed nahi) */
.catgrid{padding:16px 0 4px}
.cg-h{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;font-weight:800;font-size:15px}
.cg-h button{background:none;border:0;color:var(--blue);font-weight:700;font-size:13px;white-space:nowrap}
.cg{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:8px}
.cg-i{display:flex;align-items:center;gap:10px;min-width:0;padding:9px 12px;background:#fff;border:1px solid var(--bd);border-radius:12px;font-size:13px;font-weight:700;color:var(--ink);text-align:left;transition:.2s}
.cg-i span{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cg-i:hover{border-color:rgba(14,165,233,.6);box-shadow:0 0 14px rgba(14,165,233,.3);transform:translateY(-1px)}
.cg-i.on{background:linear-gradient(90deg,#0f172a,#1e3a5f);color:#fff;border-color:transparent;box-shadow:0 0 16px rgba(14,165,233,.5)}
.cg i,.sb i{width:28px;height:28px;flex:none;border-radius:9px;display:grid;place-items:center;font-size:13px;background:var(--bg,#f1f5f9);color:var(--fg,#334155)}
.cg-i.on i,.sb.on i{background:rgba(255,255,255,.15);color:#7dd3fc}
.sb i{width:24px;height:24px;border-radius:7px;font-size:11px}
.cs-in{margin:4px 0 8px}
.cs-in input{width:100%;padding:9px 12px;border:1px solid #cbd5e1;border-radius:9px;font-size:13px;outline:none;background:#f8fafc}
.cs-in input:focus{border-color:#0ea5e9;box-shadow:0 0 0 3px rgba(14,165,233,.2);background:#fff}

/* Footer */
.sf{margin:30px -18px -20px;background:linear-gradient(180deg,#131921,#0b1118);color:#cbd5e1;padding:26px 18px 18px}
.sf-in{max-width:1100px;margin:0 auto;display:flex;flex-wrap:wrap;gap:18px 30px;align-items:center;justify-content:space-between}
.sf-brand b{display:block;color:#fff;font-size:16px}.sf-brand small{color:#94a3b8;font-size:12px}
.sf-links{display:flex;flex-wrap:wrap;gap:8px 20px}
.sf-links a{color:#e2e8f0;text-decoration:none;font-size:13px;font-weight:600}.sf-links a:hover{color:var(--yellow)}
.sf-soc{display:flex;gap:10px;flex-wrap:wrap}
.sf-soc a{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:#1e293b;color:#fff;text-decoration:none;font-size:16px;transition:.2s}
.sf-soc a:hover{background:var(--yellow);color:#111;transform:translateY(-2px)}
.sf-c{max-width:1100px;margin:18px auto 0;padding-top:14px;border-top:1px solid #1e293b;font-size:11.5px;color:#94a3b8;text-align:center;line-height:1.6}

/* Grid & cards */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
.card{min-width:0;background:var(--card);border:1px solid var(--bd);border-radius:14px;padding:12px;box-shadow:0 1px 2px rgba(15,23,42,.04);transition:box-shadow .2s,transform .2s;display:flex;flex-direction:column;justify-content:space-between;gap:6px;content-visibility:auto;contain-intrinsic-size:420px}
.card:hover{box-shadow:0 10px 24px rgba(15,23,42,.1);border-color:#cbd5e1;transform:translateY(-2px)}
.im{height:170px;position:relative;display:flex;align-items:center;justify-content:center;padding:6px;overflow:hidden;border-radius:8px;background:#fff}
.im a{display:flex;width:100%;height:100%;align-items:center;justify-content:center}
.im img{max-width:100%;max-height:100%;object-fit:contain;mix-blend-mode:multiply}
.disc{position:absolute;top:4px;left:4px;background:var(--red);color:#fff;font-size:11px;font-weight:800;padding:3px 7px;border-radius:4px;z-index:2}
.tags{display:flex;flex-wrap:wrap;gap:4px;min-height:16px;margin:4px 0}
.tg{font-size:10px;font-weight:700;padding:2px 6px;border-radius:4px}
.t-bs{background:#f59e0b;color:#fff}.t-ch{background:#131921;color:#fff}.t-lt{background:#fee2e2;color:#b91c1c}.t-pr{background:#00a8e1;color:#fff}.t-bo{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}
.brand{font-size:11px;color:var(--blue);font-weight:700;text-transform:uppercase}
.title{word-break:break-word;font-size:13.5px;font-weight:600;line-height:1.35;color:var(--ink);text-decoration:none;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-top:2px}
.rt{font-size:12px;color:#d97706;font-weight:700;margin-top:4px}.rt span{color:#007185;font-weight:500}
.stk{font-size:11px;color:#16a34a;font-weight:700;margin-top:2px}.stk.low{color:var(--red)}
.off{font-size:11px;color:#059669;font-weight:600;margin-top:3px}
.pc{background:#f8fafc;border:1px solid var(--bd);border-radius:6px;padding:6px;font-size:11px;margin-top:5px;color:#475569;line-height:1.3}
.pc div{word-break:break-word;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.pl{display:flex;align-items:baseline;gap:6px;flex-wrap:wrap;margin-top:6px}
.now{font-size:21px;font-weight:800;color:#0f1111}.mrp{font-size:13px;text-decoration:line-through;color:#94a3b8}
.save{font-size:12px;color:var(--red);font-weight:700;margin-top:2px}
.cpn{display:inline-block;background:#f0fdf4;color:#16a34a;border:1px dashed #4ade80;padding:3px 7px;border-radius:4px;font-size:11px;font-weight:700;margin-top:5px}
.dlv{font-size:11px;color:#0f766e;font-weight:600;margin-top:4px;line-height:1.3;word-break:break-word}
.buy{display:block;margin-top:9px;background:linear-gradient(180deg,#ffd58a,#febd69);color:#111;font-size:13px;font-weight:700;padding:9px;text-align:center;border-radius:8px;text-decoration:none;border:1px solid #a88734}
.showmore{display:block;margin:20px auto 6px;background:var(--dark);color:#fff;border:0;border-radius:99px;padding:12px 30px;font-size:14px;font-weight:700}
.empty{grid-column:1/-1;text-align:center;padding:50px 0;color:var(--mut);font-weight:600}
.sk{height:330px;border-radius:12px;background:linear-gradient(90deg,#e2e8f0 25%,#f1f5f9 50%,#e2e8f0 75%);background-size:200% 100%;animation:sh 1.2s infinite}
@keyframes sh{to{background-position:-200% 0}}

/* Modal */
.mo{position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:2000;display:none;align-items:center;justify-content:center}
.mo.open{display:flex}
.mb{background:#fff;width:92%;max-width:520px;max-height:85vh;border-radius:14px;display:flex;flex-direction:column;box-shadow:0 20px 40px rgba(0,0,0,.25)}
.mh{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid var(--bd);font-weight:800}
.mh button{background:none;border:0;font-size:22px;color:var(--mut)}
.ms{padding:12px 18px;border-bottom:1px solid var(--bd);background:var(--bg)}
.ms input{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px;outline:none}
.ml{overflow-y:auto;padding:8px;flex:1}
.mnote{font-size:11px;color:var(--mut);text-align:center;padding:8px}

@media(max-width:850px){
 .burger{display:block}.homebtn{display:none}
 .side{position:fixed;top:0;bottom:0;left:0;height:auto;width:min(310px,86vw);transform:translateX(-100%);transition:transform .25s;padding-top:0;box-shadow:6px 0 24px rgba(0,0,0,.25)}
 .side.open{transform:none}.ov.open{display:block}
 .dr-h{display:flex;position:sticky;top:0;z-index:3;background:#131921;color:#fff;margin:0 -10px 8px;padding:14px 16px;align-items:center;justify-content:space-between;font-size:15px}
 .dr-x{background:none;border:0;color:#fff;font-size:20px;padding:2px 6px}
}
@media(max-width:600px){
 .main{padding:0 10px 20px}
 .sf{margin:24px -10px -20px;padding:22px 12px 16px}.sf-in{flex-direction:column;align-items:flex-start}
 .cg{grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}.cg-i{padding:7px 8px;font-size:12px;gap:7px;border-radius:10px}.cg i{width:26px;height:26px;font-size:12px}
 .hs-h{padding:8px 10px;border-radius:10px}.hs-h h2{font-size:14px}.hs-more{padding:4px 10px;font-size:11px}
 .vt h1{font-size:15px}
 .grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
 .dlv{font-size:9px}
 .logo img{height:30px;max-width:96px}.hdr-in{gap:8px;padding:0 10px}
 .sb.wrap{font-size:13px}
 .card{padding:8px;border-radius:10px;contain-intrinsic-size:360px}
 .im{height:125px;padding:3px}
 .disc{font-size:9px;padding:2px 5px}
 .title{font-size:12px}.brand{font-size:9px}
 .now{font-size:16px}.mrp{font-size:11px}.save{font-size:10px}
 .buy{font-size:12px;padding:7px;margin-top:6px}
 .tg{font-size:8px;padding:2px 4px}.rt{font-size:10px}.stk,.off{font-size:9px}.cpn{font-size:9px}
 .pc{font-size:9px;padding:5px}.pc div{-webkit-line-clamp:1}
 .sk{height:250px}
 .mo{align-items:flex-end}.mb{width:100%;max-width:none;border-radius:16px 16px 0 0;max-height:88vh}
}

/* ===== ADS ===== */
[data-banner-id]{display:block;width:fit-content;max-width:100%;overflow:hidden;text-align:center;margin:0 auto}
[data-banner-id] iframe,[data-banner-id] img{max-width:100%}

/* ===== GLOW UI ===== */
.hdr{box-shadow:0 2px 14px rgba(0,0,0,.35),0 1px 0 rgba(254,189,105,.55)}
.search input:focus{box-shadow:0 0 0 3px rgba(254,189,105,.55),0 0 18px rgba(254,189,105,.45)}
.card{transition:box-shadow .25s,transform .25s,border-color .25s}
.card:hover{border-color:rgba(14,165,233,.55);box-shadow:0 0 0 1px rgba(14,165,233,.35),0 12px 32px -6px rgba(14,165,233,.35)}
.disc{box-shadow:0 0 12px rgba(220,38,38,.55)}
.buy{box-shadow:0 0 0 rgba(254,189,105,0);transition:box-shadow .25s,transform .15s}
.buy:hover{box-shadow:0 0 18px rgba(254,189,105,.85);transform:translateY(-1px)}
.hs-h{box-shadow:0 8px 24px -8px var(--c1),0 0 0 1px rgba(255,255,255,.12) inset}
.hs-h.hc0{animation:glowPulse 2.6s ease-in-out infinite}
@keyframes glowPulse{0%,100%{box-shadow:0 6px 20px -8px var(--c1),0 0 0 1px rgba(255,255,255,.12) inset}50%{box-shadow:0 8px 34px -4px var(--c1),0 0 0 1px rgba(255,255,255,.25) inset}}
.sb.on{box-shadow:0 0 0 1px rgba(56,189,248,.4),0 4px 16px -2px rgba(14,165,233,.55)}
.showmore{box-shadow:0 6px 22px -6px rgba(19,25,33,.7);transition:.2s}.showmore:hover{box-shadow:0 0 20px rgba(254,189,105,.7);color:var(--yellow)}
.sf-soc a:hover{box-shadow:0 0 18px rgba(254,189,105,.8)}
.cnt{box-shadow:0 0 0 1px rgba(14,165,233,.2)}
.chip.act{box-shadow:0 0 12px rgba(14,165,233,.5)}
@media(prefers-reduced-motion:reduce){.hs-h.hc0{animation:none}.card,.buy{transition:none}}
</style>
<link rel="stylesheet" href="/assets/theme.css?v=<?= ASSET_V_IDX ?>">
    <script>
    // Popup / popunder block: ad script se PEHLE chalta hai. Banner ads normal dikhte rahenge, par naya window/tab nahi khulega.
    // (Hamari site me window.open kahin use nahi hota; "View on Amazon" normal link hai, isliye wo chalta rehta hai.)
    (function(){ try { window.open = function(){ return null; }; } catch (e) {} })();
    </script>
    <script>(function(){var u='visit.php?t=1&p='+encodeURIComponent(location.pathname+location.search)+'&r='+encodeURIComponent(document.referrer);if(navigator.sendBeacon){navigator.sendBeacon(u)}else{fetch(u,{keepalive:true})}})();</script>
    
    <script async src="https://js.mbidadm.com/static/scripts.js" data-admpid="432978"></script> 
    
</head>
    
<body>

<a class="skip" href="#main">Skip to main content</a>
<header class="hdr" role="banner"><div class="hdr-in">
  <button class="burger" id="burger" aria-label="Open menu" aria-controls="side" aria-expanded="false"><span class="bl" aria-hidden="true"><i></i><i></i><i></i></span></button>
  <a href="/" class="logo" id="logo" aria-label="Discounted Products - Home"><img src="/images/logo-mark.png" alt="" width="38" height="38" fetchpriority="high" decoding="async"><span class="lw"><span><b>Discounted</b> Products</span><small>Live Amazon deals</small></span></a>
  <div class="search" role="search">
    <label class="sr" for="q">Search deals</label>
    <input type="search" id="q" placeholder="Search brands, products, category..." autocomplete="off">
    <button class="x" id="qx" hidden aria-label="Clear search">&#10005;</button>
    <button class="sbtn" id="qgo" type="button" aria-label="Search"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg></button>
  </div>
  <button class="homebtn" id="homeBtn">🏠 Home</button>
</div></header>
    


<div class="work">
  <div class="ov" id="ov"></div>
  <aside class="side" id="side" aria-label="Menu and filters"></aside>

  <main class="main" id="main" tabindex="-1">
    <nav class="bcx" aria-label="Breadcrumb"><ol><li><a href="/">Home</a></li><li><a href="/#catgridBox">Shop by Category</a></li><li><a href="#about-site">About Our Facilities</a></li></ol></nav>
    <section class="catgrid" id="catgridBox">
      <div class="cg-h"><span>📚 Shop by Category</span><button id="cgAll">All categories →</button></div>
      <div class="cg" id="cg"></div>
    </section>

    <div class="vh">
      <div class="vt">
        <h1 id="vt">Top Deals</h1>
        <span class="cnt" id="cnt" aria-live="polite">...</span>
        <select class="sort" id="sort" hidden>
          <option value="rel">Sort by</option>
          <option value="disc">Discount: High → Low</option>
          <option value="save">You Save: High → Low</option>
          <option value="plh">Price: Low → High</option>
          <option value="phl">Price: High → Low</option>
          <option value="rate">Rating: High → Low</option>
          <option value="pop">Most Bought</option>
        </select>
      </div>
      <div class="chips" id="chips"></div>
    </div>

          <div class="adbox"><div class="adbox"><div data-banner-id="2018474"></div></div></div>
      
    <!-- HOME: category / brand / discount wise sections -->
    <div id="home">
      <div class="grid"><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div><div class="sk"></div></div>
    </div>
    <div id="homeSentinel" style="height:1px"></div>

    <!-- LIST: filtered / search results -->
    <div id="list" hidden>
      <div class="grid" id="grid"></div>
      <button class="showmore" id="more" hidden>Show more</button>
    </div>
      
      
      <div class="adbox"><div class="adbox"><div data-banner-id="2018472"></div></div></div>

    <footer class="sf">
        
        
        
      <div class="sf-in">
        <div class="sf-brand"><a class="sf-logo" href="/"><img src="/images/logo-mark.png" alt="" width="44" height="44" loading="lazy"><span><b>Discounted Products</b><small>Live Amazon deals &amp; loots, updated daily</small></span></a></div>
        <nav class="sf-links" aria-label="Footer">
<?php foreach ($footer_links as $fl): ?>
          <a href="<?= htmlspecialchars($fl[1]); ?>"><?= htmlspecialchars($fl[0]); ?></a>
<?php endforeach; ?>
        </nav>
        <div class="sf-soc">
<?php foreach ($social as $so): if ($so[2] === '') continue; ?>
          <a href="<?= htmlspecialchars($so[2]); ?>" target="_blank" rel="noopener nofollow" aria-label="<?= htmlspecialchars($so[1]); ?>" title="<?= htmlspecialchars($so[1]); ?>"><i class="fa-brands <?= htmlspecialchars($so[0]); ?>"></i></a>
<?php endforeach; ?>
        </div>
      </div>
      <div class="sf-c">© <?= date('Y'); ?> discounted-products.liveblog365.com · As an Amazon Associate I earn from qualifying purchases. This is an independent website and is not owned by or affiliated with Amazon. Price and availability can change on Amazon.</div>
    </footer>

    <!-- SEO: site facilities content (visible, indexable) -->
<style>
.sf{margin-top:26px;transition:box-shadow .35s ease}
.sf-links a,.sf-soc a{transition:color .25s ease,background .25s ease,box-shadow .3s ease,text-shadow .3s ease}
.sf-links a:hover{text-shadow:0 0 12px rgba(242,176,74,.6)}
.sf-soc a:hover{box-shadow:0 0 0 3px rgba(242,176,74,.35),0 0 18px rgba(242,176,74,.55)!important}
.seo-about{background:#fff!important;border:1px solid #fff!important;box-shadow:0 0 0 1px rgba(16,88,96,.18),0 10px 30px -12px rgba(16,88,96,.35),0 0 26px rgba(242,176,74,.14);transition:box-shadow .4s ease,transform .4s ease}
.seo-about:hover{box-shadow:0 0 0 1px rgba(16,88,96,.3),0 14px 36px -12px rgba(16,88,96,.45),0 0 30px rgba(242,176,74,.25)}
.seo-about img{transition:box-shadow .35s ease,transform .35s ease}
.seo-about img:hover{box-shadow:0 0 0 3px rgba(242,176,74,.45),0 0 24px rgba(242,176,74,.45)}
.seo-about a{color:#106068;transition:color .2s ease,text-shadow .25s ease}.seo-about a:hover{color:#c7791a;text-shadow:0 0 10px rgba(242,176,74,.5)}
.seo-about h2{transition:color .25s ease,text-shadow .3s ease}.seo-about h2:hover{text-shadow:0 0 14px rgba(242,176,74,.45)}
.seo-about table{border-radius:8px;overflow:hidden}.seo-about tbody tr{transition:background .25s ease}.seo-about tbody tr:hover{background:#fff8ec}
.seo-rv{opacity:0;transform:translateY(14px);transition:opacity .6s ease,transform .6s ease}.seo-rv.in{opacity:1;transform:none}
@media(prefers-reduced-motion:reduce){.seo-rv{opacity:1;transform:none;transition:none}}
.bcx{max-width:100%;margin:8px 0 0;font-size:13px;color:#565959}
.bcx ol{list-style:none;display:flex;flex-wrap:wrap;gap:4px;margin:0;padding:0}
.bcx li+li:before{content:"\203A";margin-right:4px;color:#8a9a9c}
.bcx a{color:#106068;text-decoration:none;padding:2px 6px;border-radius:6px;transition:background .25s ease,box-shadow .3s ease}
.bcx a:hover{background:#fff;box-shadow:0 0 0 1px rgba(16,88,96,.3),0 0 14px rgba(242,176,74,.45)}
.bcx [aria-current]{font-weight:700;color:#0f1111}
</style>
<style>
.seo-about{max-width:980px;margin:28px auto 8px;padding:22px 20px;background:#fff;border:1px solid #d5d9d9;border-radius:12px;color:#0f1111;line-height:1.7;font-size:15px}
.seo-about h2{font-size:21px;margin:30px 0 10px;padding-top:6px;color:#0e2a30;line-height:1.3}
.seo-about>article>h2:first-child{font-size:25px;margin-top:0}
.seo-about h3{font-size:17px;margin:18px 0 6px;color:#0f1111}
.seo-about p{margin:0 0 12px}.seo-about ul,.seo-about ol{margin:0 0 14px;padding-left:22px}.seo-about li{margin:4px 0}
.seo-about figure{margin:16px 0}.seo-about img{max-width:100%;height:auto;border-radius:10px;display:block}
.seo-about figcaption{font-size:13px;color:#565959;margin-top:6px}
.seo-about table{width:100%;border-collapse:collapse;margin:12px 0 18px;font-size:14px}
.seo-about th,.seo-about td{border:1px solid #d5d9d9;padding:8px 10px;text-align:left;vertical-align:top}.seo-about th{background:#f0f2f2}
.seo-about dt{font-weight:700;margin-top:8px}.seo-about dd{margin:0 0 6px 0}
.seo-about .seo-note{font-size:13px;color:#565959;border-top:1px solid #e7e7e7;padding-top:12px;margin-top:20px}
</style>
<section class="seo-about" id="about-site" aria-label="About Discounted Products and its facilities">
<script type="application/ld+json">{"@context": "https://schema.org", "@graph": [{"@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": "What is Discounted Products?", "acceptedAnswer": {"@type": "Answer", "text": "It is a free deals discovery website that collects discounted Amazon India products, shows their price, MRP, discount and offers, and sends you to Amazon.in to buy."}}, {"@type": "Question", "name": "Is Discounted Products an official Amazon website?", "acceptedAnswer": {"@type": "Answer", "text": "No. It is an independent website that participates in the Amazon Associates programme. Amazon and its logo are trademarks of Amazon.com, Inc. or its affiliates."}}, {"@type": "Question", "name": "Do I pay extra when I buy through your links?", "acceptedAnswer": {"@type": "Answer", "text": "No. The price is the same as on Amazon. We may earn a small commission on qualifying purchases at no extra cost to you."}}, {"@type": "Question", "name": "How often are the deals updated?", "acceptedAnswer": {"@type": "Answer", "text": "Newly added products are checked right away, and existing products are refreshed in rotation, oldest first. Because updates depend on Amazon's availability, timing can vary."}}, {"@type": "Question", "name": "Why does a price differ from what I see on Amazon?", "acceptedAnswer": {"@type": "Answer", "text": "Amazon prices change frequently. Our card shows the price from the last update. Always trust the price on the Amazon page at checkout."}}, {"@type": "Question", "name": "How many categories are there?", "acceptedAnswer": {"@type": "Answer", "text": "There are twenty main categories, plus an Other Products group for anything that does not fit them."}}, {"@type": "Question", "name": "Can I filter for coupons or bank offers?", "acceptedAnswer": {"@type": "Answer", "text": "Yes. Use the filter chips under the heading to show products with coupons, bank offers, EMI, Prime, Amazon's Choice, limited time deals and more."}}, {"@type": "Question", "name": "What does the limited time deal badge mean?", "acceptedAnswer": {"@type": "Answer", "text": "It means Amazon has marked the offer as time-bound. It may end soon or when stock is finished, so check it quickly."}}, {"@type": "Question", "name": "Why was a deal removed?", "acceptedAnswer": {"@type": "Answer", "text": "Our cleanup removes deals whose discount has become too small or dropped sharply, and products that have not shown a worthwhile discount for a long time."}}, {"@type": "Question", "name": "Do I need to create an account?", "acceptedAnswer": {"@type": "Answer", "text": "No. You can use every feature without signing up."}}, {"@type": "Question", "name": "Is the website safe?", "acceptedAnswer": {"@type": "Answer", "text": "It uses HTTPS and security protections, and it never asks for payment details. You complete purchases on Amazon."}}, {"@type": "Question", "name": "Can developers use your data?", "acceptedAnswer": {"@type": "Answer", "text": "Yes, within the rules shown on the Developer API page."}}, {"@type": "Question", "name": "How can I report a wrong price or a broken link?", "acceptedAnswer": {"@type": "Answer", "text": "Please use the contact details on the Privacy Policy page and include the product name so we can check it."}}]}, {"@type": "Article", "headline": "Discounted Products: Everything Our Amazon Deals Website Offers You", "inLanguage": "en-IN", "image": "https://discounted-products.liveblog365.com/images/banner-live-deals.png", "author": {"@type": "Organization", "name": "Discounted Products"}, "publisher": {"@type": "Organization", "name": "Discounted Products", "logo": {"@type": "ImageObject", "url": "https://discounted-products.liveblog365.com/images/logo.png"}}, "mainEntityOfPage": "https://discounted-products.liveblog365.com/", "wordCount": 7886}]}</script>
<article>
<nav class="bcx" aria-label="Breadcrumb"><ol><li><a href="/">Home</a></li><li><a href="/#catgridBox">Shop by Category</a></li><li><span aria-current="page">About Our Facilities</span></li></ol></nav>
<h2 id="about-facilities">Discounted Products: Everything Our Amazon Deals Website Offers You</h2>
<p>Discounted Products is a free deals discovery website built for shoppers in India who want to find genuine Amazon discounts quickly, without scrolling through thousands of irrelevant listings. Every day, thousands of products on Amazon.in change price. Some drop by five percent, some by fifty, and a few appear for only a couple of hours as a limited time deal, a coupon offer or a bank discount. Finding those moments by yourself is slow and tiring. Our website does that work for you: it collects discounted Amazon products, refreshes their price details automatically, organises them into easy categories and presents them in a clean, fast, mobile-friendly store layout.</p>
<p>This page explains, in plain language, every facility available on the website, how each one works, and how you can use them together to save more money on your online shopping. Whether you are looking for the best mobile phone deals, a budget laptop, kitchen appliances, fashion, beauty products or small everyday items, the tools described below are designed to get you to a good deal in a few taps. Please remember that Discounted Products is an independent website and an Amazon Associates affiliate; we do not sell products ourselves and the final price, delivery and stock are always confirmed on Amazon.in at the time you buy.</p>
<figure><img src="/images/banner-live-deals.png" alt="Live Amazon India deals and loot offers on the Discounted Products website" width="1200" height="630" loading="lazy" decoding="async"><figcaption>Live Amazon India deals, refreshed regularly on Discounted Products.</figcaption></figure>

<h3>Why a dedicated deals website is useful</h3>
<p>Amazon is a huge marketplace, and its own search results are sorted mainly by relevance and sponsored placement, not by how much money you save. A deals website flips that logic. Instead of asking "what matches my keyword?", you can ask "what is cheapest right now compared with its usual price?". That small change makes a large difference during sale seasons, when thousands of listings advertise a discount but only some of them are truly good. By showing the price, the original MRP, the percentage off, the amount you save in rupees and extra signals such as coupons and bank offers side by side, we help you compare deals at a glance.</p>
<p>Another reason shoppers prefer a curated deals feed is time. A typical person does not want to open fifty product pages to learn that forty-five of them have only a tiny discount. Our listing pre-filters the feed so the strongest discounts are easy to reach, and our cleanup system removes products whose discount has collapsed. The result is a shorter, fresher list that respects your time and your data plan.</p>

<h3>What you will find in this guide</h3>
<ul>
<li>How the live deals feed is built and refreshed</li>
<li>How categories, search, filters and sorting work</li>
<li>What each badge, coupon and offer label means</li>
<li>How price, MRP, discount and savings are calculated and shown</li>
<li>How expired and weak deals are removed automatically</li>
<li>How we keep the website fast on mobile and slow networks</li>
<li>Our approach to privacy, safety and affiliate transparency</li>
<li>Developer tools, deal alerts and shopping tips for sale seasons</li>
</ul>

<h2 id="live-feed">Facility 1: A Live Feed of Amazon Deals and Loot Offers</h2>
<p>The heart of the website is the live deals feed on the home page. Each card in the feed represents one Amazon product that currently shows a price benefit. A card contains the product image, the product title, the selling price, the MRP that is crossed out, the discount percentage, the money you save, the rating and the number of ratings, and one or more small badges. At the bottom of every card is a clear button that opens the product page on Amazon.in, where you can read full details, check seller information and complete your purchase safely.</p>
<p>Deals reach the feed in two ways. First, new products are added when they are submitted through our deal channels. As soon as a new product is saved, our updater is triggered so that the product receives its real title, price, image and rating from Amazon without waiting for a long schedule. Second, products that are already in the feed are re-checked in a rotating order, with the oldest information refreshed first. This means that no product is forgotten, and the feed gradually stays close to what Amazon is showing.</p>
<p>The home page also puts recently added and recently updated deals first. If a product has just been inserted, or its price has just been refreshed, it is likely to be among the first cards you see. This keeps the page lively for people who visit several times a day, because new opportunities appear at the top instead of being buried under old listings.</p>

<h3>Loot deals, lightning deals and limited time offers</h3>
<p>In Indian online shopping slang, a "loot" is a deal so good that it feels like you are getting the product for almost nothing. Real loot deals are rare, short-lived and often limited by stock. Our feed highlights products with very high discount percentages and marks the ones that Amazon labels as a limited time deal. When you see a limited time badge, remember that such offers can end quickly or sell out; if you like a product, check it soon and do not wait for hours.</p>
<p>We never promise that a deal will stay available. Prices on Amazon can change many times in a day, and a product can go out of stock even while you are reading its description. That is why every card sends you to Amazon for the final confirmation, and why our system keeps re-checking the information instead of treating it as permanent.</p>

<h3>Fresh information instead of stale listings</h3>
<p>Many deal blogs publish a list once and never update it. Readers then click on offers that ended days ago and feel disappointed. Discounted Products avoids that problem with automatic updates and a cleanup routine. The updater works in small batches, spaced out with short pauses so that requests look natural and do not overload anyone's server. If Amazon temporarily slows down or refuses requests, the updater waits and tries again later, using an increasing cool-down period instead of hammering the site. During such a pause the older information stays available rather than being erased.</p>

<h2 id="categories">Facility 2: Twenty Easy Shopping Categories Plus Other Products</h2>
<p>Browsing by category is the fastest way to reach the kind of product you want. The sidebar menu on desktop, and the slide-in menu on mobile, lists twenty carefully chosen categories. On the home page you also see a "Shop by Category" grid with icons so that you can jump to a section with a single tap. Products that do not clearly fit any of the main groups are collected under "Other Products", so nothing is lost or hidden.</p>
<p>The categories are designed around how Indian shoppers actually search. Instead of a long, confusing tree of nested sections, you get a flat list that covers the most popular needs: mobiles and accessories, laptops and computers, televisions and home entertainment, audio and headphones, smartwatches and wearables, cameras, gaming, home and kitchen appliances, furniture and decor, fashion for men, women and kids, footwear, beauty and personal care, health and wellness, grocery and gourmet, books and stationery, toys and baby products, sports and fitness, automotive accessories, tools and home improvement, and pet supplies.</p>

<h3>Mobiles, tablets and accessories</h3>
<p>Smartphones are the most searched deal category in India. In this section you can find phones from budget to premium ranges, along with chargers, cables, power banks, cases, screen guards, memory cards and Bluetooth accessories. Discounts on phones often combine a direct price cut with a bank offer or an exchange bonus. Our cards show when a bank offer or an EMI option is available so you can plan your payment before you open Amazon. When you compare phones, look at the processor, RAM and storage variant, battery size, camera quality and the software update policy, not just the discount percentage.</p>
<p>Accessories frequently have the highest percentage discounts, because their MRP is often inflated. A cable with a printed price of one thousand rupees that sells for one hundred and fifty looks like an eighty-five percent deal, but its real usefulness depends on build quality, certified safety and reviews. Use the rating and the number of ratings on each card as a first quality check, and read recent reviews on Amazon for anything that will be plugged into a power source.</p>

<h3>Laptops, computers and office technology</h3>
<p>Laptops, monitors, keyboards, mice, printers, routers and storage devices appear in the computers category. Discounts in this group are usually smaller in percentage but larger in rupees, so the "You Save" amount is especially helpful. A five thousand rupee saving on a laptop may matter more than a seventy percent discount on a mouse pad. Sort by "You Save: High to Low" to see which offers put the most money back in your pocket.</p>

<h3>Televisions, audio and entertainment</h3>
<p>Smart televisions, soundbars, speakers, headphones and earbuds are popular during festive sales. Look for panel type, resolution, refresh rate, operating system and warranty on the Amazon page. For earbuds and headphones, battery life, noise cancellation quality and comfort are more important than brand names. A deal on a well-reviewed product from a lesser known brand is often better than a small discount on a famous name.</p>

<h3>Home, kitchen and appliances</h3>
<p>Mixer grinders, air fryers, water purifiers, vacuum cleaners, kettles, cookware, storage containers, bedsheets, cleaning supplies and small appliances are among the most frequently discounted items. Home and kitchen deals tend to be reliable value because many products are everyday needs with steady demand. Check wattage, capacity, material and warranty, and prefer products with a good number of ratings.</p>

<h3>Fashion, footwear and lifestyle</h3>
<p>Clothing, footwear, watches, bags and jewellery often show large discounts because brands regularly adjust MRP. For fashion, size and return policy matter as much as price. Always confirm the size chart and return window on Amazon before purchase, and read reviews that mention fit and fabric quality.</p>

<h3>Beauty, health and personal care</h3>
<p>Skincare, haircare, grooming tools, supplements and wellness devices are covered in this group. For products you apply to your skin or consume, check the expiry date, seller name and ingredient list, and buy from sellers that Amazon marks as fulfilled by Amazon or from official brand stores whenever possible.</p>

<h3>Books, toys, sports and everything else</h3>
<p>Stationery, books, toys, baby care, fitness gear, car accessories, tools and pet supplies complete the list. Anything we cannot place in these groups appears in Other Products, so unusual finds are still easy to discover.</p>

<h2 id="search-filters">Facility 3: Instant Search, Smart Filters and Sorting</h2>
<p>The search bar at the top of every page searches the whole deals feed as you type. You can enter a brand, a product type, a model name or a category word such as "earbuds", "air fryer" or "smartwatch". Because the search runs inside your browser on data that has already loaded, results appear almost instantly and you do not have to wait for a new page to open. Multiple words narrow the result: every word you type must appear somewhere in the product information, so "wireless earbuds boat" shows only items that match all three words.</p>
<p>Below the heading of the deals list you will find filter chips. These are one-tap switches that narrow the feed by a property you care about. Typical chips include deals added today, Prime eligible products, Amazon's Choice items, limited time deals, best sellers, products with a coupon, products with a bank offer, products with EMI available, low price items and hot deals with a very large discount. You can combine chips, for example Prime plus coupon, to find products that meet several conditions at once. The page address also remembers your choices, so you can bookmark or share a filtered view with friends and family.</p>

<h3>Sorting the list the way you shop</h3>
<p>Different shoppers value different things, so the sort menu lets you reorder the list. You can sort by highest discount percentage, by largest rupee saving, by lowest price, by highest price, by best rating or by most bought. A student buying stationery may want the lowest price first. Someone replacing a washing machine may prefer the largest rupee saving. A cautious buyer may sort by rating and then read reviews on the top few products. Having all of these options in one place saves a great deal of time.</p>

<h3>Home view versus list view</h3>
<p>When you first arrive, the home page shows sections that give a quick tour of the feed: top deals, new arrivals and category rows. As soon as you search, pick a category or enable a filter, the page switches to a list view with a grid of cards and a "Show more" button. This design keeps the first screen light and fast while still letting you dig as deep as you want. The list loads in small pages so your phone never has to draw thousands of cards at once.</p>

<h2 id="badges">Facility 4: Clear Badges, Coupons and Offer Labels</h2>
<p>Every product card can carry labels that explain why the deal might be attractive. Understanding them helps you judge a deal in seconds.</p>
<ul>
<li><strong>Discount percentage:</strong> the difference between the printed MRP and the current selling price, shown as a percentage. A bigger number is not automatically better, because MRP can be inflated, but it is a useful first signal.</li>
<li><strong>You Save:</strong> the exact rupee amount between MRP and selling price. This is often the most honest number because it translates the discount into real money.</li>
<li><strong>Limited time deal:</strong> Amazon marks the offer as time-bound. It may end at a fixed time or when allocated stock is finished.</li>
<li><strong>Amazon's Choice:</strong> a label Amazon gives to well-rated, well-priced products that are available for quick shipping. It is a helpful hint but not a guarantee of quality.</li>
<li><strong>Best Seller:</strong> the product ranks highly in its category by sales. Popularity usually means many people tested it, though trends vary by season.</li>
<li><strong>Prime:</strong> the item is eligible for Prime delivery benefits, which usually means faster shipping and easier returns.</li>
<li><strong>Coupon:</strong> an extra discount that you can apply on the product page by clicking the coupon button before checkout. Coupons are easy to miss, so we mention them on the card.</li>
<li><strong>Bank offer and EMI:</strong> payment-linked benefits such as instant discount on certain cards or no-cost instalments. Terms, minimum order values and validity are shown on Amazon.</li>
<li><strong>Bought in past month:</strong> a rough indicator of how many customers purchased the product recently, which signals demand.</li>
</ul>
<p>Labels are collected automatically from the Amazon product page. Because Amazon can change them at any time, the label you see on our card is a snapshot from the last update, and Amazon's page is the final source of truth.</p>

<h3>How coupons are shown</h3>
<p>A coupon is different from a normal price cut. The shelf price may remain the same, but a tick box on the product page lets you claim an extra rupee or percentage discount at checkout. Many people miss it and pay more than necessary. When our updater finds coupon text on a page, it saves the text and shows it in the card, reminding you to look for the coupon button on Amazon. Always confirm that the coupon is applied before you place the order.</p>

<h2 id="pricing">Facility 5: Transparent Price, MRP and Savings Display</h2>
<p>Price transparency is a basic promise of the website. For each product we try to show four numbers together: the current price, the MRP, the discount percentage and the saving in rupees. The current price comes from the Amazon page at the time of the last update. The MRP is the crossed-out maximum retail price shown on the same page. The discount percentage is either read directly from Amazon or calculated from the two prices, and the saving is simply the MRP minus the price.</p>
<p>Because prices change, every card also carries information about when its data was last refreshed, and the feed is ordered so that recently refreshed products appear sooner. If a product has no price yet, it is a new submission that is waiting for its first update, and we do not treat it as a bad deal; it simply appears with basic information until the updater completes the first check.</p>

<h3>Is a high discount always a good deal?</h3>
<p>No. Some sellers list a very high MRP that the product never actually sold for, which makes a normal price look like a huge discount. To judge a deal more reliably, compare the current price with other similar products, read recent customer reviews, check the seller and warranty, and, if you have time, look at the price history on the Amazon page when it is available. A trustworthy deal has a sensible MRP, many positive ratings and a reputable seller. Treat any discount above eighty percent with extra care, especially on electronics, and verify that the item is genuine, new and covered by warranty.</p>

<h3>Understanding rupee savings versus percentage savings</h3>
<p>A fifty percent discount on a one hundred rupee item saves fifty rupees. A ten percent discount on a forty thousand rupee television saves four thousand. Percentages are great for spotting unusual price drops, while rupee savings are better for deciding where to spend your attention. That is why both are shown and both can be used to sort the list.</p>

<h2 id="cleanup">Facility 6: Automatic Cleanup of Expired and Weak Deals</h2>
<p>A deals website is only useful if it removes old offers. Our cleanup routine runs in the background and checks the stored deals regularly. It applies simple, transparent rules. Products whose current discount has fallen below the minimum level we want to show are removed. Products whose discount has dropped sharply compared with the last check are removed unless they still have a strong discount, because a collapsing price usually means the sale has ended. Products that have never shown a worthwhile discount for a long period, around three weeks, are also removed to keep the feed focused.</p>
<p>Importantly, the cleanup never deletes a product just because information is missing. A new product that has not yet been checked is left alone, and so is a product that could not be refreshed because Amazon was busy. Only products that have real price information and fail the quality rules are cleaned out. The routine also includes a safety limit, so that if a large percentage of products would be deleted in one run, which would look like an error rather than normal change, it pauses instead of wiping the feed.</p>
<p>This approach keeps the list short, fresh and trustworthy, and it means you rarely click a card to discover that the deal is long gone.</p>

<h2 id="speed-mobile">Facility 7: Fast, Light and Mobile-First Design</h2>
<p>Most of our visitors use a smartphone, often on a mobile network that is not very fast. The website is built with that reality in mind. The page uses a compact layout, system fonts where possible, lazily loaded images, compressed responses and cached data files. Deal data is loaded once and reused for searching, filtering and sorting, so after the first load you can move around the site without waiting. Images below the visible area load only when you scroll near them, which saves data and makes the first screen appear quickly.</p>
<p>The header and the sidebar are built so that your browser's address bar can hide while you scroll, giving you more room to see products on small screens. Buttons are large enough for thumbs, text has good contrast on a white background, and the colours are inspired by familiar e-commerce interfaces so that the design feels natural from the first visit. On desktop, the sidebar stays visible so that categories and filters are always one click away. On mobile, a menu button opens a slide-in panel that can be closed by tapping outside it or pressing the escape key.</p>

<h3>Accessibility for everyone</h3>
<p>Good design should work for all visitors. We provide a skip link for keyboard users, meaningful labels on form fields, visible focus outlines, descriptive image text, and semantic page structure with a single main heading and logical subheadings. Screen readers can announce the number of results as it changes. If you notice anything that is hard to use, please let us know so we can improve it.</p>

<h3>Works on any modern browser</h3>
<p>The website runs in current versions of Chrome, Edge, Firefox, Safari and Samsung Internet. It does not need any app installation. You can also add the site to your home screen to open it like an app, using the built-in web app manifest and icons.</p>

<h2 id="categories-grid">Facility 8: Shop by Category Grid on the Home Page</h2>
<p>At the top of the home page you will find a visual grid of categories. Each tile has an icon and a short name, and tapping it opens the matching list instantly. This is useful when you do not have a precise product in mind and simply want to browse: you might open the kitchen tile on a Sunday morning to look for appliances, or the mobiles tile when your phone battery is dying. The "All categories" link opens the full menu so you can see the complete list in one place. The grid, the sidebar and the filters all work from the same data, which keeps the counts consistent.</p>
<figure><img src="/images/banner-discounted-products.png" alt="Browse discounted products by category on Discounted Products" width="1200" height="630" loading="lazy" decoding="async"><figcaption>Browse discounted products by category, from mobiles to home and kitchen.</figcaption></figure>

<h2 id="new-first">Facility 9: Newest and Recently Updated Deals First</h2>
<p>When a product is added or its information is refreshed, it moves toward the top of the home feed. This is helpful for visitors who check the site several times a day, because the page always begins with the most recent activity. For you, it means the earliest view of a new loot deal, before it has been seen by large numbers of shoppers. For us, it keeps the content active without manual sorting.</p>
<p>Behind the scenes, the data file stores two times for each product: when it was added and when it was last updated. The page takes the later of the two and sorts the list by it. Products that are waiting for their first check are placed carefully so that they do not push proven deals out of view, and refreshed deals rise as soon as their new data is saved.</p>

<h2 id="updater">Facility 10: Automatic Amazon Product Updater</h2>
<p>The updater is the engine of the website. It reads product links stored in our database, visits each Amazon page politely, and extracts the information shown on the page: title, brand, category path, price, MRP, discount, coupon text, main image, rating, number of ratings, delivery message, stock status, and badges such as Prime or Amazon's Choice. It then writes the result into a compact data file used by the website. This is what makes the cards show real information instead of just a link.</p>
<h3>Rules that keep the updater fair and safe</h3>
<ul>
<li><strong>Newest first:</strong> products that are brand new, or that were just inserted, are processed before older ones so they appear on the site quickly.</li>
<li><strong>Database order:</strong> after new items, products are handled in the order of their database id, so every product eventually gets its turn.</li>
<li><strong>Small batches:</strong> each run handles a limited number of products, with random short pauses between requests, to avoid overloading Amazon.</li>
<li><strong>Triggered by new deals:</strong> whenever a new deal is inserted, the updater starts right away for that deal instead of waiting for a timer.</li>
<li><strong>Back-off when blocked:</strong> if Amazon refuses requests or shows a verification page, the updater stops, waits and tries later with longer and longer pauses.</li>
<li><strong>Safe writing:</strong> data is saved in steps, using file locks, so that visitors never see a half-written file.</li>
<li><strong>Old data is preserved:</strong> if a refresh fails, the previous information stays in place.</li>
</ul>
<p>These rules protect both the website and the platform it depends on. Polite behaviour keeps the service running smoothly for everyone.</p>

<h2 id="developer-api">Facility 11: Developer API and Open Deal Data</h2>
<p>Developers, bloggers and Telegram or WhatsApp channel owners can use the data behind the website. The Developer API page explains the structure of the deals data file and how to read it in common programming languages. Each deal record includes an id, the product link, a description, and a block of details covering basic information, images, pricing, rating, badges, offers, delivery, availability and a short summary of what customers like or dislike. You can use it to build your own widgets, price comparison tools or alert bots. Please follow the usage rules on that page, give a visible credit where requested, and avoid sending excessive requests.</p>

<h2 id="deal-finder">Facility 12: Amazon Deal Finder Tool</h2>
<p>The Amazon Deal Finder is a companion page that helps you check a specific product. Instead of browsing, you can paste or search for a product and use the tool to review the information we hold about it. It is designed for those moments when you already know what you want and need to decide whether the current price is attractive. Use it together with the main feed for the best result.</p>

<h2 id="affiliate-links">Facility 13: Affiliate Links with Full Transparency</h2>
<p>Discounted Products participates in the Amazon Associates programme. This means that when you click a product button and then make a qualifying purchase on Amazon.in, we may earn a small commission at no extra cost to you. The price you pay is the same as it would be if you visited Amazon directly. This commission is how we pay for hosting and development while keeping the website free for visitors.</p>
<p>Our affiliate links are marked and our editorial approach does not change based on commission rates. We show the deals that match our discount rules, not the ones that pay more. We also keep a tag updater tool in a protected admin area so that the correct tracking tag is applied consistently across all outbound links. As an Amazon Associate we earn from qualifying purchases.</p>
<h3>What this means for you</h3>
<p>You pay nothing extra, you always complete checkout on Amazon, and you keep all Amazon protections such as the return policy and customer service. We never ask for your Amazon password, card number or any payment detail on our website. If a message or page claims to be from us and asks for such details, do not trust it.</p>

<h2 id="privacy-safety">Facility 14: Privacy and Safe Browsing</h2>
<p>We collect as little as possible. You do not need to create an account, log in or give an email address to use the deals feed. A basic visitor counter records anonymous visit information to help us understand traffic, and the details are protected behind an admin password. Standard web server logs and third-party advertising scripts may process technical data such as your IP address and browser type; please read the Privacy Policy page for details and your choices.</p>
<p>The website is served over HTTPS, uses security headers, blocks direct access to internal files, and keeps admin pages behind a login with protection against repeated password attempts. These steps reduce the chance of misuse and keep your visits safe.</p>

<h2 id="admin">Facility 15: Protected Admin Area</h2>
<p>Behind the scenes, a password-protected admin area lets the site owner view visit statistics, update the Amazon Associates tag and check the status of the product updater, including logs and the cool-down state. Sessions are protected with tokens, passwords are stored using strong hashing, and repeated wrong attempts temporarily lock the login. The area is excluded from search engines and is not linked publicly.</p>

<h2 id="how-to-use">How to Use Discounted Products in Five Simple Steps</h2>
<ol>
<li><strong>Open the home page.</strong> Look at the top deals and the newest arrivals. These are the products that were most recently added or refreshed.</li>
<li><strong>Pick a category or search.</strong> Use the category grid, the sidebar menu or the search bar. Type a product name or a brand and the list narrows immediately.</li>
<li><strong>Apply filters and sorting.</strong> Switch on chips such as Prime, coupon or bank offer, then sort by discount, savings, price or rating.</li>
<li><strong>Read the card.</strong> Check the price, MRP, discount, saving, rating, number of ratings and badges. Compare two or three similar products.</li>
<li><strong>Open on Amazon and confirm.</strong> Tap the button, verify the price, seller, delivery date, warranty and return policy, apply any coupon, and then decide.</li>
</ol>
<p>Following this routine takes only a couple of minutes and often saves hundreds or thousands of rupees. The key habit is the final confirmation on Amazon: it protects you from price changes and out-of-stock surprises.</p>

<h2 id="shopping-tips">Smart Shopping Tips for Amazon Deals in India</h2>
<h3>Decide your budget and needs first</h3>
<p>A discount is only useful if you needed the product. Before you start browsing, write down what you need, the maximum amount you want to spend, and the features that matter. This stops impulse buying, which is the biggest reason people spend more during sales. If a deal does not match your list, skip it even if the percentage looks exciting.</p>
<h3>Compare the final price, not the headline</h3>
<p>Include delivery fees, coupons, bank offers, exchange values and instalment charges. A product with a slightly higher price but free delivery, a coupon and a card discount can be cheaper overall. Equally, a cheap price with a high delivery fee, or an EMI with interest, may not be a real saving.</p>
<h3>Check ratings the right way</h3>
<p>Look at both the star rating and the number of ratings. A product with 4.4 stars from twenty thousand buyers is usually more reliable than one with 4.9 stars from thirty buyers. Read the lowest-rated recent reviews to see if the problems are about issues that matter to you, such as battery, sizing, noise or durability.</p>
<h3>Look at the seller and fulfilment</h3>
<p>Prefer products sold by the brand's official store or fulfilled by Amazon, which makes returns, replacements and invoices simpler. For electronics, check that the warranty is valid in India and that the invoice will carry GST details if you need it.</p>
<h3>Watch out for fake discount tricks</h3>
<p>Be careful with listings that have no brand, vague titles, very high MRPs, or photos that look copied. If the price looks impossible, it probably is. Genuine deals on popular products rarely exceed what the brand can afford to give. When in doubt, compare with similar products and trust verified reviews.</p>
<h3>Use payment offers wisely</h3>
<p>Card offers and EMI schemes can save money, but only if you would have used that payment method anyway. Do not take a loan or overspend to chase a small benefit. Read the minimum cart value, maximum discount and validity dates in the offer terms.</p>

<h2 id="sale-seasons">Understanding Sale Seasons in India</h2>
<p>Online sales in India follow a predictable calendar, and knowing it helps you time your purchases. The largest events are the festive season sales around Diwali and Navratri, the Republic Day and Independence Day sales, the summer sales for air conditioners, coolers and fans, the monsoon sales for appliances and rain wear, the End of Season sales for fashion, and the year-end sales. There are also smaller themed events such as back-to-school, wedding season, and mobile launch weeks.</p>
<p>During these events, thousands of listings show reduced prices, and Amazon often offers extra bank discounts. The deals feed becomes busy, with many new items added quickly. If you plan a big purchase, such as a television or a refrigerator, start tracking prices a few weeks before the event so you know what a good price really looks like. Then use our filters to find the strongest discounts when the sale begins, and act promptly on limited time deals.</p>
<h3>Off-season bargains</h3>
<p>Some of the best value appears outside the big sales. Winter clothing often gets cheaper in spring, and fans can be discounted in winter. Stock clearance, model changes and new launches can reduce prices at any time. Regular visits to the home page help you notice such opportunities.</p>

<h2 id="category-guides">Mini Buying Guides for Popular Categories</h2>
<h3>Buying a smartphone on discount</h3>
<p>Decide your budget and your top priority: camera, gaming performance, battery life or a clean software experience. Compare at least three models. Check the storage variant on the Amazon page because the discount may apply only to one variant. Make sure the colour and RAM you want are in stock. Verify the warranty, the exchange value of your old phone and any card benefit. Keep the box and invoice until the return window closes, and test the phone thoroughly during the first days.</p>
<h3>Buying earbuds, headphones and speakers</h3>
<p>Think about where you will use them. For travel, active noise cancellation and battery life matter. For workouts, sweat resistance and a secure fit are key. For calls, microphone quality and low latency count. Reviews with audio descriptions help more than star ratings alone. Be aware that very cheap products can have weak batteries, so check recent feedback about durability.</p>
<h3>Buying a laptop</h3>
<p>For students and office use, a modern processor, at least eight gigabytes of memory and a solid state drive are a good baseline. Check the display quality, keyboard comfort, weight and battery claims. Look at whether the operating system is included, and confirm the warranty terms. A bigger discount on an older processor generation is not always better than a smaller discount on a newer one.</p>
<h3>Buying kitchen and home appliances</h3>
<p>Match capacity to your household size. For an air fryer, consider the basket size and the ease of cleaning. For a mixer grinder, compare motor power and jar quality. For a water purifier, check your water source and the filter replacement cost. Remember that service availability in your city matters, so choose brands that have a good service network.</p>
<h3>Buying clothes and shoes online</h3>
<p>Measure yourself and compare with the size chart instead of assuming your usual size. Read comments about fit, colour accuracy and fabric feel. Keep tags intact until you are sure and check the return or exchange rules, especially for innerwear and sale items that may have restrictions.</p>
<h3>Buying beauty and health products</h3>
<p>Check expiry and batch details when the package arrives. Patch test new skincare items. Avoid products from unclear sellers and be cautious about health claims. For supplements and medicines, speak with a qualified professional before use.</p>

<h2 id="price-ranges">Finding Deals for Every Budget</h2>
<p>People shop with very different budgets, and a good deals website should serve all of them. Here is how to use the feed whether you have a few hundred rupees or a few lakhs to spend.</p>
<h3>Deals under five hundred rupees</h3>
<p>This range is full of useful everyday items: phone cables, chargers, kitchen organisers, notebooks, grooming items, small toys, T-shirts, socks, bottles, torches and desk accessories. Because the prices are low, the discount percentage can look huge, so concentrate on quality signals like rating counts and brand reputation. Buy several small items from the same seller together when possible to save on delivery charges. Use the lowest price sort and the Prime filter to find quick, low-cost deliveries.</p>
<h3>Deals between five hundred and two thousand rupees</h3>
<p>Here you will find earbuds, trimmers, smart plugs, backpacks, shoes, watches, mixer attachments, fitness bands, books sets and winter wear. This range is the sweet spot for coupons, because sellers often add an extra percentage off. Check the coupon label on the card, then confirm on the Amazon page that the tick box is applied before checkout.</p>
<h3>Deals between two thousand and ten thousand rupees</h3>
<p>Budget smartphones, smartwatches, soundbars, small appliances, luggage, office chairs, headphones and cookware live in this group. Rupee savings matter more here, so sort by You Save and compare the real difference. A ten percent bank offer can add substantial value, so check eligible cards, but avoid buying only to reach an offer threshold.</p>
<h3>Deals between ten and fifty thousand rupees</h3>
<p>Mid-range and premium phones, laptops, televisions, washing machines and refrigerators sit in this range. Take extra time: compare models, read expert reviews, check warranty and installation terms, and look at delivery dates. Consider no-cost EMI only if you understand the terms and you can pay comfortably. Savings of several thousand rupees are common during sale seasons, but verify the seller and the exact model number.</p>
<h3>Premium and high value purchases</h3>
<p>For expensive items, patience pays. Track the price for a few weeks, note seasonal lows, and decide your target price. Keep the invoice, register the warranty and inspect the product on delivery, recording an unboxing video if the item is fragile or very valuable.</p>

<h2 id="returns-warranty">Returns, Replacements and Warranty: What to Check Before You Buy</h2>
<p>A low price does not help if you cannot return or repair the product. Before you place an order, open the Amazon product page and look at the return policy, which may allow returns, replacements or only refunds for defects. Some categories, such as innerwear, perishable items or customised products, can have limited returns. Electronics may include a replacement window that is shorter than the warranty period. Keep the original packaging and accessories until you are certain you will keep the product.</p>
<p>Warranty can be offered by the brand or by the seller. Look for the phrase "brand warranty" or "manufacturer warranty", and check whether it covers the product in India. Save the digital invoice in your email or phone because service centres usually ask for it. For appliances, ask whether installation or demonstration is free and how to book it. If you face a problem, first contact Amazon customer service through your order page, then the brand's service centre if needed.</p>

<h2 id="editorial">Our Editorial Standards and Data Quality Promise</h2>
<p>We aim to make the information on the website as useful and honest as possible. Product details are collected from public Amazon pages by automated software, and we do not edit prices by hand. We apply consistent rules for which deals appear, based on discount strength and data freshness rather than on commission. We remove weak and outdated deals automatically, and we keep older information until fresh information replaces it, rather than showing blank cards.</p>
<p>We also respect the platforms we depend on. Our updater limits its speed, backs off when asked to slow down and avoids repeated requests to the same page. We do not use personal accounts, we do not scrape private data and we do not attempt to bypass any protection. If a page cannot be read, we wait and try later.</p>
<h3>How you can help</h3>
<p>You can help us improve by reporting broken links, wrong labels or missing categories, by sharing the website with people who would find it useful, and by using our links when you shop on Amazon, which supports the work at no cost to you.</p>

<h2 id="community">Deal Alerts and Community Channels</h2>
<p>Many of our deals are first shared through messaging channels where bots and editors post new offers as they are found. Following those channels gives you a push notification when a new loot appears, while the website gives you a searchable, filterable archive of the current feed. The two work well together: use the channel to learn about a deal quickly and the website to compare it with similar items and check labels before you decide. Look at the links in the website footer to find our social profiles.</p>
<p>Remember that deals shared in public channels can sell out quickly because many people see them at once. If a deal looks attractive and fits your needs, check it promptly, apply any coupon and complete the order only after verifying the details on Amazon.</p>

<h2 id="glossary">Glossary of Deal Terms</h2>
<dl>
<dt>MRP</dt><dd>Maximum Retail Price, the highest price that a seller can legally charge in India for a packaged product.</dd>
<dt>Discount percentage</dt><dd>The share of the MRP that is reduced from the selling price.</dd>
<dt>Loot deal</dt><dd>Popular term for an unusually large discount, often short-lived.</dd>
<dt>Lightning deal</dt><dd>A short, time-limited promotion with limited stock.</dd>
<dt>Coupon</dt><dd>An extra saving that must be selected on the product page.</dd>
<dt>Bank offer</dt><dd>A discount linked to a particular card or bank at checkout.</dd>
<dt>No-cost EMI</dt><dd>An instalment option where the interest is offset by a discount, subject to terms.</dd>
<dt>Prime</dt><dd>A paid Amazon membership that provides faster delivery and other benefits on eligible items.</dd>
<dt>Fulfilled by Amazon</dt><dd>Items stored, packed and shipped by Amazon on behalf of sellers.</dd>
<dt>ASIN</dt><dd>Amazon Standard Identification Number, a ten character code that identifies a product on Amazon.</dd>
<dt>Affiliate link</dt><dd>A link that carries a tracking tag so that a site may earn a commission from a qualifying purchase.</dd>
</dl>

<h2 id="tech-notes">Technical Notes for Curious Visitors</h2>
<p>For readers who like to know how things work: the website is written in plain PHP with a small amount of JavaScript. Product data is stored in a database and in a single JSON file that the browser downloads and caches. The page uses the file modification time as a version number, so when new data is saved your browser fetches it immediately and otherwise uses the cached copy. Filtering, searching and sorting run in the browser. Locks prevent two background jobs from writing at the same time, and gzip compression reduces the page size. Structured data in JSON-LD describes the website, the organisation and the questions answered here so that search engines can understand the page. These choices keep hosting costs low and the experience quick.</p>


<h2 id="quick-checklist">Quick Pre-Purchase Checklist</h2>
<p>Before you tap the buy button on any deal, run through this short checklist. It takes less than a minute and prevents most regrets.</p>
<ol>
<li>Is this product something I actually need, and does it fit my budget?</li>
<li>Does the final price on Amazon match the price on our card, including delivery charges?</li>
<li>Have I applied the coupon and checked the bank offer terms?</li>
<li>Is the seller reliable, and is the product new and covered by warranty?</li>
<li>Do recent reviews mention problems that matter to me?</li>
<li>Is the delivery date acceptable, and is the return window long enough?</li>
<li>Have I compared at least one similar alternative from the same category?</li>
</ol>
<p>If every answer is a comfortable yes, you have probably found a genuinely good deal. If any answer is uncertain, take a little more time; there will always be another offer tomorrow, and the best deals are the ones you do not regret later.</p>

<h2 id="why-choose">Why Shoppers Choose Discounted Products</h2>
<ul>
<li>A single place to find discounts across twenty categories and more</li>
<li>Real product data pulled from Amazon pages, not just copied text</li>
<li>Fresh listings with automatic updates and cleanup of weak deals</li>
<li>Clear numbers: price, MRP, percentage off and rupee savings</li>
<li>Powerful but simple search, filters and sorting</li>
<li>Fast pages that respect mobile data and older phones</li>
<li>No account, no spam and no payment details requested</li>
<li>Transparent affiliate disclosure and privacy practices</li>
</ul>
<p>These strengths work together. The updater feeds the cards, the cleanup keeps them honest, the filters make them useful, and the fast design makes the experience comfortable. That combination is what we mean by a good deals website.</p>

<h2 id="comparison">Deals Website vs Searching Amazon Alone</h2>
<table>
<thead><tr><th>Need</th><th>Amazon search alone</th><th>Discounted Products</th></tr></thead>
<tbody>
<tr><td>Find the biggest discounts</td><td>Results sorted by relevance and ads</td><td>Sort by discount percentage or rupee savings</td></tr>
<tr><td>Spot coupons and bank offers</td><td>Need to open every page</td><td>Shown on the card as labels</td></tr>
<tr><td>Browse by category</td><td>Deep nested menus</td><td>Twenty flat categories plus Other Products</td></tr>
<tr><td>See new deals</td><td>Hard to tell what is new</td><td>Newest and recently updated first</td></tr>
<tr><td>Remove expired offers</td><td>Not applicable</td><td>Automatic cleanup of weak deals</td></tr>
<tr><td>Buy and pay</td><td>On Amazon</td><td>On Amazon (we only link)</td></tr>
</tbody>
</table>

<h2 id="honest-limits">What We Cannot Do: Honest Limits</h2>
<p>It is important to be clear about limitations. We do not control Amazon's prices, stock or delivery. A price shown on our card may have changed by the time you open the product page. Some products may become unavailable. Occasionally Amazon may temporarily block our updater, which can delay refreshes. We do not sell products, handle payments, ship items or manage returns; those are done by Amazon and its sellers. Reviews and ratings come from Amazon customers and are not written by us. Always verify details before buying and use your own judgement.</p>

<h2 id="tips-protect">Staying Safe from Online Shopping Scams</h2>
<ul>
<li>Only complete payment inside the official Amazon website or app.</li>
<li>Never share OTPs, card numbers, PINs or passwords with anyone, even if they claim to be support staff.</li>
<li>Be careful with messages promising a free product, a prize or a refund via a link.</li>
<li>Check that the web address says amazon.in before you sign in.</li>
<li>Do not trust unknown sellers who ask you to pay outside the platform.</li>
<li>Report suspicious listings or messages to Amazon customer service.</li>
</ul>
<p>Our own website will never ask you for sensitive details. Any request of that kind is a warning sign.</p>

<h2 id="faq">Frequently Asked Questions</h2>
<div class="seo-faq">
<h3>What is Discounted Products?</h3>
<p>It is a free deals discovery website that collects discounted Amazon India products, shows their price, MRP, discount and offers, and sends you to Amazon.in to buy.</p>
<h3>Is Discounted Products an official Amazon website?</h3>
<p>No. It is an independent website that participates in the Amazon Associates programme. Amazon and its logo are trademarks of Amazon.com, Inc. or its affiliates.</p>
<h3>Do I pay extra when I buy through your links?</h3>
<p>No. The price is the same as on Amazon. We may earn a small commission on qualifying purchases at no extra cost to you.</p>
<h3>How often are the deals updated?</h3>
<p>Newly added products are checked right away, and existing products are refreshed in rotation, oldest first. Because updates depend on Amazon's availability, timing can vary.</p>
<h3>Why does a price differ from what I see on Amazon?</h3>
<p>Amazon prices change frequently. Our card shows the price from the last update. Always trust the price on the Amazon page at checkout.</p>
<h3>How many categories are there?</h3>
<p>There are twenty main categories, plus an Other Products group for anything that does not fit them.</p>
<h3>Can I filter for coupons or bank offers?</h3>
<p>Yes. Use the filter chips under the heading to show products with coupons, bank offers, EMI, Prime, Amazon's Choice, limited time deals and more.</p>
<h3>What does the limited time deal badge mean?</h3>
<p>It means Amazon has marked the offer as time-bound. It may end soon or when stock is finished, so check it quickly.</p>
<h3>Why was a deal removed?</h3>
<p>Our cleanup removes deals whose discount has become too small or dropped sharply, and products that have not shown a worthwhile discount for a long time.</p>
<h3>Do I need to create an account?</h3>
<p>No. You can use every feature without signing up.</p>
<h3>Is the website safe?</h3>
<p>It uses HTTPS and security protections, and it never asks for payment details. You complete purchases on Amazon.</p>
<h3>Can developers use your data?</h3>
<p>Yes, within the rules shown on the Developer API page.</p>
<h3>How can I report a wrong price or a broken link?</h3>
<p>Please use the contact details on the Privacy Policy page and include the product name so we can check it.</p>
</div>

<h2 id="conclusion">Start Saving Today</h2>
<p>Discounted Products brings together a live deals feed, twenty shopping categories, instant search, helpful filters, clear price information, automatic updates and an honest cleanup process in one fast website. Use the home page to see what is new, apply the filters that match your needs, compare a few options, and then confirm everything on Amazon before you buy. Bookmark the website, return during sale seasons, and share it with family and friends who love a good bargain. Happy shopping, and may your next purchase be a smart one.</p>
<p class="seo-note">Disclosure: As an Amazon Associate we earn from qualifying purchases. Prices, discounts and availability are collected automatically from Amazon.in, can change at any time and must be confirmed on Amazon before you buy. Amazon and the Amazon logo are trademarks of Amazon.com, Inc. or its affiliates.</p>

</article>
</section>

    <button class="btt" id="btt" type="button">Back to top</button>
<script>
(function(){try{var els=document.querySelectorAll('.seo-about h2,.seo-about figure,.seo-about table');if(!('IntersectionObserver' in window)){return;}
els.forEach(function(e){e.classList.add('seo-rv')});
var io=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}})},{rootMargin:'0px 0px -8% 0px'});
els.forEach(function(e){io.observe(e)});}catch(e){}})();
</script>
  </main>
</div>

<!-- Search & select modal (brands / categories) -->
<div class="mo" id="mo"><div class="mb">
  <div class="mh"><span id="mt">Select</span><button id="mc" aria-label="Close">&times;</button></div>
  <div class="ms"><input type="search" id="ms" placeholder="Type to search..." autocomplete="off"></div>
  <div class="ml" id="ml"></div>
</div></div>

<script>
(function(){
'use strict';
const $ = id => document.getElementById(id);
const esc = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const fmt = n => '₹' + Math.round(n).toLocaleString('en-IN');
const PAGE = 24;        // list view: ek baar me kitne products
const TODAY_MIN_DISC = 30;   // Today's Deals: pichle 24 ghante me verify + itna % off
const HOME_N = 10;      // home section me kitne products
const SECT_CHUNK = 3;   // home me ek baar me kitne sections render

// Hindi/Hinglish smart search words -> English
const SYN = {payaj:'onion',pyaz:'onion',kanda:'onion',jute:'shoes',juta:'shoes',joota:'shoes',sneaker:'shoes',kapde:'clothing',tshirt:'t-shirt',shirt:'t-shirt',mobile:'smartphone',phone:'smartphone',chasma:'sunglasses',ghadi:'smartwatch',watch:'smartwatch'};

// ---------- Selector config (sidebar) ----------
// k = state key, v = value, l = label
const GROUPS = [
 {t:'🔥 Today', items:[{k:'flag',v:'today',l:"🔥 Today's Deals"}]},
 {t:'⚡ Quick Filters', items:[
   {k:'flag',v:'prime',l:'🅿 Prime Deals'},{k:'flag',v:'choice',l:'🎯 Amazon Choice'},{k:'flag',v:'ltd',l:'⏱ Limited Time Deals'},
   {k:'flag',v:'bs',l:'🏆 Best Sellers'},{k:'flag',v:'coupon',l:'🎟 Extra Coupons'},{k:'flag',v:'bank',l:'🏦 Bank Offers'},
   {k:'flag',v:'emi',l:'💳 EMI Available'},{k:'flag',v:'low',l:'🔥 Few Left / Order Soon'},{k:'flag',v:'hot',l:'🛒 Bought Recently'}]},
 {t:'🏷 Deal Price (You Pay)', items:[99,199,499,999,1999,4999].map(n=>({k:'price',v:n,l:'Under '+fmt(n)}))},
 {t:'🐷 You Save', items:[
   {k:'save',v:[1,100],l:'Save up to ₹100'},{k:'save',v:[1,500],l:'Save up to ₹500'},{k:'save',v:[1,1000],l:'Save up to ₹1,000'},
   {k:'save',v:[1,5000],l:'Save up to ₹5,000'},{k:'save',v:[1,10000],l:'Save up to ₹10,000'},{k:'save',v:[10001,Infinity],l:'Save above ₹10,000'}]},
 {t:'📉 Discount %', items:[30,50,60,70,80].map(n=>({k:'disc',v:n,l:n+'% or more'}))},
 {t:'⭐ Rating', items:[{k:'rating',v:3.5,l:'3.5★ & above'},{k:'rating',v:4,l:'4★ & above'},{k:'rating',v:4.5,l:'4.5★ & above'}]}
];
const ITEMS = []; GROUPS.forEach(g => g.items.forEach(i => { i.i = ITEMS.length; ITEMS.push(i); }));

const SORTS = {
  rel:null,                                   // default: api.json me jo deals naye insert hue wo pehle
  disc:(a,b)=>b.disc-a.disc||b.rating-a.rating,
  save:(a,b)=>b.save-a.save,
  plh:(a,b)=>(a.price||1e12)-(b.price||1e12),
  phl:(a,b)=>b.price-a.price,
  rate:(a,b)=>b.rating-a.rating||b.reviews-a.reviews,
  pop:(a,b)=>b.bought-a.bought||b.reviews-a.reviews
};

// ---------- State ----------
let deals = [];
let S = newState();
let view = [], shown = 0;
let cats = [], catsFull = [], brands = [], groups = [], fgroups = [];      // [[name,count],...] sorted
let homeSecs = [], homeDone = 0, homeObs = null;
let modalType = '';

function newState(){ return {q:'',grp:null,cat:null,brand:null,price:null,save:null,disc:null,rating:null,flags:new Set(),sort:'rel',all:false}; }
function hasFilter(s){ return !!(s.q||s.grp||s.cat||s.brand||s.price||s.save||s.disc||s.rating||s.flags.size); }
function isHome(){ return !S.all && !hasFilter(S); }

// ---------- Category groups: milti-julti categories ek badi category me mix ----------
// [naam, top-level regex, poore path me regex]  (upar wale rule pehle match hote hain)
const CATGROUPS = [
  ['Mobile & Accessories', /mobile|phone/, /mobile|phone|power ?bank|charger|sim\b/],
  ['Computers',            /computer|laptop|tablet/, /computer|laptop|tablet|monitor|printer|keyboard|mouse|pen ?drive|router|networking|hard ?disk|ssd/],
  ['Shoes',                /^(shoes|footwear)/, /shoe|footwear|sneaker|sandal|slipper|flip ?flop/],
  ['Watches & Jewellery',  /watch|jewel/, /watch|jewel|ring\b|necklace|bracelet/],
  ['Bags & Luggage',       /luggage|\bbags?\b|backpack|handbag/, /luggage|\bbags?\b|backpack|handbag|suitcase/],
  ['Baby Products',        /baby/, /baby|diaper|infant/],
  ['Pet Supplies',         /\bpets?\b/, /\bpets?\b|dog|cat food/],
  ['Office & Stationery',  /office|stationery/, /office|stationery|notebook|\bpens?\b/],
  ['Tools & Hardware',     /tools|hardware|industrial|scientific|electrical/, /tools|hardware|industrial|electrical|drill/],
  ['Electronics',          /electronic|camera|\btvs?\b|audio|headphone|speaker|appliance/, /electronic|camera|\btvs?\b|headphone|earbud|speaker|home theat|gadget/],
  ['Books',                /book|kindle/, /\bbooks?\b|kindle/],
  ['Toys & Games',         /toy|game/, /\btoys?\b|games?\b/],
  ['Beauty & Makeup',      /beauty|makeup|cosmetic/, /beauty|makeup|cosmetic|skin ?care|fragrance|perfume|\bhair\b/],
  ['Health & Care',        /health|personal care|wellness/, /health|personal care|vitamin|supplement|medical|wellness/],
  ['Groceries',            /grocer|gourmet|food|beverage/, /grocer|gourmet|\bfood|beverage|snack/],
  ['Home & Kitchen',       /home|kitchen|furniture|garden|decor/, /home|kitchen|furniture|garden|decor|furnishing|bedding|cookware|lighting/],
  ['Fashion & Clothes',    /fashion|cloth|apparel|accessor/, /cloth|apparel|\bmen\b|\bwomen\b|\bboys\b|\bgirls\b|fashion/],
  ['Sports & Fitness',     /sport|fitness|outdoor/, /sport|fitness|outdoor|gym|yoga|cricket|cycl/],
  ['Car & Bike',           /car\b|motor|automotive|vehicle/, /\bcars?\b|motor|automotive|vehicle|helmet|bike/]
];
// Front page par sirf yehi 13 category dikhti hain (+ 'Other Products' jisme baaki sab aata hai). Sidebar me poori 20.
const FRONT = ['Mobile & Accessories','Computers','Shoes','Electronics','Books','Toys & Games','Beauty & Makeup','Health & Care','Groceries','Home & Kitchen','Fashion & Clothes','Sports & Fitness','Car & Bike'];
const SIDE_CATS = CATGROUPS.map(g => g[0]).concat('Other Products');   // 19 + Other = 20
function grpOf(parts){
  const top = (parts[0] || '').toLowerCase(), all = parts.join(' > ').toLowerCase();
  if (/electronic/.test(top)) { for (const g of CATGROUPS.slice(0, 2)) if (g[2].test(all)) return g[0]; }   // Electronics ke andar mobile/computer alag
  for (const g of CATGROUPS) if (g[1].test(top)) return g[0];
  for (const g of CATGROUPS) if (g[2].test(all)) return g[0];
  return 'Other Products';
}
const fgrpOf = g => FRONT.includes(g) ? g : 'Other Products';
const inGrp = (d, g) => g === 'Other Products' ? d.fgrp === 'Other Products' : d.grp === g;

// ---------- Data normalise (ek baar) ----------
const num = v => { if (typeof v === 'number') return v; const n = parseFloat(String(v||'').replace(/[^0-9.]/g,'')); return isNaN(n) ? 0 : n; };
function parseBought(t){ const m = String(t||'').match(/([\d.,]+)\s*([kK])?/); if(!m) return 0; let n = parseFloat(m[1].replace(/,/g,'')); if(isNaN(n)) return 0; return m[2] ? n*1000 : n; }
function cleanBrand(s){ return String(s||'').replace(/^\s*brand\s*:\s*/i,'').replace(/^\s*visit the\s+/i,'').replace(/\s+store\s*$/i,'').trim(); }
function deliveryText(dl){
  const out = [];
  Object.keys(dl || {}).forEach(k => {
    if (/prime/i.test(k)) return;
    const v = dl[k];
    if (typeof v === 'string' && v.trim()) out.push(v.trim());
    else if (Array.isArray(v)) v.forEach(x => { if (typeof x === 'string' && x.trim()) out.push(x.trim()); });
    else if (v === true) { const t = k.replace(/^(is|has)_/,'').replace(/_/g,' '); out.push(t.charAt(0).toUpperCase() + t.slice(1)); }
  });
  const t = [...new Set(out)].join(' · ');
  return t.length > 110 ? t.slice(0,107) + '…' : t;
}
function safeUrl(u){ return /^https?:\/\//i.test(u||'') ? u : '#'; }

function normalise(raw){
  const m = raw.meta || {}, b = m.basic || {}, p = m.pricing || {}, bd = m.badges || {}, r = m.rating || {},
        of = m.offers || {}, dl = m.delivery || {}, av = m.availability || {}, cs = m.customers_say || {};
  const price = num(p.price_value) || num(p.price);
  const mrp = num(p.mrp_value) || num(p.mrp);
  let disc = num(p.discount_value) || num(p.discount);
  if (!disc && mrp > price && price > 0) disc = Math.round((mrp - price) / mrp * 100);
  const save = mrp > price && price > 0 ? mrp - price : num(p.you_save);
  const catParts = String(b.category || '').split(/\s*[>›»]\s*/).map(s => s.trim()).filter(Boolean);
  const stock = av.stock || '';
  const bought = parseBought(r.bought_past_month);
  const lu = num(m.last_updated);
  const d = {
    act: Math.max(lu, num(m.added_at)),
    id: num(raw.id), today: lu > 0 && (Date.now() / 1000 - lu) < 86400 && disc >= TODAY_MIN_DISC,
    url: safeUrl(raw.url), title: b.title || raw.db_description || '', brand: cleanBrand(b.brand),
    cat: catParts[0] || '', grp: grpOf(catParts), fgrp: fgrpOf(grpOf(catParts)), catPath: catParts.join(' > '), delivery: deliveryText(dl),
    price, mrp, disc, save,
    priceTxt: p.price || (price ? fmt(price) : ''), mrpTxt: p.mrp || '', discTxt: p.discount || (disc ? '-' + disc + '%' : ''),
    saveTxt: p.you_save || '', coupon: p.coupon || '',
    rating: num(r.rating_value), reviews: num(String(r.ratings_count_text||'').match(/[0-9,]+/)), boughtTxt: r.bought_past_month || '', bought,
    prime: !!dl.is_prime, choice: !!bd.amazon_choice, ltd: !!bd.limited_time_deal, bs: !!bd.best_seller,
    bank: !!of.has_bank_offer, emi: !!of.has_emi, stock,
    low: /left|order soon/i.test(stock), hot: bought > 0, hasCoupon: !!p.coupon,
    pros: cs.pros || '', cons: cs.cons || '',
    img: (m.images && m.images.main_image) || ''
  };
  d.flagcoupon = d.hasCoupon;
  d.search = (d.title + ' ' + d.brand + ' ' + (b.category||'') + ' ' + (raw.db_description||'')).toLowerCase();
  return d;
}

// ---------- Predicate ----------
function makePred(s){
  const terms = s.q ? s.q.split(/\s+/).filter(Boolean).map(w => SYN[w] || w) : [];
  const fl = [...s.flags].map(f => f === 'coupon' ? 'hasCoupon' : f);
  return d => {
    if (s.grp && !inGrp(d, s.grp)) return false;
    if (s.cat && d.catPath !== s.cat && !d.catPath.startsWith(s.cat + ' > ')) return false;
    if (s.brand && d.brand !== s.brand) return false;
    if (s.price && !(d.price > 0 && d.price <= s.price)) return false;
    if (s.save && !(d.save >= s.save[0] && d.save <= s.save[1])) return false;
    if (s.disc && d.disc < s.disc) return false;
    if (s.rating && d.rating < s.rating) return false;
    for (let i = 0; i < fl.length; i++) if (!d[fl[i]]) return false;
    for (let i = 0; i < terms.length; i++) if (!d.search.includes(terms[i])) return false;
    return true;
  };
}
function stateFrom(patch){ const s = newState(); Object.assign(s, patch); s.flags = new Set(patch.flags || []); return s; }
function filtered(s){ const f = deals.filter(makePred(s)); const cmp = SORTS[s.sort]; return cmp ? f.sort(cmp) : f; }

// ---------- Card ----------
function card(d, idx){
  let tags = '';
  if (d.bs) tags += '<span class="tg t-bs">Best Seller</span>';
  if (d.choice) tags += '<span class="tg t-ch">Choice</span>';
  if (d.ltd) tags += '<span class="tg t-lt">Limited Deal</span>';
  if (d.prime) tags += '<span class="tg t-pr">Prime</span>';
  if (d.boughtTxt) tags += '<span class="tg t-bo">🔥 ' + esc(d.boughtTxt.replace('bought in past month','bought')) + '</span>';
  const rating = d.rating > 0 ? '<div class="rt">★ ' + d.rating + ' <span>(' + (d.reviews ? d.reviews.toLocaleString('en-IN') : 0) + ')</span></div>' : '';
  const stock = d.stock ? '<div class="stk' + (d.low ? ' low' : '') + '">' + esc(d.stock.substring(0, 35)) + '</div>' : '';
  const dlv = d.delivery ? '<div class="dlv">🚚 ' + esc(d.delivery) + '</div>' : '';
  const off = d.bank ? '<div class="off">🏦 Bank Offers</div>' : (d.emi ? '<div class="off">💳 EMI</div>' : '');
  let pc = '';
  if (d.pros || d.cons) pc = '<div class="pc">' + (d.pros ? '<div>✅ ' + esc(d.pros) + '</div>' : '') + (d.cons ? '<div>❌ ' + esc(d.cons) + '</div>' : '') + '</div>';
  const eager = idx < 4;
  const img = d.img ? '<img src="' + esc(d.img) + '" alt="" width="180" height="170" referrerpolicy="no-referrer" decoding="async"' + (eager ? '' : ' loading="lazy"') + '>' : '<img src="discounted-products.png" alt="" width="120" height="30">';
  const u = esc(d.url);
  return '<div class="card"><div>' +
    '<div class="im">' + (d.discTxt ? '<div class="disc">' + esc(d.discTxt) + '</div>' : '') + '<a href="' + u + '" target="_blank" rel="noopener sponsored">' + img + '</a></div>' +
    '<div class="tags">' + tags + '</div>' +
    (d.brand ? '<div class="brand">' + esc(d.brand) + '</div>' : '') +
    '<a class="title" href="' + u + '" target="_blank" rel="noopener sponsored">' + esc(d.title) + '</a>' +
    rating + stock + dlv + off + pc +
    '</div><div>' +
    '<div class="pl"><span class="now">' + esc(d.priceTxt) + '</span>' + (d.mrpTxt ? '<span class="mrp">' + esc(d.mrpTxt) + '</span>' : '') + '</div>' +
    (d.saveTxt ? '<div class="save">You Save: ' + esc(d.saveTxt) + '</div>' : '') +
    (d.coupon ? '<div class="cpn">🎟 ' + esc(d.coupon) + '</div>' : '') +
    '<a class="buy" href="' + u + '" target="_blank" rel="noopener sponsored">View on Amazon →</a>' +
    '</div></div>';
}

// ---------- Sidebar ----------
function itemActive(it){
  if (it.k === 'flag') return S.flags.has(it.v);
  return S[it.k] === it.v;
}
function buildSidebar(){
  // counts for static selectors (ek baar)
  let h = '<div class="dr-h"><b>Menu &amp; Filters</b><button class="dr-x" aria-label="Close">✕</button></div><div class="sec">Browse</div><button class="sb" data-act="home"><span class="t">🏠 Home (Top Deals)</span></button>' +
          '<button class="sb" data-act="all"><span class="t">📦 All Products</span><span class="c">' + deals.length.toLocaleString('en-IN') + '</span></button>' +
          '<div class="sec">🔎 Tool</div><a class="sb tool" href="/amazon-deal-finder"><span class="t">🔎 Amazon Deal Finder</span></a>';
  GROUPS.forEach(g => {
    let rows = '';
    g.items.forEach(it => {
      const c = deals.filter(makePred(stateFrom(it.k === 'flag' ? {flags:[it.v]} : {[it.k]: it.v}))).length;
      it.c = c;
      if (c > 0) rows += '<button class="sb" data-i="' + it.i + '"><span class="t">' + esc(it.l) + '</span><span class="c">' + c.toLocaleString('en-IN') + '</span></button>';
    });
    if (rows) h += '<div class="sec">' + g.t + '</div>' + rows;
  });
  h += '<div class="sec">🏭 Popular Brands</div>';
  brands.slice(0, 10).forEach(([n, c]) => { h += '<button class="sb" data-brand="' + esc(n) + '"><span class="t">' + esc(n) + '</span><span class="c">' + c + '</span></button>'; });
  h += '<button class="sb more" data-modal="brand">🔎 Search all brands (' + brands.length.toLocaleString('en-IN') + ')</button>';
  h += '<div class="sec">📚 Categories</div>';
  groups.forEach(([n, c], i) => { h += '<button class="sb" data-cat="' + esc(n) + '"' + (c ? '' : ' disabled aria-disabled="true"') + '>' + catIconHtml(n, i) + '<span class="t">' + esc(n) + '</span><span class="c">' + c + '</span></button>'; });
  h += '<div id="subBox"></div>';
  h += '<button class="sb more" data-modal="cat">🔎 Search all categories (' + catsFull.length.toLocaleString('en-IN') + ')</button>';
  h += '<div class="sec">📖 Guides</div><a class="sb" href="/discounted-products"><span class="t">🏷 Discounted Products</span></a><a class="sb" href="/amazon-discounted-products"><span class="t">🛒 Amazon Discounted Products</span></a><a class="sb" href="/developer-api"><span class="t">💻 Developer API</span></a>';
  $('side').innerHTML = h;
}
// category select hone par sidebar me uski sub-categories (selectors)
function buildSubBox(){
  const box = $('subBox'); if (!box) return;
  if (!S.grp && !S.cat) { box.innerHTML = ''; return; }
  const m = {}; let title, depth = 0;
  if (S.cat) {
    depth = S.cat.split(' > ').length; title = S.cat.split(' > ').pop();
    deals.forEach(d => { if ((!S.grp || inGrp(d, S.grp)) && (d.catPath === S.cat || d.catPath.startsWith(S.cat + ' > '))) { const nx = d.catPath.split(' > ')[depth]; if (nx) m[nx] = (m[nx] || 0) + 1; } });
  } else {
    title = S.grp;
    deals.forEach(d => { if (inGrp(d, S.grp) && d.cat) m[d.cat] = (m[d.cat] || 0) + 1; });
  }
  const ents = Object.entries(m).sort((a, b) => b[1] - a[1]);
  let h = '<div class="sec">📂 ' + esc(title) + ' — Sub Categories</div>';
  if (S.cat) { const up = S.cat.split(' > ').slice(0, -1).join(' > '); h += '<button class="sb sub" data-sub="' + esc(up) + '">← Back</button>'; }
  ents.slice(0, 30).forEach(([n, c]) => { h += '<button class="sb sub" data-sub="' + esc((S.cat ? S.cat + ' > ' : '') + n) + '"><span class="t">' + esc(n) + '</span><span class="c">' + c + '</span></button>'; });
  if (!ents.length) h += '<div class="mnote">Aur sub-categories nahi hain</div>';
  box.innerHTML = h;
}
function syncSidebar(){
  buildSubBox();
  document.querySelectorAll('#side .sb').forEach(b => {
    let on = false;
    if (b.dataset.i) on = itemActive(ITEMS[+b.dataset.i]);
    else if (b.dataset.brand) on = S.brand === b.dataset.brand;
    else if (b.dataset.cat) on = S.grp === b.dataset.cat;
    else if (b.dataset.act === 'home') on = isHome();
    else if (b.dataset.act === 'all') on = S.all && !hasFilter(S);
    b.classList.toggle('on', on);
  });
}

// ---------- Category bar (header ke neeche, icons ke saath) ----------
const CAT_ICONS = [
  [/mobile|phone|smartphone/, 'mobile-screen'], [/electronic|audio|headphone|speaker|earbud|gadget/, 'plug'],
  [/computer|laptop|\bpcs?\b|tablet|monitor|printer|storage/, 'laptop'], [/watch|wearable/, 'clock'],
  [/camera|photo|cctv/, 'camera'], [/\btvs?\b|television|video|movie|film/, 'tv'],
  [/shoe|footwear|sneaker|sandal/, 'shoe-prints'], [/jewel|\bgold\b|silver|\brings?\b|necklace/, 'gem'],
  [/bag|luggage|backpack|suitcase/, 'suitcase'],
  [/fashion|cloth|apparel|shirt|jeans|dress|\bmen\b|\bwomen\b|saree|\bwear\b/, 'shirt'],
  [/beauty|makeup|skin|hair|cosmetic|fragrance|perfume/, 'wand-magic-sparkles'],
  [/health|personal|care|vitamin|supplement|medical/, 'heart-pulse'],
  [/grocery|gourmet|food|snack|pantry|beverage|\btea\b|coffee/, 'basket-shopping'],
  [/kitchen|dining|cook/, 'blender'], [/home|furniture|decor|furnishing|bedding|garden|lawn/, 'house'],
  [/toy|game|baby|\bkids?\b/, 'gamepad'], [/book|stationery|office|kindle|school/, 'book'],
  [/sport|fitness|gym|yoga|cricket|outdoor|cycl/, 'dumbbell'], [/\bcars?\b|motor|bike|automotive|vehicle|helmet/, 'car'],
  [/\bpets?\b/, 'paw'], [/tool|hardware|industrial|scientific|electrical/, 'screwdriver-wrench'], [/music|instrument/, 'guitar']
];
const TONES = [['#e0f2fe','#0369a1'],['#fef3c7','#b45309'],['#dcfce7','#15803d'],['#fce7f3','#be185d'],['#ede9fe','#6d28d9'],['#ffedd5','#c2410c'],['#ccfbf1','#0f766e'],['#fee2e2','#b91c1c']];
function catIcon(n){ n = n.toLowerCase(); for (const [re, ic] of CAT_ICONS) if (re.test(n)) return ic; return 'tag'; }
function catIconHtml(n, i){ const t = TONES[i % TONES.length]; return '<i class="fa-solid fa-' + catIcon(n) + '" style="--bg:' + t[0] + ';--fg:' + t[1] + '"></i>'; }
// header ke neeche sirf top 20 categories (static grid)
function buildCatGrid(){
  let h = '';
  fgroups.forEach(([n, c], i) => { h += '<button class="cg-i" data-cat="' + esc(n) + '" title="' + esc(n) + ' (' + c + ')">' + catIconHtml(n, i) + '<span>' + esc(n) + '</span></button>'; });
  $('cg').innerHTML = h;
}
function syncCatGrid(){
  document.querySelectorAll('#cg .cg-i').forEach(b => b.classList.toggle('on', b.dataset.cat === S.grp));
}

// ---------- Chips (active filters + sub categories) ----------
function chipsHtml(){
  let h = '', act = [];
  if (S.q) act.push(['q', '🔍 "' + S.q + '"']);
  if (S.grp) act.push(['grp', '📚 ' + S.grp]);
  if (S.cat) act.push(['cat', '📂 ' + S.cat]);
  if (S.brand) act.push(['brand', '🏭 ' + S.brand]);
  if (S.price) act.push(['price', 'Price ≤ ' + fmt(S.price)]);
  if (S.save) act.push(['save', 'Save ' + (S.save[1] === Infinity ? '> ₹10,000' : '≤ ' + fmt(S.save[1]))]);
  if (S.disc) act.push(['disc', S.disc + '%+ off']);
  if (S.rating) act.push(['rating', S.rating + '★+']);
  S.flags.forEach(f => { const it = ITEMS.find(i => i.k === 'flag' && i.v === f); act.push(['flag:' + f, it ? it.l : f]); });
  act.forEach(([k, l]) => { h += '<button class="chip act" data-rm="' + esc(k) + '">' + esc(l) + ' ✕</button>'; });
  if (act.length) h += '<button class="chip clr" data-rm="all">Clear all</button>';

  // brand/save-type quick chips jab list view ho aur koi cat na ho
  return h;
}

// ---------- Rendering ----------
function render(){
  const home = isHome();
  $('home').hidden = !home; $('homeSentinel').hidden = !home; $('list').hidden = home; $('sort').hidden = home;
  $('qx').hidden = !S.q;
  if (home) {
    $('vt').textContent = '🔥 Top Deals'; $('cnt').textContent = deals.length.toLocaleString('en-IN') + ' products';
    $('chips').innerHTML = '';
    buildHome();
  } else {
    view = filtered(S); shown = 0;
    $('grid').innerHTML = '';
    $('vt').textContent = S.q ? 'Search: "' + S.q + '"' : (S.brand || (S.cat ? S.cat.split(' > ').pop() : S.grp || '') || (hasFilter(S) ? 'Filtered Products' : 'All Products'));
    $('cnt').textContent = view.length.toLocaleString('en-IN') + ' items';
    $('chips').innerHTML = chipsHtml();
    $('sort').value = S.sort;
    if (!view.length) { $('grid').innerHTML = '<div class="empty">Koi product nahi mila. Filters hata kar try karein.</div>'; $('more').hidden = true; }
    else showMore();
  }
  syncSidebar(); syncCatGrid();
}
function showMore(){
  const slice = view.slice(shown, shown + PAGE);
  $('grid').insertAdjacentHTML('beforeend', slice.map((d, i) => card(d, shown + i)).join(''));
  shown += slice.length;
  const left = view.length - shown;
  $('more').hidden = left <= 0;
  $('more').textContent = 'Show more (' + left.toLocaleString('en-IN') + ' left)';
}

// ---------- Home sections ----------
function buildHome(){
  const box = $('home'); box.innerHTML = ''; homeDone = 0;
  if (!homeSecs.length) {
    const top = [
      {t:"🔥 Today's Deals", p:{flags:['today']}, min:1},
      {t:'💥 70%+ Discount', p:{disc:70}}, {t:'🪙 Under ₹99 Store', p:{price:99}}, {t:'🏆 Amazon Choice', p:{flags:['choice']}},
      {t:'⭐ Top Rated (4★+)', p:{rating:4}}, {t:'⏱ Limited Time Deals', p:{flags:['ltd']}}, {t:'🎟 Extra Coupon Deals', p:{flags:['coupon']}},
      {t:'🅿 Prime Deals', p:{flags:['prime']}}
    ];
    fgroups.slice(0, 8).forEach(([n]) => top.push({t:'📚 ' + n, p:{grp:n}}));
    brands.slice(0, 6).forEach(([n]) => top.push({t:'🏭 ' + n, p:{brand:n}}));
    // har section me naye insert hue products pehle; kam se kam 4 products wale sections (Today's: 1)
    top.forEach(sec => {
      const s = stateFrom(sec.p);
      const f = filtered(s);
      if (f.length >= (sec.min || 4)) homeSecs.push({t:sec.t, p:sec.p, n:f.length, items:f.slice(0, HOME_N)});
    });
  }
  if (!homeSecs.length) { box.innerHTML = '<div class="grid"><div class="empty">Data empty hai. api.json check karein.</div></div>'; return; }
  renderHomeChunk();
  setupHomeObserver();
}
function renderHomeChunk(){
  let html = '';
  for (let k = 0; k < SECT_CHUNK && homeDone < homeSecs.length; k++, homeDone++) {
    const sec = homeSecs[homeDone];
    html += '<section class="hs"><div class="hs-h hc' + (homeDone % 8) + '"><h2>' + esc(sec.t) + '</h2><button class="hs-more" data-sec="' + homeDone + '">Show more (' + sec.n.toLocaleString('en-IN') + ') →</button></div>' +
            '<div class="grid">' + sec.items.map((d, i) => card(d, homeDone === 0 ? i : 99)).join('') + '</div></section>';
  }
  $('home').insertAdjacentHTML('beforeend', html);
}
function setupHomeObserver(){
  if (homeObs) homeObs.disconnect();
  if (!('IntersectionObserver' in window)) { while (homeDone < homeSecs.length) renderHomeChunk(); return; }
  homeObs = new IntersectionObserver(es => {
    if (es[0].isIntersecting && isHome() && homeDone < homeSecs.length) renderHomeChunk();
  }, {rootMargin: '700px'});
  homeObs.observe($('homeSentinel'));
}

// ---------- Actions ----------
function go(patch, sort){
  const keepQ = S.q;
  S = stateFrom(patch); S.q = patch.q != null ? patch.q : ''; if (sort) S.sort = sort;
  $('q').value = S.q;
  closeDrawer(); render(); window.scrollTo(0, 0);
}
function toggleItem(it){
  if (it.k === 'flag') { S.flags.has(it.v) ? S.flags.delete(it.v) : S.flags.add(it.v); }
  else S[it.k] = (S[it.k] === it.v) ? null : it.v;
  S.all = false; closeDrawer(); render(); window.scrollTo(0, 0);
}
function removeFilter(k){
  if (k === 'all') { S = newState(); $('q').value = ''; S.all = true; }
  else if (k === 'q') { S.q = ''; $('q').value = ''; }
  else if (k === 'cat') { S.cat = null; }
  else if (k.startsWith('flag:')) S.flags.delete(k.slice(5));
  else S[k] = null;
  render();
}
function openDrawer(){ $('side').classList.add('open'); $('ov').classList.add('open'); $('burger').setAttribute('aria-expanded','true'); document.body.style.overflow='hidden'; setTimeout(() => { const x = document.querySelector('#side .dr-x'); if (x) x.focus(); }, 60); }
function closeDrawer(){ $('side').classList.remove('open'); $('ov').classList.remove('open'); $('burger').setAttribute('aria-expanded','false'); document.body.style.overflow=''; }

// ---------- Modal (search + select) ----------
function openModal(type){
  modalType = type;
  $('mt').textContent = type === 'brand' ? 'Search & Select Brand' : 'Search & Select Category';
  $('ms').value = ''; $('mo').classList.add('open'); fillModal(''); setTimeout(() => $('ms').focus(), 50);
}
function closeModal(){ $('mo').classList.remove('open'); }
function fillModal(q){
  const src = modalType === 'brand' ? brands : catsFull;
  q = q.toLowerCase();
  const f = q ? src.filter(([n]) => n.toLowerCase().includes(q)) : src;
  const key = modalType === 'brand' ? 'data-mbrand' : 'data-mcat';
  let h = f.slice(0, 300).map(([n, c]) => '<button class="sb wrap" ' + key + '="' + esc(n) + '"><span class="t">' + esc(n) + '</span><span class="c">' + c + '</span></button>').join('');
  if (f.length > 300) h += '<div class="mnote">Top 300 dikh rahe hain (' + f.length + ' mile). Search karke narrow karein.</div>';
  if (!f.length) h = '<div class="mnote">Kuch nahi mila</div>';
  $('ml').innerHTML = h;
}

// ---------- Events (delegation = fast) ----------
$('side').addEventListener('click', e => {
  if (e.target.closest('.dr-x')) { closeDrawer(); return; }
  const b = e.target.closest('.sb'); if (!b) return;
  const d = b.dataset;
  if (d.act === 'home') go({});
  else if (d.act === 'all') go({all:true});
  else if (d.i) toggleItem(ITEMS[+d.i]);
  else if (d.brand) { S.brand === d.brand ? (S.brand = null) : (S.brand = d.brand); S.all = false; closeDrawer(); render(); window.scrollTo(0, 0); }
  else if (d.cat) { S.grp = (S.grp === d.cat) ? null : d.cat; S.cat = null; S.all = false; closeDrawer(); render(); window.scrollTo(0, 0); }
  else if (d.modal) openModal(d.modal);
  else if (d.sub !== undefined) { S.cat = d.sub || null; S.all = false; closeDrawer(); render(); window.scrollTo(0, 0); }
});
$('ml').addEventListener('click', e => {
  const b = e.target.closest('.sb'); if (!b) return;
  closeModal(); closeDrawer();
  if (b.dataset.mbrand) { S.brand = b.dataset.mbrand; }
  else if (b.dataset.mcat) { S.cat = b.dataset.mcat; S.grp = null; }
  S.all = false; render(); window.scrollTo(0, 0);
});
$('chips').addEventListener('click', e => {
  const b = e.target.closest('.chip'); if (!b) return;
  if (b.dataset.rm) removeFilter(b.dataset.rm);
  else if (b.dataset.sub) { S.cat = b.dataset.sub; render(); }
});
$('home').addEventListener('click', e => {
  const b = e.target.closest('.hs-more'); if (!b) return;
  const sec = homeSecs[+b.dataset.sec]; go(sec.p);
});
$('cg').addEventListener('click', e => {
  const b = e.target.closest('.cg-i'); if (!b) return;
  go({grp: b.dataset.cat});
});
$('cgAll').addEventListener('click', () => openModal('cat'));
$('more').addEventListener('click', showMore);
$('sort').addEventListener('change', function(){ S.sort = this.value; render(); });
$('ms').addEventListener('input', function(){ fillModal(this.value.trim()); });
$('mc').addEventListener('click', closeModal);
$('mo').addEventListener('click', e => { if (e.target === $('mo')) closeModal(); });
$('burger').addEventListener('click', openDrawer);
$('ov').addEventListener('click', closeDrawer);
$('logo').addEventListener('click', e => { e.preventDefault(); go({}); });
$('homeBtn').addEventListener('click', () => go({}));
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closeDrawer(); } });
$('qx').addEventListener('click', () => { S.q = ''; $('q').value = ''; render(); $('q').focus(); });

let st;
$('q').addEventListener('input', function(){
  clearTimeout(st); const v = this.value.trim().toLowerCase();
  st = setTimeout(() => { S.q = v; S.all = false; render(); window.scrollTo(0, 0); }, 250);
});

// search button (Enter bhi chalta hai) + back to top
$('qgo').addEventListener('click', () => { const v = $('q').value.trim().toLowerCase(); S.q = v; S.all = false; render(); window.scrollTo(0, 0); closeDrawer(); });
$('btt').addEventListener('click', () => { window.scrollTo({top:0}); $('main').focus({preventScroll:true}); });
// drawer: Esc se band + focus wapas
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeDrawer(); closeModal(); } });

// ---------- Boot ----------
function init(list){
  deals = list.map((r, i) => { const d = normalise(r); d.ord = i; return d; }).filter(d => d.title || d.price);
    // Naye insert + abhi update hui deals sabse pehle (act = last_updated ya added_at), baaki badi id (nayi) pehle
  deals.sort((a, b) => (b.act - a.act) || ((a.id && b.id) ? b.id - a.id : a.ord - b.ord));
  const cm = {}, bm = {}, fm = {};
  deals.forEach(d => { if (d.cat) cm[d.cat] = (cm[d.cat] || 0) + 1; if (d.catPath) { const ps = d.catPath.split(' > '); let acc = ''; ps.forEach(p => { acc = acc ? acc + ' > ' + p : p; fm[acc] = (fm[acc] || 0) + 1; }); } if (d.brand) bm[d.brand] = (bm[d.brand] || 0) + 1; });
  cats = Object.entries(cm).sort((a, b) => b[1] - a[1]);
  catsFull = Object.entries(fm).sort((a, b) => a[0].localeCompare(b[0]));
  const gm = {}, fm2 = {}; deals.forEach(d => { gm[d.grp] = (gm[d.grp] || 0) + 1; fm2[d.fgrp] = (fm2[d.fgrp] || 0) + 1; });
  // sidebar: poori 20 categories (count ke hisab se; 'Other Products' = front-page wali baaki sab, hamesha last)
  groups = SIDE_CATS.map(n => [n, n === 'Other Products' ? (fm2[n] || 0) : (gm[n] || 0)]).sort((a, b) => (a[0] === 'Other Products') - (b[0] === 'Other Products') || (b[1] > 0) - (a[1] > 0) || b[1] - a[1]);
  // front page: sirf FRONT (13) + Other Products
  fgroups = Object.entries(fm2).filter(x => x[1] > 0).sort((a, b) => (a[0] === 'Other Products') - (b[0] === 'Other Products') || b[1] - a[1]);
  brands = Object.entries(bm).sort((a, b) => b[1] - a[1]);
  buildSidebar();
  buildCatGrid();
  // URL se aayi filters: ?q= ?f=today,prime ?price=499 ?disc=70 ?rating=4 ?grp=Electronics (sidebar/guide pages ke links)
  try {
    const P = new URLSearchParams(location.search);
    const q0 = (P.get('q') || '').trim().toLowerCase(); if (q0) { S.q = q0; $('q').value = q0; }
    (P.get('f') || '').split(',').forEach(f => { f = f.trim(); if (['today','prime','choice','ltd','bs','coupon','bank','emi','low','hot'].includes(f)) S.flags.add(f); });
    const price = +P.get('price'), disc = +P.get('disc'), rating = +P.get('rating');
    if (price > 0) S.price = price; if (disc > 0) S.disc = disc; if (rating > 0) S.rating = rating;
    const g = P.get('grp'); if (g && groups.some(x => x[0] === g)) S.grp = g;
  } catch (e) {}
  render();
}
window.__deals.then(j => init(Array.isArray(j) ? j : (j.deals || []))).catch(err => {
  $('home').innerHTML = '<div class="grid"><div class="empty">api.json load nahi hui (' + esc(err.message) + '). <br><br><button class="showmore" onclick="location.reload()">Retry</button></div></div>';
  $('cnt').textContent = '0';
});
})();
</script>
</body>
</html>