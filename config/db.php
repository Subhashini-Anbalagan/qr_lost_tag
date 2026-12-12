<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

// Local (XAMPP) defaults. The database host stays 'localhost' even when
// the QR link uses the PC's Wi-Fi IPv4 address.
$host = 'localhost';
$db   = 'qr_lost_tag';
$user = 'root';
$pass = '';   // XAMPP default is empty

// Auto-detect the site URL: no hardcoded IP or folder name needed.
// Works for localhost/qr_lost_tag, localhost/qr/qr_lost_tag and
// 192.168.x.x/qr/qr_lost_tag (open the dashboard with the IPv4 address
// before printing a QR sticker for phone scanning).
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (!preg_match('/^[A-Za-z0-9.\-]+(:[0-9]+)?$/', $httpHost)) {
    $httpHost = 'localhost';
}

$docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$projDir = realpath(__DIR__ . '/..');
$path = '';
if ($docRoot && $projDir) {
    $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
    $projDir = rtrim(str_replace('\\', '/', $projDir), '/');
    if (stripos($projDir, $docRoot) === 0) {
        $path = substr($projDir, strlen($docRoot));
    }
}
define('BASE_URL', ($https ? 'https' : 'http') . '://' . $httpHost . $path);

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Database connection failed.');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// CSRF protection for forms (especially delete)
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}
function csrf_verify() {
    return isset($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token']);
}

function time_ago($ts) {
    $diff = time() - strtotime($ts);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff / 60) . ' min ago';
    if ($diff < 86400)  return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('d M Y', strtotime($ts));
}
