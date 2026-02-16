<?php
require_once 'includes/functions.php';
startSession();

$slug = $_GET['slug'] ?? '';
if (!$slug) { header('Location: shop.php'); exit; }

$product = getProduct($slug);
if (!$product) { header('Location: shop.php'); exit; }

$pdo = getDB();
$related = getProducts(['category_id' => $product['category_id'], 'limit' => 4]);
$related = array_filter($related, fn($p) => $p['id'] != $product['id']);

$sizes  = array_filter($product['variants'] ?? [], fn($v) => $v['variant_type'] === 'size');
$colors = array_filter($product['variants'] ?? [], fn($v) => $v['variant_type'] === 'color');

$currentPrice = $product['sale_price'] ?? $product['price'];
$pageTitle = $product['name'];
$pageDesc  = $product['short_description'] ?? '';
require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<div style="background:var(--off-white);padding:14px 0;border-bottom:1px solid var(--border-light)">
  <div class="container">
    <div class="breadcrumb" style="justify-content:flex-start;color:var(--mid)">
      <a href="<?= SITE_URL ?>">Home</a> <span>/</span>
      <a href="shop.php">Shop</a> <span>/</span>
      <?php if ($product['category_slug']): ?><a href="shop.php?category=<?= $product['category_slug'] ?>"><?= sanitize($product['category_name']) ?></a> <span>/</span><?php endif; ?>
      <span><?= sanitize($product['name']) ?></span>
    </div>
  </div>
</div>

<section class="section" style="padding-top:40px">
  <div class="container">
    <div class="product-detail">

      <!-- Gallery -->
      <div class="product-gallery">
        <div class="gallery-main">
          <img src="<?= sanitize($product['main_image'] ?? 'assets/images/placeholder.jpg') ?>" alt="<?= sanitize($product['name']) ?>" id="main-product-img" onerror="this.src='assets/images/placeholder.jpg'">
        </div>
        <?php if (!empty($product['images'])): ?>
        <div class="gallery-thumbs">
          <div class="gallery-thumb active">
            <img src="<?= sanitize($product['main_image']) ?>" alt="Main">
          </div>
          <?php foreach ($product['images'] as $img): ?>
          <div class="gallery-thumb">
            <img src="<?= sanitize($img['image_path']) ?>" alt="Product image" onerror="this.src='assets/images/placeholder.jpg'">
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- Info -->
      <div class="product-info">
        <a href="shop.php?category=<?= $product['category_slug'] ?>" class="product-category-link"><?= sanitize($product['category_name']) ?></a>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
          <span class="gender-tag"><?= ucfirst($product['gender']) ?></span>
          <?php if ($product['is_new']): ?><span class="badge badge-new" style="position:static">New</span><?php endif; ?>
          <?php if ($product['sale_price']): ?><span class="badge badge-sale" style="position:static">-<?= discountPct($product['price'],$product['sale_price']) ?>%</span><?php endif; ?>
        </div>
        <h1><?= sanitize($product['name']) ?></h1>

        <div style="display:flex;align-items:center;gap:12px;margin:10px 0">
          <?php if ($product['review_count'] > 0): ?>
          <?= starRating((float)$product['rating']) ?>
          <span style="font-size:.84rem;color:var(--mid)">(<?= $product['review_count'] ?> reviews)</span>
          <?php endif; ?>
          <?php if ($product['is_in_stock']): ?>
          <span style="font-size:.78rem;color:#22c55e;font-weight:600"><i class="fas fa-circle" style="font-size:.5rem;margin-right:4px"></i>In Stock</span>
          <?php else: ?>
          <span style="font-size:.78rem;color:#ef4444;font-weight:600">Out of Stock</span>
          <?php endif; ?>
        </div>

        <div class="product-price-block">
          <?php if ($product['sale_price']): ?>
          <span class="product-original-price"><?= formatPrice($product['price']) ?></span>
          <?php endif; ?>
          <span class="product-price"><?= formatPrice($currentPrice) ?></span>
          <?php if ($product['sale_price']): ?>
          <span style="background:var(--lime);color:var(--black);font-size:.72rem;font-weight:700;padding:3px 9px;border-radius:3px;margin-left:8px">Save <?= formatPrice($product['price'] - $product['sale_price']) ?></span>
          <?php endif; ?>
        </div>

        <p class="product-desc"><?= nl2br(sanitize($product['short_description'] ?? $product['description'])) ?></p>

        <!-- Size -->
        <?php if (!empty($sizes)): ?>
        <div class="variant-section">
          <p class="variant-label">Size <span id="selected-size-label">— Select</span></p>
          <div class="size-grid">
            <?php foreach ($sizes as $s): ?>
            <button class="size-btn <?= $s['stock_qty'] <= 0 ? 'oos' : '' ?>" data-size="<?= sanitize($s['variant_value']) ?>" <?= $s['stock_qty'] <= 0 ? 'disabled title="Out of stock"' : '' ?>>
              <?= sanitize($s['variant_name']) ?>
            </button>
            <?php endforeach; ?>
          </div>
          <a href="size-guide.php" style="font-size:.76rem;color:var(--mid);text-decoration:underline;margin-top:6px;display:inline-block"><i class="fas fa-ruler"></i> Size Guide</a>
        </div>
        <?php endif; ?>

        <!-- Color -->
        <?php if (!empty($colors)): ?>
        <div class="variant-section">
          <p class="variant-label">Color <span id="selected-color-label">— Select</span></p>
          <div class="color-grid">
            <?php foreach ($colors as $c): ?>
            <div class="color-swatch" data-color="<?= sanitize($c['variant_name']) ?>" style="background:<?= sanitize($c['variant_value']) ?>" title="<?= sanitize($c['variant_name']) ?>"></div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Quantity -->
        <div class="variant-section">
          <p class="variant-label">Quantity</p>
          <div class="qty-control">
            <button id="qty-minus">−</button>
            <input type="number" id="quantity" value="1" min="1" max="<?= $product['stock_qty'] ?>">
            <button id="qty-plus">+</button>
          </div>
        </div>

        <!-- CTA -->
        <div class="add-to-cart-block">
          <button class="btn btn-primary" id="add-to-cart-main" data-product-id="<?= $product['id'] ?>" <?= !$product['is_in_stock'] ? 'disabled' : '' ?>>
            <i class="fas fa-bolt"></i> <?= $product['is_in_stock'] ? 'Add to Bag' : 'Out of Stock' ?>
          </button>
          <button class="btn btn-outline btn-wishlist" data-id="<?= $product['id'] ?>"><i class="far fa-heart"></i></button>
        </div>

        <!-- Features -->
        <?php if ($product['description']): ?>
        <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--border-light)">
          <h4 style="font-family:var(--font-body);font-size:.72rem;letter-spacing:.15em;text-transform:uppercase;font-weight:700;margin-bottom:12px">Product Details</h4>
          <p style="font-size:.88rem;color:var(--mid);line-height:1.8"><?= nl2br(sanitize($product['description'])) ?></p>
        </div>
        <?php endif; ?>

        <!-- Delivery -->
        <div class="delivery-grid">
          <div class="delivery-item"><i class="fas fa-shipping-fast"></i><div><p style="font-size:.82rem;font-weight:600;color:var(--obsidian)">Fast Delivery</p><p>Lusaka: 24-48 hrs</p></div></div>
          <div class="delivery-item"><i class="fas fa-undo"></i><div><p style="font-size:.82rem;font-weight:600;color:var(--obsidian)">30-Day Returns</p><p>Hassle-free policy</p></div></div>
          <div class="delivery-item"><i class="fas fa-lock"></i><div><p style="font-size:.82rem;font-weight:600;color:var(--obsidian)">Secure Checkout</p><p>MTN · Airtel · Card</p></div></div>
          <div class="delivery-item"><i class="fas fa-shield-alt"></i><div><p style="font-size:.82rem;font-weight:600;color:var(--obsidian)">Quality Promise</p><p>Built to last</p></div></div>
        </div>

        <!-- Share -->
        <div style="margin-top:16px;display:flex;align-items:center;gap:10px;font-size:.78rem;color:var(--mid)">
          <span>Share:</span>
          <a href="https://wa.me/?text=Check+out+<?= urlencode($product['name']) ?>+on+VION+<?= urlencode(SITE_URL.'/product.php?slug='.$slug) ?>" target="_blank" style="color:#25d366"><i class="fab fa-whatsapp fa-lg"></i></a>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL.'/product.php?slug='.$slug) ?>" target="_blank" style="color:#1877f2"><i class="fab fa-facebook fa-lg"></i></a>
        </div>
      </div>

    </div>

    <!-- Reviews -->
    <?php if (!empty($product['reviews'])): ?>
    <div style="margin-top:64px;padding-top:48px;border-top:1px solid var(--border-light)">
      <h2 class="section-title" style="text-align:left;margin-bottom:32px">Customer Reviews</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px">
        <?php foreach ($product['reviews'] as $r): ?>
        <div style="background:var(--off-white);border-radius:var(--radius-md);padding:20px">
          <div style="color:#f4c542;margin-bottom:8px"><?= str_repeat('★',$r['rating']) ?></div>
          <?php if ($r['title']): ?><p style="font-weight:700;margin-bottom:6px;font-size:.9rem"><?= sanitize($r['title']) ?></p><?php endif; ?>
          <p style="font-size:.86rem;color:var(--mid);line-height:1.7">"<?= sanitize($r['body']) ?>"</p>
          <div style="display:flex;align-items:center;gap:8px;margin-top:12px">
            <div style="width:32px;height:32px;border-radius:50%;background:var(--lime);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:var(--black)"><?= strtoupper(substr($r['customer_name'],0,1)) ?></div>
            <div>
              <p style="font-size:.8rem;font-weight:600"><?= sanitize($r['customer_name']) ?></p>
              <p style="font-size:.72rem;color:var(--light)"><?= date('M j, Y',strtotime($r['created_at'])) ?><?= $r['is_verified']?' · <span style="color:#22c55e">Verified</span>':'' ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <div style="margin-top:64px">
      <h2 class="section-title" style="text-align:left;margin-bottom:32px">You May Also Like</h2>
      <div class="product-grid">
        <?php foreach (array_slice($related,0,4) as $p): echo productCard($p); endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
