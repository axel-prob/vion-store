<?php
$adminTitle = 'Products';
require_once 'auth.php';
require_once '../config/database.php';
require_once '../includes/functions.php';
requireAdmin();

$db = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_product') {
        // Handle file upload
        $main_image = trim($_POST['main_image'] ?? '');
        if (isset($_FILES['main_image_file']) && $_FILES['main_image_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['main_image_file'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxSize) {
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'product_' . time() . '_' . uniqid() . '.' . $extension;
                $uploadPath = '../assets/images/products/' . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    $main_image = 'assets/images/products/' . $filename;
                }
            }
        }
        
        $id = (int)($_POST['product_id'] ?? 0);
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'slug' => trim($_POST['slug'] ?? '') ?: sanitizeSlug(trim($_POST['name'] ?? '')),
            'category_id' => (int)$_POST['category_id'] ?: null,
            'short_description' => trim($_POST['short_description'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price' => (float)($_POST['price'] ?? 0) * 100,
            'sale_price' => $_POST['sale_price'] ? (float)$_POST['sale_price'] * 100 : null,
            'stock_qty' => (int)($_POST['stock_qty'] ?? 0),
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'is_new' => isset($_POST['is_new']) ? 1 : 0,
            'is_popular' => isset($_POST['is_popular']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'tags' => trim($_POST['tags'] ?? ''),
            'main_image' => $main_image,
        ];
        
        // Check for duplicate slug
        $slugCheck = $db->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
        $slugCheck->execute([$data['slug'], $id]);
        $slugModified = false;
        if ($slugCheck->fetch()) {
            // Slug exists, append number to make it unique
            $originalSlug = $data['slug'];
            $counter = 1;
            do {
                $data['slug'] = $originalSlug . '-' . $counter;
                $slugCheck->execute([$data['slug'], $id]);
                $counter++;
            } while ($slugCheck->fetch());
            $slugModified = true;
        }
        
        if ($id) {
            $sql = "UPDATE products SET name=:name,slug=:slug,category_id=:category_id,short_description=:short_description,description=:description,price=:price,sale_price=:sale_price,stock_qty=:stock_qty,is_featured=:is_featured,is_new=:is_new,is_popular=:is_popular,is_active=:is_active,tags=:tags,main_image=:main_image WHERE id=:id";
            $data['id'] = $id;
            $db->prepare($sql)->execute($data);
            $msg = 'Product updated successfully.' . ($slugModified ? ' Slug was modified for uniqueness.' : '');
        } else {
            $sql = "INSERT INTO products (name,slug,category_id,short_description,description,price,sale_price,stock_qty,is_featured,is_new,is_popular,is_active,tags,main_image) VALUES (:name,:slug,:category_id,:short_description,:description,:price,:sale_price,:stock_qty,:is_featured,:is_new,:is_popular,:is_active,:tags,:main_image)";
            $db->prepare($sql)->execute($data);
            $msg = 'Product added successfully.' . ($slugModified ? ' Slug was modified for uniqueness.' : '');
        }
        header('Location: products.php?msg=' . urlencode($msg));
        exit;
    }

    if ($action === 'delete_product') {
        $id = (int)$_POST['product_id'];
        $db->prepare("UPDATE products SET is_active=0 WHERE id=?")->execute([$id]);
        header('Location: products.php?msg=' . urlencode('Product deleted.'));
        exit;
    }

    if ($action === 'toggle_stock') {
        $id = (int)$_POST['product_id'];
        $db->prepare("UPDATE products SET is_in_stock = NOT is_in_stock WHERE id=?")->execute([$id]);
        header('Location: products.php');
        exit;
    }
}

function sanitizeSlug(string $s): string {
    return strtolower(trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'));
}

$categories = $db->query("SELECT id, name FROM categories WHERE is_active=1 ORDER BY sort_order")->fetchAll();

// Edit mode
$editProduct = null;
if (isset($_GET['edit'])) {
    $es = $db->prepare("SELECT * FROM products WHERE id=?");
    $es->execute([(int)$_GET['edit']]);
    $editProduct = $es->fetch();
}

$isAdd = isset($_GET['action']) && $_GET['action'] === 'add';

// List
$search = trim($_GET['q'] ?? '');
$catFilter = (int)($_GET['cat'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($search) { $where[] = "p.name LIKE ?"; $params[] = "%$search%"; }
if ($catFilter) { $where[] = "p.category_id = ?"; $params[] = $catFilter; }
$whereSQL = empty($where) ? '' : 'WHERE ' . implode(' AND ', $where);

$totalProducts = $db->prepare("SELECT COUNT(*) FROM products p $whereSQL");
$totalProducts->execute($params);
$totalCount = $totalProducts->fetchColumn();
$totalPages = ceil($totalCount / $perPage);

$pstmt = $db->prepare("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id $whereSQL ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset");
$pstmt->execute($params);
$products = $pstmt->fetchAll();

require_once 'includes/header.php';
?>
<?php if (isset($_GET['msg'])): ?><div style="background:#dcfce7;color:#166534;padding:12px 20px;border-radius:6px;margin-bottom:20px;font-size:.85rem;border-left:3px solid #22c55e">✓ <?= htmlspecialchars($_GET['msg']) ?></div><?php endif; ?>

<?php if ($editProduct || $isAdd): ?>
<!-- Add/Edit Form -->
<div style="margin-bottom:16px"><a href="products.php" style="color:var(--mid);font-size:.82rem">← Back to Products</a></div>
<div class="admin-card">
    <div class="admin-card__header"><h3><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h3></div>
    <div style="padding:28px">
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="save_product">
        <?php if ($editProduct): ?><input type="hidden" name="product_id" value="<?= $editProduct['id'] ?>"><?php endif; ?>
        <div class="admin-grid-2">
            <div class="admin-form-group">
                <label>Product Name *</label>
                <input type="text" name="name" class="admin-input" value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>" required>
            </div>
            <div class="admin-form-group">
                <label>URL Slug</label>
                <input type="text" name="slug" class="admin-input" value="<?= htmlspecialchars($editProduct['slug'] ?? '') ?>" placeholder="auto-generated if empty">
            </div>
        </div>
        <div class="admin-form-group">
            <label>Short Description</label>
            <input type="text" name="short_description" class="admin-input" value="<?= htmlspecialchars($editProduct['short_description'] ?? '') ?>" placeholder="One-line summary">
        </div>
        <div class="admin-form-group">
            <label>Full Description</label>
            <textarea name="description" class="admin-input" rows="5" style="resize:vertical"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
        </div>
        <div class="admin-grid-3">
            <div class="admin-form-group">
                <label>Category</label>
                <select name="category_id" class="admin-select">
                    <option value="">— Select Category —</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($editProduct['category_id']??'')==$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-form-group">
                <label>Price (K)</label>
                <input type="number" name="price" class="admin-input" value="<?= $editProduct ? number_format($editProduct['price']/100, 2) : '' ?>" step="0.01" min="0" required>
            </div>
            <div class="admin-form-group">
                <label>Sale Price (K) — leave blank for none</label>
                <input type="number" name="sale_price" class="admin-input" value="<?= $editProduct && $editProduct['sale_price'] ? number_format($editProduct['sale_price']/100, 2) : '' ?>" step="0.01" min="0">
            </div>
        </div>
        <div class="admin-grid-2">
            <div class="admin-form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock_qty" class="admin-input" value="<?= $editProduct['stock_qty'] ?? 0 ?>" min="0">
            </div>
            <div class="admin-form-group">
                <label>Main Image</label>
                <input type="file" name="main_image_file" class="admin-input" accept="image/*">
                <?php if ($editProduct && $editProduct['main_image']): ?>
                    <div style="margin-top:8px">
                        <small style="color:var(--mid)">Current image:</small><br>
                        <img src="<?= htmlspecialchars($editProduct['main_image']) ?>" alt="Current image" style="max-width:100px;height:auto;border-radius:4px;border:1px solid #ddd">
                    </div>
                <?php endif; ?>
                <input type="hidden" name="main_image" value="<?= htmlspecialchars($editProduct['main_image'] ?? '') ?>">
            </div>
        </div>
        <div class="admin-form-group">
            <label>Tags (comma-separated)</label>
            <input type="text" name="tags" class="admin-input" value="<?= htmlspecialchars($editProduct['tags'] ?? '') ?>" placeholder="leggings, women, bestseller">
        </div>
        <div style="display:flex;gap:20px;margin-bottom:24px;flex-wrap:wrap">
            <?php foreach ([['is_featured','⭐ Featured'],['is_new','🆕 New Arrival'],['is_popular','🔥 Popular'],['is_active','✓ Active (visible in store)']] as [$field,$label]): ?>
            <label style="display:flex;align-items:center;gap:8px;font-size:.85rem;cursor:pointer">
                <input type="checkbox" name="<?= $field ?>" <?= ($editProduct[$field]??($field==='is_active'?1:0))?'checked':'' ?> style="width:16px;height:16px;accent-color:var(--lime-deep)">
                <?= $label ?>
            </label>
            <?php endforeach; ?>
        </div>
        <div style="display:flex;gap:12px">
            <button type="submit" class="admin-btn admin-btn-primary"><?= $editProduct ? 'Update Product' : 'Add Product' ?></button>
            <a href="products.php" class="admin-btn admin-btn-secondary">Cancel</a>
        </div>
    </form>
    </div>
</div>

<?php else: ?>
<!-- Products List -->
<div style="display:flex;gap:12px;align-items:center;margin-bottom:20px;flex-wrap:wrap">
    <form method="GET" style="display:flex;gap:8px;flex:1;max-width:400px">
        <input type="text" name="q" class="admin-input" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
        <select name="cat" class="admin-select" style="width:180px">
            <option value="">All Categories</option>
            <?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= $catFilter===$cat['id']?'selected':'' ?>><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?>
        </select>
        <button type="submit" class="admin-btn admin-btn-primary">Filter</button>
    </form>
    <a href="products.php?action=add" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Product</a>
</div>
<div class="admin-card">
    <div class="admin-card__header">
        <h3>Products <span style="font-size:.8rem;font-weight:400;color:var(--mid)">(<?= $totalCount ?>)</span></h3>
    </div>
    <div style="overflow-x:auto">
    <table class="admin-table">
        <thead><tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Flags</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><img src="<?= htmlspecialchars($p['main_image'] ?? '') ?>" alt="" style="width:48px;height:52px;object-fit:cover;border-radius:4px;background:#f0f0f0" onerror="this.src='../assets/images/placeholder.jpg'"></td>
            <td>
                <div style="font-weight:600;font-size:.85rem"><?= htmlspecialchars($p['name']) ?></div>
                <div style="font-size:.72rem;color:var(--mid)"><?= htmlspecialchars($p['sku'] ?? 'ID: '.$p['id']) ?></div>
                <div style="font-size:.72rem;color:var(--mid)"><?= $p['review_count'] ?> reviews · ★ <?= number_format($p['rating'],1) ?></div>
            </td>
            <td style="color:var(--mid);font-size:.82rem"><?= htmlspecialchars($p['cat_name'] ?? '—') ?></td>
            <td>
                <div style="font-weight:700">K<?= number_format($p['price']/100) ?></div>
                <?php if ($p['sale_price']): ?><div style="font-size:.75rem;color:#22c55e">Sale: K<?= number_format($p['sale_price']/100) ?></div><?php endif; ?>
            </td>
            <td>
                <span style="font-weight:600;color:<?= $p['stock_qty'] < 5 ? '#ef4444' : ($p['stock_qty'] < 20 ? '#f59e0b' : '#22c55e') ?>"><?= $p['stock_qty'] ?></span>
                <?php if ($p['stock_qty'] < 5): ?><div style="font-size:.7rem;color:#ef4444">Low stock!</div><?php endif; ?>
            </td>
            <td><span class="status-badge <?= $p['is_active'] ? 'delivered' : 'cancelled' ?>"><?= $p['is_active'] ? 'Active' : 'Hidden' ?></span></td>
            <td style="font-size:.72rem">
                <?php if ($p['is_featured']): ?><span style="background:#fef9c3;color:#854d0e;padding:2px 6px;border-radius:3px;margin:1px;display:inline-block">Featured</span><?php endif; ?>
                <?php if ($p['is_new']): ?><span style="background:#dbeafe;color:#1d4ed8;padding:2px 6px;border-radius:3px;margin:1px;display:inline-block">New</span><?php endif; ?>
                <?php if ($p['is_popular']): ?><span style="background:#f0fdf4;color:#166534;padding:2px 6px;border-radius:3px;margin:1px;display:inline-block">Popular</span><?php endif; ?>
            </td>
            <td>
                <div class="admin-actions">
                    <a href="?edit=<?= $p['id'] ?>" class="admin-btn admin-btn-secondary">Edit</a>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this product?')">
                        <input type="hidden" name="action" value="delete_product">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn-danger">Del</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?><tr><td colspan="8" style="text-align:center;padding:40px;color:var(--mid)">No products found</td></tr><?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
<?php if ($totalPages > 1): ?>
<div class="pagination">
    <?php for ($p=1; $p<=$totalPages; $p++): ?>
    <a href="?page=<?= $p ?>&q=<?= urlencode($search) ?>&cat=<?= $catFilter ?>" class="<?= $p===$page?'current':'' ?>"><?= $p ?></a>
    <?php endfor; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
