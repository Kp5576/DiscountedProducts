<?php
// amazon-deal-finder.php - Amazon Deal Finder: filters chuno -> Amazon.in search (affiliate tag ke saath) khulta hai
// Ye page akela chalta hai (CSS/JS isi file me). Affiliate tag: includes/config.php -> AFFILIATE_TAG
require __DIR__ . '/includes/config.php';
$page = [
  'title'     => 'Amazon Deal Finder: Find Loot Deals & Discounts on Amazon.in',
  'h1'        => 'Amazon Deal Finder',
  'desc'      => 'Free Amazon deal finder for India. Pick keyword, discount range, price, Prime and rating, then open the best matching deals on Amazon.in in one click.',
  'path'      => '/amazon-deal-finder',
  'image'     => '/images/banner-live-deals.png',
  'image_alt' => 'Amazon Deal Finder - find discounts by keyword, discount and price',
  'modified'  => '2026-11-19',
];
$crumbs = [['Home', '/'], ['Amazon Deal Finder', '/amazon-deal-finder']];
$toc = [['finder', 'Deal finder'], ['about', 'How to use it'], ['faq', 'FAQ']];
$faq = [
  ['What is the Amazon Deal Finder?', '<p>It is a free tool that builds an Amazon.in search for you. You choose a keyword, a discount range, a price range, sorting and a few options, and one click opens the matching results on Amazon.in.</p>'],
  ['Does this tool search deals on your website?', '<p>No. The button opens Amazon.in with your filters already applied, so you always see Amazon’s live prices and stock. To browse our own daily-updated deals list, use the <a href="/">home page</a>.</p>'],
  ['How do I find loot deals?', '<p>Type a product keyword, set the discount to 60 or 70 percent and above, choose a sensible price range and sort by “Price: Low to High” or “Avg. customer review”. Then open the results and check the reviews before you buy.</p>'],
  ['Why do I sometimes see few or no results?', '<p>The discount filter is an Amazon search option that works better in some categories than in others. If you see too few results, lower the minimum discount, widen the price range or use a broader keyword.</p>'],
  ['Do I pay extra when I use this tool?', '<p>No. The price on Amazon is the same. As an Amazon Associate I earn from qualifying purchases, at no extra cost to you.</p>'],
  ['Can I share my search with friends?', '<p>Yes. The Share button copies a link to this page with your filters filled in, so your friend can open the same search in one click.</p>'],
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
<style>
.adf{max-width:980px;margin:0 auto}
.adf-hero{position:relative;overflow:hidden;border-radius:22px;padding:30px 24px;color:#fff;background:radial-gradient(600px 260px at 88% -10%,rgba(16,88,96,.65),transparent 65%),radial-gradient(500px 260px at 0% 110%,rgba(254,189,105,.35),transparent 60%),linear-gradient(135deg,#0e2a30,#0e2a30 55%,#143c44);box-shadow:0 0 0 1px rgba(255,255,255,.06) inset,0 18px 50px -12px rgba(16,88,96,.55)}
.adf-hero h1{font-size:34px;line-height:1.15;font-weight:800;letter-spacing:-.3px}
.adf-hero h1 em{font-style:normal;background:linear-gradient(90deg,#f2b04a,#fde68a);-webkit-background-clip:text;background-clip:text;color:transparent;text-shadow:0 0 30px rgba(254,189,105,.35)}
.adf-hero p{margin-top:10px;color:#cbd5e1;font-size:15.5px;line-height:1.65;max-width:620px}
.adf-badges{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}
.adf-badges span{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(4px);padding:5px 13px;border-radius:99px;font-size:12.5px;font-weight:700}
.adf-card{position:relative;margin:-26px 12px 0;background:#fff;border:1px solid rgba(16,88,96,.25);border-radius:22px;padding:22px;box-shadow:0 0 0 1px rgba(255,255,255,.8) inset,0 20px 50px -18px rgba(16,88,96,.5),0 0 40px rgba(16,88,96,.12)}
.adf-sec{margin-bottom:20px}
.adf-l{display:flex;align-items:center;justify-content:space-between;gap:8px;font-size:13.5px;font-weight:800;color:#0f172a;margin-bottom:8px}
.adf-l small{font-weight:600;color:var(--mut);font-size:12px}
.adf-kw{position:relative}
.adf-kw i{position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#105860;font-style:normal;font-size:18px}
.adf-kw input{width:100%;padding:16px 16px 16px 46px;border:2px solid #e2e8f0;border-radius:16px;font-size:16px;font-weight:600;outline:none;background:#f8fafc;transition:.2s}
.adf-kw input:focus{border-color:#105860;background:#fff;box-shadow:0 0 0 4px rgba(16,88,96,.18),0 0 24px rgba(16,88,96,.3)}
.adf-or{display:flex;align-items:center;gap:12px;color:var(--mut);font-size:12px;font-weight:800;margin:14px 0 4px}.adf-or:before,.adf-or:after{content:"";flex:1;height:1px;background:linear-gradient(90deg,transparent,#cbd5e1,transparent)}
.adf-sel,.adf-num{width:100%;padding:12px 13px;border:2px solid #e2e8f0;border-radius:12px;font-size:14.5px;font-weight:600;background:#f8fafc;outline:none;transition:.2s;font-family:inherit;color:#0f172a}
.adf-sel:focus,.adf-num:focus{border-color:#105860;background:#fff;box-shadow:0 0 0 4px rgba(16,88,96,.15)}
.adf-g2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.adf-val{font-size:20px;font-weight:800;color:#105860;text-shadow:0 0 18px rgba(16,88,96,.35)}
.adf-range{-webkit-appearance:none;appearance:none;width:100%;height:10px;border-radius:99px;outline:none;margin:6px 0 4px;background:linear-gradient(90deg,#105860 var(--p,30%),#e2e8f0 var(--p,30%))}
.adf-range::-webkit-slider-thumb{-webkit-appearance:none;width:26px;height:26px;border-radius:50%;background:#fff;border:4px solid #105860;box-shadow:0 0 0 4px rgba(16,88,96,.2),0 0 18px rgba(16,88,96,.7);cursor:pointer}
.adf-range::-moz-range-thumb{width:20px;height:20px;border-radius:50%;background:#fff;border:4px solid #105860;box-shadow:0 0 18px rgba(16,88,96,.7);cursor:pointer}
.adf-pills{display:flex;flex-wrap:wrap;gap:7px;margin-top:8px}
.adf-pill{border:2px solid #e2e8f0;background:#fff;border-radius:99px;padding:6px 14px;font-size:13px;font-weight:800;color:#334155;transition:.2s}
.adf-pill:hover{border-color:#8fc3c9}
.adf-pill.on{background:linear-gradient(135deg,#105860,#0b3f46);color:#fff;border-color:transparent;box-shadow:0 0 16px rgba(16,88,96,.6)}
.adf-tg{display:flex;align-items:center;justify-content:space-between;gap:12px;background:linear-gradient(90deg,#eff6ff,#f0f9ff);border:2px solid #bae6fd;border-radius:14px;padding:12px 14px;cursor:pointer;font-weight:800;font-size:14.5px}
.adf-tg small{display:block;font-weight:600;color:var(--mut);font-size:12px;margin-top:2px}
.adf-sw{position:relative;flex:none;width:52px;height:30px}
.adf-sw input{position:absolute;opacity:0;inset:0;width:100%;height:100%;cursor:pointer;margin:0}
.adf-sw b{position:absolute;inset:0;border-radius:99px;background:#cbd5e1;transition:.25s}
.adf-sw b:after{content:"";position:absolute;left:3px;top:3px;width:24px;height:24px;border-radius:50%;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,.25);transition:.25s}
.adf-sw input:checked+b{background:linear-gradient(90deg,#105860,#105860);box-shadow:0 0 16px rgba(16,88,96,.7)}
.adf-sw input:checked+b:after{transform:translateX(22px)}
.adf-adv{border:2px dashed #cbd5e1;border-radius:14px;padding:4px 14px}
.adf-adv summary{cursor:pointer;font-weight:800;font-size:14px;color:#105860;padding:10px 0;list-style:none}
.adf-adv summary::-webkit-details-marker{display:none}
.adf-adv[open] summary{border-bottom:1px solid var(--bd);margin-bottom:12px}
.adf-adv .adf-g2{padding-bottom:12px}
.adf-go{display:grid;grid-template-columns:1fr 2fr;gap:12px;margin-top:6px}
.adf-b{border:0;border-radius:16px;font-weight:800;font-size:16px;padding:16px 18px;transition:.2s;font-family:inherit}
.adf-b.main{color:#111;background:linear-gradient(135deg,#fbbf24,#f2b04a 55%,#fde68a);box-shadow:0 0 0 1px rgba(255,255,255,.6) inset,0 10px 30px -6px rgba(245,158,11,.75),0 0 30px rgba(254,189,105,.6)}
.adf-b.main:hover{transform:translateY(-2px);box-shadow:0 0 0 1px rgba(255,255,255,.6) inset,0 14px 36px -6px rgba(245,158,11,.9),0 0 44px rgba(254,189,105,.9)}
.adf-b.ghost{background:#fff;border:2px solid #e2e8f0;color:#0f172a}.adf-b.ghost:hover{border-color:#8fc3c9;box-shadow:0 0 18px rgba(16,88,96,.3)}
.adf-err{color:#b91c1c;font-weight:700;font-size:13px;margin-top:8px;min-height:18px}
.adf-res{margin:18px 12px 0;border-radius:20px;padding:20px;color:#fff;background:linear-gradient(135deg,#052e16,#065f46 60%,#047857);box-shadow:0 0 0 1px rgba(255,255,255,.08) inset,0 16px 44px -14px rgba(16,185,129,.7),0 0 36px rgba(16,185,129,.35);animation:pop .4s ease}
@keyframes pop{from{opacity:0;transform:translateY(10px) scale(.98)}to{opacity:1;transform:none}}
.adf-res h2{font-size:20px;font-weight:800}
.adf-res p{font-size:13.5px;color:#a7f3d0;margin-top:4px}
.adf-url{margin:12px 0;background:rgba(0,0,0,.35);border-radius:12px;padding:10px 12px;font:12.5px/1.5 ui-monospace,Menlo,Consolas,monospace;color:#d1fae5;word-break:break-all;max-height:84px;overflow:auto}
.adf-ra{display:flex;flex-wrap:wrap;gap:8px}
.adf-ra a,.adf-ra button{border:0;border-radius:12px;padding:11px 16px;font-weight:800;font-size:13.5px;text-decoration:none;font-family:inherit;background:rgba(255,255,255,.14);color:#fff;border:1px solid rgba(255,255,255,.28)}
.adf-ra a.pri{background:linear-gradient(135deg,#fbbf24,#f2b04a);color:#111;border-color:transparent;box-shadow:0 0 22px rgba(254,189,105,.7)}
.adf-ra a:hover,.adf-ra button:hover{box-shadow:0 0 18px rgba(255,255,255,.4)}
.adf-note{margin:14px 12px 0;font-size:12.5px;color:var(--mut);line-height:1.6;text-align:center}
@media(max-width:700px){
 .adf-hero{padding:22px 16px 40px}.adf-hero h1{font-size:25px}.adf-card{margin:-24px 4px 0;padding:16px}.adf-res{margin:14px 4px 0}
 .adf-go{grid-template-columns:1fr}.adf-b.main{order:-1}
}
</style>

<div class="adf">
  <nav class="bc" aria-label="Breadcrumb"><a href="/">Home</a> › <span>Amazon Deal Finder</span></nav>

  <header class="adf-hero">
    <h1>Amazon <em>Deal Finder</em></h1>
    <p>Find loot deals on Amazon.in in one click. Pick what you want, set the discount and your budget, and we open the matching results on Amazon for you.</p>
    <div class="adf-badges"><span>✔ Free to use</span><span>⚡ One-click search</span><span>🎯 Discount + price filters</span></div>
  </header>

  <section class="adf-card" id="finder" aria-label="Deal finder">
    <form id="adf" autocomplete="off" novalidate>
      <div class="adf-sec">
        <label class="adf-l" for="fQ"><span>🔎 What do you want to buy?</span><small>keyword</small></label>
        <div class="adf-kw"><i aria-hidden="true">🔍</i><input id="fQ" type="search" placeholder="e.g. earbuds, running shoes, mixer grinder" enterkeyhint="search"></div>
        <div class="adf-or">OR pick a category</div>
        <select class="adf-sel" id="fC" aria-label="Category">
          <option value="">All categories</option>
          <option value="electronics">Electronics</option><option value="apparel">Clothing &amp; Accessories</option><option value="shoes">Shoes &amp; Handbags</option>
          <option value="kitchen">Home &amp; Kitchen</option><option value="beauty">Beauty</option><option value="hpc">Health &amp; Personal Care</option>
          <option value="toys">Toys &amp; Games</option><option value="stripbooks">Books</option><option value="computers">Computers &amp; Accessories</option>
          <option value="grocery">Grocery &amp; Gourmet Foods</option><option value="jewelry">Jewellery</option><option value="watches">Watches</option>
        </select>
      </div>

      <div class="adf-sec">
        <div class="adf-l"><span>🏷 Discount</span><span class="adf-val" id="dv">30% – 99%</span></div>
        <input class="adf-range" id="fD" type="range" min="0" max="95" step="5" value="30" aria-label="Minimum discount percent">
        <div class="adf-pills" id="dPills"></div>
        <div class="adf-g2" style="margin-top:12px">
          <div><label class="adf-l" for="fDmin"><small>From %</small></label><input class="adf-num" id="fDmin" type="number" min="0" max="99" inputmode="numeric" value="30"></div>
          <div><label class="adf-l" for="fDmax"><small>To %</small></label><input class="adf-num" id="fDmax" type="number" min="1" max="99" inputmode="numeric" value="99"></div>
        </div>
      </div>

      <div class="adf-sec">
        <div class="adf-l"><span>💰 Price range (₹)</span><small>optional</small></div>
        <div class="adf-g2">
          <input class="adf-num" id="fMin" type="number" min="0" inputmode="numeric" placeholder="Min price" aria-label="Minimum price">
          <input class="adf-num" id="fMax" type="number" min="0" inputmode="numeric" placeholder="Max price" aria-label="Maximum price">
        </div>
        <div class="adf-pills" id="pPills"></div>
      </div>

      <div class="adf-sec">
        <label class="adf-l" for="fS"><span>↕ Sort by</span></label>
        <select class="adf-sel" id="fS">
          <option value="relevanceblender">Relevance</option><option value="review-rank">Avg. customer review</option>
          <option value="price-asc-rank">Price: Low to High</option><option value="price-desc-rank">Price: High to Low</option><option value="date-desc-rank">Newest arrivals</option>
        </select>
      </div>

      <div class="adf-sec">
        <label class="adf-tg" for="fP"><span>🅿 Amazon Prime deals<small>Show only Prime-eligible products</small></span><span class="adf-sw"><input type="checkbox" id="fP"><b></b></span></label>
      </div>

      <details class="adf-adv" id="adv">
        <summary>⚙ Advanced filters</summary>
        <div class="adf-g2">
          <div><label class="adf-l" for="fR"><small>Customer rating</small></label><select class="adf-sel" id="fR"><option value="">Any rating</option><option value="4">4★ &amp; up</option></select></div>
          <div><label class="adf-l" for="fB"><small>Brand (optional)</small></label><input class="adf-num" id="fB" type="text" placeholder="e.g. boat, puma"></div>
          <div><label class="adf-l" for="fPg"><small>Page number</small></label><input class="adf-num" id="fPg" type="number" min="1" max="20" value="1" inputmode="numeric"></div>
        </div>
      </details>

      <div class="adf-err" id="err" role="alert"></div>
      <div class="adf-go">
        <button type="button" class="adf-b ghost" id="share">🔗 Share</button>
        <button type="submit" class="adf-b main" id="view">🔥 View Deals on Amazon</button>
      </div>
    </form>
  </section>

  <section class="adf-res" id="res" hidden aria-live="polite">
    <h2>🎉 Here’s your deals!</h2>
    <p>We opened Amazon.in with your filters in a new tab. If it did not open, use the button below.</p>
    <div class="adf-url" id="resUrl"></div>
    <div class="adf-ra">
      <a class="pri" id="resGo" href="#" target="_blank" rel="noopener sponsored nofollow">Go to Amazon deals →</a>
      <button type="button" id="resCopy">Copy URL</button>
      <button type="button" id="resMore">Find more deals</button>
    </div>
  </section>

  <p class="adf-note">As an Amazon Associate I earn from qualifying purchases, at no extra cost to you. Prices and availability are shown by Amazon and can change. <a href="/privacy-policy">Disclosure</a></p>

  <div class="adbox"><div data-banner-id="<?= AD_BANNER_TOP ?>"></div></div>

  <article class="prose">
    <section id="about" class="rv">
      <h2>How to use the Amazon Deal Finder</h2>
      <p>The Amazon Deal Finder saves you the time of setting filters on Amazon by hand. You choose what matters, and the tool prepares an Amazon.in search with those filters already applied.</p>
      <ol>
        <li><strong>Type a keyword</strong> such as “headphones” or “running shoes”, or pick a category.</li>
        <li><strong>Choose the discount.</strong> Tap 50%, 60% or 70%, or move the slider. The default is 30% to 99%.</li>
        <li><strong>Set your budget</strong> with a minimum and a maximum price, or tap a quick option.</li>
        <li><strong>Sort the results</strong> by price, customer review or newest arrivals, and switch on Prime deals if you need them.</li>
        <li><strong>Tap “View Deals on Amazon”.</strong> Amazon.in opens in a new tab with your results.</li>
      </ol>
      <div class="note warn"><strong>Tip:</strong> A very high discount can come from an inflated MRP. Check the reviews, the seller and the final price on the product page before you buy. Our guide on <a href="/discounted-products">how to spot a real discount</a> explains how.</div>
      <p>Prefer to browse ready-made deals? Open our <a href="/">daily-updated deals page</a>, or read about <a href="/amazon-discounted-products">Amazon discounted products</a>.</p>
    </section>
    <section id="faq" class="rv">
      <h2>Amazon Deal Finder: FAQ</h2>
<?php render_faq($faq); ?>
    </section>
  </article>
  <div class="adbox"><div data-banner-id="<?= AD_BANNER_BOTTOM ?>"></div></div>
</div>

<?php
$page_scripts = '<script>window.AFF_TAG=' . json_encode(AFFILIATE_TAG) . ';</script>' . <<<'HTML'
<script>
(function(){
'use strict';
var $=function(id){return document.getElementById(id)};
var DEF={q:'',c:'',dmin:30,dmax:99,min:'',max:'',s:'relevanceblender',prime:false,r:'',b:'',pg:1};
var S=JSON.parse(JSON.stringify(DEF)), lastUrl='';
var DP=[20,30,40,50,60,70,80,90], PP=[[99,'Under ₹99'],[299,'Under ₹299'],[499,'Under ₹499'],[999,'Under ₹999'],[1999,'Under ₹1,999'],[4999,'Under ₹4,999']];

function pills(){
  $('dPills').innerHTML=DP.map(function(v){return '<button type="button" class="adf-pill" data-d="'+v+'">'+v+'%+</button>'}).join('');
  $('pPills').innerHTML=PP.map(function(p){return '<button type="button" class="adf-pill" data-p="'+p[0]+'">'+p[1]+'</button>'}).join('');
}
function read(){
  S.q=$('fQ').value.trim(); S.c=$('fC').value; S.dmin=Math.max(0,Math.min(99,+$('fDmin').value||0)); S.dmax=Math.max(1,Math.min(99,+$('fDmax').value||99));
  S.min=$('fMin').value.trim(); S.max=$('fMax').value.trim(); S.s=$('fS').value; S.prime=$('fP').checked; S.r=$('fR').value; S.b=$('fB').value.trim(); S.pg=Math.max(1,Math.min(20,+$('fPg').value||1));
}
function paint(){
  var p=Math.round(S.dmin/95*100); $('fD').style.setProperty('--p',Math.min(100,p)+'%'); $('fD').value=S.dmin;
  $('dv').textContent=S.dmin+'% – '+S.dmax+'%';
  [].forEach.call($('dPills').children,function(b){b.classList.toggle('on',+b.dataset.d===S.dmin)});
  [].forEach.call($('pPills').children,function(b){b.classList.toggle('on',String(b.dataset.p)===String(S.max)&&!S.min)});
}
function setUI(){
  $('fQ').value=S.q;$('fC').value=S.c;$('fDmin').value=S.dmin;$('fDmax').value=S.dmax;$('fMin').value=S.min;$('fMax').value=S.max;$('fS').value=S.s;
  $('fP').checked=S.prime;$('fR').value=S.r;$('fB').value=S.b;$('fPg').value=S.pg;
  if(S.r||S.b||S.pg>1)$('adv').open=true; paint();
}
// Amazon.in search URL - dealsmagnet ke URL jaisa same format aur same parameter order:
// k, rh(p_n_pct-off-with-tax, p_36 paise me), ascsubtag, d_f_save, dealsby, filter-by, primestatus, search-term, shortby, tag, topbrands
function rnd(n){var c='abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789',o='';for(var i=0;i<n;i++)o+=c.charAt(Math.floor(Math.random()*c.length));return o}
function build(){
  var kw=(S.q+' '+S.b).trim(), rh=[], q=[];
  rh.push('p_n_pct-off-with-tax:'+S.dmin+'-'+S.dmax);
  if(S.min||S.max){
    var lo=S.min?String(Math.round(+S.min*100)):'000', hi=S.max?String(Math.round(+S.max*100)):'';
    rh.push('p_36:'+lo+'-'+hi);
  }
  if(S.prime)rh.push('p_85:10440599031');
  if(S.r==='4')rh.push('p_72:1318476031');
  function add(k,v){q.push(k+'='+encodeURIComponent(v))}
  if(kw)add('k',kw);
  if(S.c)add('i',S.c);
  add('rh',rh.join(','));
  add('ascsubtag',rnd(8));
  add('d_f_save',S.dmin+'-'+S.dmax);
  add('dealsby','discountedproducts');
  add('filter-by','0');
  if(S.prime)add('primestatus','yes');
  if(kw)add('search-term',kw);
  add('shortby','0');
  if(S.s&&S.s!=='relevanceblender')add('s',S.s);
  if(S.pg>1)add('page',S.pg);
  if(window.AFF_TAG)add('tag',window.AFF_TAG);
  return 'https://www.amazon.in/s?'+q.join('&');
}
function shareUrl(){
  var p=new URLSearchParams();
  Object.keys(DEF).forEach(function(k){if(String(S[k])!==String(DEF[k])&&S[k]!==false)p.set(k,S[k]===true?'1':S[k])});
  var q=p.toString(); return location.origin+location.pathname+(q?'?'+q:'');
}
function fromURL(){
  var P=new URLSearchParams(location.search); if(![].concat(Object.keys(DEF)).some(function(k){return P.has(k)}))return;
  S.q=P.get('q')||''; S.c=P.get('c')||''; if(P.has('dmin'))S.dmin=+P.get('dmin')||0; if(P.has('dmax'))S.dmax=+P.get('dmax')||99;
  S.min=P.get('min')||''; S.max=P.get('max')||''; S.s=P.get('s')||DEF.s; S.prime=P.get('prime')==='1'; S.r=P.get('r')||''; S.b=P.get('b')||''; S.pg=+P.get('pg')||1;
}
function copy(text,btn){
  var o=btn.textContent; function ok(){btn.textContent='Copied ✓';setTimeout(function(){btn.textContent=o},1400)}
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(text).then(ok,function(){})}
  else{var t=document.createElement('textarea');t.value=text;document.body.appendChild(t);t.select();try{document.execCommand('copy');ok()}catch(e){}document.body.removeChild(t)}
}
function openAmazon(url){var a=document.createElement('a');a.href=url;a.target='_blank';a.rel='noopener sponsored nofollow';document.body.appendChild(a);a.click();document.body.removeChild(a)}

$('dPills').addEventListener('click',function(e){var b=e.target.closest('.adf-pill');if(!b)return;$('fDmin').value=b.dataset.d;read();paint()});
$('pPills').addEventListener('click',function(e){var b=e.target.closest('.adf-pill');if(!b)return;$('fMin').value='';$('fMax').value=b.dataset.p;read();paint()});
$('fD').addEventListener('input',function(){$('fDmin').value=this.value;read();paint()});
['fDmin','fDmax','fMin','fMax','fQ','fC','fS','fP','fR','fB','fPg'].forEach(function(id){$(id).addEventListener('input',function(){read();paint()});$(id).addEventListener('change',function(){read();paint()})});
$('adf').addEventListener('submit',function(e){
  e.preventDefault(); read();
  if(S.dmin>S.dmax){$('err').textContent='Discount “From” should be less than “To”.';return}
  if(S.min&&S.max&&+S.min>+S.max){$('err').textContent='Min price should be less than max price.';return}
  if(!S.q&&!S.c&&!S.b){$('err').textContent='Please type a keyword or pick a category first.';$('fQ').focus();return}
  $('err').textContent='';
  lastUrl=build(); $('resUrl').textContent=lastUrl; $('resGo').href=lastUrl; $('res').hidden=false;
  openAmazon(lastUrl);
  try{$('res').scrollIntoView({behavior:'smooth',block:'center'})}catch(x){}
});
$('share').addEventListener('click',function(){read();var u=shareUrl();try{history.replaceState(null,'',u)}catch(e){}
  if(navigator.share&&/Mobi|Android/i.test(navigator.userAgent)){navigator.share({title:document.title,url:u}).catch(function(){})}else copy(u,this)});
$('resCopy').addEventListener('click',function(){copy(lastUrl,this)});
$('resMore').addEventListener('click',function(){try{$('finder').scrollIntoView({behavior:'smooth',block:'start'})}catch(e){};$('fQ').focus()});

pills(); fromURL(); setUI();
})();
</script>
HTML;
require __DIR__ . '/includes/footer.php';