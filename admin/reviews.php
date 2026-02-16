<?php
$adminTitle = 'Reviews';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'toggle_approved') {
        $db->prepare("UPDATE reviews SET is_approved = NOT is_approved WHERE id=?")->execute([(int)$_POST['review_id']]);
        header('Location: reviews.php'); exit;
    }
    if ($action === 'delete_review') {
        $db->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_POST['review_id']]);
        header('Location: reviews.php'); exit;
    }
}

$filter = $_GET['filter'] ?? 'all';
$where = $filter === 'pending' ? 'WHERE r.is_approved=0' : '';
$reviews = $db->query("SELECT r.*, p.name as product_name FROM reviews r LEFT JOIN products p ON r.product_id=p.id $where ORDER BY r.created_at DESC")->fetchAll();

require_once 'includes/header.php';
?>
<div style="display:flex;gap:8px;margin-bottom:20px">
    <a href="?filter=all" class="admin-btn <?= $filter==='all'?'admin-btn-primary':'admin-btn-secondary' ?>">All Reviews</a>
    <a href="?filter=pending" class="admin-btn <?= $filter==='pending'?'admin-btn-primary':'admin-btn-secondary' ?>">Pending Approval</a>
</div>
<div class="admin-card">
    <div class="admin-card__header"><h3>Reviews <span style="font-size:.8rem;font-weight:400;color:var(--mid)">(<?= count($reviews) ?>)</span></h3></div>
    <table class="admin-table">
        <thead><tr><th>Product</th><th>Customer</th><th>Rating</th><th>Review</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td style="font-size:.82rem;font-weight:600"><?= htmlspecialchars($r['product_name'] ?? '—') ?></td>
            <td>
                <div style="font-size:.85rem;font-weight:600"><?= htmlspecialchars($r['customer_name']) ?></div>
                <?php if ($r['is_verified']): ?><div style="font-size:.7rem;color:#22c55e">✓ Verified Purchase</div><?php endif; ?>
            </td>
            <td style="font-size:1rem">
                <?php for ($i=1;$i<=5;$i++): ?><?= $i<=$r['rating']?'★':'☆' ?><?php endfor; ?>
                <div style="font-size:.7rem;color:var(--mid)"><?= $r['rating'] ?>/5</div>
            </td>
            <td style="max-width:280px">
                <?php if ($r['title']): ?><div style="font-weight:600;font-size:.83rem;margin-bottom:3px"><?= htmlspecialchars($r['title']) ?></div><?php endif; ?>
                <div style="font-size:.78rem;color:var(--mid);overflow:hidden;max-height:48px"><?= htmlspecialchars(substr($r['body']??'',0,120)) ?><?= strlen($r['body']??'')>120?'…':'' ?></div>
            </td>
            <td style="font-size:.75rem;color:var(--mid)"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            <td><span class="status-badge <?= $r['is_approved']?'delivered':'pending' ?>"><?= $r['is_approved']?'Approved':'Pending' ?></span></td>
            <td>
                <div class="admin-actions">
                    <form method="POST" style="display:inline"><input type="hidden" name="action" value="toggle_approved"><input type="hidden" name="review_id" value="<?= $r['id'] ?>"><button class="admin-btn <?= $r['is_approved']?'admin-btn-secondary':'admin-btn-primary' ?>"><?= $r['is_approved']?'Hide':'Approve' ?></button></form>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete review?')"><input type="hidden" name="action" value="delete_review"><input type="hidden" name="review_id" value="<?= $r['id'] ?>"><button class="admin-btn admin-btn-danger">Del</button></form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($reviews)): ?><tr><td colspan="7" style="text-align:center;padding:40px;color:var(--mid)">No reviews found</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
