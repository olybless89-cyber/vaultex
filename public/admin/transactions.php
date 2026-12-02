<?php
require_once __DIR__ . '/../../inc/auth.php';
$u = require_admin();
$active = 'tx';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $tid=(int)($_POST['tid']??0); $act=$_POST['act']??'';
  $st=db()->prepare("SELECT * FROM transactions WHERE id=?"); $st->execute([$tid]); $t=$st->fetch();
  if($t && $t['status']==='pending'){
    if($act==='approve'){ db()->prepare("UPDATE transactions SET status='completed' WHERE id=?")->execute([$tid]); flash('Transaction approved.'); }
    elseif($act==='decline'){
      // refund the debited amount for send/bot/sell
      if(in_array($t['type'],['send','bot','sell'],true)) adjust_balance((int)$t['user_id'],$t['asset'],(float)$t['amount']);
      db()->prepare("UPDATE transactions SET status='declined' WHERE id=?")->execute([$tid]);
      flash('Transaction declined and refunded.');
    }
  }
  redirect('/admin/transactions');
}
$filter=$_GET['status']??'pending';
if(!in_array($filter,['pending','completed','declined','all'],true)) $filter='pending';
$sql="SELECT t.*, u.email FROM transactions t JOIN users u ON u.id=t.user_id";
if($filter!=='all') $sql.=" WHERE t.status=".db()->quote($filter);
$sql.=" ORDER BY t.id DESC LIMIT 200";
$rows=db()->query($sql)->fetchAll();
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Transactions</h1></div>
<div class="panel">
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:1.2rem">
    <?php foreach(['pending','completed','declined','all'] as $s): ?>
      <a href="/admin/transactions?status=<?= $s ?>" class="btn btn-sm <?= $filter===$s?'btn-primary':'btn-ghost' ?>"><?= ucfirst($s) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if(!$rows): ?><div class="empty"><i class="bx bx-check-circle"></i>Nothing here.</div><?php else: ?>
  <table class="table">
    <thead><tr><th>User</th><th>Type</th><th>Details</th><th>Amount</th><th>Status</th><th style="text-align:right">Action</th></tr></thead>
    <tbody>
    <?php foreach($rows as $t): ?>
      <tr>
        <td><?= e($t['email']) ?></td>
        <td><span class="badge <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td>
        <td style="max-width:260px;word-break:break-all;color:var(--muted);font-size:.85rem">
          <?php if($t['type']==='send'): ?><?= e($t['address']).' ('.e($t['network']).')' ?>
          <?php elseif($t['type']==='sell'): ?><b class="accent">₦<?= number_format((float)$t['fiat_amount'],2) ?></b> → <?= e($t['bank_name']) ?> · <?= e($t['account_number']) ?> · <?= e($t['account_name']) ?>
          <?php elseif($t['type']==='swap'): ?><?= e($t['note']) ?> → <?= e($t['to_asset']) ?>
          <?php else: ?><?= e($t['note']) ?><?php endif; ?></td>
        <td><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?></td>
        <td><span class="badge <?= e($t['status']) ?>"><?= ucfirst(e($t['status'])) ?></span></td>
        <td style="text-align:right">
          <?php if($t['status']==='pending'): ?>
          <form method="post" style="display:inline-flex;gap:6px">
            <?= csrf_field() ?><input type="hidden" name="tid" value="<?= (int)$t['id'] ?>">
            <button name="act" value="approve" class="btn btn-sm btn-primary">Approve</button>
            <button name="act" value="decline" class="btn btn-sm btn-ghost">Decline</button>
          </form>
          <?php else: ?><span class="muted" style="font-size:.82rem"><?= e(date('M j, H:i', strtotime($t['created_at']))) ?></span><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
