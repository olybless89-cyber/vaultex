<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
$active = 'activity';
$filter = $_GET['type'] ?? 'all';
$types = ['all','send','receive','swap','sell','card','deposit','bot'];
if (!in_array($filter,$types,true)) $filter='all';
if ($filter==='all') { $st=db()->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY id DESC LIMIT 200"); $st->execute([$u['id']]); }
else { $st=db()->prepare("SELECT * FROM transactions WHERE user_id=? AND type=? ORDER BY id DESC LIMIT 200"); $st->execute([$u['id'],$filter]); }
$rows=$st->fetchAll();
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Activity</h1></div>
<div class="panel">
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:1.2rem">
    <?php foreach($types as $t): ?>
      <a href="/activity?type=<?= $t ?>" class="btn btn-sm <?= $filter===$t?'btn-primary':'btn-ghost' ?>"><?= ucfirst($t) ?></a>
    <?php endforeach; ?>
  </div>
  <?php if(!$rows): ?>
    <div class="empty"><i class="bx bx-receipt"></i>No transactions to show.</div>
  <?php else: ?>
  <table class="table">
    <thead><tr><th>Type</th><th>Details</th><th>Amount</th><th>Status</th><th style="text-align:right">Date</th></tr></thead>
    <tbody>
    <?php foreach($rows as $t): ?>
      <tr>
        <td><span class="badge <?= e($t['type']) ?>"><?= ucfirst(e($t['type'])) ?></span></td>
        <td>
          <?php if($t['type']==='swap'): ?><?= e($t['asset']) ?> → <?= e($t['to_asset']) ?>
          <?php elseif($t['type']==='send'): ?>To <?= e(substr((string)$t['address'],0,18)) ?>… <span class="muted">(<?= e($t['network']) ?>)</span>
          <?php elseif($t['type']==='sell'): ?>To <?= e($t['bank_name']) ?> · <?= e($t['account_number']) ?> <span class="accent">₦<?= number_format((float)$t['fiat_amount'],2) ?></span>
          <?php else: ?><?= e($t['note'] ?: ($GLOBALS['ASSETS'][$t['asset']]['name'] ?? $t['asset'])) ?><?php endif; ?>
        </td>
        <td>
          <?php if($t['type']==='swap'): ?><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?>
            <span class="muted">→ <?= rtrim(rtrim(number_format((float)$t['to_amount'],8),'0'),'.') ?> <?= e($t['to_asset']) ?></span>
          <?php else: ?><?= rtrim(rtrim(number_format((float)$t['amount'],8),'0'),'.') ?> <?= e($t['asset']) ?><?php endif; ?>
        </td>
        <td><span class="badge <?= e($t['status']) ?>"><?= ucfirst(e($t['status'])) ?></span></td>
        <td style="text-align:right;color:var(--muted)"><?= e(date('M j, Y H:i', strtotime($t['created_at']))) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
