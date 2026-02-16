<?php
$pageTitle = 'About VION';
$pageDescription = 'VION is Zambia\'s premier sportswear brand. Learn our story, our mission, and why thousands of athletes trust us.';
require_once 'includes/functions.php';
startSession();
require_once 'includes/header.php';
?>

<style>
.about-hero { background:var(--black); padding:100px 0 80px; color:var(--white); text-align:center; }
.about-hero h1 { font-family:var(--font-display); font-size:clamp(3rem,6vw,6rem); text-transform:uppercase; letter-spacing:.04em; }
.about-hero h1 em { color:var(--lime); font-style:normal; }
.about-hero p { color:rgba(255,255,255,.55); max-width:560px; margin:20px auto 0; font-size:1rem; line-height:1.8; }
.about-story { padding:100px 0; }
.about-story-grid { display:grid; grid-template-columns:1fr 1fr; gap:80px; align-items:center; }
.about-story-text h2 { font-family:var(--font-display); font-size:clamp(2rem,3.5vw,3rem); text-transform:uppercase; letter-spacing:.04em; margin-bottom:20px; }
.about-story-text p { color:var(--mid); line-height:1.9; margin-bottom:16px; }
.about-graphic { background:var(--obsidian); border-radius:var(--radius-lg); padding:60px; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; }
.about-graphic::before { content:''; position:absolute; inset:0; background:linear-gradient(135deg,rgba(200,241,53,.08) 0%,transparent 60%); }
.about-graphic-text { font-family:var(--font-display); font-size:5rem; color:var(--lime); text-transform:uppercase; letter-spacing:.05em; position:relative; z-index:1; }
.about-values { background:var(--off-white); padding:100px 0; }
.values-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:28px; margin-top:60px; }
.value-card { background:var(--white); border-radius:var(--radius-md); padding:36px 28px; text-align:center; box-shadow:var(--shadow-sm); border-top:3px solid var(--lime); }
.value-icon { width:60px; height:60px; border-radius:50%; background:rgba(200,241,53,.1); display:flex; align-items:center; justify-content:center; color:var(--lime-deep); font-size:1.4rem; margin:0 auto 20px; }
.value-card h3 { font-family:var(--font-display); font-size:1.4rem; text-transform:uppercase; letter-spacing:.04em; margin-bottom:12px; }
.value-card p { font-size:.85rem; color:var(--mid); line-height:1.8; }
.about-stats { background:var(--obsidian); padding:80px 0; }
.stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:0; }
.stat-item { text-align:center; padding:0 20px; border-right:1px solid rgba(255,255,255,.06); }
.stat-item:last-child { border-right:none; }
.stat-num { font-family:var(--font-display); font-size:3.5rem; color:var(--lime); display:block; letter-spacing:.02em; }
.stat-label { font-size:.72rem; letter-spacing:.2em; text-transform:uppercase; color:rgba(255,255,255,.4); display:block; margin-top:6px; }
@media (max-width:768px) {
    .about-story-grid { grid-template-columns:1fr; gap:40px; }
    .values-grid { grid-template-columns:1fr; }
    .stats-grid { grid-template-columns:1fr 1fr; gap:40px 0; }
    .stat-item { border-right:none; border-bottom:1px solid rgba(255,255,255,.06); padding:24px; }
}
</style>

<!-- Hero -->
<div class="about-hero">
    <div class="container">
        <span style="font-size:.68rem;letter-spacing:.25em;text-transform:uppercase;color:var(--lime);font-weight:700;display:block;margin-bottom:16px">Our Story</span>
        <h1>Built for <em>Athletes.</em><br>Made for Everyone.</h1>
        <p>VION was born in Lusaka with one mission: to bring world-class sportswear to every athlete in Zambia — at prices that don't hold you back.</p>
    </div>
</div>

<!-- Story -->
<section class="about-story">
    <div class="container">
        <div class="about-story-grid">
            <div class="about-story-text">
                <h2>The VION Story</h2>
                <p>It started in a small gym in Lusaka, where our founders noticed a gap: Zambian athletes had world-class dedication, but world-class sportswear was either unavailable or unaffordable. They set out to change that.</p>
                <p>VION was founded on the belief that performance clothing should fuel performance — not just look good. Every fabric is chosen for its function. Every design is tested by real athletes. Every product must pass our standards before it reaches you.</p>
                <p>Today, over 5,000 athletes across Zambia trust VION for their training, their runs, their gym sessions, and their recovery. From leggings to resistance bands, from sports bras to gym bags — we've got every part of your workout covered.</p>
                <a href="shop.php" class="btn btn-dark" style="margin-top:16px">Shop the Collection →</a>
            </div>
            <div class="about-graphic">
                <span class="about-graphic-text">VION</span>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="about-values">
    <div class="container">
        <span class="section-eyebrow">What We Stand For</span>
        <h2 class="section-title">Our Values</h2>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-flask"></i></div>
                <h3>Performance First</h3>
                <p>Every product is engineered to perform. From our moisture-wicking fabrics to our 4-way stretch technology, if it doesn't perform in training, it doesn't make the cut.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-leaf"></i></div>
                <h3>Built to Last</h3>
                <p>We use premium, durable materials that hold their shape, color, and performance wash after wash. We'd rather you buy once and love it forever than replace it every season.</p>
            </div>
            <div class="value-card">
                <div class="value-icon"><i class="fas fa-users"></i></div>
                <h3>Community Driven</h3>
                <p>VION is more than a brand — it's a community of athletes pushing their limits every day. We support local fitness events, partner with trainers, and celebrate every milestone.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="about-stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><span class="stat-num">5K+</span><span class="stat-label">Athletes Trust VION</span></div>
            <div class="stat-item"><span class="stat-num">200+</span><span class="stat-label">Products Available</span></div>
            <div class="stat-item"><span class="stat-num">3+</span><span class="stat-label">Years in Zambia</span></div>
            <div class="stat-item"><span class="stat-num">4.8</span><span class="stat-label">Average Rating</span></div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
