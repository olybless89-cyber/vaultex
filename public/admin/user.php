<?php
require_once __DIR__ . '/../../inc/auth.php';
require_once __DIR__ . '/../../inc/prices.php';
$u = require_admin();
$active = 'users';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT * FROM users WHERE id=? AND is_admin=0"); $st->execute([$id]);
$usr = $st->fetch();
if (!$usr) { flash('User not found.'); redirect('/admin/users'); }
$err=null;
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $do=$_POST['do']??'';
  if($do==='credit'){
    $asset=$_POST['asset']??''; $amt=(float)($_POST['amount']??0); $mode=$_POST['mode']??'add';
    if(!isset($GLOBALS['ASSETS'][$asset])) $err='Invalid asset.';
    else{
      if($mode==='set') set_balance($id,$asset,$amt); else adjust_balance($id,$asset,$amt);
      db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,status,note) VALUES(?,?,?,?, 'completed',?)")
         ->execute([$id, $amt>=0?'deposit':'send', $asset, abs($amt), 'Adjusted by admin']);
      flash('Balance updated.'); redirect('/admin/user?id='.$id);
    }
  } elseif($do==='status'){
    $s=$_POST['status']==='active'?'active':'suspended';
    db()->prepare("UPDATE users SET status=? WHERE id=?")->execute([$s,$id]);
    flash('User '.$s.'.'); redirect('/admin/user?id='.$id);
  }
}
$balances = get_balances($id);
$prices = get_prices();
$tx = db()->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY id DESC LIMIT 30"); $tx->execute([$id]); $tx=$tx->fetchAll();
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1><?= e($usr['name']) ?></h1><a href="/admin/users" class="btn btn-sm btn-ghost"><i class="bx bx-arrow-back"></i> Back</a></div>
<?php if($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<div class="grid grid-2" style="align-items:start">
  <div class="panel">
    <h3>Profile</h3>
    <div class="field"><label>Email</label><div class="input"><?= e($usr['email']) ?></div></div>
    <div class="field"><label>Status</label><div class="input"><?= ucfirst(e($usr['status'])) ?></div></div>
    <form method="post" style="display:flex;gap:8px">
      <?= csrf_field() ?><input type="hidden" name="do" value="status">
      <input type="hidden" name="status" value="<?= $usr['status']==='active'?'suspended':'active' ?>">
      <button class="btn btn-sm <?= $usr['status']==='active'?'btn-ghost':'btn-primary' ?>"><?= $usr['status']==='active'?'Suspend user':'Reactivate user' ?></button>
    </form>
  </div>
  <div class="panel">
    <h3>Credit / debit balance</h3>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="do" value="credit">
      <div class="field"><label>Asset</label><select class="input" name="asset">
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?><option value="<?= $sym ?>"><?= $m['name'] ?> (<?= $sym ?>) — bal <?= rtrim(rtrim(number_format($balances[$sym]??0,8),'0'),'.')?:'0' ?></option><?php endforeach; ?>
      </select></div>
      <div class="field"><label>Amount (negative to debit)</label><input class="input" type="number" step="any" name="amount" required></div>
      <div class="field"><label>Mode</label><select class="input" name="mode"><option value="add">Add / subtract</option><option value="set">Set exact balance</option></select></div>
      <button class="btn btn-primary btn-block">Apply</button>
    </form>
  </div>
</div>
<div class="panel" style="margin-top:22px">
  <h3>Balances</h3>
  <table class="table"><thead><tr><th>Asset</th><th>Balance</th><th style="text-align:right">Value</th></tr></thead><tbody>
  <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): $amt=$balances[$sym]??0; $p=$prices[$sym]['usd']??($sym==='USDT'?1:0); ?>
    <tr><td><?= $m['name'] ?> (<?= $sym ?>)</td><td><?= rtrim(rtrim(number_format($amt,8),'0'),'.')?:'0' ?></td><td style="text-align:right"><?= money($amt*$p) ?></td></tr>
  <?php endforeach; ?></tbody></table>
</div>
<div class="panel" style="margin-top:22px">
  <h3>Recent transactions</h3>
  <?php if(!$tx): ?><div class="empty"><i class="bx bx-receipt"></i>None.</div><?php else: ?>
  <table class="table"><thead><tr><th>Type</th><th>Amount</th><th>Status</th><th style="text-align:right">Date</th></tr></thead><tbody>
  <?php foreach($tx as $t): ?><tr><td><span class="badge <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td>
    <td><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?></td>
    <td><span class="badge <?= e($t['status']) ?>"><?= ucfirst(e($t['status'])) ?></span></td>
    <td style="text-align:right;color:var(--muted)"><?= e(date('M j, H:i', strtotime($t['created_at']))) ?></td></tr><?php endforeach; ?>
  </tbody></table><?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
