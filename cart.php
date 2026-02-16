<?php
require_once 'includes/functions.php';
startSession();
$cart  = getCart();
$total = cartTotal();
$pageTitle = 'My Bag';
require_once 'includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1>My <span style="color:var(--lime)">Bag</span></h1>
    <p><?= cartCount() ?> item<?= cartCount()!=1?'s':'' ?> in your bag</p>
  </div>
</div>
<section class="section" style="padding-top:40px">
  <div class="container">
    <?php if (empty($cart)): ?>
    <div style="text-align:center;padding:80px 20px">
      <i class="fas fa-shopping-bag" style="font-size:3rem;color:var(--light);margin-bottom:20px;display:block"></i>
      <h2 style="font-family:var(--font-body);font-size:1.4rem;margin-bottom:8px">Your bag is empty</h2>
      <p style="color:var(--mid);margin-bottom:24px">Looks like you haven't added anything yet.</p>
      <a href="shop.php" class="btn btn-primary">Start Shopping ⚡</a>
    </div>
    <?php else: ?>
    <div class="cart-layout">
      <div>
        <!-- Free Shipping Progress -->
        <?php $remain = FREE_SHIPPING_MIN - $total; ?>
        <div style="background:var(--off-white);border-radius:var(--radius-md);padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;gap:14px">
          <i class="fas fa-shipping-fast" style="color:var(--lime-deep);font-size:1.2rem"></i>
          <?php if ($remain <= 0): ?>
          <div style="flex:1"><p style="font-size:.84rem;font-weight:600;color:var(--obsidian)">🎉 You've unlocked free shipping!</p></div>
          <?php else: ?>
          <div style="flex:1">
            <p style="font-size:.84rem;margin-bottom:6px">Add <strong><?= formatPrice($remain) ?></strong> more for free shipping</p>
            <div style="height:6px;background:rgba(0,0,0,.1);border-radius:3px"><div style="height:100%;width:<?= min(100,($total/FREE_SHIPPING_MIN)*100) ?>%;background:var(--lime);border-radius:3px;transition:width .4s"></div></div>
          </div>
          <?php endif; ?>
        </div>

        <table class="cart-table">
          <thead><tr><th>Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($cart as $key => $item): ?>
            <tr>
              <td>
                <div class="cart-product-cell">
                  <img class="cart-product-img" src="<?= sanitize($item['image'] ?? 'assets/images/placeholder.jpg') ?>" alt="<?= sanitize($item['name']) ?>">
                  <div>
                    <a href="product.php?slug=<?= sanitize($item['slug']) ?>" style="font-weight:600;font-size:.9rem"><?= sanitize($item['name']) ?></a>
                    <?php if (!empty($item['variant'])): ?>
                    <p style="font-size:.78rem;color:var(--mid);margin-top:3px"><?= implode(' · ', array_filter($item['variant'])) ?></p>
                    <?php endif; ?>
                  </div>
                </div>
              </td>
              <td style="font-size:.9rem"><?= formatPrice($item['price']) ?></td>
              <td>
                <div class="qty-control" style="width:fit-content">
                  <button onclick="updateQty('<?= $key ?>', <?= $item['qty']-1 ?>)">−</button>
                  <input type="number" value="<?= $item['qty'] ?>" min="1" style="width:50px;text-align:center;border:none;font-size:.9rem" onchange="updateQty('<?= $key ?>',this.value)">
                  <button onclick="updateQty('<?= $key ?>', <?= $item['qty']+1 ?>)">+</button>
                </div>
              </td>
              <td style="font-weight:700"><?= formatPrice($item['price'] * $item['qty']) ?></td>
              <td><button onclick="removeItem('<?= $key ?>')" style="color:var(--light);font-size:.9rem"><i class="fas fa-trash-alt"></i></button></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;flex-wrap:wrap;gap:12px">
          <a href="shop.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
        </div>
      </div>

      <!-- Order Summary -->
      <div class="order-summary">
        <h3>Order Summary</h3>
        <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($total) ?></span></div>
        <div class="summary-row"><span>Shipping</span><span><?= $total >= FREE_SHIPPING_MIN ? '<span style="color:#22c55e">Free</span>' : formatPrice(STANDARD_SHIPPING) ?></span></div>

        <?php if (!empty($_SESSION['coupon_discount'])): ?>
        <div class="summary-row" style="color:#22c55e"><span>Discount (<?= sanitize($_SESSION['coupon_code'] ?? '') ?>)</span><span>−<?= formatPrice($_SESSION['coupon_discount']) ?></span></div>
        <?php endif; ?>

        <div class="summary-row total">
          <span>Total</span>
          <span><?= formatPrice($total + ($total < FREE_SHIPPING_MIN ? STANDARD_SHIPPING : 0) - ($_SESSION['coupon_discount'] ?? 0)) ?></span>
        </div>

        <!-- Coupon -->
        <div style="margin-top:16px">
          <p style="font-size:.72rem;letter-spacing:.1em;text-transform:uppercase;font-weight:600;margin-bottom:8px">Have a promo code?</p>
          <div class="coupon-form">
            <input type="text" id="coupon-input" placeholder="Enter code" value="<?= sanitize($_SESSION['coupon_code'] ?? '') ?>">
            <button id="apply-coupon">Apply</button>
          </div>
          <div id="coupon-msg" style="font-size:.8rem;margin-top:6px"></div>
        </div>

        <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:20px"><i class="fas fa-bolt"></i> Proceed to Checkout</a>
        <div style="display:flex;justify-content:center;gap:10px;margin-top:14px">
          <span class="pay-badge"><i class="fas fa-mobile-alt"></i> MTN</span>
          <span class="pay-badge"><i class="fas fa-mobile-alt"></i> Airtel</span>
          <span class="pay-badge"><i class="fab fa-cc-visa"></i> Visa</span>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
