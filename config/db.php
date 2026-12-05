<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

// Local (XAMPP) defaults
$host = 'localhost';
$db   = 'qr_lost_tag';
$user = 'root';
$pass = '';

// On the live server, config/db.live.php overrides these (never pushed to GitHub)
if (file_exists(__DIR__ . '/db.live.php')) {
    require __DIR__ . '/db.live.php';
}

// Auto-detect the site URL (no hardcoded IP needed)
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$root  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
$proj  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$path  = str_replace($root, '', $proj);
define('BASE_URL', ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $path);

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Database connection failed.');
}

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function time_ago($ts) {
    $diff = time() - strtotime($ts);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60) . ' min ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', strtotime($ts));
}