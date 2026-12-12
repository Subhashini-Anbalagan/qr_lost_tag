<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
require_login();
$uid = $_SESSION['user_id'];

// Items with message counts
$q = $pdo->prepare("SELECT i.*,
        (SELECT COUNT(*) FROM messages m WHERE m.item_id = i.id) AS msg_count,
        (SELECT COUNT(*) FROM messages m WHERE m.item_id = i.id AND m.is_read = 0) AS unread_count
        FROM items i WHERE i.user_id = ? ORDER BY i.created_at DESC");
$q->execute([$uid]);
$items = $q->fetchAll();

$totalItems  = count($items);
$totalMsgs   = array_sum(array_column($items, 'msg_count'));
$totalUnread = array_sum(array_column($items, 'unread_count'));

// Messages per day, last 7 days
$start = date('Y-m-d', strtotime('-6 day'));
$q = $pdo->prepare("SELECT DATE(m.sent_at) AS d, COUNT(*) AS c
                    FROM messages m JOIN items i ON i.id = m.item_id
                    WHERE i.user_id = ? AND DATE(m.sent_at) >= ?
                    GROUP BY DATE(m.sent_at)");
$q->execute([$uid, $start]);
$byDay = array_column($q->fetchAll(), 'c', 'd');
$dayLabels = []; $dayValues = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i day"));
    $dayLabels[] = date('D', strtotime($day));
    $dayValues[] = (int)($byDay[$day] ?? 0);
}
$weekTotal = array_sum($dayValues);

// Per-item chart data
$pieLabels = []; $pieValues = [];
foreach ($items as $it) {
    if ($it['msg_count'] > 0) { $pieLabels[] = $it['item_name']; $pieValues[] = (int)$it['msg_count']; }
}

// Recent activity
$q = $pdo->prepare("SELECT m.finder_message, m.sent_at, m.is_read, i.item_name
                    FROM messages m JOIN items i ON i.id = m.item_id
                    WHERE i.user_id = ? ORDER BY m.sent_at DESC LIMIT 5");
$q->execute([$uid]);
$recent = $q->fetchAll();

$pageTitle = 'Dashboard';
$pageSub   = 'Hello, ' . $_SESSION['user_name'] . '. Here is your tag activity.';
$active    = 'dashboard';
include 'includes/header.php';
?>
<?php if (in_array(parse_url(BASE_URL, PHP_URL_HOST), ['localhost', '127.0.0.1'], true)): ?>
<div class="alert error localhost-qr-warning"><i class="bi bi-phone"></i> These QR codes use <b>localhost</b>, so a phone cannot open them. Open this dashboard using your PC IPv4 address (same path after the IP), then print/scan the QR.</div>
<?php endif; ?>


<div class="hero-row">
  <section class="card hero-card">
    <div>
      <h2>Hi, <?= e($_SESSION['user_name']) ?>!</h2>
      <p>What are we doing today?</p>
      <div class="quick-links">
        <a class="q1" href="add_item.php"><i class="bi bi-qr-code"></i> Add QR Tag</a>
        <a class="q2" href="inbox.php"><i class="bi bi-chat-dots"></i> Check Inbox</a>
        <a class="q3" href="#my-items"><i class="bi bi-tags"></i> Manage Items</a>
        <a class="q4" href="dashboard.php"><i class="bi bi-graph-up"></i> View Activity</a>
      </div>
    </div>
    <?php $mascotAnimation = 'pop'; include 'includes/qr-mascot.php'; ?>
  </section>
  <aside>
    <div class="notif-head"><h3><i class="bi bi-bell"></i> Notifications</h3><a href="inbox.php">See all</a></div>
    <div class="notif-list">
      <?php if (!$recent): ?>
        <div class="notif-card"><span class="nic"><i class="bi bi-qr-code"></i></span><span>No finder messages yet.<small>Messages will appear here when someone scans your tag.</small></span></div>
        <div class="notif-card"><span class="nic"><i class="bi bi-tags"></i></span><span>You have <?= $totalItems ?> tagged item(s).<small>Add a tag to protect another item.</small></span></div>
        <div class="notif-card"><span class="nic"><i class="bi bi-shield-lock"></i></span><span>Your contact details stay private.<small>Finders can message you without seeing your number.</small></span></div>
      <?php else: ?>
        <?php foreach (array_slice($recent, 0, 3) as $r): ?>
          <a class="notif-card" href="inbox.php"><span class="nic"><i class="bi bi-chat-dots"></i></span><span><strong><?= e($r['item_name']) ?></strong> — <?= e($r['finder_message']) ?><small><?= e(time_ago($r['sent_at'])) ?><?= !$r['is_read'] ? ' · New' : '' ?></small></span></a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </aside>
</div>

<div class="stats">
  <div class="card stat"><div class="ic a"><i class="bi bi-tags-fill"></i></div>
    <div><div class="num"><?= $totalItems ?></div><div class="lbl">Tagged items</div></div></div>
  <div class="card stat"><div class="ic b"><i class="bi bi-chat-square-text-fill"></i></div>
    <div><div class="num"><?= $totalMsgs ?></div><div class="lbl">Total messages</div></div></div>
  <div class="card stat"><div class="ic c"><i class="bi bi-bell-fill"></i></div>
    <div><div class="num"><?= $totalUnread ?></div><div class="lbl">Unread</div></div></div>
  <div class="card stat"><div class="ic d"><i class="bi bi-graph-up-arrow"></i></div>
    <div><div class="num"><?= $weekTotal ?></div><div class="lbl">Last 7 days</div></div></div>
</div>

<div class="row">
  <div class="card">
    <h3>Message activity</h3>
    <div class="hint">Messages received over the last 7 days</div>
    <div class="chart-box"><canvas id="lineChart"></canvas></div>
  </div>
  <div class="card">
    <h3>Messages by item</h3>
    <div class="hint">Which tags get the most scans</div>
    <?php if ($pieValues): ?>
      <div class="chart-box"><canvas id="pieChart"></canvas></div>
    <?php else: ?>
      <div class="empty"><i class="bi bi-pie-chart"></i>No messages yet</div>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-bottom:22px">
  <h3>Recent activity</h3>
  <div class="hint">Latest messages from finders</div>
  <?php if (!$recent): ?>
    <div class="empty"><i class="bi bi-inbox"></i>Nothing yet. Messages appear here when someone scans your tag.</div>
  <?php endif; ?>
  <?php foreach ($recent as $r): ?>
    <div class="act">
      <div class="dot"><i class="bi bi-chat-dots"></i></div>
      <div><div class="t"><?= e($r['item_name']) ?> <?php if (!$r['is_read']): ?><span class="new-tag">NEW</span><?php endif; ?></div>
        <div class="m"><?= e($r['finder_message']) ?></div></div>
      <div class="w"><?= e(time_ago($r['sent_at'])) ?></div>
    </div>
  <?php endforeach; ?>
</div>

<div class="sec-title" id="my-items"><i class="bi bi-tags"></i> My Items</div>
<?php if (!$items): ?>
  <div class="card empty"><i class="bi bi-qr-code"></i>No items yet.<br><br>
    <a class="btn btn-primary" href="add_item.php"><i class="bi bi-plus-lg"></i> Add your first item</a></div>
<?php endif; ?>
<div class="grid">
<?php foreach ($items as $it):
    $scanUrl = BASE_URL . '/scan.php?code=' . $it['unique_code'];
    $qrImg   = 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&color=1d2a44&bgcolor=ffffff&data=' . urlencode($scanUrl);
?>
  <div class="card item">
    <h3><?= e($it['item_name']) ?></h3>
    <div class="qr-wrap"><img src="<?= e($qrImg) ?>" alt="QR code"></div>
    <div class="pills">
      <span class="pill"><i class="bi bi-chat"></i> <?= (int)$it['msg_count'] ?> messages</span>
      <?php if ($it['unread_count'] > 0): ?><span class="pill red"><?= (int)$it['unread_count'] ?> new</span><?php endif; ?>
      <span class="pill gray"><?= e(date('d M Y', strtotime($it['created_at']))) ?></span>
    </div>
    <div class="actions">
      <a class="btn btn-sm" target="_blank" href="sticker.php?id=<?= (int)$it['id'] ?>"><i class="bi bi-printer"></i> Sticker</a>
      <button class="btn btn-sm" type="button" onclick="copyLink(this, <?= e(json_encode($scanUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)) ?>)"><i class="bi bi-link-45deg"></i> Copy</button>
      <form class="inline-form" method="post" action="delete_item.php" onsubmit="return confirm('Delete this item and its messages?');"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$it['id'] ?>"><button class="btn btn-sm btn-danger" type="submit" title="Delete"><i class="bi bi-trash"></i></button></form>
    </div>
  </div>
<?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function copyLink(btn, url) {
  navigator.clipboard.writeText(url).then(function () {
    var old = btn.innerHTML;
    btn.innerHTML = '<i class="bi bi-check2"></i> Copied';
    setTimeout(function () { btn.innerHTML = old; }, 1500);
  });
}

Chart.defaults.font.family = 'Inter, Arial, sans-serif';
Chart.defaults.color = '#7b879c';

var lc = document.getElementById('lineChart').getContext('2d');
var g = lc.createLinearGradient(0, 0, 0, 260);
g.addColorStop(0, 'rgba(53,99,216,.28)');
g.addColorStop(1, 'rgba(53,99,216,0)');
new Chart(lc, {
  type: 'line',
  data: {
    labels: <?= json_encode($dayLabels) ?>,
    datasets: [{
      label: 'Messages', data: <?= json_encode($dayValues) ?>,
      borderColor: '#3563d8', backgroundColor: g, fill: true, tension: .4, borderWidth: 3,
      pointBackgroundColor: '#fff', pointBorderColor: '#3563d8', pointBorderWidth: 3, pointRadius: 5
    }]
  },
  options: {
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e7edf7' }, border: { display: false } },
      x: { grid: { display: false }, border: { display: false } }
    }
  }
});

<?php if ($pieValues): ?>
new Chart(document.getElementById('pieChart'), {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($pieLabels) ?>,
    datasets: [{ data: <?= json_encode($pieValues) ?>,
      backgroundColor: ['#3563d8', '#f5b301', '#ef476f', '#35b558', '#7aa2ff', '#ffb3c6', '#8fd6a4'],
      borderWidth: 3, borderColor: '#fff' }]
  },
  options: { maintainAspectRatio: false, cutout: '65%',
    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } } } }
});
<?php endif; ?>
</script>
<?php include 'includes/footer.php'; ?>