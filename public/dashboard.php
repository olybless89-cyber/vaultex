<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/prices.php';
$u = require_login();
$active = 'dashboard';
$balances = get_balances((int)$u['id']);
$prices = get_prices();
$total = portfolio_value($balances, $prices);
$recent = db()->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY id DESC LIMIT 6");
$recent->execute([$u['id']]);
$recent = $recent->fetchAll();
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar">
  <h1>Dashboard</h1>
  <div class="u"><span class="muted"><?= e($u['name']) ?></span><div class="avatar"><?= strtoupper(substr($u['name'],0,1)) ?></div></div>
</div>

<div class="balance-hero">
  <div class="lbl">Total portfolio value</div>
  <div class="big"><?= money($total) ?></div>
  <div class="muted" style="font-size:.85rem">Valued at current market prices</div>
  <div class="quick">
    <a href="/send" class="btn btn-primary btn-sm"><i class="bx bx-up-arrow-alt"></i> Send</a>
    <a href="/receive" class="btn btn-sm"><i class="bx bx-down-arrow-alt"></i> Receive</a>
    <a href="/swap" class="btn btn-sm"><i class="bx bx-refresh"></i> Swap</a>
    <a href="/sell" class="btn btn-sm"><i class="bx bx-bank"></i> Sell to bank</a>
    <a href="/card" class="btn btn-sm"><i class="bx bx-credit-card"></i> Cards</a>
    <a href="/activity" class="btn btn-sm"><i class="bx bx-list-ul"></i> Activity</a>
  </div>
</div>

<div class="panel" style="margin-bottom:22px">
  <h3>Your assets</h3>
  <table class="table">
    <thead><tr><th>Asset</th><th>Balance</th><th>Price</th><th>24h</th><th style="text-align:right">Value</th></tr></thead>
    <tbody>
    <?php foreach($GLOBALS['ASSETS'] as $sym=>$m):
      $amt=$balances[$sym]??0; $p=$prices[$sym]['usd']??($sym==='USDT'?1:0); $up=(($prices[$sym]['change']??0)>=0); ?>
      <tr>
        <td><div style="display:flex;align-items:center;gap:10px">
          <div style="width:34px;height:34px;border-radius:50%;background:var(--panel-3);display:grid;place-items:center;color:var(--accent);font-weight:700"><?= $m['glyph'] ?></div>
          <div><b><?= $m['name'] ?></b><small style="display:block;color:var(--muted)"><?= $sym ?></small></div></div></td>
        <td><?= rtrim(rtrim(number_format($amt,8),'0'),'.') ?: '0' ?> <?= $sym ?></td>
        <td data-price="<?= $sym ?>"><?= isset($prices[$sym])?'$'.number_format($p,$p<1?4:2):'—' ?></td>
        <td class="<?= $up?'up':'down' ?>" data-change="<?= $sym ?>"><?= isset($prices[$sym])?(($up?'+':'').number_format($prices[$sym]['change'],2).'%'):'—' ?></td>
        <td style="text-align:right"><?= money($amt*$p) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="panel">
  <h3>Recent activity</h3>
  <?php if(!$recent): ?>
    <div class="empty"><i class="bx bx-receipt"></i>No transactions yet. Your transfers will appear here.</div>
  <?php else: ?>
  <table class="table">
    <thead><tr><th>Type</th><th>Asset</th><th>Amount</th><th>Status</th><th style="text-align:right">Date</th></tr></thead>
    <tbody>
    <?php foreach($recent as $t): ?>
      <tr>
        <td><span class="badge <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td>
        <td><?= e($t['asset']) ?><?= $t['type']==='swap'&&$t['to_asset']?' → '.e($t['to_asset']):'' ?></td>
        <td><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?></td>
        <td><span class="badge <?= e($t['status']) ?>"><?= ucfirst(e($t['status'])) ?></span></td>
        <td style="text-align:right;color:var(--muted)"><?= e(date('M j, H:i', strtotime($t['created_at']))) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
