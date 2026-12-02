<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/prices.php';
$u = require_login();
$active = 'sell';
$balances = get_balances((int)$u['id']);
$prices = get_prices();
$rate = ngn_rate();
$fee = (float)get_setting('sell_fee_pct', '1.5');
$err = null;
function price_usd($prices,$sym){ return $prices[$sym]['usd'] ?? ($sym==='USDT'?1.0:0.0); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $asset = $_POST['asset'] ?? '';
    $amount = (float)($_POST['amount'] ?? 0);
    $bank = trim($_POST['bank_name'] ?? '');
    $accno = trim($_POST['account_number'] ?? '');
    $accname = trim($_POST['account_name'] ?? '');
    $passcode = preg_replace('/\D/', '', $_POST['passcode'] ?? '');
    if (!isset($GLOBALS['ASSETS'][$asset])) $err = 'Select a valid asset.';
    elseif ($amount <= 0) $err = 'Enter a valid amount.';
    elseif ($bank === '' || $accno === '' || $accname === '') $err = 'Enter your bank name, account number and account name.';
    elseif (!preg_match('/^\d{10}$/', $accno)) $err = 'Account number should be 10 digits.';
    elseif (!password_verify($passcode, (string)$u['passcode_hash'])) $err = 'Incorrect passcode.';
    elseif (($balances[$asset] ?? 0) < $amount) $err = 'Insufficient ' . $asset . ' balance.';
    elseif (price_usd($prices, $asset) <= 0) $err = 'Live price for ' . $asset . ' is unavailable right now. Please try again shortly.';
    else {
        $usd = $amount * price_usd($prices, $asset);
        $ngn = $usd * $rate * (1 - $fee / 100);
        adjust_balance((int)$u['id'], $asset, -$amount);
        $st = db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,fiat_amount,fiat_currency,bank_name,account_number,account_name,status,note)
                             VALUES(?,?,?,?,?, 'NGN',?,?,?, 'pending','Sell to bank account')");
        $st->execute([$u['id'], 'sell', $asset, $amount, $ngn, $bank, $accno, $accname]);
        flash('Sell order submitted — ₦' . number_format($ngn, 2) . ' will be paid to your bank once confirmed. Track it in Activity.');
        redirect('/activity');
    }
}
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Sell crypto to bank</h1></div>
<div class="panel" style="max-width:560px">
  <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
  <p class="muted" style="margin-bottom:1.2rem">Sell a supported asset and receive a Naira payout to your bank account. Review the quoted amount before confirming. Current rate: $1 ≈ ₦<?= number_format($rate,0) ?> · fee <?= e((string)$fee) ?>%.</p>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field">
      <label>Asset to sell</label>
      <select class="input" name="asset" id="asset" onchange="quote()">
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?>
          <option value="<?= $sym ?>" data-bal="<?= $balances[$sym]??0 ?>" data-p="<?= price_usd($prices,$sym) ?>"><?= $m['name'] ?> (<?= $sym ?>) — bal <?= rtrim(rtrim(number_format($balances[$sym]??0,8),'0'),'.')?:'0' ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field"><label>Amount</label><input class="input" type="number" step="any" min="0" name="amount" id="amt" oninput="quote()" required></div>
    <div class="addr-box" style="font-family:inherit"><span>You receive</span><b id="ngn">₦0.00</b></div>
    <hr style="border:0;border-top:1px solid var(--line);margin:1.2rem 0">
    <div class="field"><label>Bank name</label><input class="input" name="bank_name" placeholder="e.g. Access Bank" required></div>
    <div class="field"><label>Account number</label><input class="input" name="account_number" inputmode="numeric" maxlength="10" placeholder="10-digit NUBAN" required></div>
    <div class="field"><label>Account name</label><input class="input" name="account_name" placeholder="Account holder name" required></div>
    <div class="field">
      <label>Confirm with 6-digit passcode</label>
      <div class="passcode-grid"><?php for($i=0;$i<6;$i++): ?><input inputmode="numeric" maxlength="1"><?php endfor; ?></div>
      <input type="hidden" name="passcode" id="passcode-value">
    </div>
    <button class="btn btn-primary btn-block" type="submit"><i class="bx bx-bank"></i> Submit sell order</button>
  </form>
</div>
<script>
var RATE=<?= json_encode($rate) ?>, FEE=<?= json_encode($fee) ?>;
function quote(){var s=document.getElementById('asset'),o=s.options[s.selectedIndex];
  var p=parseFloat(o.dataset.p||0),a=parseFloat(document.getElementById('amt').value||0);
  var ngn=a*p*RATE*(1-FEE/100);
  document.getElementById('ngn').textContent='₦'+ngn.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2});}
quote();
</script>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
