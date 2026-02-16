<?php
require_once 'includes/functions.php';
startSession();
$cart = getCart();
if (empty($cart)) { redirect(SITE_URL.'/cart.php'); }

$customer  = currentCustomer();
$subtotal  = cartTotal();
$shipping  = $subtotal >= FREE_SHIPPING_MIN ? 0 : STANDARD_SHIPPING;
$discount  = $_SESSION['coupon_discount'] ?? 0;
$total     = $subtotal + $shipping - $discount;

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST[CSRF_TOKEN_NAME] ?? '')) die('Invalid request');
    $name    = trim($_POST['full_name']   ?? '');
    $email   = trim($_POST['email']       ?? '');
    $phone   = trim($_POST['phone']       ?? '');
    $address = trim($_POST['address']     ?? '');
    $city    = trim($_POST['city']        ?? '');
    $method  = $_POST['payment_method']   ?? 'mobile_money';
    $notes   = trim($_POST['notes']       ?? '');
    if (!$name || !$email || !$address || !$city) {
        $error = 'Please fill in all required fields.';
    } else {
        $items = array_values(array_map(fn($i) => ['product_id'=>$i['product_id'],'name'=>$i['name'],'price'=>$i['price'],'qty'=>$i['qty'],'variant'=>$i['variant']??[]], $cart));
        $orderId = createOrder(['customer_id'=>$customer['id']??null,'customer_name'=>$name,'customer_email'=>$email,'customer_phone'=>$phone,'shipping_address'=>$address,'shipping_city'=>$city,'shipping_country'=>'Zambia','subtotal'=>$subtotal,'shipping_cost'=>$shipping,'discount_amount'=>$discount,'total_amount'=>$total,'payment_method'=>$method,'notes'=>$notes,'items'=>$items]);
        if ($orderId) {
            clearCart();
            unset($_SESSION['coupon_discount'],$_SESSION['coupon_code']);
            
            // Save payment info for mobile money
            if ($method === 'mobile_money') {
                $_SESSION['pending_payment'] = [
                    'network' => $_POST['mobile_network'] ?? 'MTN',
                    'phone' => $_POST['mobile_number'] ?? $phone
                ];
                $_SESSION['pending_order_id'] = $orderId;
            }
            
            if ($method === 'card') redirect(SITE_URL.'/payment/card.php?order_id='.$orderId);
            elseif ($method === 'mobile_money') redirect(SITE_URL.'/payment/mobile-money.php?order_id='.$orderId);
            else redirect(SITE_URL.'/order-confirmation.php?order_id='.$orderId);
        } else { $error = 'Could not place order. Please try again.'; }
    }
}

$pageTitle = 'Checkout';
require_once 'includes/header.php';
?>
<div class="page-banner">
  <div class="container">
    <h1>Check<span style="color:var(--lime)">out</span></h1>
  </div>
</div>

<!-- Progress Steps -->
<div style="background:var(--off-white);padding:16px 0;border-bottom:1px solid var(--border-light)">
  <div class="container" style="display:flex;justify-content:center;gap:0">
    <?php foreach (['Bag','Details','Payment','Done'] as $i=>$step): ?>
    <div style="display:flex;align-items:center">
      <div style="display:flex;align-items:center;gap:8px;padding:0 16px">
        <div style="width:28px;height:28px;border-radius:50%;background:<?= $i<2?'var(--black)':'var(--border-light)' ?>;color:<?= $i<2?'var(--lime)':'var(--mid)' ?>;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:700"><?= $i+1 ?></div>
        <span style="font-size:.76rem;font-weight:<?= $i<2?700:400 ?>;color:<?= $i<2?'var(--obsidian)':'var(--light)' ?>;letter-spacing:.06em;text-transform:uppercase"><?= $step ?></span>
      </div>
      <?php if ($i < 3): ?><div style="width:32px;height:1px;background:var(--border-light)"></div><?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<section class="section" style="padding-top:40px">
  <div class="container">
    <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= sanitize($error) ?></div><?php endif; ?>
    <form method="POST" id="checkout-form">
      <?= csrfField() ?>
      <input type="hidden" name="payment_method" id="payment_method_hidden" value="mobile_money">
      <input type="hidden" name="stripe_payment_method_id" id="stripe_payment_method_id">
      <input type="hidden" id="stripe-key" value="<?= STRIPE_PUBLIC_KEY ?>">

      <div class="checkout-layout">
        <div>
          <!-- Delivery Details -->
          <div class="admin-form" style="margin-bottom:24px">
            <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:20px;border-bottom:1px solid var(--border-light);padding-bottom:12px">Delivery Details</h3>
            <div class="form-row">
              <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name" required value="<?= $customer ? sanitize($customer['first_name'].' '.$customer['last_name']) : '' ?>" placeholder="Your full name">
              </div>
              <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" required value="<?= $customer ? sanitize($customer['email']) : '' ?>" placeholder="your@email.com">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone" placeholder="+260 97 XXXXXXX" value="<?= $customer ? sanitize($customer['phone'] ?? '') : '' ?>">
              </div>
              <div class="form-group">
                <label>City *</label>
                <input type="text" name="city" required placeholder="Lusaka" value="<?= $customer ? sanitize($customer['city'] ?? '') : '' ?>">
              </div>
            </div>
            <div class="form-group">
              <label>Delivery Address *</label>
              <input type="text" name="address" required placeholder="Street, Area, Landmark" value="<?= $customer ? sanitize($customer['address_line1'] ?? '') : '' ?>">
            </div>
            <div class="form-group">
              <label>Order Notes (optional)</label>
              <textarea name="notes" rows="2" placeholder="Any special instructions..."></textarea>
            </div>
          </div>

          <!-- Payment -->
          <div class="admin-form">
            <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:16px;border-bottom:1px solid var(--border-light);padding-bottom:12px">Payment Method</h3>
            <div class="payment-tabs">
              <button type="button" class="payment-tab-btn active" data-payment="mobile_money"><i class="fas fa-mobile-alt"></i> Mobile Money</button>
              <button type="button" class="payment-tab-btn" data-payment="card"><i class="fas fa-credit-card"></i> Card</button>
              <button type="button" class="payment-tab-btn" data-payment="cash_on_delivery"><i class="fas fa-money-bill-wave"></i> Cash on Delivery</button>
            </div>
            <!-- Mobile Money -->
            <div class="payment-panel active" id="payment-panel-mobile_money">
              <p style="font-size:.84rem;color:var(--mid);margin-bottom:14px">Select your mobile network and enter your number to pay via USSD prompt.</p>
              <div class="network-select">
                <div class="network-option active" data-network="MTN">
                  <i class="fas fa-sim-card" style="color:#f9a825;font-size:1.1rem"></i>
                  <span>MTN MoMo</span>
                </div>
                <div class="network-option" data-network="Airtel">
                  <i class="fas fa-sim-card" style="color:#ef4444;font-size:1.1rem"></i>
                  <span>Airtel Money</span>
                </div>
              </div>
              <input type="hidden" name="mobile_network" id="mobile_network" value="MTN">
              <div class="form-group">
                <label>Mobile Money Number</label>
                <input type="tel" name="mobile_number" placeholder="097XXXXXXX or 077XXXXXXX">
              </div>
              <div class="alert alert-info"><i class="fas fa-info-circle"></i> You'll receive a USSD prompt on your phone after placing the order.</div>
            </div>
            <!-- Card -->
            <div class="payment-panel" id="payment-panel-card">
              <p style="font-size:.84rem;color:var(--mid);margin-bottom:14px">Secure card payment via Stripe. Your card details are never stored.</p>
              <div id="card-element" style="border:1.5px solid var(--border-light);border-radius:var(--radius);padding:14px;background:var(--white)"></div>
              <div id="card-errors" style="color:#ef4444;font-size:.84rem;margin-top:8px"></div>
            </div>
            <!-- COD -->
            <div class="payment-panel" id="payment-panel-cash_on_delivery">
              <div class="alert alert-info"><i class="fas fa-truck"></i> Pay with cash when your order arrives. Available in Lusaka only.</div>
            </div>
          </div>
        </div>

        <!-- Summary -->
        <div class="order-summary">
          <h3>Your Order</h3>
          <?php foreach ($cart as $item): ?>
          <div style="display:flex;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-light)">
            <img src="<?= sanitize($item['image'] ?? 'assets/images/placeholder.jpg') ?>" style="width:56px;height:70px;object-fit:cover;border-radius:var(--radius);flex-shrink:0;background:var(--off-white)" alt="">
            <div style="flex:1;min-width:0">
              <p style="font-size:.84rem;font-weight:600;line-height:1.3"><?= sanitize($item['name']) ?></p>
              <?php if (!empty($item['variant'])): ?><p style="font-size:.75rem;color:var(--light)"><?= implode(' · ', array_filter($item['variant'])) ?></p><?php endif; ?>
              <p style="font-size:.8rem;color:var(--mid);margin-top:2px">Qty: <?= $item['qty'] ?></p>
            </div>
            <p style="font-weight:700;font-size:.88rem;white-space:nowrap"><?= formatPrice($item['price']*$item['qty']) ?></p>
          </div>
          <?php endforeach; ?>
          <div class="summary-row" style="margin-top:14px"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
          <div class="summary-row"><span>Shipping</span><span><?= $shipping==0?'<span style="color:#22c55e">Free</span>':formatPrice($shipping) ?></span></div>
          <?php if ($discount > 0): ?><div class="summary-row" style="color:#22c55e"><span>Discount</span><span>−<?= formatPrice($discount) ?></span></div><?php endif; ?>
          <div class="summary-row total"><span>Total</span><span><?= formatPrice($total) ?></span></div>
          <button type="submit" class="btn btn-primary btn-block" id="place-order-btn" style="margin-top:20px"><i class="fas fa-bolt"></i> Place Order — <?= formatPrice($total) ?></button>
          <p style="font-size:.72rem;color:var(--light);text-align:center;margin-top:10px"><i class="fas fa-lock"></i> Secure & encrypted checkout</p>
        </div>
      </div>
    </form>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
