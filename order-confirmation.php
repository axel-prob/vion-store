<?php
$pageTitle = 'Order Confirmed!';
require_once 'includes/header.php';

$orderId = (int)($_GET['order'] ?? 0);
$order = $orderId ? getOrder($orderId) : null;
if (!$order) redirect(SITE_URL . '/index.php');

unset($_SESSION['coupon_discount'], $_SESSION['coupon_code']);
?>

<section class="section" style="padding-top:60px;min-height:80vh;">
    <div class="container" style="max-width:700px;">

        <!-- Success Animation -->
        <div style="text-align:center;margin-bottom:40px;">
            <div style="width:90px;height:90px;background:linear-gradient(135deg,var(--rose),var(--rose-deep));border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:2.2rem;color:white;box-shadow:0 8px 32px rgba(139,34,82,0.3);animation:scaleIn 0.5s ease both;">
                <i class="fas fa-check"></i>
            </div>
            <p style="font-size:0.82rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--rose);margin-bottom:10px;">Thank You!</p>
            <h1 style="font-family:var(--font-display);font-size:2.6rem;margin-bottom:12px;">Your Order is Confirmed</h1>
            <p style="color:var(--mid);font-size:0.95rem;">
                A confirmation email has been sent to <strong><?= sanitize($order['customer_email']) ?></strong>
            </p>
        </div>

        <!-- Order Card -->
        <div style="background:var(--white);border-radius:12px;padding:36px;box-shadow:var(--shadow-md);margin-bottom:24px;">

            <!-- Order Number & Status -->
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:12px;">
                <div>
                    <p style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--light);margin-bottom:4px;">Order Number</p>
                    <p style="font-size:1.2rem;font-weight:600;color:var(--charcoal);"><?= sanitize($order['order_number']) ?></p>
                </div>
                <div>
                    <p style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--light);margin-bottom:4px;">Date</p>
                    <p style="font-size:0.9rem;"><?= date('M j, Y', strtotime($order['created_at'])) ?></p>
                </div>
                <div>
                    <p style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--light);margin-bottom:4px;">Payment</p>
                    <?php
                    $statusColors = ['paid' => '#4caf50', 'pending' => '#ff9800', 'processing' => '#2196F3', 'failed' => '#f44336'];
                    $statusColor = $statusColors[$order['payment_status']] ?? '#999';
                    ?>
                    <span style="background:<?= $statusColor ?>20;color:<?= $statusColor ?>;padding:4px 12px;border-radius:100px;font-size:0.78rem;font-weight:600;text-transform:capitalize;">
                        <?= sanitize($order['payment_status']) ?>
                    </span>
                </div>
                <div>
                    <p style="font-size:0.75rem;text-transform:uppercase;letter-spacing:0.1em;color:var(--light);margin-bottom:4px;">Method</p>
                    <p style="font-size:0.88rem;text-transform:capitalize;"><?= str_replace('_', ' ', sanitize($order['payment_method'])) ?></p>
                </div>
            </div>

            <!-- Items -->
            <h4 style="font-family:var(--font-body);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--mid);margin-bottom:16px;">Order Items</h4>
            <?php foreach ($order['items'] as $item): ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);font-size:0.88rem;">
                <div>
                    <p style="font-weight:500;"><?= sanitize($item['product_name']) ?></p>
                    <?php if ($item['variant_info'] && $item['variant_info'] !== '[]'): ?>
                    <p style="font-size:0.78rem;color:var(--light);"><?= implode(' · ', json_decode($item['variant_info'], true) ?: []) ?></p>
                    <?php endif; ?>
                    <p style="font-size:0.8rem;color:var(--mid);">Qty: <?= $item['quantity'] ?></p>
                </div>
                <p style="font-weight:600;"><?= formatPrice($item['total_price']) ?></p>
            </div>
            <?php endforeach; ?>

            <!-- Totals -->
            <div style="padding-top:16px;">
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;color:var(--mid);margin-bottom:8px;">
                    <span>Subtotal</span><span><?= formatPrice($order['subtotal']) ?></span>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;color:var(--rose);margin-bottom:8px;">
                    <span>Discount</span><span>-<?= formatPrice($order['discount_amount']) ?></span>
                </div>
                <?php endif; ?>
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;color:var(--mid);margin-bottom:8px;">
                    <span>Shipping</span>
                    <span><?= $order['shipping_cost'] > 0 ? formatPrice($order['shipping_cost']) : 'FREE' ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:700;border-top:1.5px solid var(--charcoal);padding-top:12px;margin-top:8px;">
                    <span>Total</span>
                    <span style="color:var(--rose);"><?= formatPrice($order['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <!-- Delivery Info -->
        <div style="background:var(--cream);border-radius:12px;padding:24px;margin-bottom:24px;">
            <h4 style="font-family:var(--font-body);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--mid);margin-bottom:16px;">Delivery Address</h4>
            <p style="font-weight:500;"><?= sanitize($order['customer_name']) ?></p>
            <p style="color:var(--mid);font-size:0.9rem;"><?= sanitize($order['shipping_address']) ?>, <?= sanitize($order['shipping_city']) ?></p>
            <p style="color:var(--mid);font-size:0.9rem;"><?= sanitize($order['customer_phone']) ?></p>
        </div>

        <!-- Delivery Timeline -->
        <div style="background:var(--white);border-radius:12px;padding:24px;box-shadow:var(--shadow-sm);margin-bottom:32px;">
            <h4 style="font-family:var(--font-body);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--mid);margin-bottom:20px;">Estimated Delivery</h4>
            <div style="display:flex;gap:0;position:relative;">
                <?php
                $steps = [
                    ['icon' => 'fa-check-circle', 'label' => 'Order Placed', 'done' => true],
                    ['icon' => 'fa-box', 'label' => 'Processing', 'done' => in_array($order['order_status'], ['confirmed','processing','shipped','delivered'])],
                    ['icon' => 'fa-truck', 'label' => 'Shipped', 'done' => in_array($order['order_status'], ['shipped','delivered'])],
                    ['icon' => 'fa-home', 'label' => 'Delivered', 'done' => $order['order_status'] === 'delivered'],
                ];
                foreach ($steps as $i => $step):
                ?>
                <div style="flex:1;text-align:center;position:relative;">
                    <div style="width:40px;height:40px;border-radius:50%;background:<?= $step['done'] ? 'var(--rose)' : 'var(--border)' ?>;color:<?= $step['done'] ? 'white' : 'var(--light)' ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;font-size:1rem;">
                        <i class="fas <?= $step['icon'] ?>"></i>
                    </div>
                    <p style="font-size:0.75rem;color:<?= $step['done'] ? 'var(--charcoal)' : 'var(--light)' ?>;font-weight:<?= $step['done'] ? '500' : '300' ?>;"><?= $step['label'] ?></p>
                    <?php if ($i < count($steps) - 1): ?>
                    <div style="position:absolute;top:20px;left:calc(50% + 20px);width:calc(100% - 40px);height:2px;background:<?= $step['done'] ? 'var(--rose)' : 'var(--border)' ?>;"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <p style="text-align:center;color:var(--mid);font-size:0.85rem;margin-top:20px;">
                Expected delivery: <strong>1–3 business days</strong> in Lusaka · 3–7 days elsewhere
            </p>
        </div>

        <!-- Actions -->
        <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
            <a href="shop.php" class="btn btn-primary"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
            <a href="tel:<?= PHONE ?>" class="btn btn-outline"><i class="fas fa-headset"></i> Contact Support</a>
        </div>

    </div>
</section>

<style>
@keyframes scaleIn {
    from { transform: scale(0); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
}
</style>

<?php require_once 'includes/footer.php'; ?>
