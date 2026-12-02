<?php
require_once __DIR__ . '/../inc/auth.php';
if (current_user()) redirect('/dashboard');
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    $passcode = preg_replace('/\D/', '', $_POST['passcode'] ?? '');
    if ($name === '' || $email === '' || $pass === '') $err = 'Please fill in all required fields.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Enter a valid email address.';
    elseif (strlen($pass) < 8) $err = 'Password must be at least 8 characters.';
    elseif ($pass !== $pass2) $err = 'Passwords do not match.';
    elseif (strlen($passcode) !== 6) $err = 'Set a 6-digit passcode.';
    else {
        try {
            $phrase = generate_recovery_phrase();
            $st = db()->prepare("INSERT INTO users(name,email,password_hash,passcode_hash,recovery_phrase) VALUES(?,?,?,?,?)");
            $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), password_hash($passcode, PASSWORD_DEFAULT), $phrase]);
            $uid = (int)db()->lastInsertId();
            ensure_balances($uid);
            login_user(['id' => $uid]);
            $_SESSION['show_phrase'] = 1;
            redirect('/backup');
        } catch (PDOException $e) {
            $err = (str_contains($e->getMessage(), 'UNIQUE')) ? 'An account with this email already exists.' : 'Could not create account. Try again.';
        }
    }
}
$page_title = 'Create account — ' . BRAND_NAME;
require __DIR__ . '/../inc/head.php';
?>
<div class="auth-wrap">
  <div class="glow"></div>
  <div class="auth-card">
    <a href="/" class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></a>
    <h1>Create your account</h1>
    <p class="sub">Register to receive, send and manage supported crypto.</p>
    <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <?= csrf_field() ?>
      <div class="field"><label>Full name</label><input class="input" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></div>
      <div class="field"><label>Email address</label><input class="input" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div>
      <div class="field"><label>Password</label><input class="input" type="password" name="password" minlength="8" required></div>
      <div class="field"><label>Confirm password</label><input class="input" type="password" name="password2" required></div>
      <div class="field">
        <label>Set a 6-digit passcode</label>
        <div class="passcode-grid">
          <?php for($i=0;$i<6;$i++): ?><input inputmode="numeric" maxlength="1"><?php endfor; ?>
        </div>
        <input type="hidden" name="passcode" id="passcode-value">
      </div>
      <button class="btn btn-primary btn-block" type="submit"><i class="bx bx-wallet"></i> Create account</button>
    </form>
    <p class="auth-foot">Already have an account? <a href="/login">Sign in</a></p>
  </div>
</div>
<script src="/js/app.js"></script>
</body></html>
