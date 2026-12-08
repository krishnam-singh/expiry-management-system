<?php
require "db.php"; require_login();
$uid = (int)$_SESSION["user_id"];
$categories = ["Groceries", "Medicine", "Household Products", "Restaurants"];
$filter = $_GET["category"] ?? "";
$search = trim($_GET["search"] ?? "");
$where = ["user_id = ?"]; $params = [$uid];
if (in_array($filter, $categories, true)) { $where[] = "category = ?"; $params[] = $filter; }
if ($search !== "") { $where[] = "name LIKE ?"; $params[] = "%".$search."%"; }
$sql = "SELECT * FROM products WHERE ".implode(" AND ", $where)." ORDER BY expiry_date ASC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();
$all = $pdo->prepare("SELECT expiry_date FROM products WHERE user_id = ?"); $all->execute([$uid]); $dates = $all->fetchAll();
$today = date("Y-m-d"); $soon = date("Y-m-d", strtotime("+7 days")); $total = count($dates); $expired = 0; $expiring = 0;
foreach ($dates as $d) { if ($d["expiry_date"] < $today) $expired++; elseif ($d["expiry_date"] <= $soon) $expiring++; }
$flash = $_SESSION["flash"] ?? ""; unset($_SESSION["flash"]);
function status_info($date) {
    $today = date("Y-m-d"); $soon = date("Y-m-d", strtotime("+7 days"));
    if ($date < $today) return ["Expired", "status-expired"];
    if ($date <= $soon) return ["Expiring soon", "status-soon"];
    return ["Safe", "status-safe"];
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard | ExpiryTrack</title><link rel="stylesheet" href="style.css"><script defer src="script.js"></script></head>
<body class="app-page"><aside class="sidebar"><a class="brand" href="dashboard.php"><span class="brand-icon">✓</span> ExpiryTrack</a><p class="side-label">WORKSPACE</p><a class="nav-link active" href="dashboard.php"><span>▦</span> Overview</a><a class="nav-link" href="add_product.php"><span>＋</span> Add product</a><div class="sidebar-bottom"><div class="mini-avatar"><?= h(strtoupper(substr($_SESSION["user_name"],0,1))) ?></div><div class="user-mini"><strong><?= h($_SESSION["user_name"]) ?></strong><small>Personal account</small></div><a class="logout-link" href="logout.php" title="Sign out">↗</a></div></aside>
<main class="main-content"><header class="topbar"><div><p class="eyebrow">YOUR PERSONAL INVENTORY</p><h1>Good to see you, <?= h(explode(" ", trim($_SESSION["user_name"]))[0]) ?> 👋</h1><p class="muted">Here's what's happening with your products.</p></div><a class="btn btn-primary" href="add_product.php">＋ Add product</a></header>
<?php if ($flash): ?><div class="alert alert-success"><?= h($flash) ?></div><?php endif; ?>
<section class="stats-grid"><article class="stat-card"><div class="stat-icon icon-purple">▦</div><p>Total products</p><strong><?= $total ?></strong><small>Items you're tracking</small></article><article class="stat-card"><div class="stat-icon icon-red">!</div><p>Expired</p><strong><?= $expired ?></strong><small>Need your attention</small></article><article class="stat-card"><div class="stat-icon icon-amber">◷</div><p>Expiring soon</p><strong><?= $expiring ?></strong><small>Within the next 7 days</small></article></section>
<section class="content-card"><div class="section-heading"><div><h2>Your products</h2><p class="muted">Keep everything fresh, safe and organised.</p></div><span class="item-count"><?= count($products) ?> items shown</span></div>
<form class="filters" method="get"><div class="search-box"><span>⌕</span><input type="search" name="search" value="<?= h($search) ?>" placeholder="Search products..."></div><select name="category"><option value="">All categories</option><?php foreach ($categories as $c): ?><option value="<?= h($c) ?>" <?= $filter===$c?"selected":"" ?>><?= h($c) ?></option><?php endforeach; ?></select><button class="btn btn-light" type="submit">Filter</button><?php if ($filter || $search): ?><a class="clear-link" href="dashboard.php">Clear</a><?php endif; ?></form>
<?php if (!$products): ?><div class="empty-state"><div class="empty-icon">📦</div><h3>No products found</h3><p><?= ($search || $filter) ? "Try changing your search or category filter." : "Add your first product to start tracking expiry dates." ?></p><?php if (!$search && !$filter): ?><a class="btn btn-primary" href="add_product.php">＋ Add your first product</a><?php endif; ?></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>PRODUCT</th><th>CATEGORY</th><th>QUANTITY</th><th>EXPIRY DATE</th><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody><?php foreach ($products as $p): $st=status_info($p["expiry_date"]); ?><tr><td><div class="product-name"><span class="product-dot"><?= $p["category"]==="Medicine"?"💊":($p["category"]==="Groceries"?"🥦":($p["category"]==="Restaurants"?"🍽️":"🏠")) ?></span><div><strong><?= h($p["name"]) ?></strong><small>Added <?= h(date("d M Y", strtotime($p["created_at"]))) ?></small></div></div></td><td><span class="category-tag"><?= h($p["category"]) ?></span></td><td><?= h($p["quantity"]) ?></td><td><?= h(date("d M Y", strtotime($p["expiry_date"]))) ?></td><td><span class="status <?= $st[1] ?>"><span></span><?= $st[0] ?></span></td><td><div class="action-buttons"><a class="action-edit" href="edit_product.php?id=<?= (int)$p["id"] ?>">Edit</a><form method="post" action="delete_product.php" class="delete-form" data-product="<?= h($p["name"]) ?>"><input type="hidden" name="id" value="<?= (int)$p["id"] ?>"><button class="action-delete" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
</section><footer class="footer-note">ExpiryTrack <span>•</span> A simpler way to stay organised</footer></main></body></html>
