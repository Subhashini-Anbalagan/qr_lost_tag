<?php
require_once '../config/db.php';
header('Content-Type: application/json');
 
if (empty($_SESSION['user_id'])) {
    echo json_encode(['count' => 0]);
    exit;
}
$q = $pdo->prepare("SELECT COUNT(*) FROM messages m
                    JOIN items i ON i.id = m.item_id
                    WHERE i.user_id = ? AND m.is_read = 0");
$q->execute([$_SESSION['user_id']]);
echo json_encode(['count' => (int)$q->fetchColumn()]);
