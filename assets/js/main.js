// VION Sportswear — Main JS
document.addEventListener('DOMContentLoaded', () => {

  // ── Hero Slider ──────────────────────────
  const slides = document.querySelectorAll('.hero-slide');
  const dots   = document.querySelectorAll('.hero-dot');
  let cur = 0, timer;
  function goTo(n) {
    slides.forEach(s=>s.classList.remove('active')); dots.forEach(d=>d.classList.remove('active'));
    cur = (n + slides.length) % slides.length;
    slides[cur]?.classList.add('active'); dots[cur]?.classList.add('active');
  }
  function startSlider() { timer = setInterval(()=>goTo(cur+1), 5500); }
  if (slides.length) { goTo(0); startSlider(); dots.forEach((d,i)=>d.addEventListener('click',()=>{clearInterval(timer);goTo(i);startSlider();})); }

  // ── Search ───────────────────────────────
  const searchToggle = document.querySelector('.search-toggle');
  const searchOverlay = document.getElementById('search-overlay');
  const searchClose  = document.getElementById('search-close');
  searchToggle?.addEventListener('click', ()=>{ searchOverlay.classList.add('active'); document.getElementById('search-input')?.focus(); });
  searchClose?.addEventListener('click', ()=>searchOverlay.classList.remove('active'));

  // ── Mobile Menu ──────────────────────────
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const nav = document.getElementById('main-nav');
  const overlay = document.getElementById('overlay');
  mobileToggle?.addEventListener('click', ()=>{ nav.classList.toggle('open'); overlay.classList.toggle('active'); });
  overlay?.addEventListener('click', ()=>{ nav?.classList.remove('open'); overlay.classList.remove('active'); closeCartDrawer(); });

  // ── Tabs ─────────────────────────────────
  document.querySelectorAll('.tabs-nav .tab-btn').forEach(btn=>{
    btn.addEventListener('click', function(){
      const w = this.closest('.tabs-wrapper');
      const t = this.dataset.tab;
      w.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
      w.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
      this.classList.add('active');
      w.querySelector(`[data-tab-content="${t}"]`)?.classList.add('active');
    });
  });

  // ── Activity Tabs ─────────────────────────
  document.querySelectorAll('.activity-tab').forEach(tab=>{
    tab.addEventListener('click', function(){
      document.querySelectorAll('.activity-tab').forEach(t=>t.classList.remove('active'));
      this.classList.add('active');
      const act = this.dataset.activity;
      document.querySelectorAll('.activity-products').forEach(p=>{ p.style.display='none'; });
      document.querySelector(`[data-activity-products="${act}"]`)?.style.setProperty('display','grid');
    });
  });

  // ── Cart Drawer ───────────────────────────
  const cartDrawer = document.getElementById('cart-drawer');
  window.openCartDrawer = ()=>{ cartDrawer?.classList.add('open'); overlay?.classList.add('active'); document.body.style.overflow='hidden'; };
  window.closeCartDrawer = ()=>{ cartDrawer?.classList.remove('open'); overlay?.classList.remove('active'); document.body.style.overflow=''; };
  document.getElementById('cart-drawer-close')?.addEventListener('click', closeCartDrawer);
  document.querySelector('.cart-icon')?.addEventListener('click', e=>{ e.preventDefault(); openCartDrawer(); });
  document.addEventListener('keydown', e=>{ if(e.key==='Escape'){ searchOverlay?.classList.remove('active'); closeCartDrawer(); } });

  // ── Add to Cart ───────────────────────────
  window.addToCart = async (productId, slug, variant={}) => {
    try {
      const r = await fetch(`${SITE_URL}/cart-action.php`, { method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({action:'add',product_id:productId,qty:1,variant}) });
      const d = await r.json();
      if (d.success) { showToast('Added to bag! ⚡','success'); updateCartUI(d.cart_count); openCartDrawer(); }
      else showToast(d.message||'Could not add item.','error');
    } catch { showToast('Network error.','error'); }
  };
  window.updateQty = async (key, qty) => {
    const r = await fetch(`${SITE_URL}/cart-action.php`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'update',key,qty})});
    const d = await r.json(); if(d.success) location.reload();
  };
  window.removeItem = async (key) => {
    const r = await fetch(`${SITE_URL}/cart-action.php`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'remove',key})});
    const d = await r.json(); if(d.success) location.reload();
  };
  function updateCartUI(count) {
    const badge = document.querySelector('.cart-badge');
    if (badge) { badge.textContent=count; badge.style.display=count>0?'flex':'none'; }
    const dc = document.getElementById('drawer-count');
    if (dc) dc.textContent = count;
  }

  // ── Product Page ──────────────────────────
  // Size selection
  document.querySelectorAll('.size-btn').forEach(btn=>{
    if (!btn.classList.contains('oos')) btn.addEventListener('click',function(){
      document.querySelectorAll('.size-btn').forEach(b=>b.classList.remove('active'));
      this.classList.add('active');
    });
  });
  // Color selection
  document.querySelectorAll('.color-swatch').forEach(sw=>{
    sw.addEventListener('click',function(){
      document.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active'));
      this.classList.add('active');
    });
  });
  // Gallery thumbs
  const mainImg = document.querySelector('.gallery-main img');
  document.querySelectorAll('.gallery-thumb').forEach(t=>{
    t.addEventListener('click',function(){
      if(mainImg) mainImg.src=this.querySelector('img').src;
      document.querySelectorAll('.gallery-thumb').forEach(th=>th.classList.remove('active'));
      this.classList.add('active');
    });
  });
  // Qty
  const qtyIn = document.getElementById('quantity');
  document.getElementById('qty-minus')?.addEventListener('click',()=>{ if(qtyIn&&+qtyIn.value>1)qtyIn.value=+qtyIn.value-1; });
  document.getElementById('qty-plus')?.addEventListener('click',()=>{ if(qtyIn)qtyIn.value=+qtyIn.value+1; });
  // Add to Cart (product page)
  document.getElementById('add-to-cart-main')?.addEventListener('click',function(){
    const pid = +this.dataset.productId;
    const qty = +(document.getElementById('quantity')?.value||1);
    const variant={};
    document.querySelectorAll('.size-btn.active').forEach(b=>{ variant.size=b.dataset.size; });
    document.querySelectorAll('.color-swatch.active').forEach(s=>{ variant.color=s.dataset.color; });
    addToCart(pid,'',variant);
  });

  // ── Payment Tabs (Checkout) ───────────────
  document.querySelectorAll('.payment-tab-btn').forEach(btn=>{
    btn.addEventListener('click',function(){
      document.querySelectorAll('.payment-tab-btn').forEach(b=>b.classList.remove('active'));
      document.querySelectorAll('.payment-panel').forEach(p=>p.classList.remove('active'));
      this.classList.add('active');
      const t=this.dataset.payment;
      document.getElementById(`payment-panel-${t}`)?.classList.add('active');
      const h=document.getElementById('payment_method_hidden'); if(h)h.value=t;
    });
  });
  document.querySelectorAll('.network-option').forEach(o=>{
    o.addEventListener('click',function(){
      document.querySelectorAll('.network-option').forEach(x=>x.classList.remove('active'));
      this.classList.add('active');
      const i=document.getElementById('mobile_network'); if(i)i.value=this.dataset.network;
    });
  });

  // ── Stripe ───────────────────────────────
  const stripeKey = document.getElementById('stripe-key')?.value;
  if (stripeKey && typeof Stripe!=='undefined') {
    const stripe=Stripe(stripeKey), elements=stripe.elements();
    const card=elements.create('card',{style:{base:{fontFamily:"'DM Sans',sans-serif",fontSize:'16px',color:'#111317','::placeholder':{color:'#9ca3af'}}}});
    card.mount('#card-element');
    document.getElementById('checkout-form')?.addEventListener('submit',async e=>{
      if (document.getElementById('payment_method_hidden')?.value==='card') {
        e.preventDefault();
        const btn=document.getElementById('place-order-btn'); btn.disabled=true; btn.textContent='Processing...';
        const{error,paymentMethod}=await stripe.createPaymentMethod({type:'card',card});
        if(error){showToast(error.message,'error');btn.disabled=false;btn.textContent='Place Order';}
        else{document.getElementById('stripe_payment_method_id').value=paymentMethod.id;document.getElementById('checkout-form').submit();}
      }
    });
  }

  // ── Coupon ───────────────────────────────
  document.getElementById('apply-coupon')?.addEventListener('click',async()=>{
    const code=document.getElementById('coupon-input')?.value;
    if(!code)return;
    const r=await fetch(`${SITE_URL}/cart-action.php`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'coupon',code})});
    const d=await r.json(); showToast(d.message,d.success?'success':'error'); if(d.success)location.reload();
  });

  // ── Newsletter ────────────────────────────
  document.getElementById('newsletter-form')?.addEventListener('submit',async e=>{
    e.preventDefault();
    const email=e.target.querySelector('input[name="email"]').value;
    const r=await fetch(`${SITE_URL}/cart-action.php`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'newsletter',email})});
    const d=await r.json(); showToast(d.message,d.success?'success':'error'); if(d.success)e.target.reset();
  });

  // ── Wishlist ──────────────────────────────
  document.querySelectorAll('.btn-wishlist').forEach(btn=>{
    btn.addEventListener('click',async function(e){
      e.preventDefault();
      const id=this.dataset.id||this.closest('[data-product-id]')?.dataset.productId;
      if(!id){showToast('Please sign in to save items.','error');return;}
      const i=this.querySelector('i');
      i.classList.toggle('far'); i.classList.toggle('fas');
      const saved=i.classList.contains('fas');
      i.style.color=saved?'#c8f135':'';
      showToast(saved?'Saved to wishlist ⚡':'Removed from wishlist',saved?'success':'');
    });
  });

  // ── Toast ─────────────────────────────────
  window.showToast = (msg,type='')=>{
    const t=document.getElementById('toast'); if(!t)return;
    t.textContent=msg; t.className=`toast ${type} show`;
    setTimeout(()=>t.classList.remove('show'),3500);
  };

  // ── Scroll header shadow ──────────────────
  window.addEventListener('scroll',()=>{ document.getElementById('site-header')?.style.setProperty('box-shadow',window.scrollY>50?'0 4px 24px rgba(0,0,0,.3)':'none'); },{passive:true});

  // ── FAQ Accordion ─────────────────────────
  window.toggleFaq = id=>{
    const c=document.getElementById('faq-'+id), ico=document.getElementById('faq-icon-'+id);
    const open=c.style.display!=='none'; c.style.display=open?'none':'block'; ico.style.transform=open?'':'rotate(45deg)';
  };

  // ── IntersectionObserver ──────────────────
  const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}}),{threshold:.1});
  document.querySelectorAll('.fade-in,.slide-up').forEach(el=>obs.observe(el));
});
