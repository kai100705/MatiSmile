<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'MatiSmile') ?> | MatiSmile</title>
<link rel="icon" href="<?= asset('assets/logo.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?= $head ?? '' ?>
</head>
<body>
<header class="nav">
  <a class="brand" href="<?= url('home/index') ?>"><img src="<?= asset('assets/logo.svg') ?>" alt="" width="36" height="36"><span>MatiSmile</span></a>
  <nav aria-label="Main">
    <a href="<?= url('clinic/index') ?>"<?= active('clinic') ?>>Clinics</a>
    <?php if ($user): ?>
      <?php if ($user['role'] === 'user'): ?><a href="<?= url('appointment/index') ?>"<?= active('appointment') ?>>My appointments</a><?php endif; ?>
      <a href="<?= url('dashboard/index') ?>"<?= active('dashboard') ?>>Dashboard</a>
      <details class="menu">
        <summary><span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span><?= e(explode(' ', $user['name'])[0]) ?></summary>
        <div class="menu-list">
          <a href="<?= url('account/session') ?>">Session &amp; cookies</a>
          <a href="<?= url('apikey/index') ?>">API keys</a>
          <form method="post" action="<?= url('auth/logout') ?>"><?= csrf_field() ?><button type="submit">Log out</button></form>
        </div>
      </details>
    <?php else: ?>
      <a href="<?= url('auth/login') ?>"<?= active('auth') ?>>Log in</a>
      <a class="btn sm" href="<?= url('auth/register') ?>">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<?php if (!empty($adminNav)): ?>
<nav class="subnav" aria-label="Admin">
  <a href="<?= url('dashboard/index') ?>"<?= active('dashboard') ?>>Overview</a>
  <a href="<?= url('adminclinic/index') ?>"<?= active('adminclinic') ?>>Clinics</a>
  <a href="<?= url('adminappointment/index') ?>"<?= active('adminappointment') ?>>Appointments</a>
  <a href="<?= url('adminuser/index') ?>"<?= active('adminuser') ?>>Users</a>
  <a href="<?= url('adminpayment/index') ?>"<?= active('adminpayment') ?>>Payments</a>
  <a href="<?= url('adminactivity/index') ?>"<?= active('adminactivity') ?>>Activity log</a>
</nav>
<?php endif; ?>
<main>
<?php if ($flash): ?><div class="alert flash" role="status"><?= e($flash) ?></div><?php endif; ?>
<?= $content ?>
</main>
<footer class="foot">
  <span class="brand-mini"><img src="<?= asset('assets/logo.svg') ?>" alt="" width="22" height="22"> MatiSmile</span>
  <span>Dental clinics in Mati City, Davao Oriental</span>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
