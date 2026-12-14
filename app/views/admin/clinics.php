<?php $title = 'Manage clinics'; ?>
<section class="page">
  <h1>Clinics</h1>
  <p><a class="btn sm" href="<?= url('adminclinic/form') ?>">Add clinic</a></p>
  <?php if (!$rows): ?><p>No clinics yet. Add your first clinic.</p><?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>Name</th><th>Address</th><th>Hours</th><th>Services</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['name']) ?></td><td><?= e($r['address']) ?></td>
      <td><?= ftime($r['opening_time']) ?> to <?= ftime($r['closing_time']) ?></td>
      <td><?= (int)$r['svc'] ?></td>
      <td><a class="btn ghost sm" href="<?= url('adminclinic/form', ['id' => $r['id']]) ?>">Edit</a>
        <a class="btn ghost sm" href="<?= url('adminservice/index', ['clinic' => $r['id']]) ?>">Services</a>
        <form class="inline" method="post" action="<?= url('adminclinic/delete') ?>" data-confirm="Delete this clinic and its appointments?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn ghost sm" type="submit">Delete</button></form></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
