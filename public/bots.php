<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
$active = 'bots';
$balances = get_balances((int)$u['id']);
$plans = [
  ['Starter Bot','Conservative strategy for everyday balances.','1.2','100'],
  ['Growth Bot','Balanced strategy across supported assets.','2.5','500'],
  ['Pro Bot','Active strategy for larger balances.','4.0','2000'],
];
$err=null;
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $amt=(float)($_POST['amount']??0); $plan=$_POST['plan']??'';
  if($amt<=0) $err='Enter a valid amount.';
  elseif(($balances['USDT']??0)<$amt) $err='Insufficient USDT balance to allocate.';
  else{
    adjust_balance((int)$u['id'],'USDT',-$amt);
    $st=db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,status,note) VALUES(?,?,?,?, 'pending',?)");
    $st->execute([$u['id'],'bot','USDT',$amt,$plan.' allocation']);
    flash('Allocated '.number_format($amt,2).' USDT to '.$plan.'. Review details in Activity.');
    redirect('/activity?type=bot');
  }
}
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Trading bots</h1></div>
<div class="alert alert-ok" style="max-width:720px"><i class="bx bx-info-circle"></i> Trading bots are an optional service, separate from your everyday wallet. Review the plan details before allocating funds.</div>
<?php if($err): ?><div class="alert alert-err" style="max-width:720px"><?= e($err) ?></div><?php endif; ?>
<div class="grid grid-3">
  <?php foreach($plans as $p): ?>
  <div class="panel">
    <div class="ci" style="width:46px;height:46px;border-radius:12px;display:grid;place-items:center;font-size:1.4rem;background:rgba(var(--accent-rgb),.1);color:var(--accent);margin-bottom:1rem"><i class="bx bx-bot"></i></div>
    <h3><?= e($p[0]) ?></h3>
    <p class="muted" style="font-size:.92rem;margin:.4rem 0 1rem"><?= e($p[1]) ?></p>
    <div style="font-size:1.6rem;font-weight:800;color:var(--accent)"><?= $p[2] ?>%<span class="muted" style="font-size:.8rem;font-weight:500"> / day target</span></div>
    <div class="muted" style="font-size:.82rem;margin-bottom:1rem">Minimum <?= $p[3] ?> USDT</div>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="plan" value="<?= e($p[0]) ?>">
      <div class="field"><input class="input" type="number" step="any" min="<?= $p[3] ?>" name="amount" placeholder="Amount in USDT"></div>
      <button class="btn btn-primary btn-block">Allocate</button>
    </form>
  </div>
  <?php endforeach; ?>
</div>
<p class="muted" style="margin-top:1rem;font-size:.82rem">Targets are illustrative and not guaranteed. Allocations are held separately from your spendable balance.</p>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
