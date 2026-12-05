<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();
 
$id = (int)($_GET['id'] ?? 0);
$del = $pdo->prepare("DELETE FROM items WHERE id = ? AND user_id = ?");
$del->execute([$id, $_SESSION['user_id']]);
header('Location: dashboard.php');
exit;
