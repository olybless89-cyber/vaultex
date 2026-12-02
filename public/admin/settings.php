<?php
require_once __DIR__ . '/../../inc/auth.php';
$u = require_admin();
$active = 'set';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $rate = (float)($_POST['ngn_rate'] ?? 0);
  $cardFee = (float)($_POST['card_fee_usdt'] ?? 0);
  $sellFee = (float)($_POST['sell_fee_pct'] ?? 0);
  if ($rate>0) set_setting('ngn_rate', (string)$rate);
  set_setting('card_fee_usdt', (string)max(0,$cardFee));
  set_setting('sell_fee_pct', (string)max(0,$sellFee));
  flash('Settings saved.');
  redirect('/admin/settings');
}
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Settings</h1></div>
<div class="panel" style="max-width:520px">
  <h3>Rates &amp; fees</h3>
  <p class="muted" style="font-size:.9rem;margin-bottom:1.2rem">Used for crypto-to-bank sell payouts and card issuance.</p>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label>USD → NGN rate (₦ per $1)</label><input class="input" type="number" step="any" name="ngn_rate" value="<?= e(get_setting('ngn_rate','1600')) ?>"></div>
    <div class="field"><label>Sell fee (%)</label><input class="input" type="number" step="any" name="sell_fee_pct" value="<?= e(get_setting('sell_fee_pct','1.5')) ?>"></div>
    <div class="field"><label>Card issuance fee (USDT)</label><input class="input" type="number" step="any" name="card_fee_usdt" value="<?= e(get_setting('card_fee_usdt','5')) ?>"></div>
    <button class="btn btn-primary btn-block">Save settings</button>
  </form>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
