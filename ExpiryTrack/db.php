<?php
$host = "localhost";
$dbname = "expirytrack";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    exit("Database connection failed. Please import database.sql and check db.php settings.");
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION["user_id"])) {
        header("Location: index.php");
        exit;
    }
}
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
