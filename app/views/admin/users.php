<?php $title = 'Users'; ?>
<section class="page">
  <h1>Users</h1>
  <?php if (!$rows): ?><p>No users have registered yet.</p><?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['phone']) ?></td><td><?= fdate($r['created_at']) ?></td>
      <td><form method="post" action="<?= url('adminuser/toggle') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><?= $r['is_active'] ? 'Active ' : 'Deactivated ' ?><button class="btn ghost sm" type="submit"><?= $r['is_active'] ? 'Deactivate' : 'Activate' ?></button></form></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
