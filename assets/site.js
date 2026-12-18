// assets/site.js - drawer, reveal-on-scroll, copy buttons, tabs (halka, bina library)
(function(){
  var side=document.getElementById('side'),ov=document.getElementById('ov'),bg=document.getElementById('burger');
  function drawer(o){ if(!side)return; side.classList.toggle('open',o); ov.classList.toggle('open',o); if(bg)bg.setAttribute('aria-expanded',o?'true':'false'); document.body.style.overflow=o?'hidden':''; if(o){var x=document.getElementById('drx'); if(x) setTimeout(function(){x.focus()},60);} else if(bg && document.activeElement && side.contains(document.activeElement)) bg.focus(); }
  if(bg) bg.addEventListener('click',function(){ drawer(!side.classList.contains('open')); });
  if(ov) ov.addEventListener('click',function(){ drawer(false); });
  var dx=document.getElementById('drx'); if(dx) dx.addEventListener('click',function(){ drawer(false); });
  if(side) side.addEventListener('click',function(e){ if(e.target.closest('a')) drawer(false); });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') drawer(false); });

  // reveal on scroll
  var els=[].slice.call(document.querySelectorAll('.rv'));
  if('IntersectionObserver' in window && els.length){
    var io=new IntersectionObserver(function(es){ es.forEach(function(x){ if(x.isIntersecting){ x.target.classList.add('in'); io.unobserve(x.target); } }); },{rootMargin:'0px 0px -40px 0px'});
    els.forEach(function(el){ io.observe(el); });
  } else els.forEach(function(el){ el.classList.add('in'); });

  // copy buttons: <button class="copy" data-copy="#id"> ya data-text
  document.addEventListener('click',function(e){
    var b=e.target.closest('.copy'); if(!b) return;
    var t=b.getAttribute('data-text'); var sel=b.getAttribute('data-copy');
    if(!t && sel){ var n=document.querySelector(sel); t=n?n.textContent:''; }
    function ok(){ var o=b.textContent; b.textContent='Copied ✓'; setTimeout(function(){ b.textContent=o; },1400); }
    if(navigator.clipboard && navigator.clipboard.writeText){ navigator.clipboard.writeText(t).then(ok,function(){}); }
    else { var ta=document.createElement('textarea'); ta.value=t; document.body.appendChild(ta); ta.select(); try{document.execCommand('copy');ok();}catch(x){} document.body.removeChild(ta); }
  });
  // tabs
  document.addEventListener('click',function(e){
    var t=e.target.closest('.tab'); if(!t) return;
    var grp=t.closest('[data-tabs]'); if(!grp) return;
    grp.querySelectorAll('.tab').forEach(function(x){ x.classList.toggle('on',x===t); x.setAttribute('aria-selected',x===t?'true':'false'); });
    grp.querySelectorAll('.pane').forEach(function(p){ p.hidden = p.id!==t.getAttribute('data-pane'); });
  });
})();
