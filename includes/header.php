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
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php" title="QR Lost Tag"><?php include 'includes/logo.php'; ?><span class="brand-text"><span class="brand-qr">QR</span> Lost Tag</span></a>
    <nav class="menu">
      <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'on' : '' ?>" title="Dashboard"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
      <a href="add_item.php" class="<?= $active === 'add' ? 'on' : '' ?>" title="Add Item"><i class="bi bi-plus-square"></i><span>Add Item</span></a>
      <a href="inbox.php" class="<?= $active === 'inbox' ? 'on' : '' ?>" title="Inbox"><i class="bi bi-chat-dots"></i><span>Inbox</span>
        <span class="badge-live" data-n="<?= $unread ?>"><?= $unread ?></span></a>
    </nav>
    <div class="side-user">
      <div class="avatar" title="<?= e($_SESSION['user_name'] ?? '') ?>"><?= e($initial) ?></div>
      <div class="nm"><?= e($_SESSION['user_name'] ?? '') ?></div>
      <a href="logout.php" title="Logout"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <button class="menu-btn" id="menuBtn" type="button" aria-label="Open menu"><i class="bi bi-list"></i></button>
      <label class="top-search"><input id="globalSearch" type="search" placeholder="Search..." aria-label="Search items and messages"><i class="bi bi-search"></i></label>
      <div class="date-pill"><i class="bi bi-calendar3"></i> <?= e(date('j F, Y')) ?></div>
      <div class="top-actions">
        <a class="icon-btn" href="inbox.php" title="Notifications"><i class="bi bi-bell"></i><span class="badge-live dot-badge" data-n="<?= $unread ?>"><?= $unread ?></span></a>
        <div class="profile-chip"><span class="avatar sm"><?= e($initial) ?></span><span><strong><?= e($_SESSION['user_name'] ?? 'User') ?></strong><small>Tag owner</small></span></div>
      </div>
    </header>
    <div class="page-head">
      <div>
        <h1><?= e($pageTitle) ?></h1>
        <?php if ($pageSub): ?><div class="sub"><?= e($pageSub) ?></div><?php endif; ?>
      </div>
      <a class="btn btn-primary" href="add_item.php"><i class="bi bi-plus-lg"></i> <span>Create new</span></a>
    </div>
    <div class="content">
