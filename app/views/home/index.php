<?php $title = 'Find a dentist in Mati City'; ?>
<section class="hero">
  <div>
    <p class="eyebrow">Mati City, Davao Oriental</p>
    <h1>Find and book a dentist in Mati City.</h1>
    <p class="lead">See dental clinics on the map, pick a service and a time, and pay your reservation fee online.</p>
    <div class="actions">
      <a class="btn" href="<?= url('clinic/index') ?>">Find clinics</a>
      <?php if ($user): ?>
        <a class="btn ghost" href="<?= url('dashboard/index') ?>">Go to dashboard</a>
      <?php else: ?>
        <a class="btn ghost" href="<?= url('auth/register') ?>">Create account</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-art"><img src="<?= asset('assets/logo.svg') ?>" alt="MatiSmile smiling tooth logo"></div>
</section>
<section class="steps">
  <h2>How it works</h2>
  <div class="points">
    <div><span class="num">1</span><h3>Locate clinics</h3><p>Find the clinics closest to you and get driving directions.</p></div>
    <div><span class="num">2</span><h3>Book a time</h3><p>Choose a service and an open slot. No calls or queues.</p></div>
    <div><span class="num">3</span><h3>Pay online</h3><p>Reserve your slot with GCash, Maya, or card.</p></div>
  </div>
</section>
