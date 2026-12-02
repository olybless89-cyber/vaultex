<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/prices.php';
$u = require_login();
$active = 'swap';
$balances = get_balances((int)$u['id']);
$prices = get_prices();
$err = null;
function price_of($prices,$sym){ return $prices[$sym]['usd'] ?? ($sym==='USDT'?1.0:0.0); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $from = $_POST['from'] ?? ''; $to = $_POST['to'] ?? '';
    $amount = (float)($_POST['amount'] ?? 0);
    if (!isset($GLOBALS['ASSETS'][$from]) || !isset($GLOBALS['ASSETS'][$to])) $err='Select valid assets.';
    elseif ($from===$to) $err='Choose two different assets.';
    elseif ($amount<=0) $err='Enter a valid amount.';
    elseif (($balances[$from]??0) < $amount) $err='Insufficient '.$from.' balance.';
    else {
        $pf=price_of($prices,$from); $pt=price_of($prices,$to);
        if($pf<=0||$pt<=0){ $err='Rate unavailable for this pair right now.'; }
        else{
            $fee=0.005; $received=($amount*$pf/$pt)*(1-$fee);
            adjust_balance((int)$u['id'],$from,-$amount);
            adjust_balance((int)$u['id'],$to,$received);
            $st=db()->prepare("INSERT INTO transactions(user_id,type,asset,amount,to_asset,to_amount,status,note)
                               VALUES(?,?,?,?,?,?, 'completed','Asset swap (0.5% fee)')");
            $st->execute([$u['id'],'swap',$from,$amount,$to,$received]);
            flash('Swapped '.rtrim(rtrim(number_format($amount,8),'0'),'.').' '.$from.' → '.rtrim(rtrim(number_format($received,8),'0'),'.').' '.$to.'.');
            redirect('/activity');
        }
    }
}
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Swap assets</h1></div>
<div class="panel" style="max-width:520px">
  <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
  <p class="muted" style="margin-bottom:1.2rem">Exchange supported assets within your wallet. Review the quoted rate before confirming. A 0.5% fee applies.</p>
  <form method="post" id="swapf">
    <?= csrf_field() ?>
    <div class="field"><label>From</label>
      <select class="input" name="from" id="from">
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?><option value="<?= $sym ?>" data-bal="<?= $balances[$sym]??0 ?>" data-p="<?= price_of($prices,$sym) ?>"><?= $m['name'] ?> (<?= $sym ?>) — <?= rtrim(rtrim(number_format($balances[$sym]??0,8),'0'),'.')?:'0' ?></option><?php endforeach; ?>
      </select></div>
    <div class="field"><label>Amount</label><input class="input" type="number" step="any" min="0" name="amount" id="amt" oninput="quote()" required></div>
    <div class="field"><label>To</label>
      <select class="input" name="to" id="to">
        <?php foreach($GLOBALS['ASSETS'] as $sym=>$m): ?><option value="<?= $sym ?>" data-p="<?= price_of($prices,$sym) ?>" <?= $sym==='USDT'?'selected':'' ?>><?= $m['name'] ?> (<?= $sym ?>)</option><?php endforeach; ?>
      </select></div>
    <div class="addr-box" style="font-family:inherit"><span>You receive</span><b id="rcv">—</b></div>
    <button class="btn btn-primary btn-block" type="submit" style="margin-top:1rem"><i class="bx bx-refresh"></i> Confirm swap</button>
  </form>
</div>
<script>
function quote(){var f=document.getElementById('from'),t=document.getElementById('to'),a=parseFloat(document.getElementById('amt').value||0);
  var pf=parseFloat(f.options[f.selectedIndex].dataset.p||0),pt=parseFloat(t.options[t.selectedIndex].dataset.p||0);
  var out=(pf>0&&pt>0&&a>0)?(a*pf/pt*0.995):0;
  document.getElementById('rcv').textContent=out?out.toFixed(6)+' '+t.value:'—';}
['from','to','amt'].forEach(id=>document.getElementById(id).addEventListener('change',quote));quote();
</script>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
