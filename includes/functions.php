<?php
require_once __DIR__ . '/../config/database.php';

// ─── Session ───────────────────────────────
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('vion_sess');
        session_set_cookie_params(['lifetime' => SESSION_LIFETIME, 'path' => '/']);
        session_start();
    }
}

// ─── CSRF ──────────────────────────────────
function generateCsrfToken(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    return $_SESSION[CSRF_TOKEN_NAME];
}
function verifyCsrfToken(string $t): bool {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $t);
}
function csrfField(): string {
    return '<input type="hidden" name="'.CSRF_TOKEN_NAME.'" value="'.generateCsrfToken().'">';
}

// ─── Formatting ────────────────────────────
function formatPrice(float $a): string { return CURRENCY_SYMBOL.' '.number_format($a, 2); }
function slug(string $s): string { return preg_replace('/[\s-]+/','-',preg_replace('/[^a-z0-9\s-]/','',strtolower(trim($s)))); }
function sanitize(string $v): string { return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }
function redirect(string $u): void { header('Location: '.$u); exit; }
function generateOrderNumber(): string { return 'VN-'.strtoupper(substr(uniqid('',true),-6)).'-'.date('Ymd'); }

// ─── Auth ──────────────────────────────────
function isLoggedIn(): bool { return !empty($_SESSION['customer_id']); }
function currentCustomer(): ?array {
    if (!isLoggedIn()) return null;
    $pdo = getDB();
    $st = $pdo->prepare("SELECT * FROM customers WHERE id=? AND is_active=1");
    $st->execute([$_SESSION['customer_id']]);
    return $st->fetch() ?: null;
}
function loginCustomer(array $customer): void {
    $_SESSION['customer_id']    = $customer['id'];
    $_SESSION['customer_name']  = $customer['first_name'].' '.$customer['last_name'];
    $_SESSION['customer_email'] = $customer['email'];
    $pdo = getDB();
    $pdo->prepare("UPDATE customers SET last_login=NOW() WHERE id=?")->execute([$customer['id']]);
}
function logoutCustomer(): void {
    unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_email']);
}
function hashPassword(string $p): string { return password_hash($p.PEPPER, PASSWORD_BCRYPT, ['cost'=>12]); }
function verifyPassword(string $p, string $h): bool { return password_verify($p.PEPPER, $h); }

// ─── Products ─────────────────────────────
function getProducts(array $f = []): array {
    $pdo = getDB();
    $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p LEFT JOIN categories c ON p.category_id=c.id
            WHERE p.is_active=1";
    $params = [];

    if (!empty($f['category_id']))   { $sql .= " AND p.category_id=:cid";  $params['cid'] = $f['category_id']; }
    if (!empty($f['category_slug'])) { $sql .= " AND c.slug=:cslug";       $params['cslug'] = $f['category_slug']; }
    if (!empty($f['is_featured']))   { $sql .= " AND p.is_featured=1"; }
    if (!empty($f['is_new']))        { $sql .= " AND p.is_new=1"; }
    if (!empty($f['is_popular']))    { $sql .= " AND p.is_popular=1"; }
    if (!empty($f['on_sale']))       { $sql .= " AND p.sale_price IS NOT NULL"; }
        if (!empty($f['search'])) {
        $sql .= " AND (p.name LIKE :s OR p.description LIKE :s2 OR p.tags LIKE :s3)";
        $params['s'] = $params['s2'] = $params['s3'] = '%'.$f['search'].'%';
    }
    if (!empty($f['min_price']))     { $sql .= " AND COALESCE(p.sale_price,p.price)>=:minp"; $params['minp'] = $f['min_price']; }
    if (!empty($f['max_price']))     { $sql .= " AND COALESCE(p.sale_price,p.price)<=:maxp"; $params['maxp'] = $f['max_price']; }

    $sql .= " ORDER BY ".match($f['sort'] ?? 'newest') {
        'price_asc'  => 'COALESCE(p.sale_price,p.price) ASC',
        'price_desc' => 'COALESCE(p.sale_price,p.price) DESC',
        'popular'    => 'p.review_count DESC,p.rating DESC',
        'rating'     => 'p.rating DESC',
        default      => 'p.created_at DESC',
    };
    $limit = (int)($f['limit'] ?? 20); $offset = (int)($f['offset'] ?? 0);
    $sql .= " LIMIT :lim OFFSET :off";
    $st = $pdo->prepare($sql);
    foreach ($params as $k => $v) $st->bindValue(":$k", $v);
    $st->bindValue(':lim', $limit, PDO::PARAM_INT);
    $st->bindValue(':off', $offset, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function getProduct(string $slug): ?array {
    $pdo = getDB();
    $st = $pdo->prepare("SELECT p.*,c.name AS category_name,c.slug AS category_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.slug=? AND p.is_active=1");
    $st->execute([$slug]);
    $p = $st->fetch();
    if (!$p) return null;
    $st2 = $pdo->prepare("SELECT * FROM product_variants WHERE product_id=? AND is_active=1");
    $st2->execute([$p['id']]); $p['variants'] = $st2->fetchAll();
    $st3 = $pdo->prepare("SELECT * FROM product_images WHERE product_id=? ORDER BY sort_order");
    $st3->execute([$p['id']]); $p['images'] = $st3->fetchAll();
    $st4 = $pdo->prepare("SELECT * FROM reviews WHERE product_id=? AND is_approved=1 ORDER BY created_at DESC LIMIT 5");
    $st4->execute([$p['id']]); $p['reviews'] = $st4->fetchAll();
    return $p;
}

function getCategories(?int $parentId = null, string $gender = ''): array {
    $pdo = getDB();
    if ($parentId === null) {
        $sql = "SELECT * FROM categories WHERE parent_id IS NULL AND is_active=1";
        $params = [];
        if ($gender) { $sql .= " AND (gender=:g OR gender='all')"; $params['g'] = $gender; }
        $sql .= " ORDER BY sort_order";
        $st = $pdo->prepare($sql); $st->execute($params);
    } else {
        $st = $pdo->prepare("SELECT * FROM categories WHERE parent_id=? AND is_active=1 ORDER BY sort_order");
        $st->execute([$parentId]);
    }
    return $st->fetchAll();
}

function getCategoryBySlug(string $slug): ?array {
    $pdo = getDB();
    $st = $pdo->prepare("SELECT * FROM categories WHERE slug=? AND is_active=1");
    $st->execute([$slug]); return $st->fetch() ?: null;
}

// ─── Cart ─────────────────────────────────
function getCart(): array { return $_SESSION['cart'] ?? []; }
function cartCount(): int { return array_sum(array_column(getCart(), 'qty')); }
function cartTotal(): float { return array_sum(array_map(fn($i)=>$i['price']*$i['qty'], getCart())); }

function addToCart(int $productId, int $qty=1, array $variant=[]): bool {
    $pdo = getDB();
    $st = $pdo->prepare("SELECT * FROM products WHERE id=? AND is_active=1 AND is_in_stock=1");
    $st->execute([$productId]); $p = $st->fetch();
    if (!$p) return false;
    $price = $p['sale_price'] ?? $p['price'];
    $key = $productId.'-'.md5(json_encode($variant));
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$key])) $_SESSION['cart'][$key]['qty'] += $qty;
    else $_SESSION['cart'][$key] = ['product_id'=>$productId,'name'=>$p['name'],'price'=>(float)$price,'image'=>$p['main_image'],'qty'=>$qty,'variant'=>$variant,'slug'=>$p['slug'],'gender'=>$p['gender']];
    return true;
}
function updateCartItem(string $key, int $qty): void { if ($qty<=0) unset($_SESSION['cart'][$key]); else $_SESSION['cart'][$key]['qty']=$qty; }
function removeCartItem(string $key): void { unset($_SESSION['cart'][$key]); }
function clearCart(): void { $_SESSION['cart'] = []; }

// ─── Orders ───────────────────────────────
function createOrder(array $d): ?int {
    $pdo = getDB();
    try {
        $pdo->beginTransaction();
        $on = generateOrderNumber();
        $st = $pdo->prepare("INSERT INTO orders (order_number,customer_id,customer_name,customer_email,customer_phone,shipping_address,shipping_city,shipping_country,subtotal,shipping_cost,discount_amount,total_amount,payment_method,payment_status,notes) VALUES (:on,:cid,:cn,:ce,:cp,:sa,:sc,:sco,:sub,:ship,:disc,:tot,:pm,:ps,:notes)");
        $st->execute([':on'=>$on,':cid'=>$d['customer_id']??null,':cn'=>$d['customer_name'],':ce'=>$d['customer_email'],':cp'=>$d['customer_phone'],':sa'=>$d['shipping_address'],':sc'=>$d['shipping_city'],':sco'=>$d['shipping_country']??'Zambia',':sub'=>$d['subtotal'],':ship'=>$d['shipping_cost'],':disc'=>$d['discount_amount']??0,':tot'=>$d['total_amount'],':pm'=>$d['payment_method'],':ps'=>'pending',':notes'=>$d['notes']??'']);
        $orderId = (int)$pdo->lastInsertId();
        foreach ($d['items'] as $item) {
            $st2 = $pdo->prepare("INSERT INTO order_items (order_id,product_id,product_name,variant_info,quantity,unit_price,total_price) VALUES (?,?,?,?,?,?,?)");
            $st2->execute([$orderId,$item['product_id'],$item['name'],json_encode($item['variant']??[]),$item['qty'],$item['price'],$item['price']*$item['qty']]);
        }
        // Update customer stats if logged in
        if (!empty($d['customer_id'])) {
            $pdo->prepare("UPDATE customers SET total_orders=total_orders+1, total_spent=total_spent+?, loyalty_points=loyalty_points+? WHERE id=?")
                ->execute([$d['total_amount'], floor($d['total_amount']/1000), $d['customer_id']]);
        }
        $pdo->commit(); return $orderId;
    } catch (Exception $e) { $pdo->rollBack(); return null; }
}
function getOrder(int $id): ?array {
    $pdo = getDB();
    $st = $pdo->prepare("SELECT * FROM orders WHERE id=?"); $st->execute([$id]); $o = $st->fetch();
    if (!$o) return null;
    $st2 = $pdo->prepare("SELECT * FROM order_items WHERE order_id=?"); $st2->execute([$id]); $o['items'] = $st2->fetchAll();
    return $o;
}
function updateOrderPayment(int $id, string $status, string $ref=''): bool {
    $pdo = getDB();
    $orderStatus = $status==='paid'?'confirmed':'pending';
    return $pdo->prepare("UPDATE orders SET payment_status=?,payment_reference=?,order_status=? WHERE id=?")->execute([$status,$ref,$orderStatus,$id]);
}

// ─── Coupons ──────────────────────────────
function validateCoupon(string $code, float $total): array {
    $pdo = getDB();
    $st = $pdo->prepare("SELECT * FROM coupons WHERE code=? AND is_active=1 AND (expires_at IS NULL OR expires_at>NOW()) AND (usage_limit IS NULL OR used_count<usage_limit)");
    $st->execute([strtoupper($code)]); $c = $st->fetch();
    if (!$c) return ['valid'=>false,'message'=>'Invalid or expired coupon code.'];
    if ($total < $c['min_order_amount']) return ['valid'=>false,'message'=>'Min order of '.formatPrice($c['min_order_amount']).' required.'];
    $discount = $c['discount_type']==='percentage' ? ($total*$c['discount_value']/100) : $c['discount_value'];
    return ['valid'=>true,'discount'=>$discount,'coupon'=>$c,'message'=>'Coupon applied! You saved '.formatPrice($discount)];
}

// ─── Helpers ──────────────────────────────
function starRating(float $r, int $max=5): string {
    $h='<span class="stars">';
    for ($i=1;$i<=$max;$i++) {
        if ($i<=$r) $h.='<i class="fas fa-star"></i>';
        elseif ($i-0.5<=$r) $h.='<i class="fas fa-star-half-alt"></i>';
        else $h.='<i class="far fa-star"></i>';
    }
    return $h.'</span>';
}

function discountPct(float $orig, float $sale): int { return round((1-$sale/$orig)*100); }

function productCard(array $p, string $extra=''): string {
    $price = $p['sale_price'] ? formatPrice($p['sale_price']) : formatPrice($p['price']);
    $origPrice = $p['sale_price'] ? '<span class="original-price">'.formatPrice($p['price']).'</span>' : '';
    $badge = '';
    if ($p['sale_price']) {
        $pct = discountPct($p['price'], $p['sale_price']);
        $badge = '<span class="badge badge-sale">-'.$pct.'%</span>';
    } elseif ($p['is_new']) {
        $badge = '<span class="badge badge-new">New</span>';
    }
    $oos = $p['is_in_stock'] ? '' : '<span class="badge badge-oos">Out of Stock</span>';
    $img = sanitize($p['main_image'] ?? 'assets/images/placeholder.jpg');
    $name = sanitize($p['name']); $slug = sanitize($p['slug']);
    $stars = $p['review_count']>0 ? starRating((float)$p['rating']).'<span class="review-count">('.$p['review_count'].')</span>' : '';
    $genderBadge = (!empty($p['gender']) && $p['gender'] !== 'unisex') ? '<span class="gender-tag">'.ucfirst($p['gender']).'</span>' : '';
    return <<<HTML
<div class="product-card {$extra}">
  <a href="product.php?slug={$slug}" class="product-card__img-wrap">
    <img src="{$img}" alt="{$name}" loading="lazy" onerror="this.src='assets/images/placeholder.jpg'">
    {$badge}{$oos}
    <div class="product-card__actions">
      <button class="btn-icon btn-wishlist" data-id="{$p['id']}" title="Wishlist"><i class="far fa-heart"></i></button>
      <a href="product.php?slug={$slug}" class="btn-icon" title="View"><i class="far fa-eye"></i></a>
    </div>
  </a>
  <div class="product-card__info">
    <div class="product-card__meta">{$genderBadge}<p class="product-card__category">{$p['category_name']}</p></div>
    <h3 class="product-card__name"><a href="product.php?slug={$slug}">{$name}</a></h3>
    <div class="product-card__rating">{$stars}</div>
    <div class="product-card__price">{$origPrice}<span class="current-price">{$price}</span></div>
    <button class="btn btn-cart" onclick="addToCart({$p['id']}, '{$slug}')"><i class="fas fa-bolt"></i> Add to Bag</button>
  </div>
</div>
HTML;
}

// ─── Admin Stats ──────────────────────────
function getAdminStats(): array {
    $pdo = getDB();
    $stats = [];
    $stats['total_orders']    = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $stats['total_revenue']   = $pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE payment_status='paid'")->fetchColumn();
    $stats['total_customers'] = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
    $stats['total_products']  = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();
    $stats['pending_orders']  = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn();
    $stats['low_stock']       = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_qty<10 AND is_active=1")->fetchColumn();
    $stats['recent_orders']   = $pdo->query("SELECT o.*,c.first_name,c.last_name FROM orders o LEFT JOIN customers c ON o.customer_id=c.id ORDER BY o.created_at DESC LIMIT 8")->fetchAll();
    return $stats;
}
