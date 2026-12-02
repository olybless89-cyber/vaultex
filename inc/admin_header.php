<?php
/** Admin shell. Expects $u (admin) and $active. */
$active = $active ?? '';
require __DIR__ . '/head.php';
$nav = [
  'dash'  => ['bx-grid-alt','Overview','/admin'],
  'users' => ['bx-group','Users','/admin/users'],
  'tx'    => ['bx-list-check','Transactions','/admin/transactions'],
  'cards' => ['bx-credit-card','Card requests','/admin/cards'],
  'addr'  => ['bx-qr','Deposit addresses','/admin/addresses'],
  'set'   => ['bx-slider','Settings','/admin/settings'],
];
?>
<div class="mobile-bar">
  <span class="brand" style="font-size:1rem"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?> Admin</span>
  <button class="nav-toggle" data-sidebar-toggle><i class="bx bx-menu"></i></button>
</div>
<div class="app-shell">
  <aside class="sidebar">
    <span class="brand"><img src="/assets/logo.svg" class="logo" alt=""><?= e(BRAND_NAME) ?> <span class="muted" style="font-size:.7rem">Admin</span></span>
    <ul class="side-nav" style="margin-top:1.6rem">
      <?php foreach($nav as $k=>$n): ?>
      <li><a href="<?= $n[2] ?>" class="<?= $active===$k?'active':'' ?>"><i class="bx <?= $n[0] ?>"></i> <?= $n[1] ?></a></li>
      <?php endforeach; ?>
      <li><a href="/dashboard"><i class="bx bx-wallet"></i> My wallet</a></li>
    </ul>
    <div class="side-foot"><a href="/logout" style="display:flex;align-items:center;gap:.8rem;padding:.75rem .9rem;color:var(--muted)"><i class="bx bx-log-out"></i> Sign out</a></div>
  </aside>
  <main class="main">
    <?php if ($f = flash()): ?><div class="alert alert-ok"><?= e($f) ?></div><?php endif; ?>
