<?php $title = 'Services'; ?>
<section class="page">
  <h1>Services at <?= e($clinic['name']) ?></h1>
  <p><a href="<?= url('adminclinic/index') ?>">Back to clinics</a></p>
  <?php if ($err): ?><div class="alert err" role="alert"><?= e($err) ?></div><?php endif; ?>
  <form method="post" action="<?= url('adminservice/index', ['clinic' => $cid]) ?>" class="grid2 wide">
    <?= csrf_field() ?><input type="hidden" name="clinic" value="<?= $cid ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div><label for="name">Service name</label><input id="name" name="name" value="<?= e($edit['name'] ?? '') ?>" required></div>
    <div><label for="price">Price (PHP)</label><input id="price" name="price" type="number" step="0.01" min="0" value="<?= e($edit['price'] ?? '') ?>" required></div>
    <div><label for="duration">Duration (minutes)</label><input id="duration" name="duration" type="number" min="15" step="15" value="<?= e($edit['duration_minutes'] ?? 30) ?>" required></div>
    <div><label>&nbsp;</label><button class="btn" type="submit"><?= $edit ? 'Save service' : 'Add service' ?></button></div>
  </form>
  <div class="tablewrap"><table>
    <tr><th>Service</th><th>Price</th><th>Duration</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= e($r['name']) ?></td><td><?= peso($r['price']) ?></td><td><?= (int)$r['duration_minutes'] ?> min</td>
      <td><a class="btn ghost sm" href="<?= url('adminservice/index', ['clinic' => $cid, 'edit' => $r['id']]) ?>">Edit</a>
        <form class="inline" method="post" action="<?= url('adminservice/delete') ?>" data-confirm="Delete this service?"><?= csrf_field() ?><input type="hidden" name="clinic" value="<?= $cid ?>"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn ghost sm" type="submit">Delete</button></form></td></tr>
    <?php endforeach; ?>
  </table></div>
</section>
