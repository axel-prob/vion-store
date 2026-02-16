<?php
// ============================================
// Stripe Card Payment Handler
// ============================================

require_once '../includes/functions.php';
startSession();

$orderId = (int)($_GET['order'] ?? 0);
$paymentMethodId = $_GET['pm'] ?? '';

if (!$orderId) redirect(SITE_URL . '/cart.php');

$order = getOrder($orderId);
if (!$order) redirect(SITE_URL . '/cart.php');

$errorMessage = '';
$paymentSuccess = false;

// Stripe Payment Confirmation
function confirmStripePayment(string $paymentMethodId, float $amount, string $currency, string $orderNumber): array {
    // In production: use the Stripe PHP SDK
    // composer require stripe/stripe-php
    // \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
    // $paymentIntent = \Stripe\PaymentIntent::create([...]);

    // SANDBOX SIMULATION — Replace with real Stripe API call in production
    if (empty($paymentMethodId)) {
        return ['success' => false, 'message' => 'No payment method provided.'];
    }

    // Simulate success for test cards, failure for others
    $isSuccess = !empty($paymentMethodId) && strlen($paymentMethodId) > 5;
    if ($isSuccess) {
        return [
            'success'   => true,
            'reference' => 'pi_' . strtolower(bin2hex(random_bytes(8))),
            'status'    => 'succeeded',
        ];
    }
    return ['success' => false, 'message' => 'Payment declined. Please check your card details.'];

    /* PRODUCTION EXAMPLE:
    try {
        \Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);
        $intent = \Stripe\PaymentIntent::create([
            'amount'               => intval($amount * 100), // In cents
            'currency'             => strtolower($currency),
            'payment_method'       => $paymentMethodId,
            'confirm'              => true,
            'description'          => 'VION Order #' . $orderNumber,
            'metadata'             => ['order_id' => $orderNumber],
            'return_url'           => SITE_URL . '/order-confirmation.php',
        ]);
        return ['success' => $intent->status === 'succeeded', 'reference' => $intent->id, 'status' => $intent->status];
    } catch (\Stripe\Exception\CardException $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Payment failed. Please try again.'];
    }
    */
}

// Process the payment
if ($paymentMethodId && $order['payment_status'] === 'pending') {
    $result = confirmStripePayment(
        $paymentMethodId,
        (float)$order['total_amount'],
        CURRENCY,
        $order['order_number']
    );

    if ($result['success']) {
        updateOrderPayment($orderId, 'paid', $result['reference']);
        unset($_SESSION['pending_order_id'], $_SESSION['pending_payment']);
        clearCart();
        $paymentSuccess = true;
        // Redirect to confirmation
        redirect(SITE_URL . '/order-confirmation.php?order=' . $orderId);
    } else {
        $errorMessage = $result['message'] ?? 'Payment failed.';
        // Update order as failed
        updateOrderPayment($orderId, 'failed', '');
    }
}

$pageTitle = 'Payment Status';
require_once '../includes/header.php';
?>

<section class="section" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container" style="max-width:500px;">
        <div style="background:var(--white);border-radius:12px;padding:48px;box-shadow:var(--shadow-md);text-align:center;">
            <?php if ($errorMessage): ?>
            <div style="color:#f44336;font-size:3rem;margin-bottom:20px;"><i class="fas fa-times-circle"></i></div>
            <h2 style="font-family:var(--font-display);margin-bottom:12px;color:#c62828;">Payment Failed</h2>
            <p style="color:var(--mid);margin-bottom:28px;"><?= sanitize($errorMessage) ?></p>
            <a href="checkout.php" class="btn btn-primary">Try Again</a>
            <a href="cart.php" class="btn btn-outline" style="margin-top:10px;">Return to Bag</a>
            <?php else: ?>
            <div style="color:var(--light);font-size:3rem;margin-bottom:20px;"><i class="fas fa-spinner fa-spin"></i></div>
            <h2 style="font-family:var(--font-display);margin-bottom:12px;">Processing Payment...</h2>
            <p style="color:var(--mid);">Please wait while we confirm your payment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
