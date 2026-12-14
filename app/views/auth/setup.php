<?php $title = 'Create admin'; ?>
<div class="card">
  <h1>Create admin</h1>
  <?php if ($msg): ?><div class="alert"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($exists): ?>
    <p>An admin already exists, so this page is locked.</p>
    <a class="btn" href="<?= url('auth/login') ?>">Go to log in</a>
  <?php else: ?>
    <form method="post" action="<?= url('auth/setup') ?>" novalidate>
      <?= csrf_field() ?>
      <label for="name">Name</label><input id="name" name="name" required>
      <label for="email">Email</label><input id="email" name="email" type="email" required>
      <label for="password">Password (8+ characters, letters and numbers)</label><input id="password" name="password" type="password" required>
      <button class="btn" type="submit">Create admin</button>
    </form>
  <?php endif; ?>
</div>
