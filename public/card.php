<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
$active = 'card';
$balances = get_balances((int)$u['id']);
$fee = (float)get_setting('card_fee_usdt', '5');
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $type = ($_POST['type'] ?? '') === 'physical' ? 'physical' : 'virtual';
    $currency = ($_POST['currency'] ?? '') === 'NGN' ? 'NGN' : 'USD';
    $holder = trim($_POST['holder'] ?? $u['name']);
    if ($holder === '') $err = 'Enter the card holder name.';
    elseif (($balances['USDT'] ?? 0) < $fee) $err = 'You need at least ' . $fee . ' USDT to cover the card issuance fee.';
    else {
        adjust_balance((int)$u['id'], 'USDT', -$fee);
        db()->prepare("INSERT INTO cards(user_id,type,currency,holder,status) VALUES(?,?,?,?, 'pending')")
           ->execute([$u['id'], $type, $currency, $holder]);
        db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,status,note) VALUES(?,?,?,?, 'completed',?)")
           ->execute([$u['id'], 'card', 'USDT', $fee, ucfirst($type) . ' ' . $currency . ' card issuance fee']);
        flash('Card request submitted. It will be issued once approved.');
        redirect('/card');
    }
}
$cards = db()->prepare("SELECT * FROM cards WHERE user_id=? ORDER BY id DESC");
$cards->execute([$u['id']]);
$cards = $cards->fetchAll();
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Cards</h1></div>
<?php if ($err): ?><div class="alert alert-err" style="max-width:720px"><?= e($err) ?></div><?php endif; ?>

<?php if ($cards): ?>
<div class="grid grid-2" style="align-items:start;margin-bottom:22px">
  <?php foreach($cards as $c): ?>
  <div class="panel" style="padding:0;overflow:hidden">
    <div style="background:linear-gradient(135deg,#0f3d2a,#061a12);border:1px solid rgba(var(--accent-rgb),.25);border-radius:16px;padding:22px;margin:18px;position:relative;min-height:180px">
      <div style="display:flex;justify-content:space-between;align-items:flex-start">
        <span style="font-weight:800;letter-spacing:.02em"><?= e(BRAND_NAME) ?></span>
        <span class="badge <?= $c['status']==='active'?'completed':($c['status']==='declined'?'declined':'pending') ?>"><?= ucfirst(e($c['status'])) ?></span>
      </div>
      <div style="margin-top:34px;font-family:monospace;font-size:1.25rem;letter-spacing:.12em">
        <?= $c['status']==='active' ? e($c['masked']) : '•••• •••• •••• ••••' ?>
      </div>
      <div style="display:flex;justify-content:space-between;margin-top:18px;font-size:.8rem;color:var(--muted-2)">
        <div><div class="muted" style="font-size:.68rem">CARD HOLDER</div><?= e(strtoupper($c['holder'])) ?></div>
        <div><div class="muted" style="font-size:.68rem">EXPIRES</div><?= $c['status']==='active' ? e($c['expiry']) : '••/••' ?></div>
        <div><div class="muted" style="font-size:.68rem">TYPE</div><?= strtoupper(e($c['type'])) ?> · <?= e($c['currency']) ?></div>
      </div>
      <i class="bx bxl-visa" style="position:absolute;bottom:16px;right:20px;font-size:2.2rem;color:#fff;opacity:.9"></i>
    </div>
    <div style="padding:0 18px 18px">
      <?php if($c['status']==='pending'): ?><p class="muted" style="font-size:.85rem"><i class="bx bx-time"></i> Awaiting issuance approval.</p>
      <?php elseif($c['status']==='declined'): ?><p class="down" style="font-size:.85rem"><i class="bx bx-x-circle"></i> Request declined. Issuance fee refunded.</p>
      <?php else: ?><p class="accent" style="font-size:.85rem"><i class="bx bx-check-circle"></i> Active · issued <?= e(date('M j, Y', strtotime($c['created_at']))) ?></p><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="panel" style="max-width:560px">
  <h3>Order a new card</h3>
  <p class="muted" style="font-size:.9rem;margin-bottom:1.2rem">Request a Vaultex card linked to your wallet. A one-time issuance fee of <?= e((string)$fee) ?> USDT applies and is debited from your USDT balance (available: <?= rtrim(rtrim(number_format($balances['USDT']??0,8),'0'),'.')?:'0' ?> USDT).</p>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field">
      <label>Card type</label>
      <div class="asset-select" style="grid-template-columns:1fr 1fr">
        <label class="asset-opt"><input type="radio" name="type" value="virtual" checked style="display:none"><div class="ic"><i class="bx bx-globe"></i></div><b>Virtual</b><small>Instant, online use</small></label>
        <label class="asset-opt"><input type="radio" name="type" value="physical" style="display:none"><div class="ic"><i class="bx bx-credit-card-front"></i></div><b>Physical</b><small>Delivered to you</small></label>
      </div>
    </div>
    <div class="field"><label>Card currency</label>
      <select class="input" name="currency"><option value="USD">USD</option><option value="NGN">NGN</option></select></div>
    <div class="field"><label>Card holder name</label><input class="input" name="holder" value="<?= e($u['name']) ?>" required></div>
    <button class="btn btn-primary btn-block"><i class="bx bx-credit-card"></i> Order card (<?= e((string)$fee) ?> USDT)</button>
  </form>
</div>
<script>
document.querySelectorAll('.asset-opt input').forEach(function(r){
  r.addEventListener('change',function(){document.querySelectorAll('.asset-opt').forEach(function(o){o.classList.remove('active')});
  if(r.checked)r.closest('.asset-opt').classList.add('active');});
});
var ck=document.querySelector('.asset-opt input:checked'); if(ck)ck.closest('.asset-opt').classList.add('active');
</script>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
