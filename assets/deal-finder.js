// assets/deal-finder.js - Amazon Deal Finder (api.json -> filters -> cards). Affiliate tag: window.AFF_TAG
(function(){
'use strict';
var $=function(id){return document.getElementById(id)};
var PAGE=24, deals=[], view=[], shown=0, S;
var DISC=[0,20,30,40,50,60,70,80], RATES=[0,3.5,4,4.5];
var SORTS={
  new:function(a,b){return b.id-a.id||a.ord-b.ord}, disc:function(a,b){return b.disc-a.disc||b.rating-a.rating},
  save:function(a,b){return b.save-a.save}, plh:function(a,b){return (a.price||1e12)-(b.price||1e12)},
  phl:function(a,b){return b.price-a.price}, rate:function(a,b){return b.rating-a.rating||b.reviews-a.reviews}
};
// category groups (index.php jaise)
var CG=[['Mobile & Accessories',/mobile|phone/,/mobile|phone|power ?bank|charger|sim\b/],['Computers',/computer|laptop|tablet/,/computer|laptop|tablet|monitor|printer|keyboard|mouse|pen ?drive|router|networking|hard ?disk|ssd/],['Shoes',/^(shoes|footwear)/,/shoe|footwear|sneaker|sandal|slipper|flip ?flop/],['Electronics',/electronic|camera|\btvs?\b|audio|headphone|speaker|appliance/,/electronic|camera|\btvs?\b|headphone|earbud|speaker|home theat|gadget/],['Books',/book|kindle|stationery/,/\bbooks?\b|kindle|stationery/],['Toys & Games',/toy|game|baby/,/\btoys?\b|games?\b|baby/],['Beauty & Makeup',/beauty|makeup|cosmetic/,/beauty|makeup|cosmetic|skin ?care|fragrance|perfume|\bhair\b/],['Health & Care',/health|personal care|wellness/,/health|personal care|vitamin|supplement|medical|wellness/],['Groceries',/grocer|gourmet|food|beverage/,/grocer|gourmet|\bfood|beverage|snack/],['Home & Kitchen',/home|kitchen|furniture|garden|decor|tools|industrial/,/home|kitchen|furniture|garden|decor|furnishing|bedding|cookware|tools|lighting/],['Fashion & Clothes',/fashion|cloth|apparel|jewel|watch|handbag|luggage|\bbags?\b|accessor/,/cloth|apparel|jewel|watch|handbag|luggage|\bbags?\b|\bmen\b|\bwomen\b|\bboys\b|\bgirls\b|fashion/],['Sports & Fitness',/sport|fitness|outdoor/,/sport|fitness|outdoor|gym|yoga|cricket|cycl/],['Car & Bike',/car\b|motor|automotive|vehicle/,/\bcars?\b|motor|automotive|vehicle|helmet|bike/]];
function grpOf(parts){var top=(parts[0]||'').toLowerCase(),all=parts.join(' > ').toLowerCase(),i;
  if(/electronic/.test(top)){for(i=0;i<2;i++)if(CG[i][2].test(all))return CG[i][0];}
  for(i=0;i<CG.length;i++)if(CG[i][1].test(top))return CG[i][0];
  for(i=0;i<CG.length;i++)if(CG[i][2].test(all))return CG[i][0];
  return 'Other Products';}
function num(v){if(typeof v==='number')return v;var n=parseFloat(String(v||'').replace(/[^0-9.]/g,''));return isNaN(n)?0:n}
function esc(s){return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]})}
function fmt(n){return '₹'+Math.round(n).toLocaleString('en-IN')}
function cleanBrand(s){return String(s||'').replace(/^\s*brand\s*:\s*/i,'').replace(/^\s*visit the\s+/i,'').replace(/\s+store\s*$/i,'').trim()}
function norm(r,i){
  var m=r.meta||{},b=m.basic||{},p=m.pricing||{},rt=m.rating||{},dl=m.delivery||{};
  var price=num(p.price_value)||num(p.price),mrp=num(p.mrp_value)||num(p.mrp),disc=num(p.discount_value)||num(p.discount);
  if(!disc&&mrp>price&&price>0)disc=Math.round((mrp-price)/mrp*100);
  var parts=String(b.category||'').split(/\s*[>›»]\s*/).map(function(x){return x.trim()}).filter(Boolean);
  var title=b.title||r.db_description||'', brand=cleanBrand(b.brand);
  return {id:num(r.id),ord:i,url:/^https?:\/\//i.test(r.url||'')?r.url:'#',asin:String(b.asin||'').trim(),title:title,brand:brand,grp:grpOf(parts),
    price:price,mrp:mrp,disc:disc,save:mrp>price&&price>0?mrp-price:num(p.you_save),rating:num(rt.rating_value),reviews:num(String(rt.ratings_count_text||'').match(/[0-9,]+/)),
    prime:!!dl.is_prime,coupon:!!p.coupon,couponTxt:p.coupon||'',img:(m.images&&m.images.main_image)||'',
    hay:(title+' '+brand+' '+(b.category||'')+' '+(r.db_description||'')).toLowerCase()};
}
// Amazon link + affiliate tag: ASIN ho to /dp/ASIN?tag=..., amazon.in/amazon.com link ho to tag set; amzn.to short link jaisa hai waisa
function aff(d){
  var T=window.AFF_TAG; if(!T||d.url==='#')return d.url;
  if(/^[A-Z0-9]{10}$/i.test(d.asin))return 'https://www.amazon.in/dp/'+d.asin.toUpperCase()+'?tag='+encodeURIComponent(T);
  try{var u=new URL(d.url); if(/(^|\.)amazon\.(in|com)$/i.test(u.hostname)){u.searchParams.set('tag',T);return u.toString();}}catch(e){}
  return d.url;
}
function defaults(){return {q:'',d:30,min:'',max:'',r:0,c:'',prime:false,cp:false,b:'',s:'new'}}
function readURL(){
  S=defaults(); var P=new URLSearchParams(location.search);
  S.q=(P.get('q')||'').trim(); if(P.has('d'))S.d=Math.max(0,Math.min(90,+P.get('d')||0));
  S.min=P.get('min')||''; S.max=P.get('max')||''; S.r=+P.get('r')||0; S.c=P.get('c')||''; S.prime=P.get('prime')==='1'; S.cp=P.get('cp')==='1'; S.b=(P.get('b')||'').trim();
  if(SORTS[P.get('s')])S.s=P.get('s');
}
function writeURL(){
  var D=defaults(),P=new URLSearchParams();
  ['q','d','min','max','r','c','b','s'].forEach(function(k){if(String(S[k])!==String(D[k]))P.set(k,S[k])});
  if(S.prime)P.set('prime','1'); if(S.cp)P.set('cp','1');
  var q=P.toString(); try{history.replaceState(null,'',location.pathname+(q?'?'+q:''))}catch(e){}
}
function syncUI(){
  $('dfQ').value=S.q; $('dfD').value=S.d; $('dfDv').textContent=S.d?S.d+'%+':'Any'; $('dfMin').value=S.min; $('dfMax').value=S.max;
  $('dfC').value=S.c; $('dfS').value=S.s; $('dfPrime').checked=S.prime; $('dfCp').checked=S.cp; $('dfB').value=S.b;
  [].forEach.call($('dfPills').children,function(b){b.classList.toggle('on',+b.dataset.v===S.d)});
  [].forEach.call($('dfRate').children,function(b){b.classList.toggle('on',+b.dataset.v===S.r)});
}
function pills(){
  $('dfPills').innerHTML=DISC.map(function(v){return '<button type="button" class="df-pill" data-v="'+v+'">'+(v?v+'%+':'Any')+'</button>'}).join('');
  $('dfRate').innerHTML=RATES.map(function(v){return '<button type="button" class="df-pill" data-v="'+v+'">'+(v?v+'★ & up':'Any')+'</button>'}).join('');
}
function apply(){
  var terms=S.q.toLowerCase().split(/\s+/).filter(Boolean), min=+S.min||0, max=+S.max||0, b=S.b.toLowerCase();
  view=deals.filter(function(d){
    if(d.disc<S.d)return false; if(min&&d.price<min)return false; if(max&&(!d.price||d.price>max))return false;
    if(S.r&&d.rating<S.r)return false; if(S.c&&d.grp!==S.c)return false; if(S.prime&&!d.prime)return false; if(S.cp&&!d.coupon)return false;
    if(b&&d.brand.toLowerCase().indexOf(b)<0)return false;
    for(var i=0;i<terms.length;i++)if(d.hay.indexOf(terms[i])<0)return false;
    return true;
  }).sort(SORTS[S.s]);
  shown=0; $('dfGrid').innerHTML=''; render(); writeURL();
}
function card(d,i){
  var link=esc(aff(d));
  var img=d.img?'<img src="'+esc(d.img)+'" alt="" width="180" height="160" referrerpolicy="no-referrer" decoding="async"'+(i<4?'':' loading="lazy"')+'>':'';
  return '<div class="dfc"><div><div class="im">'+(d.disc?'<span class="off">-'+d.disc+'%</span>':'')+'<a href="'+link+'" target="_blank" rel="noopener sponsored nofollow">'+img+'</a></div>'+
    (d.brand?'<div class="br">'+esc(d.brand)+'</div>':'')+'<a class="tt" href="'+link+'" target="_blank" rel="noopener sponsored nofollow">'+esc(d.title)+'</a>'+
    (d.rating?'<div class="rt">★ '+d.rating+(d.reviews?' ('+d.reviews.toLocaleString('en-IN')+')':'')+(d.prime?'<span class="pr">Prime</span>':'')+'</div>':(d.prime?'<div class="rt"><span class="pr" style="margin:0">Prime</span></div>':''))+'</div>'+
    '<div><div class="pl"><span class="now">'+(d.price?fmt(d.price):'')+'</span>'+(d.mrp>d.price?'<span class="mrp">'+fmt(d.mrp)+'</span>':'')+'</div>'+
    (d.save>0?'<div class="sv">You Save: '+fmt(d.save)+'</div>':'')+'<a class="go" href="'+link+'" target="_blank" rel="noopener sponsored nofollow">View on Amazon →</a></div></div>';
}
function render(){
  $('dfStat').innerHTML='<b>'+view.length.toLocaleString('en-IN')+'</b> deals found <span>· newest deals are shown first by default</span>';
  if(!view.length){$('dfGrid').innerHTML='<div class="df-empty">Koi deal nahi mili. Discount ya price filter thoda kam karke dekhein.</div>';$('dfMore').hidden=true;return;}
  more();
}
function more(){
  var sl=view.slice(shown,shown+PAGE); $('dfGrid').insertAdjacentHTML('beforeend',sl.map(function(d,i){return card(d,shown+i)}).join('')); shown+=sl.length;
  var left=view.length-shown; $('dfMore').hidden=left<=0; $('dfMore').textContent='Show more ('+left.toLocaleString('en-IN')+' left)';
}
var t; function later(){clearTimeout(t);t=setTimeout(function(){read();apply()},200)}
function read(){
  S.q=$('dfQ').value.trim(); S.d=+$('dfD').value; S.min=$('dfMin').value; S.max=$('dfMax').value; S.c=$('dfC').value; S.s=$('dfS').value;
  S.prime=$('dfPrime').checked; S.cp=$('dfCp').checked; S.b=$('dfB').value.trim(); $('dfDv').textContent=S.d?S.d+'%+':'Any';
  [].forEach.call($('dfPills').children,function(b){b.classList.toggle('on',+b.dataset.v===S.d)});
}
function bind(){
  $('dfForm').addEventListener('submit',function(e){e.preventDefault();read();apply();var g=$('dfStat');if(g&&g.scrollIntoView)g.scrollIntoView({behavior:'smooth',block:'start'})});
  ['dfQ','dfD','dfMin','dfMax','dfB'].forEach(function(id){$(id).addEventListener('input',later)});
  ['dfC','dfS','dfPrime','dfCp'].forEach(function(id){$(id).addEventListener('change',later)});
  $('dfPills').addEventListener('click',function(e){var b=e.target.closest('.df-pill');if(!b)return;$('dfD').value=b.dataset.v;read();apply()});
  $('dfRate').addEventListener('click',function(e){var b=e.target.closest('.df-pill');if(!b)return;S.r=+b.dataset.v;[].forEach.call($('dfRate').children,function(x){x.classList.toggle('on',x===b)});apply()});
  $('dfMore').addEventListener('click',more);
  $('dfReset').addEventListener('click',function(){S=defaults();syncUI();apply()});
  $('dfShare').addEventListener('click',function(){
    var b=this,u=location.href,o=b.textContent;
    function ok(){b.textContent='Copied ✓';setTimeout(function(){b.textContent=o},1400)}
    if(navigator.share&&/Mobi|Android/i.test(navigator.userAgent)){navigator.share({title:document.title,url:u}).catch(function(){})}
    else if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u).then(ok,function(){})}
    else{var ta=document.createElement('textarea');ta.value=u;document.body.appendChild(ta);ta.select();try{document.execCommand('copy');ok()}catch(x){}document.body.removeChild(ta)}
  });
}
function init(list){
  deals=list.map(norm).filter(function(d){return d.title||d.price});
  var gm={}; deals.forEach(function(d){gm[d.grp]=(gm[d.grp]||0)+1});
  Object.keys(gm).sort(function(a,b){return (a==='Other Products')-(b==='Other Products')||gm[b]-gm[a]}).forEach(function(g){
    var o=document.createElement('option');o.value=g;o.textContent=g+' ('+gm[g]+')';$('dfC').appendChild(o)});
  readURL(); syncUI(); apply();
}
pills(); S=defaults(); bind();
fetch(window.DF_API||'/api.json').then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json()})
 .then(function(j){init(Array.isArray(j)?j:(j.deals||[]))})
 .catch(function(e){$('dfStat').textContent='Deals load nahi ho paye ('+e.message+'). Page refresh karein.';$('dfGrid').innerHTML=''});
})();
