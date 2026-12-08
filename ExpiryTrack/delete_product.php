<?php
require "db.php"; require_login();
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: dashboard.php"); exit; }
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $_SESSION["user_id"]]);
    $_SESSION["flash"] = $stmt->rowCount() ? "Product deleted successfully." : "Product was not found.";
}
header("Location: dashboard.php"); exit;
