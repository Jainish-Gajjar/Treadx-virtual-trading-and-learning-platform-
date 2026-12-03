(function(){'use strict';
const fmt=n=>'₹'+Number(n||0).toLocaleString('en-IN',{minimumFractionDigits:2,maximumFractionDigits:2});
function renderMarketStatus(m){
  if(!m) return;
  const text=m.label+' • '+m.time+' IST';
  document.querySelectorAll('#marketUpdated').forEach(e=>e.textContent=text);
  document.querySelectorAll('#marketSessionBanner,#chartMarketStatus').forEach(e=>{
    e.textContent=text;
    e.classList.toggle('market-open',!!m.open);
    e.classList.toggle('market-closed',!m.open);
  });
  const dot=document.getElementById('marketDot');
  if(dot){dot.classList.toggle('closed-dot',!m.open);dot.classList.toggle('live-dot',!!m.open);}
}
async function refresh(){try{
  const r=await fetch('../api/market_data.php',{cache:'no-store'});const j=await r.json();if(!j.ok)return;
  renderMarketStatus(j.market);
  (j.data||[]).forEach(x=>{
    document.querySelectorAll('[data-price-symbol="'+CSS.escape(x.symbol)+'"]').forEach(e=>{e.classList.remove('updated-pulse');void e.offsetWidth;e.textContent=fmt(x.price);e.classList.add('updated-pulse')});
    const p=document.querySelector('[data-pulse-symbol="'+CSS.escape(x.symbol)+'"]');if(p)p.textContent=fmt(x.price);
  });
  document.querySelectorAll('[data-market-updated]').forEach(e=>e.textContent='Updated '+j.updated_at);
}catch(e){}}
refresh();setInterval(refresh,5000);
})();
