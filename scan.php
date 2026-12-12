<?php
// PUBLIC page - no login needed. Opened when someone scans the QR.
require_once 'config/db.php';

$code = $_GET['code'] ?? '';
$q = $pdo->prepare("SELECT i.id, i.item_name FROM items i WHERE i.unique_code = ?");
$q->execute([$code]);
$item = $q->fetch();

$sent = false;
$error = '';

if ($item && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg     = trim($_POST['message'] ?? '');
    $contact = trim($_POST['contact'] ?? '');

    if ($msg === '' || strlen($msg) > 1000 || strlen($contact) > 100) {
        $error = 'Please type a message (max 1000 characters).';
    } else {
        $ins = $pdo->prepare("INSERT INTO messages (item_id, finder_message, finder_contact)
                              VALUES (?, ?, ?)");
        $ins->execute([$item['id'], $msg, $contact !== '' ? $contact : null]);
        $sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Found an item? | QR Lost Tag</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="scan-bg">
  <div class="scan-card">
<?php if (!$item): ?>
    <div class="scan-head"><div class="big"><i class="bi bi-x-octagon"></i></div>
      <h2>Invalid or removed tag</h2><p>This QR code is not registered.</p></div>
<?php elseif ($sent): ?>
    <div class="scan-body" style="text-align:center;padding:40px 24px">
      <div class="ok-ring"><i class="bi bi-check-lg"></i></div>
      <h2>Thank you!</h2>
      <p style="color:#64748b;margin-top:8px">Your message was delivered to the owner.<br>Their personal details stay private.</p>
    </div>
<?php else: ?>
    <div class="scan-head"><div class="big"><i class="bi bi-bag-heart-fill"></i></div>
      <h2>You found: <?= e($item['item_name']) ?></h2>
      <p>Thank you for helping! Send a quick message to the owner.</p></div>
    <div class="scan-body">
      <?php if ($error): ?><div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <div class="field"><label>Your message</label>
          <textarea class="area" name="message" rows="4" maxlength="1000" placeholder="Where did you find it?" required></textarea></div>
        <div class="field"><label>Your contact (optional)</label>
          <div class="input"><i class="bi bi-telephone"></i>
            <input type="text" name="contact" maxlength="100" placeholder="Phone or email, if you want a reply"></div></div>
        <button class="btn btn-primary btn-block" type="submit"><i class="bi bi-send-fill"></i> Send to Owner</button>
      </form>
      <div class="privacy"><i class="bi bi-shield-lock-fill"></i> The owner's contact details are never shown to you.</div>
    </div>
<?php endif; ?>
  </div>
</div>
</body>
</html>