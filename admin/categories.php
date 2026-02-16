<?php
$adminTitle = 'Categories';
require_once 'auth.php';
require_once '../config/database.php';
requireAdmin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save_category') {
        $id = (int)($_POST['cat_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: strtolower(trim(preg_replace('/[^a-z0-9]+/', '-', $name), '-'));
        $parent_id = $_POST['parent_id'] ? (int)$_POST['parent_id'] : null;
        $icon = trim($_POST['icon'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        if ($id) {
            $db->prepare("UPDATE categories SET name=?,slug=?,parent_id=?,icon=?,sort_order=?,is_active=? WHERE id=?")->execute([$name,$slug,$parent_id,$icon,$sort_order,$is_active,$id]);
        } else {
            $db->prepare("INSERT INTO categories (name,slug,parent_id,icon,sort_order,is_active) VALUES (?,?,?,?,?,?)")->execute([$name,$slug,$parent_id,$icon,$sort_order,$is_active]);
        }
        header('Location: categories.php?msg=Saved');
        exit;
    }
    if ($action === 'delete_category') {
        $db->prepare("UPDATE categories SET is_active=0 WHERE id=?")->execute([(int)$_POST['cat_id']]);
        header('Location: categories.php?msg=Deleted');
        exit;
    }
}

$editCat = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM categories WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $editCat = $s->fetch();
}

$cats = $db->query("SELECT c.*, p.name as parent_name, (SELECT COUNT(*) FROM products WHERE category_id=c.id AND is_active=1) as product_count FROM categories c LEFT JOIN categories p ON c.parent_id=p.id ORDER BY c.sort_order, c.name")->fetchAll();
$parentCats = array_filter($cats, fn($c) => !$c['parent_id']);

require_once 'includes/header.php';
?>
<?php if (isset($_GET['msg'])): ?><div style="background:#dcfce7;color:#166534;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:.85rem;border-left:3px solid #22c55e">✓ <?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px">
    <!-- Category List -->
    <div class="admin-card">
        <div class="admin-card__header"><h3>All Categories</h3></div>
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Parent</th><th>Products</th><th>Order</th><th>Active</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:8px">
                        <?php if ($c['icon']): ?><i class="fas <?= htmlspecialchars($c['icon']) ?>" style="color:var(--lime-deep);width:16px"></i><?php endif; ?>
                        <span style="font-weight:<?= $c['parent_id']?'400':'600' ?>"><?= $c['parent_id'] ? '↳ ' : '' ?><?= htmlspecialchars($c['name']) ?></span>
                    </div>
                </td>
                <td style="color:var(--mid);font-size:.8rem"><?= htmlspecialchars($c['parent_name'] ?? '—') ?></td>
                <td><?= $c['product_count'] ?></td>
                <td><?= $c['sort_order'] ?></td>
                <td><span class="status-badge <?= $c['is_active']?'delivered':'cancelled' ?>"><?= $c['is_active']?'Yes':'No' ?></span></td>
                <td>
                    <div class="admin-actions">
                        <a href="?edit=<?= $c['id'] ?>" class="admin-btn admin-btn-secondary">Edit</a>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete?')">
                            <input type="hidden" name="action" value="delete_category">
                            <input type="hidden" name="cat_id" value="<?= $c['id'] ?>">
                            <button class="admin-btn admin-btn-danger">Del</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Add/Edit Form -->
    <div class="admin-card" style="height:fit-content">
        <div class="admin-card__header"><h3><?= $editCat ? 'Edit Category' : 'Add Category' ?></h3></div>
        <div style="padding:24px">
        <form method="POST">
            <input type="hidden" name="action" value="save_category">
            <?php if ($editCat): ?><input type="hidden" name="cat_id" value="<?= $editCat['id'] ?>"><?php endif; ?>
            <div class="admin-form-group">
                <label>Name *</label>
                <input type="text" name="name" class="admin-input" value="<?= htmlspecialchars($editCat['name'] ?? '') ?>" required>
            </div>
            <div class="admin-form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="admin-input" value="<?= htmlspecialchars($editCat['slug'] ?? '') ?>" placeholder="auto-generated">
            </div>
            <div class="admin-form-group">
                <label>Parent Category</label>
                <select name="parent_id" class="admin-select">
                    <option value="">— None (top-level) —</option>
                    <?php foreach ($parentCats as $pc): ?><option value="<?= $pc['id'] ?>" <?= ($editCat['parent_id']??'')==$pc['id']?'selected':'' ?>><?= htmlspecialchars($pc['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Icon (Font Awesome class)</label>
                <input type="text" name="icon" class="admin-input" value="<?= htmlspecialchars($editCat['icon'] ?? '') ?>" placeholder="fa-tshirt">
            </div>
            <div class="admin-form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="admin-input" value="<?= $editCat['sort_order'] ?? 0 ?>">
            </div>
            <label style="display:flex;align-items:center;gap:8px;font-size:.85rem;margin-bottom:20px;cursor:pointer">
                <input type="checkbox" name="is_active" <?= ($editCat['is_active']??1)?'checked':'' ?> style="accent-color:var(--lime-deep)">
                Active (visible in navigation)
            </label>
            <div style="display:flex;gap:8px">
                <button type="submit" class="admin-btn admin-btn-primary"><?= $editCat ? 'Update' : 'Add Category' ?></button>
                <?php if ($editCat): ?><a href="categories.php" class="admin-btn admin-btn-secondary">Cancel</a><?php endif; ?>
            </div>
        </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
