<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
$active = 'settings';
$err=null; $phrase=null;
if ($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $do=$_POST['do']??'';
  if($do==='password'){
    $cur=$_POST['current']??''; $new=$_POST['new']??''; $cf=$_POST['confirm']??'';
    if(!password_verify($cur,$u['password_hash'])) $err='Current password is incorrect.';
    elseif(strlen($new)<8) $err='New password must be at least 8 characters.';
    elseif($new!==$cf) $err='New passwords do not match.';
    else{ db()->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([password_hash($new,PASSWORD_DEFAULT),$u['id']]); flash('Password updated.'); redirect('/settings'); }
  } elseif($do==='passcode'){
    $pc=preg_replace('/\D/','',$_POST['passcode']??'');
    if(strlen($pc)!==6) $err='Passcode must be 6 digits.';
    else{ db()->prepare("UPDATE users SET passcode_hash=? WHERE id=?")->execute([password_hash($pc,PASSWORD_DEFAULT),$u['id']]); flash('Passcode updated.'); redirect('/settings'); }
  } elseif($do==='reveal'){
    $pc=preg_replace('/\D/','',$_POST['passcode']??'');
    if(!password_verify($pc,(string)$u['passcode_hash'])) $err='Incorrect passcode.';
    else $phrase=$u['recovery_phrase'];
  }
}
require __DIR__ . '/../inc/app_header.php';
?>
<div class="topbar"><h1>Settings</h1></div>
<?php if($err): ?><div class="alert alert-err" style="max-width:560px"><?= e($err) ?></div><?php endif; ?>
<div class="grid grid-2" style="align-items:start;max-width:980px">
  <div class="panel">
    <h3>Account</h3>
    <div class="field"><label>Name</label><div class="input"><?= e($u['name']) ?></div></div>
    <div class="field"><label>Email</label><div class="input"><?= e($u['email']) ?></div></div>
    <div class="field"><label>Member since</label><div class="input"><?= e(date('M j, Y', strtotime($u['created_at']))) ?></div></div>
  </div>

  <div class="panel">
    <h3>Change password</h3>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="do" value="password">
      <div class="field"><label>Current password</label><input class="input" type="password" name="current" required></div>
      <div class="field"><label>New password</label><input class="input" type="password" name="new" minlength="8" required></div>
      <div class="field"><label>Confirm new password</label><input class="input" type="password" name="confirm" required></div>
      <button class="btn btn-primary btn-block">Update password</button>
    </form>
  </div>

  <div class="panel">
    <h3>Reset passcode</h3>
    <form method="post">
      <?= csrf_field() ?><input type="hidden" name="do" value="passcode">
      <div class="field"><label>New 6-digit passcode</label>
        <div class="passcode-grid"><?php for($i=0;$i<6;$i++): ?><input inputmode="numeric" maxlength="1"><?php endfor; ?></div>
        <input type="hidden" name="passcode" id="passcode-value"></div>
      <button class="btn btn-primary btn-block">Update passcode</button>
    </form>
  </div>

  <div class="panel">
    <h3>Recovery phrase</h3>
    <?php if($phrase): ?>
      <div class="phrase-box"><?php foreach(explode(' ',$phrase) as $i=>$w): ?><span><b><?= $i+1 ?></b><?= e($w) ?></span><?php endforeach; ?></div>
      <div class="alert alert-err" style="font-size:.82rem"><i class="bx bx-shield-x"></i> Keep this private. Anyone with it can access your wallet.</div>
    <?php else: ?>
      <p class="muted" style="font-size:.9rem;margin-bottom:1rem">Enter your passcode to reveal your recovery phrase.</p>
      <form method="post">
        <?= csrf_field() ?><input type="hidden" name="do" value="reveal">
        <input class="input" name="passcode" placeholder="6-digit passcode" inputmode="numeric" maxlength="6" style="margin-bottom:1rem" required>
        <button class="btn btn-ghost btn-block">Reveal phrase</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../inc/app_footer.php'; ?>
