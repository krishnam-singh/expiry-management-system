<?php
require "db.php"; require_login();
$categories = ["Groceries", "Medicine", "Household Products", "Restaurants"];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?"); $stmt->execute([$id, $_SESSION["user_id"]]); $product = $stmt->fetch();
if (!$product) { http_response_code(404); exit("Product not found. <a href='dashboard.php'>Return to dashboard</a>"); }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? ""); $category = $_POST["category"] ?? ""; $quantity = trim($_POST["quantity"] ?? ""); $purchase = $_POST["purchase_date"] ?? ""; $expiry = $_POST["expiry_date"] ?? ""; $notes = trim($_POST["notes"] ?? "");
    if ($name === "" || !in_array($category, $categories, true) || $quantity === "" || !is_numeric($quantity) || (float)$quantity <= 0 || !$purchase || !$expiry) $error = "Please complete all required fields and enter a valid quantity.";
    elseif ($expiry < $purchase) $error = "Expiry date cannot be earlier than purchase date.";
    else {
        $update = $pdo->prepare("UPDATE products SET name=?,category=?,quantity=?,purchase_date=?,expiry_date=?,notes=? WHERE id=? AND user_id=?");
        $update->execute([$name,$category,$quantity,$purchase,$expiry,$notes,$id,$_SESSION["user_id"]]);
        $_SESSION["flash"] = "Product updated successfully."; header("Location: dashboard.php"); exit;
    }
    $product = array_merge($product, ["name"=>$name,"category"=>$category,"quantity"=>$quantity,"purchase_date"=>$purchase,"expiry_date"=>$expiry,"notes"=>$notes]);
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit product | ExpiryTrack</title><link rel="stylesheet" href="style.css"><script defer src="script.js"></script></head><body class="app-page"><aside class="sidebar"><a class="brand" href="dashboard.php"><span class="brand-icon">✓</span> ExpiryTrack</a><p class="side-label">WORKSPACE</p><a class="nav-link active" href="dashboard.php"><span>▦</span> Overview</a><a class="nav-link" href="add_product.php"><span>＋</span> Add product</a><div class="sidebar-bottom"><div class="mini-avatar"><?= h(strtoupper(substr($_SESSION["user_name"],0,1))) ?></div><div class="user-mini"><strong><?= h($_SESSION["user_name"]) ?></strong><small>Personal account</small></div><a class="logout-link" href="logout.php">↗</a></div></aside>
<main class="main-content"><header class="topbar"><div><p class="eyebrow">INVENTORY / EDIT ITEM</p><h1>Edit product</h1><p class="muted">Update the details for <?= h($product["name"]) ?>.</p></div><a class="btn btn-light" href="dashboard.php">← Back to dashboard</a></header>
<section class="form-card"><?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?><form method="post" class="product-form" id="productForm"><div class="form-section-title"><span class="form-icon">✎</span><div><h2>Product details</h2><p class="muted">Make your changes below.</p></div></div><div class="form-grid">
<div class="field full-field"><label>Product name *</label><input type="text" name="name" maxlength="150" required value="<?= h($product["name"]) ?>"></div>
<div class="field"><label>Category *</label><select name="category" required><?php foreach ($categories as $c): ?><option value="<?= h($c) ?>" <?= $product["category"]===$c?"selected":"" ?>><?= h($c) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Quantity *</label><input type="number" name="quantity" min="0.01" step="any" required value="<?= h($product["quantity"]) ?>"></div>
<div class="field"><label>Purchase date *</label><input type="date" name="purchase_date" required value="<?= h($product["purchase_date"]) ?>"></div>
<div class="field"><label>Expiry date *</label><input type="date" name="expiry_date" required value="<?= h($product["expiry_date"]) ?>"></div>
<div class="field full-field"><label>Notes <span class="optional">(optional)</span></label><textarea name="notes" rows="3" maxlength="1000"><?= h($product["notes"]) ?></textarea></div></div><div class="form-actions"><a class="btn btn-light" href="dashboard.php">Cancel</a><button class="btn btn-primary" type="submit">Update product <span>→</span></button></div></form></section><footer class="footer-note">ExpiryTrack <span>•</span> A simpler way to stay organised</footer></main></body></html>
