<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
$active = 'receive';
$sel = $_GET['asset'] ?? 'BTC';
if (!isset($GLOBALS['ASSETS'][$sel])) $sel = 'BTC';
$row = db()->prepare("SELECT * FROM deposit_addresses WHERE asset=?");
$row->execute([$sel]);
$addr = $row->fetch();
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Receive crypto</h1></div>
<div class="panel" style="max-width:600px">
  <p class="muted" style="margin-bottom:1rem">Choose a supported asset and network, then use the receiving details below. Always confirm the network before making a deposit.</p>
  <div class="asset-select">
    <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?>
      <a href="/receive?asset=<?= $sym ?>" class="asset-opt <?= $sym===$sel?'active':'' ?>">
        <div class="ic"><?= $m['glyph'] ?></div><b><?= $sym ?></b><small><?= $m['name'] ?></small></a>
    <?php endforeach; ?>
  </div>
  <div class="field"><label>Network</label><div class="input"><?= e($addr['network'] ?? $GLOBALS['ASSETS'][$sel]['name']) ?></div></div>
  <div class="field">
    <label>Your <?= e($sel) ?> deposit address</label>
    <div class="addr-box"><span><?= e($addr['address'] ?? 'Unavailable') ?></span>
      <button class="btn btn-sm" data-copy="<?= e($addr['address'] ?? '') ?>"><i class="bx bx-copy"></i> Copy</button></div>
  </div>
  <div style="text-align:center;margin:1.2rem 0">
    <img alt="QR" style="width:160px;height:160px;border-radius:12px;background:#fff;padding:8px"
      src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=<?= urlencode($addr['address'] ?? '') ?>">
  </div>
  <div class="alert alert-ok" style="font-size:.84rem"><i class="bx bx-info-circle"></i> Send only <?= e($sel) ?> over the <?= e($addr['network'] ?? '') ?> network to this address. Deposits on the wrong network may be lost.</div>
</div>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
