<?php
require_once __DIR__ . '/../../inc/auth.php';
require_once __DIR__ . '/../../inc/prices.php';
$u = require_admin();
$active = 'dash';
$db = db();
$userCount = (int)$db->query("SELECT COUNT(*) c FROM users WHERE is_admin=0")->fetch()['c'];
$txCount = (int)$db->query("SELECT COUNT(*) c FROM transactions")->fetch()['c'];
$pending = (int)$db->query("SELECT COUNT(*) c FROM transactions WHERE status='pending'")->fetch()['c'];
$prices = get_prices();
$tvl = 0.0;
foreach ($db->query("SELECT asset, SUM(amount) s FROM balances GROUP BY asset") as $r) {
    $p = $prices[$r['asset']]['usd'] ?? ($r['asset']==='USDT'?1:0);
    $tvl += (float)$r['s'] * $p;
}
$recent = $db->query("SELECT t.*, u.email FROM transactions t JOIN users u ON u.id=t.user_id ORDER BY t.id DESC LIMIT 10")->fetchAll();
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Overview</h1></div>
<div class="stat-grid">
  <div class="panel"><div class="muted" style="font-size:.85rem">Users</div><div style="font-size:2rem;font-weight:800"><?= $userCount ?></div></div>
  <div class="panel"><div class="muted" style="font-size:.85rem">Transactions</div><div style="font-size:2rem;font-weight:800"><?= $txCount ?></div></div>
  <div class="panel"><div class="muted" style="font-size:.85rem">Pending</div><div style="font-size:2rem;font-weight:800;color:#ffc107"><?= $pending ?></div></div>
  <div class="panel"><div class="muted" style="font-size:.85rem">Total balances value</div><div style="font-size:2rem;font-weight:800;color:var(--accent)"><?= money($tvl) ?></div></div>
</div>
<div class="panel">
  <h3>Latest transactions</h3>
  <?php if(!$recent): ?><div class="empty"><i class="bx bx-receipt"></i>No transactions.</div><?php else: ?>
  <table class="table">
    <thead><tr><th>User</th><th>Type</th><th>Amount</th><th>Status</th><th style="text-align:right">Date</th></tr></thead>
    <tbody>
    <?php foreach($recent as $t): ?>
      <tr><td><?= e($t['email']) ?></td>
        <td><span class="badge <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td>
        <td><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?></td>
        <td><span class="badge <?= e($t['status']) ?>"><?= ucfirst(e($t['status'])) ?></span></td>
        <td style="text-align:right;color:var(--muted)"><?= e(date('M j, H:i', strtotime($t['created_at']))) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
