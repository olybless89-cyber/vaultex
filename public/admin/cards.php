<?php
require_once __DIR__ . '/../../inc/auth.php';
$u = require_admin();
$active = 'cards';
$fee = (float)get_setting('card_fee_usdt', '5');
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $cid=(int)($_POST['cid']??0); $act=$_POST['act']??'';
  $st=db()->prepare("SELECT * FROM cards WHERE id=?"); $st->execute([$cid]); $c=$st->fetch();
  if($c && $c['status']==='pending'){
    if($act==='approve'){
      $bin=['4','5']; $num=$bin[array_rand($bin)];
      for($i=0;$i<15;$i++) $num.=random_int(0,9);
      $masked=substr($num,0,4).' •••• •••• '.substr($num,-4);
      $expiry=str_pad((string)random_int(1,12),2,'0',STR_PAD_LEFT).'/'.(date('y')+4);
      db()->prepare("UPDATE cards SET status='active', masked=?, expiry=?, brand='Visa' WHERE id=?")->execute([$masked,$expiry,$cid]);
      flash('Card issued and activated.');
    } elseif($act==='decline'){
      adjust_balance((int)$c['user_id'],'USDT',$fee); // refund issuance fee
      db()->prepare("UPDATE cards SET status='declined' WHERE id=?")->execute([$cid]);
      db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,status,note) VALUES(?,?,?,?, 'completed','Card issuance fee refund')")
         ->execute([$c['user_id'],'deposit','USDT',$fee]);
      flash('Card request declined and fee refunded.');
    }
  }
  redirect('/admin/cards');
}
$filter=$_GET['status']??'pending';
if(!in_array($filter,['pending','active','declined','all'],true)) $filter='pending';
$sql="SELECT c.*, u.email FROM cards c JOIN users u ON u.id=c.user_id";
if($filter!=='all') $sql.=" WHERE c.status=".db()->quote($filter);
$sql.=" ORDER BY c.id DESC LIMIT 200";
$rows=db()->query($sql)->fetchAll();
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Card requests</h1></div>
<div class="panel">
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:1.2rem">
    <?php foreach(['pending','active','declined','all'] as $s): ?>
      <a href="/admin/cards?status=<?= $s ?>" class="btn btn-sm <?= $filter===$s?'btn-primary':'btn-ghost' ?>"><?= ucfirst($s) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if(!$rows): ?><div class="empty"><i class="bx bx-credit-card"></i>No card requests.</div><?php else: ?>
  <table class="table">
    <thead><tr><th>User</th><th>Type</th><th>Currency</th><th>Holder</th><th>Card</th><th>Status</th><th style="text-align:right">Action</th></tr></thead>
    <tbody>
    <?php foreach($rows as $c): ?>
      <tr>
        <td><?= e($c['email']) ?></td>
        <td><?= ucfirst(e($c['type'])) ?></td>
        <td><?= e($c['currency']) ?></td>
        <td><?= e($c['holder']) ?></td>
        <td style="font-family:monospace;font-size:.82rem"><?= $c['status']==='active'?e($c['masked']):'—' ?></td>
        <td><span class="badge <?= $c['status']==='active'?'completed':($c['status']==='declined'?'declined':'pending') ?>"><?= ucfirst(e($c['status'])) ?></span></td>
        <td style="text-align:right">
          <?php if($c['status']==='pending'): ?>
          <form method="post" style="display:inline-flex;gap:6px">
            <?= csrf_field() ?><input type="hidden" name="cid" value="<?= (int)$c['id'] ?>">
            <button name="act" value="approve" class="btn btn-sm btn-primary">Issue</button>
            <button name="act" value="decline" class="btn btn-sm btn-ghost">Decline</button>
          </form>
          <?php else: ?><span class="muted" style="font-size:.82rem"><?= e(date('M j, H:i', strtotime($c['created_at']))) ?></span><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
