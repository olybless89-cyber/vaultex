<?php
/** Authenticated shell. Expects $u (current user) and $active (nav key). */
$active = $active ?? '';
require __DIR__ . '/head.php';
$nav = [
  'dashboard' => ['bx-grid-alt','Dashboard','/dashboard'],
  'send'      => ['bx-up-arrow-circle','Send','/send'],
  'receive'   => ['bx-down-arrow-circle','Receive','/receive'],
  'swap'      => ['bx-refresh','Swap','/swap'],
  'sell'      => ['bx-bank','Sell to bank','/sell'],
  'card'      => ['bx-credit-card','Cards','/card'],
  'activity'  => ['bx-list-ul','Activity','/activity'],
  'bots'      => ['bx-bot','Trading bots','/bots'],
  'settings'  => ['bx-cog','Settings','/settings'],
];
?>
<div class="mobile-bar">
  <a href="/dashboard" class="brand" style="font-size:1rem"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></a>
  <button class="nav-toggle" data-sidebar-toggle><i class="bx bx-menu"></i></button>
</div>
<div class="app-shell">
  <aside class="sidebar">
    <a href="/dashboard" class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?></a>
    <ul class="side-nav">
      <?php foreach($nav as $k=>$n): ?>
      <li><a href="<?= $n[2] ?>" class="<?= $active===$k?'active':'' ?>"><i class="bx <?= $n[0] ?>"></i> <?= $n[1] ?></a></li>
      <?php endforeach; ?>
      <?php if ((int)$u['is_admin']===1): ?>
      <li><a href="/admin"><i class="bx bx-shield-quarter"></i> Admin</a></li>
      <?php endif; ?>
    </ul>
    <div class="side-foot">
      <a href="/logout" class="side-nav" style="display:flex;align-items:center;gap:.8rem;padding:.75rem .9rem;color:var(--muted)"><i class="bx bx-log-out"></i> Sign out</a>
    </div>
  </aside>
  <main class="main">
    <?php if ($f = flash()): ?><div class="alert alert-ok"><?= e($f) ?></div><?php endif; ?>
