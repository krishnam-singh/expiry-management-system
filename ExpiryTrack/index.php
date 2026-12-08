<?php
require "db.php";
if (!empty($_SESSION["user_id"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: dashboard.php"); exit;
    }
    $error = "Incorrect email or password. Please try again.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>ExpiryTrack | Login</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page"><main class="auth-layout"><section class="auth-intro"><div class="brand brand-light"><span class="brand-icon">✓</span> ExpiryTrack</div><p class="eyebrow">LESS WASTE. MORE PEACE OF MIND.</p><h1>Know what expires.<br><span>Before it does.</span></h1><p>Keep groceries, medicines and everyday products organised in one simple place.</p><div class="feature-pills"><span>🥦 Groceries</span><span>💊 Medicines</span><span>🏠 Home</span><span>🍽️ Restaurant</span></div></section>
<section class="auth-card"><div class="mobile-brand brand"><span class="brand-icon">✓</span> ExpiryTrack</div><h2>Welcome back</h2><p class="muted">Sign in to manage your products.</p>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
<form method="post"><label>Email address</label><input type="email" name="email" placeholder="you@example.com" required><label>Password</label><input type="password" name="password" placeholder="Enter your password" required><button class="btn btn-primary btn-full" type="submit">Sign in <span>→</span></button></form>
<p class="auth-switch">New to ExpiryTrack? <a href="register.php">Create an account</a></p></section></main></body></html>
