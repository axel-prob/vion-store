<?php
require_once __DIR__ . '/../includes/functions.php';
startSession();
$cartCount = cartCount();
$allCategories = getCategories();

// Build category tree for nav
$categoryTree = [];
foreach ($allCategories as $cat) {
    if (!$cat['parent_id']) {
        $cat['children'] = getCategories($cat['id']);
        $categoryTree[] = $cat;
    }
}

// Check if customer is logged in
$isLoggedIn = isset($_SESSION['customer_id']);
$customerName = $_SESSION['customer_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?><?= SITE_NAME ?></title>
    <meta name="description" content="<?= isset($pageDescription) ? sanitize($pageDescription) : 'VION — Premium sportswear and athletic apparel. Train hard. Look sharp.' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<!-- Announcement Bar -->
<div class="announcement-bar">
    <div class="announcement-bar__inner marquee">
        <span>⚡ Free shipping on orders over <?= formatPrice(FREE_SHIPPING_MIN) ?> &nbsp;&nbsp;·&nbsp;&nbsp;</span>
        <span>Use code <strong>VION10</strong> for 10% off your first order &nbsp;&nbsp;·&nbsp;&nbsp;</span>
        <span>New drops every Monday — Shop the latest &nbsp;&nbsp;·&nbsp;&nbsp;</span>
        <span>⚡ Free shipping on orders over <?= formatPrice(FREE_SHIPPING_MIN) ?> &nbsp;&nbsp;·&nbsp;&nbsp;</span>
        <span>Use code <strong>VION10</strong> for 10% off your first order &nbsp;&nbsp;·&nbsp;&nbsp;</span>
        <span>New drops every Monday — Shop the latest &nbsp;&nbsp;·&nbsp;&nbsp;</span>
    </div>
</div>

<!-- Header -->
<header class="site-header" id="site-header">
    <div class="header-inner">
        <!-- Logo -->
        <a href="<?= SITE_URL ?>" class="site-logo">
            <span class="logo-text">VION</span>
            <span class="logo-tagline"><?= SITE_TAGLINE ?></span>
        </a>

        <!-- Search Bar -->
        <form action="shop.php" method="GET" class="header-search">
            <input type="text" name="q" placeholder="Search sportswear, equipment..." autocomplete="off">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>

        <!-- Header Icons -->
        <div class="header-icons">
            <button class="icon-btn search-toggle-mobile" aria-label="Search">
                <i class="fas fa-search"></i>
            </button>
            <a href="account.php" class="icon-btn account-icon-btn" aria-label="Account">
                <i class="far fa-user"></i>
                <?php if ($isLoggedIn): ?>
                <span class="account-dot"></span>
                <?php endif; ?>
            </a>
            <button class="icon-btn cart-toggle-btn" aria-label="Cart">
                <i class="fas fa-shopping-bag"></i>
                <?php if ($cartCount > 0): ?>
                <span class="cart-badge"><?= $cartCount ?></span>
                <?php endif; ?>
            </button>
            <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav" id="main-nav">
        <div class="container main-nav__inner">
            <ul class="nav-menu" id="nav-menu">
                <?php foreach ($categoryTree as $cat): ?>
                <li class="nav-item <?= !empty($cat['children']) ? 'has-dropdown' : '' ?>">
                    <a href="shop.php?category=<?= $cat['slug'] ?>" class="nav-link">
                        <?= sanitize($cat['name']) ?>
                        <?php if (!empty($cat['children'])): ?><i class="fas fa-chevron-down"></i><?php endif; ?>
                    </a>
                    <?php if (!empty($cat['children'])): ?>
                    <div class="mega-menu">
                        <div class="mega-menu__inner">
                            <div class="mega-col">
                                <h4 class="mega-title">Shop <?= sanitize($cat['name']) ?></h4>
                                <ul>
                                    <li><a href="shop.php?category=<?= $cat['slug'] ?>"><strong>View All</strong></a></li>
                                    <?php foreach ($cat['children'] as $sub): ?>
                                    <li><a href="shop.php?category=<?= $sub['slug'] ?>"><?= sanitize($sub['name']) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="mega-promo">
                                <div class="mega-promo__content">
                                    <span class="mega-promo__tag">Hot This Week</span>
                                    <h3><?= sanitize($cat['name']) ?> Collection</h3>
                                    <a href="shop.php?category=<?= $cat['slug'] ?>&new=1" class="btn btn-primary">Shop New Arrivals</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
                <li class="nav-item"><a href="shop.php?sale=1" class="nav-link nav-link--sale">Sale ⚡</a></li>
                <li class="nav-item"><a href="shop.php?new=1" class="nav-link">New Arrivals</a></li>
            </ul>
        </div>
    </nav>
</header>

<!-- Mobile Search Overlay -->
<div class="search-overlay" id="search-overlay">
    <div class="container">
        <form action="shop.php" method="GET" class="search-form">
            <input type="text" name="q" placeholder="Search VION..." autocomplete="off" id="search-input">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
        <button class="search-close" id="search-close"><i class="fas fa-times"></i></button>
    </div>
</div>

<!-- Cart Drawer -->
<div class="cart-drawer" id="cart-drawer">
    <div class="cart-drawer__header">
        <h3>Your Bag (<span id="drawer-count"><?= $cartCount ?></span>)</h3>
        <button class="cart-drawer__close" id="cart-drawer-close"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-drawer__items" id="drawer-items">
        <?php $cart = getCart(); ?>
        <?php if (empty($cart)): ?>
        <div class="cart-empty">
            <i class="fas fa-shopping-bag"></i>
            <p>Your bag is empty</p>
            <a href="shop.php" class="btn btn-primary">Shop Now</a>
        </div>
        <?php else: ?>
            <?php foreach ($cart as $key => $item): ?>
            <div class="drawer-item">
                <img src="<?= sanitize($item['image'] ?? 'assets/images/placeholder.jpg') ?>" alt="<?= sanitize($item['name']) ?>">
                <div class="drawer-item__info">
                    <p class="drawer-item__name"><?= sanitize($item['name']) ?></p>
                    <?php if (!empty($item['variant'])): ?>
                    <p class="drawer-item__variant"><?= implode(' · ', $item['variant']) ?></p>
                    <?php endif; ?>
                    <p class="drawer-item__price"><?= formatPrice($item['price'] * $item['qty']) ?></p>
                    <div class="drawer-item__qty">
                        <button onclick="updateQty('<?= $key ?>', <?= $item['qty'] - 1 ?>)">−</button>
                        <span><?= $item['qty'] ?></span>
                        <button onclick="updateQty('<?= $key ?>', <?= $item['qty'] + 1 ?>)">+</button>
                    </div>
                </div>
                <button class="drawer-item__remove" onclick="removeItem('<?= $key ?>')"><i class="fas fa-times"></i></button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($cart)): ?>
    <div class="cart-drawer__footer">
        <div class="drawer-subtotal">
            <span>Subtotal</span>
            <span><?= formatPrice(cartTotal()) ?></span>
        </div>
        <p class="drawer-shipping-note">
            <?php if (cartTotal() >= FREE_SHIPPING_MIN): ?>
            <i class="fas fa-check-circle" style="color:#c8f135"></i> You qualify for free shipping!
            <?php else: ?>
            Add <?= formatPrice(FREE_SHIPPING_MIN - cartTotal()) ?> more for free shipping
            <?php endif; ?>
        </p>
        <a href="cart.php" class="btn btn-outline btn-block">View Bag</a>
        <a href="checkout.php" class="btn btn-primary btn-block">Checkout →</a>
    </div>
    <?php endif; ?>
</div>
<div class="overlay" id="overlay"></div>

<!-- Toast Notification -->
<div class="toast" id="toast"></div>

<main class="site-main">
