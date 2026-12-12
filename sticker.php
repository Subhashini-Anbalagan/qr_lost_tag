<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$q = $pdo->prepare("SELECT * FROM items WHERE id = ? AND user_id = ?");
$q->execute([$id, $_SESSION['user_id']]);
$it = $q->fetch();
if (!$it) { header('Location: dashboard.php'); exit; }

$scanUrl = BASE_URL . '/scan.php?code=' . $it['unique_code'];
$qrImg   = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&color=1d2a44&bgcolor=ffffff&data=' . urlencode($scanUrl);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sticker | QR Lost Tag</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="sticker-page">
  <div>
    <div class="sticker">
      <div class="hd"><img class="sticker-logo" src="assets/img/logo.svg" alt=""> FOUND ME? SCAN ME</div>
      <div class="bd">
        <img src="<?= e($qrImg) ?>" alt="QR">
        <h2><?= e($it['item_name']) ?></h2>
      </div>
      <div class="ft"><i class="bi bi-shield-lock-fill"></i> Message the owner privately</div>
    </div>
    <div class="no-print" style="text-align:center;margin-top:20px">
      <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print Sticker</button>
      <a class="btn" href="dashboard.php">Back</a>
    </div>
  </div>
</div>
</body>
</html>