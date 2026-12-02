<?php
require_once __DIR__ . '/../../inc/auth.php';
$u=current_user();
if($u && (int)$u['is_admin']===1) redirect('/admin');
$err=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
  csrf_check();
  $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  $st=db()->prepare("SELECT * FROM users WHERE email=? AND is_admin=1"); $st->execute([$email]); $a=$st->fetch();
  if($a && password_verify($pass,$a['password_hash'])){ login_user($a); redirect('/admin'); }
  else $err='Invalid admin credentials.';
}
$page_title='Admin sign in — '.BRAND_NAME;
require __DIR__ . '/../../inc/head.php';
?>
<div class="auth-wrap"><div class="glow"></div>
  <div class="auth-card">
    <span class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></span>
    <h1>Admin access</h1><p class="sub">Restricted area.</p>
    <?php if($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="field"><label>Admin email</label><input class="input" type="email" name="email" required></div>
      <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
      <button class="btn btn-primary btn-block"><i class="bx bx-shield"></i> Sign in</button>
    </form>
  </div></div>
</body></html>
