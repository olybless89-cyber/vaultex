<?php
require_once __DIR__ . '/../inc/auth.php';
if (current_user()) redirect('/dashboard');
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $st = db()->prepare("SELECT * FROM users WHERE email=?");
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        if ($u['status'] !== 'active') $err = 'Your account is not active. Contact support.';
        else { login_user($u); redirect($u['is_admin'] ? '/admin' : '/dashboard'); }
    } else $err = 'Invalid email or password.';
}
$page_title = 'Sign in — ' . BRAND_NAME;
require __DIR__ . '/../inc/head.php';
?>
<div class="auth-wrap">
  <div class="glow"></div>
  <div class="auth-card">
    <a href="/" class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></a>
    <h1>Welcome back</h1>
    <p class="sub">Sign in to access your wallet.</p>
    <?php if (isset($_GET['suspended'])): ?><div class="alert alert-err">Your session ended. Please sign in again.</div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="field"><label>Email address</label><input class="input" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div>
      <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
      <div style="text-align:right;margin-bottom:1rem"><a href="#" class="muted" style="font-size:.85rem">Forgot password?</a></div>
      <button class="btn btn-primary btn-block" type="submit"><i class="bx bx-log-in"></i> Sign in</button>
    </form>
    <p class="auth-foot">New here? <a href="/register">Create an account</a></p>
  </div>
</div>
<script src="/js/app.js"></script>
</body></html>
