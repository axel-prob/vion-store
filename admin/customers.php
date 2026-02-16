<?php
$adminTitle = 'Customers';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();

$db = getDB();

// Handle toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_customer'])) {
    $db->prepare("UPDATE customers SET is_active = NOT is_active WHERE id=?")->execute([(int)$_POST['customer_id']]);
    header('Location: customers.php');
    exit;
}

$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;
$offset = ($page - 1) * $perPage;

$where = $search ? "WHERE email LIKE :s OR first_name LIKE :s2 OR last_name LIKE :s3" : '';
$params = $search ? [':s'=>"%$search%", ':s2'=>"%$search%", ':s3'=>"%$search%"] : [];

$total = $db->prepare("SELECT COUNT(*) FROM customers $where");
$total->execute($params);
$totalCount = $total->fetchColumn();
$totalPages = ceil($totalCount / $perPage);

$stmt = $db->prepare("SELECT c.*, (SELECT COUNT(*) FROM orders WHERE customer_id=c.id) as order_count, (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE customer_id=c.id AND payment_status='paid') as total_spent FROM customers c $where ORDER BY c.created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$customers = $stmt->fetchAll();

// Single customer view
$viewCustomer = null;
$customerOrders = [];
if (isset($_GET['id'])) {
    $vs = $db->prepare("SELECT * FROM customers WHERE id=?");
    $vs->execute([(int)$_GET['id']]);
    $viewCustomer = $vs->fetch();
    if ($viewCustomer) {
        $os = $db->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY created_at DESC");
        $os->execute([$viewCustomer['id']]);
        $customerOrders = $os->fetchAll();
    }
}

require_once 'includes/header.php';
?>

<?php if ($viewCustomer): ?>
<div style="margin-bottom:16px"><a href="customers.php" style="color:var(--mid);font-size:.82rem">← Back to Customers</a></div>
<div style="display:grid;grid-template-columns:280px 1fr;gap:24px">
    <div class="admin-card" style="height:fit-content">
        <div style="padding:28px;text-align:center;border-bottom:1px solid var(--border-light)">
            <div style="width:64px;height:64px;border-radius:50%;background:var(--lime);display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:1.8rem;color:var(--black);margin:0 auto 14px">
                <?= strtoupper(substr($viewCustomer['first_name'],0,1).substr($viewCustomer['last_name'],0,1)) ?>
            </div>
            <div style="font-weight:700;font-size:1rem"><?= htmlspecialchars($viewCustomer['first_name'].' '.$viewCustomer['last_name']) ?></div>
            <div style="color:var(--mid);font-size:.8rem;margin-top:4px"><?= htmlspecialchars($viewCustomer['email']) ?></div>
            <div style="color:var(--mid);font-size:.78rem"><?= htmlspecialchars($viewCustomer['phone'] ?? '—') ?></div>
        </div>
        <div style="padding:16px 20px;font-size:.82rem;line-height:2">
            <div><span style="color:var(--mid)">Status:</span> <span class="status-badge <?= $viewCustomer['is_active']?'delivered':'cancelled' ?>"><?= $viewCustomer['is_active']?'Active':'Suspended' ?></span></div>
            <div><span style="color:var(--mid)">Joined:</span> <?= date('d M Y', strtotime($viewCustomer['created_at'])) ?></div>
            <div><span style="color:var(--mid)">Last login:</span> <?= $viewCustomer['last_login'] ? date('d M Y', strtotime($viewCustomer['last_login'])) : 'Never' ?></div>
            <div><span style="color:var(--mid)">City:</span> <?= htmlspecialchars($viewCustomer['city'] ?? '—') ?></div>
        </div>
        <div style="padding:0 20px 20px">
            <form method="POST">
                <input type="hidden" name="toggle_customer" value="1">
                <input type="hidden" name="customer_id" value="<?= $viewCustomer['id'] ?>">
                <button type="submit" class="admin-btn <?= $viewCustomer['is_active']?'admin-btn-danger':'admin-btn-primary' ?>" style="width:100%">
                    <?= $viewCustomer['is_active'] ? 'Suspend Account' : 'Reactivate Account' ?>
                </button>
            </form>
        </div>
    </div>
    <div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
            <div class="admin-card" style="padding:20px;border-left:4px solid var(--lime)">
                <div style="font-family:var(--font-display);font-size:2rem"><?= count($customerOrders) ?></div>
                <div style="font-size:.72rem;color:var(--mid);letter-spacing:.1em;text-transform:uppercase">Total Orders</div>
            </div>
            <div class="admin-card" style="padding:20px;border-left:4px solid #3b82f6">
                <?php $spent = array_sum(array_column(array_filter($customerOrders, fn($o) => $o['payment_status']==='paid'), 'total_amount')); ?>
                <div style="font-family:var(--font-display);font-size:2rem">K<?= number_format($spent/100) ?></div>
                <div style="font-size:.72rem;color:var(--mid);letter-spacing:.1em;text-transform:uppercase">Total Spent</div>
            </div>
        </div>
        <div class="admin-card">
            <div class="admin-card__header"><h3>Order History</h3></div>
            <table class="admin-table">
                <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($customerOrders as $o): ?>
                <tr>
                    <td><a href="orders.php?id=<?= $o['id'] ?>" style="color:var(--lime-deep);font-weight:700">#<?= $o['order_number'] ?></a></td>
                    <td style="font-size:.8rem;color:var(--mid)"><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td><strong>K<?= number_format($o['total_amount']/100) ?></strong></td>
                    <td><span class="status-badge <?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                    <td><span class="status-badge <?= $o['order_status'] ?>"><?= ucfirst($o['order_status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($customerOrders)): ?><tr><td colspan="5" style="text-align:center;padding:30px;color:var(--mid)">No orders yet</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php else: ?>
<div style="display:flex;gap:12px;margin-bottom:20px">
    <form method="GET" style="display:flex;gap:8px;max-width:400px;flex:1">
        <input type="text" name="q" class="admin-input" placeholder="Search customers..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="admin-btn admin-btn-primary">Search</button>
    </form>
</div>
<div class="admin-card">
    <div class="admin-card__header"><h3>Customers <span style="font-size:.8rem;font-weight:400;color:var(--mid)">(<?= $totalCount ?>)</span></h3></div>
    <div style="overflow-x:auto">
    <table class="admin-table">
        <thead><tr><th>Customer</th><th>Contact</th><th>Orders</th><th>Spent</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($customers as $c): ?>
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:36px;height:36px;border-radius:50%;background:var(--lime);display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:1rem;color:var(--black);flex-shrink:0">
                        <?= strtoupper(substr($c['first_name'],0,1).substr($c['last_name'],0,1)) ?>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($c['first_name'].' '.$c['last_name']) ?></div>
                        <div style="font-size:.72rem;color:var(--mid)"><?= htmlspecialchars($c['city'] ?? '') ?></div>
                    </div>
                </div>
            </td>
            <td>
                <div style="font-size:.82rem"><?= htmlspecialchars($c['email']) ?></div>
                <div style="font-size:.72rem;color:var(--mid)"><?= htmlspecialchars($c['phone'] ?? '—') ?></div>
            </td>
            <td style="font-weight:600"><?= $c['order_count'] ?></td>
            <td style="font-weight:700">K<?= number_format($c['total_spent']/100) ?></td>
            <td style="font-size:.78rem;color:var(--mid)"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
            <td><span class="status-badge <?= $c['is_active']?'delivered':'cancelled' ?>"><?= $c['is_active']?'Active':'Suspended' ?></span></td>
            <td><a href="?id=<?= $c['id'] ?>" class="admin-btn admin-btn-secondary">View</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($customers)): ?><tr><td colspan="7" style="text-align:center;padding:40px;color:var(--mid)">No customers found</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($p=1; $p<=$totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&q=<?= urlencode($search) ?>" class="<?= $p===$page?'current':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
