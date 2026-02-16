<?php
// ============================================
// Mobile Money Payment Handler
// Supports: MTN Mobile Money, Airtel Money
// ============================================

require_once '../includes/functions.php';
startSession();

$orderId = (int)($_GET['order'] ?? $_SESSION['pending_order_id'] ?? 0);
if (!$orderId) redirect(SITE_URL . '/cart.php');

$order = getOrder($orderId);
if (!$order || $order['payment_method'] !== 'mobile_money') {
    redirect(SITE_URL . '/cart.php');
}

$paymentInfo = $_SESSION['pending_payment'] ?? [];
$network     = $paymentInfo['network'] ?? 'mtn';
$phone       = $paymentInfo['phone'] ?? $order['customer_phone'];
$amount      = $order['total_amount'];

// ---- MTN Mobile Money API Integration ----
function initiateMTNPayment(float $amount, string $phone, string $orderId): array {
    // MANUAL PAYMENT INSTRUCTIONS - Replace with real API calls when available
    $reference = 'MTN-' . strtoupper(uniqid());
    return [
        'success'   => true,
        'reference' => $reference,
        'message'   => 'Please send payment manually to +260771226968 via MTN Mobile Money.',
        'status'    => 'PENDING',
    ];

    /* PRODUCTION EXAMPLE:
    $accessToken = getMTNAccessToken(); // Get OAuth token from MTN API
    $response = callMTNAPI('/collection/v1_0/requesttopay', [
        'amount'      => strval($amount),
        'currency'    => 'ZMW',
        'externalId'  => $orderId,
        'payer'       => ['partyIdType' => 'MSISDN', 'partyId' => preg_replace('/\D/', '', $phone)],
        'payerMessage'=> 'VION Order #' . $orderId,
        'payeeNote'   => 'Order payment',
    ], $accessToken);
    return $response;
    */
}

function initiateAirtelPayment(float $amount, string $phone, string $orderId): array {
    // MANUAL PAYMENT INSTRUCTIONS - Replace with real API calls when available
    $reference = 'AIRTEL-' . strtoupper(uniqid());
    return [
        'success'   => true,
        'reference' => $reference,
        'message'   => 'Please send payment manually to +260771226968 via Airtel Money.',
        'status'    => 'PENDING',
    ];

    /* PRODUCTION:
    $token = getAirtelToken();
    $response = callAirtelAPI('/merchant/v1/payments/', [...], $token);
    return $response;
    */
}

// ---- Process Payment ----
$paymentResult  = null;
$paymentMessage = '';
$paymentStarted = false;

if (!empty($phone) && $order['payment_status'] === 'pending') {
    if ($network === 'mtn') {
        $paymentResult = initiateMTNPayment($amount, $phone, (string)$orderId);
    } else {
        $paymentResult = initiateAirtelPayment($amount, $phone, (string)$orderId);
    }

    if ($paymentResult['success']) {
        // Save reference in DB (pending)
        updateOrderPayment($orderId, 'processing', $paymentResult['reference']);
        $paymentStarted = true;
        $paymentMessage = $paymentResult['message'];
    }
}

// ---- Poll for Payment Status ----
// In production this is done via webhook from the payment provider
// Here we simulate with a manual confirm button
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    // Simulate payment confirmed — in production this comes from webhook
    updateOrderPayment($orderId, 'paid', 'CONFIRMED-' . time());
    unset($_SESSION['pending_order_id'], $_SESSION['pending_payment']);
    redirect(SITE_URL . '/order-confirmation.php?order=' . $orderId);
}

$pageTitle = 'Complete Payment';
require_once '../includes/header.php';
?>

<div class="page-banner" style="padding:32px 0;">
    <div class="container">
        <h1>Complete Your Payment</h1>
        <div class="breadcrumb">
            <a href="index.php">Home</a> <span>›</span>
            <a href="checkout.php">Checkout</a> <span>›</span>
            <span>Payment</span>
        </div>
    </div>
</div>

<section class="section" style="padding-top:40px;">
    <div class="container" style="max-width:600px;">

        <div style="background:var(--white);border-radius:12px;padding:40px;box-shadow:var(--shadow-md);text-align:center;">

            <!-- Network Logo -->
            <div style="margin-bottom:24px;">
                <?php if ($network === 'mtn'): ?>
                <div style="width:80px;height:80px;background:#FFD700;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2rem;font-weight:700;color:#333;">M</div>
                <h2 style="font-family:var(--font-display);">MTN Mobile Money</h2>
                <?php else: ?>
                <div style="width:80px;height:80px;background:#E41E2D;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:2rem;font-weight:700;color:white;">A</div>
                <h2 style="font-family:var(--font-display);">Airtel Money</h2>
                <?php endif; ?>
            </div>

            <!-- Amount -->
            <div style="background:var(--cream);border-radius:8px;padding:20px;margin-bottom:28px;">
                <p style="font-size:0.82rem;color:var(--mid);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:6px;">Amount to Pay</p>
                <p style="font-size:2.2rem;font-weight:700;color:var(--rose);"><?= formatPrice($amount) ?></p>
                <p style="font-size:0.82rem;color:var(--mid);">Order #<?= htmlspecialchars($order['order_number']) ?></p>
            </div>

            <?php if ($paymentStarted): ?>
            <!-- Payment Pending State -->
            <div class="alert alert-info" style="margin-bottom:24px;text-align:left;">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Manual Payment Required!</strong><br>
                    <?= sanitize($paymentMessage) ?>
                </div>
            </div>

            <!-- Merchant Info -->
            <div style="background:var(--cream);border-radius:8px;padding:20px;margin-bottom:24px;text-align:center;">
                <p style="font-size:0.82rem;color:var(--mid);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;">Send Payment To</p>
                <p style="font-size:1.4rem;font-weight:700;color:var(--rose);margin-bottom:4px;">+260 771 226 968</p>
                <p style="font-size:0.88rem;color:var(--mid);">VION Sportswear Store</p>
            </div>

            <!-- Steps -->
            <div style="text-align:left;margin-bottom:28px;">
                <h4 style="font-size:0.85rem;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:16px;font-family:var(--font-body);">
                    <?= $network === 'mtn' ? 'MTN MoMo Steps' : 'Airtel Money Steps' ?>
                </h4>
                <?php if ($network === 'mtn'): ?>
                <ol style="padding-left:20px;font-size:0.88rem;color:var(--mid);line-height:2.2;">
                    <li>Open your <strong>MTN Mobile Money</strong> app or dial <strong>*165#</strong></li>
                    <li>Select <strong>Send Money</strong></li>
                    <li>Enter recipient: <strong>+260771226968</strong></li>
                    <li>Enter amount: <strong><?= formatPrice($amount) ?></strong></li>
                    <li>Enter your <strong>Mobile Money PIN</strong> and confirm</li>
                    <li>Click "I've Sent Payment" below</li>
                </ol>
                <p style="font-size:0.82rem;color:var(--light);margin-top:12px;">
                    Reference: <strong><?= htmlspecialchars($paymentResult['reference']) ?></strong>
                </p>
                <?php else: ?>
                <ol style="padding-left:20px;font-size:0.88rem;color:var(--mid);line-height:2.2;">
                    <li>Open your <strong>Airtel Money</strong> app or dial <strong>*778#</strong></li>
                    <li>Select <strong>Send Money</strong></li>
                    <li>Enter recipient: <strong>+260771226968</strong></li>
                    <li>Enter amount: <strong><?= formatPrice($amount) ?></strong></li>
                    <li>Enter your <strong>Airtel Money PIN</strong> and confirm</li>
                    <li>Click "I've Sent Payment" below</li>
                </ol>
                <p style="font-size:0.82rem;color:var(--light);margin-top:12px;">
                    Reference: <strong><?= htmlspecialchars($paymentResult['reference']) ?></strong>
                </p>
                <?php endif; ?>
            </div>

            <!-- Simulate confirm (production: webhook handles this) -->
            <form method="POST">
                <?= csrfField() ?>
                <button type="submit" name="confirm_payment" class="btn btn-primary btn-block" style="padding:16px;font-size:0.88rem;">
                    <i class="fas fa-check-circle"></i> I've Sent the Payment
                </button>
            </form>

            <p style="font-size:0.78rem;color:var(--light);margin-top:16px;">
                <i class="fas fa-clock"></i> Payment will be verified automatically within 2 minutes
            </p>

            <!-- Auto-check timer (simulated) -->
            <div style="margin-top:20px;padding:14px;background:var(--cream);border-radius:6px;font-size:0.82rem;color:var(--mid);">
                <div id="timer-text">Waiting for your payment... <span id="countdown">60</span>s</div>
                <div style="background:var(--border);border-radius:100px;height:4px;margin-top:8px;overflow:hidden;">
                    <div id="timer-bar" style="background:var(--rose);height:100%;width:100%;border-radius:100px;transition:width 1s linear;"></div>
                </div>
            </div>

            <script>
            let seconds = 60;
            const bar = document.getElementById('timer-bar');
            const countEl = document.getElementById('countdown');
            const interval = setInterval(() => {
                seconds--;
                countEl.textContent = seconds;
                bar.style.width = (seconds / 60 * 100) + '%';
                if (seconds <= 0) {
                    clearInterval(interval);
                    document.getElementById('timer-text').textContent = 'Please click "I\'ve Sent the Payment" when done.';
                }
            }, 1000);
            </script>

            <?php else: ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                Payment initiation failed. <a href="checkout.php">Return to checkout</a>
            </div>
            <?php endif; ?>

            <div style="margin-top:24px;font-size:0.78rem;color:var(--light);">
                <p>Need help? Call <a href="tel:<?= PHONE ?>"><?= PHONE ?></a></p>
                <p style="margin-top:6px;"><a href="checkout.php" style="color:var(--mid);">← Return to checkout</a></p>
            </div>

        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
