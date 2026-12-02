<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/prices.php';
$u = require_login();
$active = 'send';
$balances = get_balances((int)$u['id']);
$prices = get_prices();
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $asset = $_POST['asset'] ?? '';
    $amount = (float)($_POST['amount'] ?? 0);
    $address = trim($_POST['address'] ?? '');
    $network = trim($_POST['network'] ?? '');
    $passcode = preg_replace('/\D/', '', $_POST['passcode'] ?? '');
    if (!isset($GLOBALS['ASSETS'][$asset])) $err = 'Select a valid asset.';
    elseif ($amount <= 0) $err = 'Enter a valid amount.';
    elseif ($address === '') $err = 'Enter a recipient address.';
    elseif (!password_verify($passcode, (string)$u['passcode_hash'])) $err = 'Incorrect passcode.';
    elseif (($balances[$asset] ?? 0) < $amount) $err = 'Insufficient ' . $asset . ' balance.';
    else {
        adjust_balance((int)$u['id'], $asset, -$amount);
        $st = db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,address,network,status,note)
                             VALUES(?,?,?,?,?,?, 'pending','Outgoing transfer')");
        $st->execute([$u['id'], 'send', $asset, $amount, $address, $network]);
        flash('Transfer submitted and is pending confirmation. Track it in Activity.');
        redirect('/activity');
    }
}
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Send crypto</h1></div>
<div class="panel" style="max-width:560px">
  <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
  <p class="muted" style="margin-bottom:1.2rem">Choose the asset and recipient, review the amount, then confirm with your passcode.</p>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field">
      <label>Asset</label>
      <select class="input" name="asset" id="asset" onchange="updBal()">
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?>
          <option value="<?= $sym ?>" data-bal="<?= $balances[$sym]??0 ?>" data-net="<?= $m['name'] ?>"><?= $m['name'] ?> (<?= $sym ?>)</option>
        <?php endforeach; ?>
      </select>
      <div class="muted" style="font-size:.82rem;margin-top:.4rem" id="balhint"></div>
    </div>
    <div class="field"><label>Network</label><input class="input" name="network" id="network" placeholder="e.g. ERC20"></div>
    <div class="field"><label>Recipient address</label><input class="input" name="address" placeholder="Paste wallet address" required></div>
    <div class="field"><label>Amount</label><input class="input" type="number" step="any" min="0" name="amount" required></div>
    <div class="field">
      <label>Confirm with 6-digit passcode</label>
      <div class="passcode-grid"><?php for($i=0;$i<6;$i++): ?><input inputmode="numeric" maxlength="1"><?php endfor; ?></div>
      <input type="hidden" name="passcode" id="passcode-value">
    </div>
    <button class="btn btn-primary btn-block" type="submit"><i class="bx bx-up-arrow-alt"></i> Review &amp; send</button>
  </form>
</div>
<script>
function updBal(){var s=document.getElementById('asset'),o=s.options[s.selectedIndex];
  document.getElementById('balhint').textContent='Available: '+parseFloat(o.dataset.bal||0)+' '+s.value;
  document.getElementById('network').value=o.dataset.net;}
updBal();
</script>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
