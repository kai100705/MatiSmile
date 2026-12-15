<?php $title = 'Log in'; ?>
<div class="card">
  <h1>Welcome back</h1>
  <p class="sub">Log in to book and manage your dental visits.</p>
  <?php if ($error): ?><div class="alert err" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('auth/login') ?>" novalidate>
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <label class="check"><input type="checkbox" name="remember" value="1"> Keep me logged in on this device for 30 days</label>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="alt">New here? <a href="<?= url('auth/register') ?>">Create an account</a></p>
</div>
