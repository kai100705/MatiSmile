<?php $title = 'Admin dashboard'; ?>
<section class="page">
  <h1>Admin dashboard</h1>
  <p class="sub">Signed in as <?= e($user['name']) ?>.</p>
  <div class="stats">
    <?php foreach ($stats as $label => $n): ?><div class="stat"><b><?= $n ?></b><span><?= e($label) ?></span></div><?php endforeach; ?>
  </div>
  <div class="row"><a class="btn" href="<?= url('adminclinic/form') ?>">Add a clinic</a><a class="btn ghost" href="<?= url('adminappointment/index') ?>">Review appointments</a><a class="btn ghost" href="<?= url('apikey/index') ?>">API keys</a></div>
</section>
