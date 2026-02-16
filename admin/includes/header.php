<?php requireAdmin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($adminTitle) ? $adminTitle . ' — ' : '' ?>VION Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            <div class="logo-text">VI<em style="color:var(--lime)">O</em>N</div>
            <span>Admin Panel</span>
        </div>
        <nav class="admin-nav">
            <div class="admin-nav-section">
                <span class="admin-nav-label">Overview</span>
                <a href="index.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='index.php'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </div>
            <div class="admin-nav-section">
                <span class="admin-nav-label">Catalogue</span>
                <a href="products.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='products.php'?'active':'' ?>"><i class="fas fa-tshirt"></i> Products</a>
                <a href="categories.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='categories.php'?'active':'' ?>"><i class="fas fa-tags"></i> Categories</a>
                <a href="coupons.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='coupons.php'?'active':'' ?>"><i class="fas fa-ticket-alt"></i> Coupons</a>
            </div>
            <div class="admin-nav-section">
                <span class="admin-nav-label">Sales</span>
                <a href="orders.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='orders.php'?'active':'' ?>"><i class="fas fa-box-open"></i> Orders</a>
                <a href="customers.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='customers.php'?'active':'' ?>"><i class="fas fa-users"></i> Customers</a>
            </div>
            <div class="admin-nav-section">
                <span class="admin-nav-label">Content</span>
                <a href="reviews.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='reviews.php'?'active':'' ?>"><i class="fas fa-star"></i> Reviews</a>
                <a href="newsletter.php" class="admin-nav-link <?= basename($_SERVER['PHP_SELF'])==='newsletter.php'?'active':'' ?>"><i class="fas fa-envelope"></i> Newsletter</a>
            </div>
            <div class="admin-nav-section" style="border-top:1px solid rgba(255,255,255,.06);padding-top:12px;margin-top:20px">
                <a href="../index.php" class="admin-nav-link" target="_blank"><i class="fas fa-store"></i> View Store</a>
                <a href="logout.php" class="admin-nav-link" style="color:#ef4444"><i class="fas fa-sign-out-alt" style="color:#ef4444"></i> Log Out</a>
            </div>
        </nav>
    </aside>
    <div class="admin-content">
        <div class="admin-topbar">
            <h1><?= $adminTitle ?? 'Dashboard' ?></h1>
            <div style="display:flex;align-items:center;gap:16px">
                <span style="font-size:.8rem;color:var(--mid)">Logged in as <strong style="color:var(--obsidian)"><?= htmlspecialchars($_SESSION['admin_name'] ?? '') ?></strong></span>
                <a href="logout.php" style="font-size:.75rem;color:#ef4444;font-weight:600;letter-spacing:.08em;text-transform:uppercase">Logout</a>
            </div>
        </div>
