<?php
$pageTitle = 'Home';
$pageDescription = 'VION — Premium sportswear. Train Hard. Look Sharp. Shop leggings, sports bras, hoodies, equipment and more.';
require_once 'includes/functions.php';
startSession();

$featuredProducts = getProducts(['is_featured' => 1, 'limit' => 8]);
$newProducts = getProducts(['is_new' => 1, 'limit' => 8]);
$popularProducts = getProducts(['is_popular' => 1, 'limit' => 8]);
$saleProducts = getProducts(['on_sale' => 1, 'limit' => 4]);

require_once 'includes/header.php';
?>

<!-- ─── Hero Section ─────────────────────────────── -->
<section class="hero">
    <div class="hero-slider" id="hero-slider">

        <!-- Slide 1 -->
        <div class="hero-slide active" style="background:linear-gradient(135deg,#0a0a0a 0%,#1e2230 100%)">
            <div class="hero-slide__content">
                <span class="hero-eyebrow">New Drop ⚡</span>
                <h1 class="hero-title">Move with<br><span style="color:var(--lime)">Purpose.</span></h1>
                <p class="hero-desc">High-performance sportswear engineered for Zambia's most dedicated athletes.</p>
                <div class="hero-cta">
                    <a href="shop.php?category=women" class="btn btn-primary">Shop Women</a>
                    <a href="shop.php?category=men" class="btn btn-outline-light">Shop Men</a>
                </div>
            </div>
            <div class="hero-slide__graphic">
                <div class="hero-graphic-circle"></div>
                <div class="hero-stats">
                    <div class="hero-stat"><span class="hero-stat__num">5K+</span><span class="hero-stat__label">Athletes</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">200+</span><span class="hero-stat__label">Products</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">Free</span><span class="hero-stat__label">Shipping K2000+</span></div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide" style="background:linear-gradient(135deg,#0D1117 0%,#111317 100%)">
            <div class="hero-slide__content">
                <span class="hero-eyebrow">Women's Edit</span>
                <h1 class="hero-title">Designed for<br><span style="color:var(--lime)">Every Rep.</span></h1>
                <p class="hero-desc">Squat-proof leggings, sculpting bras, and matching sets built to perform as hard as you do.</p>
                <div class="hero-cta">
                    <a href="shop.php?category=leggings" class="btn btn-primary">Shop Leggings</a>
                    <a href="shop.php?category=sports-bras" class="btn btn-outline-light">Sports Bras</a>
                </div>
            </div>
            <div class="hero-slide__graphic">
                <div class="hero-graphic-circle" style="background:rgba(200,241,53,.06)"></div>
                <div class="hero-stats">
                    <div class="hero-stat"><span class="hero-stat__num">4-Way</span><span class="hero-stat__label">Stretch Fabric</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">Squat</span><span class="hero-stat__label">Proof</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">Moisture</span><span class="hero-stat__label">Wicking</span></div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hero-slide" style="background:linear-gradient(135deg,#0f1c0f 0%,#162316 100%)">
            <div class="hero-slide__content">
                <span class="hero-eyebrow">Equipment Drop</span>
                <h1 class="hero-title">Train at<br><span style="color:var(--lime)">Home or Gym.</span></h1>
                <p class="hero-desc">Resistance bands, yoga mats, gym bags and hydration gear. Everything you need to perform.</p>
                <div class="hero-cta">
                    <a href="shop.php?category=equipment" class="btn btn-primary">Shop Equipment</a>
                    <a href="shop.php?sale=1" class="btn btn-outline-light">Sale Items ⚡</a>
                </div>
            </div>
            <div class="hero-slide__graphic">
                <div class="hero-graphic-circle" style="background:rgba(200,241,53,.08)"></div>
                <div class="hero-stats">
                    <div class="hero-stat"><span class="hero-stat__num">Free</span><span class="hero-stat__label">Delivery K2000+</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">7-Day</span><span class="hero-stat__label">Easy Returns</span></div>
                    <div class="hero-stat"><span class="hero-stat__num">100%</span><span class="hero-stat__label">Authentic</span></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Slide Dots -->
    <div class="hero-dots">
        <button class="hero-dot active" onclick="goToSlide(0)"></button>
        <button class="hero-dot" onclick="goToSlide(1)"></button>
        <button class="hero-dot" onclick="goToSlide(2)"></button>
    </div>
</section>

<!-- ─── Category Tiles ─────────────────────────── -->
<section class="section-cats">
    <div class="container">
        <div class="cat-tiles">
            <a href="shop.php?category=women" class="cat-tile cat-tile--women">
                <div class="cat-tile__inner">
                    <span class="cat-tile__label">Women</span>
                    <span class="cat-tile__sub">Sports Bras · Leggings · Sets</span>
                    <span class="cat-tile__cta">Shop Now →</span>
                </div>
            </a>
            <a href="shop.php?category=men" class="cat-tile cat-tile--men">
                <div class="cat-tile__inner">
                    <span class="cat-tile__label">Men</span>
                    <span class="cat-tile__sub">Tees · Shorts · Joggers</span>
                    <span class="cat-tile__cta">Shop Now →</span>
                </div>
            </a>
            <div style="display:grid;gap:16px">
                <a href="shop.php?category=running" class="cat-tile cat-tile--sm cat-tile--run">
                    <div class="cat-tile__inner"><span class="cat-tile__label">Running</span><span class="cat-tile__cta">→</span></div>
                </a>
                <a href="shop.php?category=equipment" class="cat-tile cat-tile--sm cat-tile--equip">
                    <div class="cat-tile__inner"><span class="cat-tile__label">Equipment</span><span class="cat-tile__cta">→</span></div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ─── Features Strip ─────────────────────────── -->
<section class="features-strip">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                <div><div class="feature-title">Free Delivery</div><div class="feature-desc">On orders over K2,000</div></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-undo-alt"></i></div>
                <div><div class="feature-title">7-Day Returns</div><div class="feature-desc">Easy hassle-free returns</div></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <div><div class="feature-title">Secure Payments</div><div class="feature-desc">MTN MoMo · Airtel · Cards</div></div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-medal"></i></div>
                <div><div class="feature-title">Premium Quality</div><div class="feature-desc">Performance-grade fabrics</div></div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Featured Products ──────────────────────── -->
<section class="section-products" style="padding:80px 0">
    <div class="container">
        <span class="section-eyebrow">Handpicked for You</span>
        <h2 class="section-title">Top Picks</h2>

        <!-- Tabs -->
        <div class="product-tabs">
            <button class="tab-btn active" data-tab="featured">Featured</button>
            <button class="tab-btn" data-tab="new">New Arrivals</button>
            <button class="tab-btn" data-tab="popular">Most Popular</button>
            <button class="tab-btn" data-tab="sale">On Sale ⚡</button>
        </div>

        <div class="tab-content active" id="tab-featured">
            <div class="products-grid">
                <?php foreach ($featuredProducts as $p): echo productCard($p); endforeach; ?>
                <?php if (empty($featuredProducts)): ?><p style="color:var(--mid)">No featured products yet.</p><?php endif; ?>
            </div>
        </div>
        <div class="tab-content" id="tab-new">
            <div class="products-grid">
                <?php foreach ($newProducts as $p): echo productCard($p); endforeach; ?>
            </div>
        </div>
        <div class="tab-content" id="tab-popular">
            <div class="products-grid">
                <?php foreach ($popularProducts as $p): echo productCard($p); endforeach; ?>
            </div>
        </div>
        <div class="tab-content" id="tab-sale">
            <div class="products-grid">
                <?php foreach ($saleProducts as $p): echo productCard($p); endforeach; ?>
            </div>
        </div>

        <div style="text-align:center;margin-top:48px">
            <a href="shop.php" class="btn btn-dark">View All Products →</a>
        </div>
    </div>
</section>

<!-- ─── Promo Banner ───────────────────────────── -->
<section class="promo-banner">
    <div class="container">
        <div class="promo-banner__inner">
            <div>
                <span class="section-eyebrow" style="color:var(--lime)">Limited Time</span>
                <h2 style="font-family:var(--font-display);font-size:clamp(2rem,4vw,3rem);color:var(--white);text-transform:uppercase">Up to 30% Off<br>Matching Sets</h2>
                <p style="color:rgba(255,255,255,.6);margin:16px 0 28px;max-width:480px">Complete your workout wardrobe with our coordinated sports bra and legging bundles. Style meets performance.</p>
                <a href="shop.php?category=tracksuits-women" class="btn btn-primary">Shop Matching Sets →</a>
            </div>
            <div class="promo-graphic">
                <div class="promo-circle"></div>
                <div class="promo-badge">-30%</div>
            </div>
        </div>
    </div>
</section>

<!-- ─── Testimonials ───────────────────────────── -->
<section class="testimonials-section">
    <div class="container">
        <span class="section-eyebrow">Community</span>
        <h2 class="section-title">The VION Squad Says</h2>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p>"The ProFlex leggings are absolutely incredible. They don't move during squats and the fabric is so soft. I've already ordered 3 pairs!"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">N</div>
                    <div><strong>Naledi M.</strong><span>Lusaka · Gym Athlete</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p>"VION's resistance band set is incredible value. 5 levels, great quality, and it came with a carry bag. The perfect home gym kit."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">C</div>
                    <div><strong>Chipo B.</strong><span>Lusaka · Fitness Enthusiast</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p>"Fast delivery, great quality and the size guide is accurate. The PowerDry tee wicks sweat so well — I wear it every session now."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">T</div>
                    <div><strong>Takudzwa R.</strong><span>Lusaka · Runner</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ─── Page-specific styles ─────────────────────── */
.hero { position:relative; overflow:hidden; min-height: 85vh; }
.hero-slider { position:relative; min-height:85vh; }
.hero-slide { display:none; min-height:85vh; position:relative; align-items:center; }
.hero-slide.active { display:flex; }
.hero-slide__content { flex:1; max-width:1320px; margin:0 auto; padding:80px 24px; z-index:2; }
.hero-eyebrow { display:inline-block; background:var(--lime); color:var(--black); font-size:.65rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; padding:5px 14px; border-radius:2px; margin-bottom:20px; }
.hero-title { font-family:var(--font-display); font-size:clamp(3rem,7vw,7rem); color:var(--white); line-height:1; letter-spacing:.02em; text-transform:uppercase; margin-bottom:20px; }
.hero-desc { color:rgba(255,255,255,.65); font-size:1rem; max-width:480px; margin-bottom:36px; line-height:1.7; }
.hero-cta { display:flex; gap:14px; flex-wrap:wrap; }
.hero-slide__graphic { position:absolute; right:0; top:0; bottom:0; width:45%; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:32px; }
.hero-graphic-circle { width:400px; height:400px; border-radius:50%; background:rgba(200,241,53,.05); border:1px solid rgba(200,241,53,.1); position:absolute; }
.hero-stats { display:flex; flex-direction:column; gap:20px; z-index:2; }
.hero-stat { text-align:center; }
.hero-stat__num { display:block; font-family:var(--font-display); font-size:1.8rem; color:var(--lime); letter-spacing:.05em; }
.hero-stat__label { font-size:.65rem; letter-spacing:.15em; text-transform:uppercase; color:rgba(255,255,255,.4); }
.hero-dots { position:absolute; bottom:32px; left:50%; transform:translateX(-50%); display:flex; gap:8px; z-index:10; }
.hero-dot { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,.3); border:none; cursor:pointer; transition:all .3s; }
.hero-dot.active { background:var(--lime); width:24px; border-radius:4px; }

/* Category Tiles */
.section-cats { padding:60px 0 40px; background:var(--off-white); }
.cat-tiles { display:grid; grid-template-columns:1fr 1fr auto; gap:16px; }
.cat-tile { border-radius:var(--radius-md); overflow:hidden; min-height:320px; display:flex; align-items:flex-end; position:relative; text-decoration:none; transition:transform var(--transition); }
.cat-tile:hover { transform:translateY(-4px); }
.cat-tile--women { background:linear-gradient(160deg,#1a1a2e 0%,#16213e 100%); }
.cat-tile--men { background:linear-gradient(160deg,#0a0a0a 0%,#1e2230 100%); }
.cat-tile--sm { min-height:152px; }
.cat-tile--run { background:linear-gradient(160deg,#0f1c0f 0%,#162316 100%); }
.cat-tile--equip { background:linear-gradient(160deg,#1c1206 0%,#261a08 100%); }
.cat-tile__inner { padding:24px; background:linear-gradient(0deg,rgba(0,0,0,.8) 0%,transparent 100%); width:100%; }
.cat-tile__label { display:block; font-family:var(--font-display); font-size:2rem; color:var(--white); text-transform:uppercase; letter-spacing:.05em; line-height:1; }
.cat-tile--sm .cat-tile__label { font-size:1.4rem; }
.cat-tile__sub { display:block; font-size:.72rem; color:rgba(255,255,255,.5); margin-top:6px; letter-spacing:.05em; }
.cat-tile__cta { display:block; font-size:.7rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:var(--lime); margin-top:12px; }

/* Features Strip */
.features-strip { background:var(--obsidian); padding:32px 0; border-top:1px solid rgba(200,241,53,.1); border-bottom:1px solid rgba(200,241,53,.1); }
.features-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:0; }
.feature-item { display:flex; align-items:center; gap:14px; padding:0 24px; border-right:1px solid rgba(255,255,255,.06); }
.feature-item:last-child { border-right:none; }
.feature-icon { width:44px; height:44px; border-radius:50%; background:rgba(200,241,53,.1); display:flex; align-items:center; justify-content:center; color:var(--lime); font-size:1.1rem; flex-shrink:0; }
.feature-title { font-size:.82rem; font-weight:700; color:var(--white); text-transform:uppercase; letter-spacing:.08em; }
.feature-desc { font-size:.72rem; color:rgba(255,255,255,.4); margin-top:2px; }

/* Product Tabs */
.product-tabs { display:flex; gap:4px; margin-bottom:40px; justify-content:center; }
.tab-btn { padding:10px 24px; border-radius:var(--radius); font-size:.72rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; border:1px solid var(--border-light); background:transparent; color:var(--mid); cursor:pointer; transition:all var(--transition); }
.tab-btn.active { background:var(--obsidian); color:var(--lime); border-color:var(--obsidian); }
.tab-content { display:none; }
.tab-content.active { display:block; }

/* Promo Banner */
.promo-banner { background:var(--black); padding:80px 0; overflow:hidden; }
.promo-banner__inner { display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center; }
.promo-graphic { display:flex; align-items:center; justify-content:center; position:relative; height:320px; }
.promo-circle { width:300px; height:300px; border-radius:50%; background:rgba(200,241,53,.05); border:1px solid rgba(200,241,53,.15); }
.promo-badge { position:absolute; background:var(--lime); color:var(--black); font-family:var(--font-display); font-size:3rem; padding:20px 28px; border-radius:50%; border:4px solid var(--black); box-shadow:0 0 0 2px var(--lime); }

/* Testimonials */
.testimonials-section { background:var(--off-white); padding:80px 0; }
.testimonials-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-top:48px; }
.testimonial-card { background:var(--white); padding:28px; border-radius:var(--radius-md); box-shadow:var(--shadow-sm); border-top:3px solid var(--lime); }
.testimonial-stars { color:var(--lime); font-size:1rem; margin-bottom:14px; letter-spacing:.05em; }
.testimonial-card p { font-size:.88rem; color:var(--mid); line-height:1.7; margin-bottom:20px; font-style:italic; }
.testimonial-author { display:flex; align-items:center; gap:12px; }
.testimonial-avatar { width:40px; height:40px; border-radius:50%; background:var(--obsidian); color:var(--lime); display:flex; align-items:center; justify-content:center; font-family:var(--font-display); font-size:1.2rem; flex-shrink:0; }
.testimonial-author strong { display:block; font-size:.85rem; }
.testimonial-author span { font-size:.72rem; color:var(--mid); }

/* Products Grid */
.products-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; }

/* Newsletter section overrides */
.newsletter-section { background:var(--steel); padding:60px 0; }
.newsletter-inner { display:grid; grid-template-columns:1fr 1fr; gap:60px; align-items:center; }
.newsletter-text h3 { font-family:var(--font-display); font-size:2.2rem; color:var(--white); text-transform:uppercase; letter-spacing:.04em; }
.newsletter-text p { color:rgba(255,255,255,.55); margin-top:10px; font-size:.9rem; }
.newsletter-form { display:flex; gap:0; background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12); border-radius:var(--radius-md); overflow:hidden; }
.newsletter-form input { flex:1; background:transparent; border:none; padding:16px 20px; color:var(--white); font-size:.88rem; outline:none; }
.newsletter-form input::placeholder { color:rgba(255,255,255,.3); }
.newsletter-form button { padding:16px 24px; background:var(--lime); color:var(--black); font-weight:700; font-size:.72rem; letter-spacing:.12em; text-transform:uppercase; border:none; cursor:pointer; white-space:nowrap; transition:background var(--transition); }
.newsletter-form button:hover { background:var(--lime-deep); }

/* Footer */
.site-footer { background:var(--black); color:rgba(255,255,255,.6); padding:64px 0 0; }
.footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1.5fr; gap:48px; }
.footer-logo { margin-bottom:16px; }
.footer-desc { font-size:.82rem; line-height:1.8; margin-bottom:24px; max-width:280px; }
.footer-heading { font-family:var(--font-body); font-size:.68rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--white); margin-bottom:20px; }
.footer-links li { margin-bottom:10px; }
.footer-links a { font-size:.83rem; color:rgba(255,255,255,.5); transition:color var(--transition); }
.footer-links a:hover { color:var(--lime); }
.footer-contact { list-style:none; }
.footer-contact li { display:flex; align-items:center; gap:10px; margin-bottom:10px; font-size:.82rem; }
.footer-contact i { color:var(--lime); width:16px; }
.footer-contact a:hover { color:var(--lime); }
.social-links { display:flex; gap:10px; }
.social-links a { width:36px; height:36px; border-radius:50%; border:1px solid rgba(255,255,255,.1); display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,.5); font-size:.85rem; transition:all var(--transition); }
.social-links a:hover { background:var(--lime); border-color:var(--lime); color:var(--black); }
.pay-badges { display:flex; flex-wrap:wrap; gap:6px; margin-top:16px; }
.pay-badge { background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); border-radius:4px; padding:4px 10px; font-size:.65rem; color:rgba(255,255,255,.5); display:flex; align-items:center; gap:5px; }
.footer-bottom { border-top:1px solid rgba(255,255,255,.06); margin-top:48px; padding:20px 0; display:flex; align-items:center; justify-content:space-between; font-size:.75rem; }
.footer-legal { display:flex; gap:20px; }
.footer-legal a { color:rgba(255,255,255,.3); transition:color var(--transition); }
.footer-legal a:hover { color:var(--lime); }

@media (max-width:1024px) {
    .cat-tiles { grid-template-columns:1fr 1fr; }
    .features-grid { grid-template-columns:repeat(2,1fr); }
    .feature-item { padding:16px; border-right:none; border-bottom:1px solid rgba(255,255,255,.06); }
    .products-grid { grid-template-columns:repeat(2,1fr); }
    .testimonials-grid { grid-template-columns:1fr; }
    .promo-banner__inner { grid-template-columns:1fr; }
    .promo-graphic { display:none; }
    .newsletter-inner { grid-template-columns:1fr; gap:20px; }
    .footer-grid { grid-template-columns:1fr 1fr; gap:32px; }
}
@media (max-width:768px) {
    .hero-slide__graphic { display:none; }
    .cat-tiles { grid-template-columns:1fr; }
    .products-grid { grid-template-columns:repeat(2,1fr); gap:12px; }
    .footer-grid { grid-template-columns:1fr; gap:28px; }
    .footer-bottom { flex-direction:column; gap:12px; text-align:center; }
}
</style>

<?php require_once 'includes/footer.php'; ?>
