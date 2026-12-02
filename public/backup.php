<?php
require_once __DIR__ . '/../inc/auth.php';
$u = require_login();
if (empty($_SESSION['show_phrase'])) redirect('/dashboard');
$words = explode(' ', (string)$u['recovery_phrase']);
$page_title = 'Backup recovery phrase — ' . BRAND_NAME;
require __DIR__ . '/../inc/head.php';
?>
<div class="auth-wrap">
  <div class="glow"></div>
  <div class="auth-card">
    <a href="/" class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></a>
    <h1>Back up your recovery phrase</h1>
    <p class="sub">Write these 12 words down and store them privately. They are shown only once.</p>
    <div class="phrase-box">
      <?php foreach($words as $i=>$w): ?><span><b><?= $i+1 ?></b><?= e($w) ?></span><?php endforeach; ?>
    </div>
    <button class="btn btn-ghost btn-block" data-copy="<?= e($u['recovery_phrase']) ?>" style="margin-bottom:1rem"><i class="bx bx-copy"></i> Copy phrase</button>
    <div class="alert alert-err" style="font-size:.82rem"><i class="bx bx-shield-x"></i> Never share your recovery phrase. Anyone with these words can access your wallet.</div>
    <form method="post" action="/backup-done">
      <?= csrf_field() ?>
      <label style="display:flex;gap:.6rem;align-items:flex-start;margin:1rem 0;color:var(--muted-2);font-size:.9rem">
        <input type="checkbox" name="confirm" required style="margin-top:.2rem"> I have safely stored my recovery phrase.
      </label>
      <button class="btn btn-primary btn-block" type="submit">Continue to wallet <i class="bx bx-right-arrow-alt"></i></button>
    </form>
  </div>
</div>
<script src="/js/app.js"></script>
</body></html>
