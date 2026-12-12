<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();

$q = $pdo->prepare("SELECT m.*, i.item_name
                    FROM messages m JOIN items i ON i.id = m.item_id
                    WHERE i.user_id = ? ORDER BY m.sent_at DESC");
$q->execute([$_SESSION['user_id']]);
$messages = $q->fetchAll();
$names = array_values(array_unique(array_column($messages, 'item_name')));

// Mark all as read AFTER loading (so new ones show highlighted once)
$pdo->prepare("UPDATE messages m JOIN items i ON i.id = m.item_id
               SET m.is_read = 1 WHERE i.user_id = ?")->execute([$_SESSION['user_id']]);

$pageTitle = 'Inbox';
$pageSub   = count($messages) . ' message(s) from finders';
$active    = 'inbox';
include 'includes/header.php';
?>
<section class="card inbox-hero">
  <div class="inbox-hero-mascot"><?php $mascotAnimation = 'float'; include 'includes/qr-mascot.php'; ?></div>
  <div>
    <h2>Messages from finders</h2>
    <p>When someone scans your QR tag, their message will appear here. Your contact details stay private.</p>
    <div class="pills" style="justify-content:flex-start;margin:12px 0 0">
      <span class="pill"><i class="bi bi-chat-dots"></i> <?= count($messages) ?> total</span>
      <span class="pill red"><?= count(array_filter($messages, function ($m) { return !$m['is_read']; })) ?> new</span>
    </div>
  </div>
  <div class="inbox-bell"><i class="bi bi-bell-fill"></i></div>
</section>

<?php if (!$messages): ?>
  <div class="card empty"><i class="bi bi-inbox"></i>No messages yet.<br>When someone scans your tag, their message appears here instantly.</div>
<?php else: ?>
  <div class="toolbar">
    <span class="chip on" data-f="all">All</span>
    <?php foreach ($names as $n): ?>
      <span class="chip" data-f="<?= e($n) ?>"><?= e($n) ?></span>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php foreach ($messages as $m): ?>
  <div class="card msg <?= $m['is_read'] ? '' : 'unread' ?>" data-item="<?= e($m['item_name']) ?>">
    <div class="avatar"><i class="bi bi-person-fill"></i></div>
    <div class="body">
      <div class="top">
        <span class="item-tag"><?= e($m['item_name']) ?></span>
        <?php if (!$m['is_read']): ?><span class="new-tag">NEW</span><?php endif; ?>
        <span class="time"><i class="bi bi-clock"></i> <?= e(time_ago($m['sent_at'])) ?></span>
      </div>
      <p><?= nl2br(e($m['finder_message'])) ?></p>
      <?php if ($m['finder_contact']): ?>
        <div class="contact"><i class="bi bi-telephone-fill"></i> <?= e($m['finder_contact']) ?></div>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<script>
// Filter by item
document.querySelectorAll('.chip').forEach(function (c) {
  c.addEventListener('click', function () {
    document.querySelectorAll('.chip').forEach(function (x) { x.classList.remove('on'); });
    c.classList.add('on');
    var f = c.getAttribute('data-f');
    document.querySelectorAll('.msg').forEach(function (m) {
      m.style.display = (f === 'all' || m.getAttribute('data-item') === f) ? '' : 'none';
    });
  });
});
// Reload when a new message arrives
setInterval(function () {
  fetch('api/unread_count.php').then(r => r.json()).then(d => {
    if (d.count > 0) { location.reload(); }
  });
}, 5000);
</script>
<?php include 'includes/footer.php'; ?>