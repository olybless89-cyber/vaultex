<?php
require_once __DIR__ . '/../../inc/auth.php';
$u = require_admin();
$active = 'users';
$q = trim($_GET['q'] ?? '');
if ($q!=='') { $st=db()->prepare("SELECT * FROM users WHERE is_admin=0 AND (email LIKE ? OR name LIKE ?) ORDER BY id DESC"); $st->execute(["%$q%","%$q%"]); }
else { $st=db()->query("SELECT * FROM users WHERE is_admin=0 ORDER BY id DESC"); }
$users=$st->fetchAll();
require __DIR__ . '/../../inc/admin_header.php';
?>
<div class="topbar"><h1>Users</h1></div>
<div class="panel">
  <form method="get" style="margin-bottom:1.2rem;display:flex;gap:8px;max-width:420px">
    <input class="input" name="q" value="<?= e($q) ?>" placeholder="Search name or email">
    <button class="btn btn-primary">Search</button>
  </form>
  <?php if(!$users): ?><div class="empty"><i class="bx bx-group"></i>No users found.</div><?php else: ?>
  <table class="table">
    <thead><tr><th>Name</th><th>Email</th><th>Status</th><th>Joined</th><th style="text-align:right">Manage</th></tr></thead>
    <tbody>
    <?php foreach($users as $usr): ?>
      <tr>
        <td><?= e($usr['name']) ?></td>
        <td><?= e($usr['email']) ?></td>
        <td><span class="badge <?= $usr['status']==='active'?'completed':'declined' ?>"><?= ucfirst(e($usr['status'])) ?></span></td>
        <td style="color:var(--muted)"><?= e(date('M j, Y', strtotime($usr['created_at']))) ?></td>
        <td style="text-align:right"><a class="btn btn-sm btn-ghost" href="/admin/user?id=<?= (int)$usr['id'] ?>">Manage</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../inc/app_footer.php'; ?>
