<?php
require "db.php";
if (!empty($_SESSION["user_id"])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must contain at least 6 characters.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["user_name"] = $name;
            session_regenerate_id(true);
            header("Location: dashboard.php"); exit;
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000" ? "This email is already registered. Please sign in." : "Could not create your account. Please try again.";
        }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create account | ExpiryTrack</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page"><main class="auth-layout"><section class="auth-intro"><div class="brand brand-light"><span class="brand-icon">✓</span> ExpiryTrack</div><p class="eyebrow">A LITTLE ORGANISATION GOES A LONG WAY</p><h1>Your products.<br><span>Under control.</span></h1><p>Create a free account to track expiry dates, spot items that need attention and reduce avoidable waste.</p><div class="feature-pills"><span>✓ Easy to use</span><span>✓ Private account</span><span>✓ Simple reminders</span></div></section>
<section class="auth-card"><div class="mobile-brand brand"><span class="brand-icon">✓</span> ExpiryTrack</div><h2>Create account</h2><p class="muted">Get started in less than a minute.</p>
<?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
<form method="post"><label>Full name</label><input type="text" name="name" placeholder="Your name" maxlength="100" required><label>Email address</label><input type="email" name="email" placeholder="you@example.com" required><label>Password</label><input type="password" name="password" placeholder="At least 6 characters" minlength="6" required><button class="btn btn-primary btn-full" type="submit">Create my account <span>→</span></button></form>
<p class="auth-switch">Already have an account? <a href="index.php">Sign in</a></p></section></main></body></html>
