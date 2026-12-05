<?php
$unread = 0;
if (!empty($_SESSION['user_id'])) {
    $q = $pdo->prepare("SELECT COUNT(*) FROM messages m
                        JOIN items i ON i.id = m.item_id
                        WHERE i.user_id = ? AND m.is_read = 0");
    $q->execute([$_SESSION['user_id']]);
    $unread = (int)$q->fetchColumn();
}
$pageTitle = $pageTitle ?? 'QR Lost Tag';
$pageSub   = $pageSub ?? '';
$active    = $active ?? '';
$initial   = strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | QR Lost Tag</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php"><span class="logo"><i class="bi bi-qr-code-scan"></i></span> QR Lost Tag</a>
    <nav class="menu">
      <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'on' : '' ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
      <a href="add_item.php" class="<?= $active === 'add' ? 'on' : '' ?>"><i class="bi bi-plus-circle-fill"></i> Add Item</a>
      <a href="inbox.php" class="<?= $active === 'inbox' ? 'on' : '' ?>"><i class="bi bi-chat-dots-fill"></i> Inbox
        <span class="badge-live" data-n="<?= $unread ?>"><?= $unread ?></span></a>
    </nav>
    <div class="side-user">
      <div class="avatar"><?= e($initial) ?></div>
      <div class="nm"><?= e($_SESSION['user_name']) ?></div>
      <a href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button class="menu-btn" id="menuBtn" type="button"><i class="bi bi-list"></i></button>
      <div>
        <h1><?= e($pageTitle) ?></h1>
        <?php if ($pageSub): ?><div class="sub"><?= e($pageSub) ?></div><?php endif; ?>
      </div>
      <a class="btn btn-primary" href="add_item.php"><i class="bi bi-plus-lg"></i> <span>New Tag</span></a>
    </header>
    <div class="content">