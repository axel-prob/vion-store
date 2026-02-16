<?php
$adminTitle = 'Orders';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();

$db = getDB();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $id = (int)$_POST['order_id'];
    $orderStatus = $_POST['order_status'];
    $paymentStatus = $_POST['payment_status'];
    $db->prepare("UPDATE orders SET order_status=?, payment_status=?, updated_at=NOW() WHERE id=?")
       ->execute([$orderStatus, $paymentStatus, $id]);
    header('Location: orders.php?updated=1');
    exit;
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($statusFilter) { $where[] = "o.order_status = ?"; $params[] = $statusFilter; }
if ($search) { $where[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_email LIKE ?)"; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = $db->prepare("SELECT COUNT(*) FROM orders o $whereSQL");
$total->execute($params);
$totalCount = $total->fetchColumn();
$totalPages = ceil($totalCount / $perPage);

$stmt = $db->prepare("SELECT * FROM orders o $whereSQL ORDER BY o.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Single order view
$viewOrder = null;
$orderItems = [];
if (isset($_GET['id'])) {
    $vs = $db->prepare("SELECT * FROM orders WHERE id=?");
    $vs->execute([(int)$_GET['id']]);
    $viewOrder = $vs->fetch();
    if ($viewOrder) {
        $is = $db->prepare("SELECT * FROM order_items WHERE order_id=?");
        $is->execute([$viewOrder['id']]);
        $orderItems = $is->fetchAll();
    }
}

require_once 'includes/header.php';
?>
<?php if (isset($_GET['updated'])): ?><div style="background:#dcfce7;color:#166534;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:.85rem;border-left:3px solid #22c55e">✓ Order updated successfully.</div><?php endif; ?>

<?php if ($viewOrder): ?>
<!-- Single Order Detail -->
<div style="margin-bottom:16px"><a href="orders.php" style="color:var(--mid);font-size:.82rem">← Back to Orders</a></div>
<div style="display:grid;grid-template-columns:1fr 300px;gap:24px">
    <div>
        <div class="admin-card" style="margin-bottom:20px">
            <div class="admin-card__header"><h3>Order #<?= $viewOrder['order_number'] ?></h3><span class="status-badge <?= $viewOrder['order_status'] ?>"><?= ucfirst($viewOrder['order_status']) ?></span></div>
            <div style="padding:20px">
            <table class="admin-table">
                <thead><tr><th>Product</th><th>Variant</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($orderItems as $item): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                    <td style="color:var(--mid);font-size:.8rem"><?= htmlspecialchars($item['variant_info'] ?? '—') ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>K<?= number_format($item['unit_price']/100) ?></td>
                    <td><strong>K<?= number_format($item['total_price']/100) ?></strong></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div style="border-top:2px solid var(--border-light);margin-top:16px;padding-top:16px;display:flex;flex-direction:column;align-items:flex-end;gap:6px">
                <div style="display:flex;gap:40px;font-size:.85rem"><span style="color:var(--mid)">Subtotal</span><strong>K<?= number_format($viewOrder['subtotal']/100) ?></strong></div>
                <div style="display:flex;gap:40px;font-size:.85rem"><span style="color:var(--mid)">Shipping</span><strong>K<?= number_format($viewOrder['shipping_cost']/100) ?></strong></div>
                <?php if ($viewOrder['discount_amount'] > 0): ?><div style="display:flex;gap:40px;font-size:.85rem;color:#22c55e"><span>Discount</span><strong>-K<?= number_format($viewOrder['discount_amount']/100) ?></strong></div><?php endif; ?>
                <div style="display:flex;gap:40px;font-size:1rem;border-top:1px solid var(--border-light);padding-top:8px;margin-top:4px"><span style="font-weight:700">Total</span><strong style="color:var(--obsidian)">K<?= number_format($viewOrder['total_amount']/100) ?></strong></div>
            </div>
            </div>
        </div>
    </div>
    <div>
        <div class="admin-card" style="margin-bottom:16px">
            <div class="admin-card__header"><h3>Customer</h3></div>
            <div style="padding:16px 20px;font-size:.85rem;line-height:2">
                <div><strong><?= htmlspecialchars($viewOrder['customer_name']) ?></strong></div>
                <div style="color:var(--mid)"><?= htmlspecialchars($viewOrder['customer_email']) ?></div>
                <div style="color:var(--mid)"><?= htmlspecialchars($viewOrder['customer_phone'] ?? '—') ?></div>
                <hr style="border:none;border-top:1px solid var(--border-light);margin:10px 0">
                <div style="color:var(--mid)">Shipping:</div>
                <div><?= nl2br(htmlspecialchars($viewOrder['shipping_address'])) ?></div>
                <div><?= htmlspecialchars($viewOrder['shipping_city'] ?? '') ?>, <?= htmlspecialchars($viewOrder['shipping_country'] ?? '') ?></div>
                <hr style="border:none;border-top:1px solid var(--border-light);margin:10px 0">
                <div style="color:var(--mid)">Payment: <strong><?= ucfirst(str_replace('_',' ',$viewOrder['payment_method'])) ?></strong></div>
                <?php if ($viewOrder['payment_reference']): ?><div style="color:var(--mid);font-size:.75rem">Ref: <?= htmlspecialchars($viewOrder['payment_reference']) ?></div><?php endif; ?>
                <div style="color:var(--mid)">Date: <?= date('d M Y, H:i', strtotime($viewOrder['created_at'])) ?></div>
            </div>
        </div>
        <div class="admin-card">
            <div class="admin-card__header"><h3>Update Status</h3></div>
            <div style="padding:20px">
            <form method="POST">
                <input type="hidden" name="update_order" value="1">
                <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
                <div class="admin-form-group">
                    <label>Order Status</label>
                    <select name="order_status" class="admin-select">
                        <?php foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s): ?>
                        <option value="<?= $s ?>" <?= $viewOrder['order_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="admin-form-group">
                    <label>Payment Status</label>
                    <select name="payment_status" class="admin-select">
                        <?php foreach (['pending','processing','paid','failed','refunded'] as $s): ?>
                        <option value="<?= $s ?>" <?= $viewOrder['payment_status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="admin-btn admin-btn-primary" style="width:100%">Update Order</button>
            </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>
<!-- Orders List -->
<div style="display:flex;gap:12px;align-items:center;margin-bottom:20px;flex-wrap:wrap">
    <form method="GET" style="display:flex;gap:8px;flex:1;max-width:400px">
        <input type="text" name="q" class="admin-input" placeholder="Search orders, customers..." value="<?= htmlspecialchars($search) ?>" style="flex:1">
        <?php if ($statusFilter): ?><input type="hidden" name="status" value="<?= $statusFilter ?>"><?php endif; ?>
        <button type="submit" class="admin-btn admin-btn-primary">Search</button>
    </form>
    <div style="display:flex;gap:6px">
        <?php foreach ([''=> 'All', 'pending'=>'Pending', 'confirmed'=>'Confirmed', 'shipped'=>'Shipped', 'delivered'=>'Delivered', 'cancelled'=>'Cancelled'] as $val => $label): ?>
        <a href="orders.php?status=<?= $val ?>&q=<?= urlencode($search) ?>" class="admin-btn <?= $statusFilter===$val?'admin-btn-primary':'admin-btn-secondary' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
</div>
<div class="admin-card">
    <div class="admin-card__header">
        <h3>Orders <span style="font-size:.8rem;font-weight:400;color:var(--mid)">(<?= $totalCount ?>)</span></h3>
    </div>
    <div style="overflow-x:auto">
    <table class="admin-table">
        <thead><tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
        <?php $ic = $db->prepare("SELECT COUNT(*) FROM order_items WHERE order_id=?"); $ic->execute([$o['id']]); $c = $ic->fetchColumn(); ?>
        <tr>
            <td><a href="?id=<?= $o['id'] ?>" style="color:var(--lime-deep);font-weight:700">#<?= $o['order_number'] ?></a></td>
            <td>
                <div style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($o['customer_name']) ?></div>
                <div style="font-size:.72rem;color:var(--mid)"><?= htmlspecialchars($o['customer_email']) ?></div>
            </td>
            <td style="color:var(--mid)"><?= $c ?> item<?= $c!=1?'s':'' ?></td>
            <td><strong>K<?= number_format($o['total_amount']/100) ?></strong></td>
            <td><span class="status-badge <?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
            <td><span class="status-badge <?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
            <td style="color:var(--mid);font-size:.78rem"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
            <td><a href="?id=<?= $o['id'] ?>" class="admin-btn admin-btn-secondary">View</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--mid)">No orders found</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($p=1; $p<=$totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&status=<?= $statusFilter ?>&q=<?= urlencode($search) ?>" class="<?= $p===$page?'current':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
