<?php
require_once 'includes/functions.php';
startSession();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? '';

switch ($action) {
    case 'add':
        $id      = (int)($data['product_id'] ?? 0);
        $qty     = max(1, (int)($data['qty'] ?? 1));
        $variant = $data['variant'] ?? [];
        $ok = addToCart($id, $qty, $variant);
        echo json_encode(['success' => $ok, 'cart_count' => cartCount(), 'message' => $ok ? 'Added to bag!' : 'Product unavailable.']);
        break;

    case 'update':
        $key = $data['key'] ?? ''; $qty = (int)($data['qty'] ?? 0);
        updateCartItem($key, $qty);
        echo json_encode(['success' => true, 'cart_count' => cartCount(), 'total' => cartTotal()]);
        break;

    case 'remove':
        $key = $data['key'] ?? '';
        removeCartItem($key);
        echo json_encode(['success' => true, 'cart_count' => cartCount()]);
        break;

    case 'coupon':
        $code  = strtoupper(trim($data['code'] ?? ''));
        $total = cartTotal();
        $result = validateCoupon($code, $total);
        if ($result['valid']) {
            $_SESSION['coupon_code']     = $code;
            $_SESSION['coupon_discount'] = $result['discount'];
            $pdo = getDB();
            $pdo->prepare("UPDATE coupons SET used_count=used_count+1 WHERE code=?")->execute([$code]);
        }
        echo json_encode($result);
        break;

    case 'newsletter':
        $email = trim($data['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address.']); break;
        }
        try {
            $pdo = getDB();
            $pdo->prepare("INSERT IGNORE INTO newsletter (email) VALUES (?)")->execute([$email]);
            echo json_encode(['success' => true, 'message' => 'You\'re in! Welcome to the VION squad ⚡']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Could not subscribe. Try again.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}
