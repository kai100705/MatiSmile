<?php $title = 'My dashboard'; ?>
<section class="page">
  <h1>Hello, <?= e($user['name']) ?></h1>
  <p class="sub">Here is what is coming up.</p>
  <h2>Upcoming visits</h2>
  <?php if (!$next): ?>
    <div class="empty"><p>No upcoming appointments. Find a clinic and book a time that works for you.</p></div>
  <?php else: ?>
    <div class="visits"><?php foreach ($next as $n): ?>
      <div class="visit"><div class="date"><b><?= date('j', strtotime($n['appointment_date'])) ?></b><span><?= date('M', strtotime($n['appointment_date'])) ?></span></div>
        <div><b><?= e($n['service']) ?></b><br><span class="muted"><?= e($n['clinic']) ?> &middot; <?= ftime($n['appointment_time']) ?></span></div><?= badge($n['status']) ?></div>
    <?php endforeach; ?></div>
  <?php endif; ?>
  <div class="row"><a class="btn" href="<?= url('clinic/index') ?>">Find a clinic</a><a class="btn ghost" href="<?= url('appointment/index') ?>">All appointments</a></div>
</section>
