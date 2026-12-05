<?php
require_once 'config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        $error = 'Enter a name, a valid email and a password of at least 6 characters.';
    } else {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $error = 'Email already registered.';
        } else {
            $ins = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | QR Lost Tag</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth">
  <div class="auth-hero">
    <div class="brand"><span class="logo"><i class="bi bi-qr-code-scan"></i></span> QR Lost Tag</div>
    <h1>Tag it once.<br>Recover it anywhere.</h1>
    <p class="lead">Create your free account and start protecting your bag, laptop, keys and more in under a minute.</p>
    <div class="feat"><i class="bi bi-1-circle-fill"></i><span>Add your item</span></div>
    <div class="feat"><i class="bi bi-2-circle-fill"></i><span>Print and stick the QR tag</span></div>
    <div class="feat"><i class="bi bi-3-circle-fill"></i><span>Get messages when it's found</span></div>
  </div>
  <div class="auth-form">
    <div class="auth-box">
      <h2>Create account</h2>
      <p class="sub">It only takes a minute.</p>
      <?php if ($error): ?><div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="field"><label>Full name</label>
          <div class="input"><i class="bi bi-person"></i><input type="text" name="name" placeholder="Your name" required></div></div>
        <div class="field"><label>Email</label>
          <div class="input"><i class="bi bi-envelope"></i><input type="email" name="email" placeholder="you@example.com" required></div></div>
        <div class="field"><label>Password</label>
          <div class="input"><i class="bi bi-lock"></i><input type="password" name="password" placeholder="At least 6 characters" required></div></div>
        <button class="btn btn-primary btn-block" type="submit">Create Account</button>
      </form>
      <p class="alt">Already registered? <a href="login.php">Login</a></p>
    </div>
  </div>
</div>
</body>
</html>