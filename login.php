<?php
require_once 'config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_verify()) {
    $error = 'Session expired. Please try again.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $q = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $q->execute([$email]);
    $user = $q->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | QR Lost Tag</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth">
  <div class="auth-hero">
    <div class="brand"><?php include 'includes/logo.php'; ?> <span><span class="brand-qr">QR</span> Lost Tag</span></div>
    <h1>Lost it?<br>Get it back, privately.</h1>
    <p class="lead">Stick a smart QR tag on your belongings. Finders scan it and message you, without ever seeing your number.</p>
    <?php $mascotAnimation = 'scan'; include 'includes/qr-mascot.php'; ?>
    <div class="feat"><i class="bi bi-qr-code"></i><span>Unique QR code for every item</span></div>
    <div class="feat"><i class="bi bi-shield-lock-fill"></i><span>Your contact details stay private</span></div>
    <div class="feat"><i class="bi bi-lightning-charge-fill"></i><span>Live inbox with instant alerts</span></div>
  </div>
  <div class="auth-form">
    <div class="auth-box">
      <h2>Welcome back</h2>
      <p class="sub">Log in to manage your tags.</p>
      <?php if (isset($_GET['registered'])): ?><div class="alert success"><i class="bi bi-check-circle-fill"></i> Registered! Please log in.</div><?php endif; ?>
      <?php if ($error): ?><div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div><?php endif; ?>
      <form method="post"><?= csrf_field() ?>
        <div class="field"><label>Email</label>
          <div class="input"><i class="bi bi-envelope"></i><input type="email" name="email" placeholder="you@example.com" required></div></div>
        <div class="field"><label>Password</label>
          <div class="input"><i class="bi bi-lock"></i><input type="password" name="password" placeholder="Your password" required></div></div>
        <button class="btn btn-primary btn-block" type="submit">Login</button>
      </form>
      <p class="alt">New here? <a href="register.php">Create an account</a></p>
    </div>
  </div>
</div>
</body>
</html>