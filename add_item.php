<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['item_name'] ?? '');
    if (!csrf_verify()) {
        $error = 'Session expired. Please try again.';
    } elseif ($name === '' || strlen($name) > 120) {
        $error = 'Enter an item name (max 120 characters).';
    } else {
        // Retry with a new code if the random code already exists
        for ($try = 0; $try < 5; $try++) {
            try {
                $code = bin2hex(random_bytes(6));
                $ins = $pdo->prepare("INSERT INTO items (user_id, item_name, unique_code) VALUES (?, ?, ?)");
                $ins->execute([$_SESSION['user_id'], $name, $code]);
                header('Location: dashboard.php');
                exit;
            } catch (PDOException $ex) {
                if ($ex->getCode() !== '23000' || $try === 4) { throw $ex; }
            }
        }
    }
}
$pageTitle = 'Add New Item';
$pageSub   = 'Create a QR tag for something you want to protect.';
$active    = 'add';
include 'includes/header.php';
?>
<div class="split">
  <div class="card">
    <h3>Item details</h3>
    <div class="hint">Give your item a clear name, like "Black Backpack" or "Laptop Charger".</div>
    <?php if ($error): ?><div class="alert error"><i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?>
      <div class="field"><label>Item name</label>
        <div class="input"><i class="bi bi-box-seam"></i>
          <input type="text" id="nm" name="item_name" maxlength="120" placeholder="e.g. Black Backpack" required></div></div>
      <button class="btn btn-primary btn-block" type="submit"><i class="bi bi-qr-code"></i> Generate QR Tag</button>
    </form>
  </div>
  <div class="card preview">
    <h3>Live preview</h3>
    <div class="hint">Your tag will look like this</div>
    <div class="qr-ph"><i class="bi bi-qr-code"></i></div>
    <h2 id="pv">Your item name</h2>
    <div class="hint" style="margin:6px 0 0">Scan to contact the owner</div>
  </div>
</div>
<script>
document.getElementById('nm').addEventListener('input', function () {
  document.getElementById('pv').textContent = this.value.trim() || 'Your item name';
});
</script>
<?php include 'includes/footer.php'; ?>