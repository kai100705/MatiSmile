<?php $title = 'Create account'; ?>
<div class="card">
  <h1>Create account</h1>
  <p class="sub">It takes a minute. You can book right after.</p>
  <?php foreach ($errors as $err): ?><div class="alert err" role="alert"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" action="<?= url('auth/register') ?>" novalidate>
    <?= csrf_field() ?>
    <label for="name">Full name</label>
    <input id="name" name="name" value="<?= e($v['name']) ?>" autocomplete="name" required>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($v['email']) ?>" autocomplete="email" required>
    <label for="phone">Phone (optional)</label>
    <input id="phone" name="phone" type="tel" value="<?= e($v['phone']) ?>" autocomplete="tel">
    <label for="password">Password (8+ characters, letters and numbers)</label>
    <input id="password" name="password" type="password" autocomplete="new-password" required>
    <label for="confirm">Confirm password</label>
    <input id="confirm" name="confirm" type="password" autocomplete="new-password" required>
    <button class="btn" type="submit">Create account</button>
  </form>
  <p class="alt">Already registered? <a href="<?= url('auth/login') ?>">Log in</a></p>
</div>
