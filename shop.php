<?php
require_once 'includes/functions.php';
startSession();

// Filters
$gender   = $_GET['gender']   ?? '';
$category = $_GET['category'] ?? '';
$search   = $_GET['q']        ?? '';
$sort     = $_GET['sort']     ?? 'newest';
$isNew    = !empty($_GET['is_new']);
$isPopular= !empty($_GET['is_popular']);
$onSale   = !empty($_GET['on_sale']);
$minPrice = !empty($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$maxPrice = !empty($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$activity = $_GET['activity'] ?? '';
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 16;
$offset   = ($page - 1) * $perPage;

$filters = compact('gender','sort','activity') + ['limit'=>$perPage,'offset'=>$offset];
if ($category)  $filters['category_slug'] = $category;
if ($search)    $filters['search']   = $search;
if ($isNew)     $filters['is_new']   = 1;
if ($isPopular) $filters['is_popular'] = 1;
if ($onSale)    $filters['on_sale']  = 1;
if ($minPrice)  $filters['min_price'] = $minPrice;
if ($maxPrice)  $filters['max_price'] = $maxPrice;

$products = getProducts($filters);

// Count (without limit)
$countFilters = $filters; unset($countFilters['limit'], $countFilters['offset']);
$allProducts  = getProducts($countFilters + ['limit' => 9999, 'offset' => 0]);
$totalCount   = count($allProducts);
$totalPages   = max(1, ceil($totalCount / $perPage));

// Sidebar categories
$mainCats    = getCategories();
$activeCat   = $category ? getCategoryBySlug($category) : null;

$pageTitle = ($activeCat ? $activeCat['name'] : ($gender ? ucfirst($gender).'\'s' : 'All')) . ' Sportswear';
$pageDesc  = 'Shop VION sportswear – leggings, sports bras, activewear and training equipment.';
require_once 'includes/header.php';

function buildUrl(array $override = []): string {
    $params = array_filter(array_merge([
        'gender'   => $_GET['gender']   ?? '',
        'category' => $_GET['category'] ?? '',
        'sort'     => $_GET['sort']     ?? '',
        'q'        => $_GET['q']        ?? '',
        'is_new'   => $_GET['is_new']   ?? '',
        'on_sale'  => $_GET['on_sale']  ?? '',
        'activity' => $_GET['activity'] ?? '',
    ], $override));
    return 'shop.php?'.http_build_query($params);
}
?>

<div class="page-banner">
  <div class="container">
    <h1><?= sanitize($pageTitle) ?></h1>
    <div class="breadcrumb">
      <a href="<?= SITE_URL ?>">Home</a> <span>/</span>
      <?php if ($gender): ?><a href="shop.php?gender=<?=$gender?>"><?=ucfirst($gender)?></a> <span>/</span><?php endif; ?>
      <span><?= sanitize($activeCat['name'] ?? 'All Products') ?></span>
    </div>
  </div>
</div>

<section class="section" style="padding-top:40px">
  <div class="container">

    <!-- Activity Quick Filters -->
    <div class="activity-tabs" style="margin-bottom:32px">
      <a href="shop.php" class="activity-tab <?= !$gender&&!$category&&!$activity?'active':'' ?>">All</a>
      <a href="shop.php?gender=women" class="activity-tab <?= $gender=='women'&&!$activity?'active':'' ?>">Women</a>
      <a href="shop.php?gender=men" class="activity-tab <?= $gender=='men'&&!$activity?'active':'' ?>">Men</a>
      <a href="shop.php?activity=gym" class="activity-tab <?= $activity=='gym'?'active':'' ?>">Gym 💪</a>
      <a href="shop.php?activity=running" class="activity-tab <?= $activity=='running'?'active':'' ?>">Running 🏃</a>
      <a href="shop.php?activity=yoga" class="activity-tab <?= $activity=='yoga'?'active':'' ?>">Yoga 🧘</a>
      <a href="shop.php?activity=HIIT" class="activity-tab <?= $activity=='HIIT'?'active':'' ?>">HIIT ⚡</a>
      <a href="shop.php?activity=cycling" class="activity-tab <?= $activity=='cycling'?'active':'' ?>">Cycling 🚴</a>
      <a href="shop.php?on_sale=1" class="activity-tab <?= $onSale?'active':'' ?>" style="<?= $onSale?'':'color:#ef4444;border-color:#ef4444' ?>">Sale 🔥</a>
    </div>

    <div class="shop-layout">

      <!-- Sidebar -->
      <aside class="shop-sidebar">
        <div class="filter-widget">
          <p class="filter-widget__title">Categories</p>
          <ul class="filter-list">
            <li><a href="shop.php" class="<?= !$category&&!$gender?'active':'' ?>">All Products <span style="color:var(--light)"><?= $totalCount ?></span></a></li>
            <?php foreach ($mainCats as $cat): ?>
            <li>
              <a href="shop.php?<?= (!empty($cat['gender']) && $cat['gender']!='all') ? 'gender='.$cat['gender'] : 'category='.$cat['slug'] ?>" class="<?= ($category==$cat['slug']||(!empty($gender) && !empty($cat['gender']) && $gender==$cat['gender']&&!$category))?'active':'' ?>" style="font-weight:600">
                <?= sanitize($cat['name']) ?>
              </a>
              <?php
              $subs = getCategories($cat['id']);
              if (!empty($subs)):?>
              <ul style="padding-left:12px;margin:4px 0">
                <?php foreach ($subs as $sub): ?>
                <li><a href="shop.php?category=<?= $sub['slug'] ?>" class="<?= $category==$sub['slug']?'active':'' ?>"><?= sanitize($sub['name']) ?></a></li>
                <?php endforeach; ?>
              </ul>
              <?php endif; ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="filter-widget">
          <p class="filter-widget__title">Quick Filters</p>
          <ul class="filter-list">
            <li><a href="<?= buildUrl(['is_new'=>1]) ?>" class="<?= $isNew?'active':'' ?>">🆕 New Arrivals</a></li>
            <li><a href="<?= buildUrl(['on_sale'=>1]) ?>" class="<?= $onSale?'active':'' ?>">🔥 On Sale</a></li>
          </ul>
        </div>

        <div class="filter-widget">
          <p class="filter-widget__title">Price Range</p>
          <form method="GET" action="shop.php" style="display:flex;flex-direction:column;gap:8px">
            <?php foreach (['gender','category','sort','q','is_new','on_sale','activity'] as $k): ?>
            <?php if (!empty($_GET[$k])): ?><input type="hidden" name="<?=$k?>" value="<?=sanitize($_GET[$k])?>"><?php endif; ?>
            <?php endforeach; ?>
            <div style="display:flex;gap:8px">
              <input type="number" name="min_price" placeholder="Min (K)" value="<?=htmlspecialchars($minPrice??'')?>" style="width:50%;border:1.5px solid var(--border-light);border-radius:var(--radius);padding:8px 10px;font-size:.8rem;outline:none">
              <input type="number" name="max_price" placeholder="Max (K)" value="<?=htmlspecialchars($maxPrice??'')?>" style="width:50%;border:1.5px solid var(--border-light);border-radius:var(--radius);padding:8px 10px;font-size:.8rem;outline:none">
            </div>
            <button type="submit" class="btn btn-dark" style="padding:9px">Apply</button>
            <?php if ($minPrice||$maxPrice): ?><a href="<?= buildUrl(['min_price'=>'','max_price'=>'']) ?>" style="font-size:.8rem;color:var(--mid);text-align:center">Clear</a><?php endif; ?>
          </form>
        </div>
      </aside>

      <!-- Products -->
      <div>
        <div class="shop-toolbar">
          <p class="shop-count"><strong><?= $totalCount ?></strong> products found<?= $search ? ' for "'.sanitize($search).'"' : '' ?></p>
          <div style="display:flex;align-items:center;gap:12px">
            <select onchange="window.location.href=this.value">
              <?php foreach(['newest'=>'Newest','popular'=>'Best Sellers','price_asc'=>'Price: Low to High','price_desc'=>'Price: High to Low','rating'=>'Top Rated'] as $v=>$l): ?>
              <option value="<?= buildUrl(['sort'=>$v]) ?>" <?= $sort==$v?'selected':'' ?>><?= $l ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <?php if (empty($products)): ?>
        <div style="text-align:center;padding:80px 20px;color:var(--mid)">
          <i class="fas fa-search" style="font-size:2.5rem;margin-bottom:16px;opacity:.3;display:block"></i>
          <h3 style="font-family:var(--font-body);font-size:1.2rem;margin-bottom:8px">No products found</h3>
          <p style="font-size:.9rem;margin-bottom:24px">Try adjusting your filters or search terms.</p>
          <a href="shop.php" class="btn btn-dark">View All Products</a>
        </div>
        <?php else: ?>
        <div class="product-grid" id="products-grid">
          <?php foreach ($products as $p): echo productCard($p); endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <?php if ($page > 1): ?><a href="<?= buildUrl(['page'=>$page-1]) ?>"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
          <?php for ($i = max(1,$page-2); $i <= min($totalPages,$page+2); $i++): ?>
          <?php if ($i==$page): ?><span class="current"><?=$i?></span><?php else: ?><a href="<?= buildUrl(['page'=>$i]) ?>"><?=$i?></a><?php endif; ?>
          <?php endfor; ?>
          <?php if ($page < $totalPages): ?><a href="<?= buildUrl(['page'=>$page+1]) ?>"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
        </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
