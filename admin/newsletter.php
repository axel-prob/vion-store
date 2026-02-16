<?php
$adminTitle = 'Newsletter';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_sub'])) {
    $db->prepare("DELETE FROM newsletter WHERE id=?")->execute([(int)$_POST['sub_id']]);
    header('Location: newsletter.php'); exit;
}

$subs = $db->query("SELECT * FROM newsletter ORDER BY subscribed_at DESC")->fetchAll();
require_once 'includes/header.php';
?>
<div class="admin-card">
    <div class="admin-card__header">
        <h3>Subscribers <span style="font-size:.8rem;font-weight:400;color:var(--mid)">(<?= count($subs) ?>)</span></h3>
        <div style="display:flex;gap:10px;align-items:center">
            <span style="font-size:.75rem;color:var(--mid)">Export:</span>
            <a href="?export=csv" class="admin-btn admin-btn-secondary"><i class="fas fa-download"></i> CSV</a>
        </div>
    </div>
    <table class="admin-table">
        <thead><tr><th>Email</th><th>Subscribed</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($subs as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td style="color:var(--mid);font-size:.8rem"><?= date('d M Y, H:i', strtotime($s['subscribed_at'])) ?></td>
            <td>
                <form method="POST" style="display:inline" onsubmit="return confirm('Remove subscriber?')">
                    <input type="hidden" name="delete_sub" value="1">
                    <input type="hidden" name="sub_id" value="<?= $s['id'] ?>">
                    <button class="admin-btn admin-btn-danger">Remove</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($subs)): ?><tr><td colspan="3" style="text-align:center;padding:40px;color:var(--mid)">No subscribers yet</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
