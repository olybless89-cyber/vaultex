<?php
require_once __DIR__ . '/../../inc/auth.php';
$u = require_admin();
$active = 'addr';
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $asset=$_POST['asset']??''; $net=trim($_POST['network']??''); $addr=trim($_POST['address']??'');
  if(isset($GLOBALS['ASSETS'][$asset])){
    db()->prepare("INSERT INTO deposit_addresses(asset,network,address) VALUES(?,?,?)
                   ON CONFLICT(asset) DO UPDATE SET network=excluded.network,address=excluded.address")
       ->execute([$asset,$net,$addr]);
    flash('Deposit address updated for '.$asset.'.');
  }
  redirect('/admin/addresses');
}
$rows=[]; foreach(db()->query("SELECT * FROM deposit_addresses") as $r) $rows[$r['asset']]=$r;
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Deposit addresses</h1></div>
<p class="muted" style="margin-bottom:1.2rem">Set the receiving address shown to users for each asset. Users see these on the Receive screen.</p>
<div class="grid grid-2" style="align-items:start">
<?php foreach($GLOBALS['ASSETS'] as $sym=>$m): $r=$rows[$sym]??['network'=>'','address'=>'']; ?>
  <div class="panel">
    <h3><?= $m['glyph'] ?> <?= $m['name'] ?> (<?= $sym ?>)</h3>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="asset" value="<?= $sym ?>">
      <div class="field"><label>Network</label><input class="input" name="network" value="<?= e($r['network']) ?>"></div>
      <div class="field"><label>Address</label><input class="input" name="address" value="<?= e($r['address']) ?>"></div>
      <button class="btn btn-primary btn-block">Save</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
