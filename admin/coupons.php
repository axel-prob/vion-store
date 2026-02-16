<?php
$adminTitle = 'Coupons';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_coupon') {
        $id = (int)($_POST['coupon_id'] ?? 0);
        $data = [
            'code' => strtoupper(trim($_POST['code'] ?? '')),
            'discount_type' => $_POST['discount_type'],
            'discount_value' => (float)$_POST['discount_value'],
            'min_order_amount' => (float)($_POST['min_order_amount'] ?? 0) * 100,
            'usage_limit' => $_POST['usage_limit'] ? (int)$_POST['usage_limit'] : null,
            'expires_at' => $_POST['expires_at'] ?: null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($id) {
            $sql = "UPDATE coupons SET code=:code,discount_type=:discount_type,discount_value=:discount_value,min_order_amount=:min_order_amount,usage_limit=:usage_limit,expires_at=:expires_at,is_active=:is_active WHERE id=:id";
            $data['id'] = $id;
        } else {
            $sql = "INSERT INTO coupons (code,discount_type,discount_value,min_order_amount,usage_limit,expires_at,is_active) VALUES (:code,:discount_type,:discount_value,:min_order_amount,:usage_limit,:expires_at,:is_active)";
        }
        $db->prepare($sql)->execute($data);
        header('Location: coupons.php?msg=Saved');
        exit;
    }
    if ($action === 'delete_coupon') {
        $db->prepare("DELETE FROM coupons WHERE id=?")->execute([(int)$_POST['coupon_id']]);
        header('Location: coupons.php?msg=Deleted');
        exit;
    }
}

$editCoupon = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM coupons WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $editCoupon = $s->fetch();
}

$coupons = $db->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetchAll();
require_once 'includes/header.php';
?>
<?php if (isset($_GET['msg'])): ?><div style="background:#dcfce7;color:#166534;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:.85rem;border-left:3px solid #22c55e">✓ <?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px">
    <div class="admin-card">
        <div class="admin-card__header"><h3>All Coupons</h3></div>
        <table class="admin-table">
            <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Used/Limit</th><th>Expires</th><th>Active</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($coupons as $c): ?>
            <tr>
                <td><strong style="font-family:monospace;font-size:.9rem;letter-spacing:.05em"><?= htmlspecialchars($c['code']) ?></strong></td>
                <td style="color:var(--mid)"><?= ucfirst($c['discount_type']) ?></td>
                <td style="font-weight:700;color:#22c55e"><?= $c['discount_type']==='percentage' ? $c['discount_value'].'%' : 'K'.number_format($c['discount_value']/100) ?></td>
                <td>K<?= number_format($c['min_order_amount']/100) ?></td>
                <td><?= $c['used_count'] ?> / <?= $c['usage_limit'] ?? '∞' ?></td>
                <td style="font-size:.78rem;color:var(--mid)"><?= $c['expires_at'] ? date('d M Y', strtotime($c['expires_at'])) : 'No expiry' ?></td>
                <td><span class="status-badge <?= $c['is_active']?'delivered':'cancelled' ?>"><?= $c['is_active']?'Active':'Disabled' ?></span></td>
                <td>
                    <div class="admin-actions">
                        <a href="?edit=<?= $c['id'] ?>" class="admin-btn admin-btn-secondary">Edit</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="action" value="delete_coupon">
                            <input type="hidden" name="coupon_id" value="<?= $c['id'] ?>">
                            <button class="admin-btn admin-btn-danger">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="admin-card" style="height:fit-content">
        <div class="admin-card__header"><h3><?= $editCoupon ? 'Edit Coupon' : 'New Coupon' ?></h3></div>
        <div style="padding:24px">
        <form method="POST">
            <input type="hidden" name="action" value="save_coupon">
            <?php if ($editCoupon): ?><input type="hidden" name="coupon_id" value="<?= $editCoupon['id'] ?>"><?php endif; ?>
            <div class="admin-form-group"><label>Code *</label><input type="text" name="code" class="admin-input" value="<?= htmlspecialchars($editCoupon['code'] ?? '') ?>" placeholder="SPORT20" required style="text-transform:uppercase"></div>
            <div class="admin-form-group">
                <label>Discount Type</label>
                <select name="discount_type" class="admin-select">
                    <option value="percentage" <?= ($editCoupon['discount_type']??'')==='percentage'?'selected':'' ?>>Percentage (%)</option>
                    <option value="fixed" <?= ($editCoupon['discount_type']??'')==='fixed'?'selected':'' ?>>Fixed Amount (K)</option>
                </select>
            </div>
            <div class="admin-form-group"><label>Discount Value</label><input type="number" name="discount_value" class="admin-input" value="<?= $editCoupon['discount_value'] ?? '' ?>" step="0.01" required></div>
            <div class="admin-form-group"><label>Min Order Amount (K)</label><input type="number" name="min_order_amount" class="admin-input" value="<?= $editCoupon ? number_format($editCoupon['min_order_amount']/100,2) : '' ?>" step="0.01"></div>
            <div class="admin-form-group"><label>Usage Limit (blank = unlimited)</label><input type="number" name="usage_limit" class="admin-input" value="<?= $editCoupon['usage_limit'] ?? '' ?>"></div>
            <div class="admin-form-group"><label>Expiry Date</label><input type="datetime-local" name="expires_at" class="admin-input" value="<?= $editCoupon && $editCoupon['expires_at'] ? date('Y-m-d\TH:i', strtotime($editCoupon['expires_at'])) : '' ?>"></div>
            <label style="display:flex;align-items:center;gap:8px;font-size:.85rem;margin-bottom:20px">
                <input type="checkbox" name="is_active" <?= ($editCoupon['is_active']??1)?'checked':'' ?> style="accent-color:var(--lime-deep)"> Active
            </label>
            <div style="display:flex;gap:8px">
                <button type="submit" class="admin-btn admin-btn-primary"><?= $editCoupon ? 'Update' : 'Create Coupon' ?></button>
                <?php if ($editCoupon): ?><a href="coupons.php" class="admin-btn admin-btn-secondary">Cancel</a><?php endif; ?>
            </div>
        </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
