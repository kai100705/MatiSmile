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

  <h2>Dental clinics and services</h2>
  <p class="sub">Browse clinics and the services they offer.</p>
  <?php if (!$clinics): ?>
    <div class="empty"><p>No dental clinics have been added yet. Please check back soon.</p></div>
  <?php else: ?>
    <div class="dashboard-clinics">
      <?php foreach ($clinics as $clinic): ?>
        <a class="dashboard-clinic panel" href="<?= url('clinic/show', ['id' => $clinic['id']]) ?>">
          <?php if (!empty($clinic['photo'])): ?>
            <img class="dashboard-clinic-photo" src="<?= e(asset($clinic['photo'])) ?>" alt="">
          <?php else: ?>
            <div class="dashboard-clinic-photo clinic-photo-placeholder" aria-hidden="true">MatiSmile Clinic</div>
          <?php endif; ?>
          <div class="dashboard-clinic-info">
            <h3><?= e($clinic['name']) ?></h3>
            <p class="muted"><?= e($clinic['address']) ?></p>
            <span class="clinic-card-link">View clinic, services &amp; location</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
