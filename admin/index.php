<?php
$adminTitle = 'Dashboard';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();

$db = getDB();

// Stats
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $db->query("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE payment_status='paid'")->fetchColumn();
$totalCustomers = $db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$totalProducts = $db->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn();

$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE order_status='pending'")->fetchColumn();
$lowStock = $db->query("SELECT COUNT(*) FROM products WHERE stock_qty < 5 AND is_active=1")->fetchColumn();

// Recent orders
$recentOrders = $db->query("SELECT o.*, c.first_name, c.last_name FROM orders o LEFT JOIN customers c ON o.customer_id=c.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

// Top products
$topProducts = $db->query("SELECT p.name, p.price, p.stock_qty, COALESCE(SUM(oi.quantity),0) as sold FROM products p LEFT JOIN order_items oi ON p.id=oi.product_id GROUP BY p.id ORDER BY sold DESC LIMIT 5")->fetchAll();

require_once 'includes/header.php';
?>

<!-- Stats -->
<div class="admin-stats">
    <div class="stat-card">
        <div class="stat-card__value"><?= number_format($totalOrders) ?></div>
        <div class="stat-card__label">Total Orders</div>
        <div class="stat-card__change up"><i class="fas fa-arrow-up"></i> <?= $pendingOrders ?> pending</div>
    </div>
    <div class="stat-card" style="border-left-color:#3b82f6">
        <div class="stat-card__value">K<?= number_format($totalRevenue/100) ?></div>
        <div class="stat-card__label">Total Revenue</div>
        <div class="stat-card__change up"><i class="fas fa-arrow-up"></i> Paid orders only</div>
    </div>
    <div class="stat-card" style="border-left-color:#8b5cf6">
        <div class="stat-card__value"><?= number_format($totalCustomers) ?></div>
        <div class="stat-card__label">Customers</div>
        <div class="stat-card__change up"><i class="fas fa-users"></i> Registered</div>
    </div>
    <div class="stat-card" style="border-left-color:<?= $lowStock > 0 ? '#ef4444' : '#22c55e' ?>">
        <div class="stat-card__value"><?= $totalProducts ?></div>
        <div class="stat-card__label">Active Products</div>
        <div class="stat-card__change <?= $lowStock > 0 ? 'down' : 'up' ?>">
            <?php if ($lowStock > 0): ?><i class="fas fa-exclamation-triangle"></i> <?= $lowStock ?> low stock<?php else: ?><i class="fas fa-check"></i> All in stock<?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div style="display:flex;gap:12px;margin-bottom:28px;flex-wrap:wrap">
    <a href="products.php?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Product</a>
    <a href="orders.php" class="btn btn-dark btn-sm"><i class="fas fa-box-open"></i> Manage Orders</a>
    <a href="customers.php" class="btn btn-outline btn-sm"><i class="fas fa-users"></i> View Customers</a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:24px">
    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h3>Recent Orders</h3>
            <a href="orders.php" style="font-size:.75rem;color:var(--lime-deep);font-weight:700;letter-spacing:.08em;text-transform:uppercase">View All →</a>
        </div>
        <div style="overflow-x:auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
            <tr>
                <td><a href="orders.php?id=<?= $o['id'] ?>" style="color:var(--lime-deep);font-weight:700">#<?= $o['order_number'] ?></a></td>
                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                <td><strong>K<?= number_format($o['total_amount']/100) ?></strong></td>
                <td><span class="status-badge <?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                <td><span class="status-badge <?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
                <td style="color:var(--mid);font-size:.78rem"><?= date('d M', strtotime($o['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recentOrders)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--mid);padding:40px">No orders yet</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <!-- Top Products -->
    <div class="admin-card">
        <div class="admin-card__header">
            <h3>Top Products</h3>
            <a href="products.php" style="font-size:.75rem;color:var(--lime-deep);font-weight:700;letter-spacing:.08em;text-transform:uppercase">All →</a>
        </div>
        <div style="padding:4px 0">
        <?php foreach ($topProducts as $p): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-bottom:1px solid var(--border-light)">
            <div>
                <div style="font-size:.82rem;font-weight:600;margin-bottom:3px"><?= htmlspecialchars($p['name']) ?></div>
                <div style="font-size:.72rem;color:var(--mid)"><?= $p['sold'] ?> sold · <?= $p['stock_qty'] ?> in stock</div>
            </div>
            <div style="font-size:.85rem;font-weight:700">K<?= number_format($p['price']/100) ?></div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($topProducts)): ?>
        <div style="padding:40px;text-align:center;color:var(--mid)">No products yet</div>
        <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
