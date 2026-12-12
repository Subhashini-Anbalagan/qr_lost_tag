<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$del = $pdo->prepare("DELETE FROM items WHERE id = ? AND user_id = ?");
$del->execute([$id, $_SESSION['user_id']]);
header('Location: dashboard.php');
exit;
