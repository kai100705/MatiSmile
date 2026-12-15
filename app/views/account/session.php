<?php $title = 'Session & cookies'; ?>
<section class="page">
  <h1>Session &amp; cookies</h1>
  <p class="sub">How MatiSmile sets, stores and reads data with PHP sessions and cookies.</p>
  <div class="two">
    <div class="panel">
      <h2>1. Session (kept on the server)</h2>
      <p class="muted">PHP keeps this data on the server. The browser only holds a random ID in the <code>MATISMILE_SID</code> cookie.</p>
      <table class="kv"><?php foreach ($sessionInfo as $k => $v): ?><tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr><?php endforeach; ?></table>
    </div>
    <div class="panel">
      <h2>2. Set a cookie</h2>
      <p class="muted">Choose when you like to be booked. It is saved in the <code>ms_pref_time</code> cookie and read again on the booking page.</p>
      <form method="post" action="<?= url('account/preference') ?>">
        <?= csrf_field() ?>
        <label for="pref">Preferred time of day</label>
        <select id="pref" name="pref">
          <?php foreach (['any' => 'First available', 'morning' => 'Morning (before 12 PM)', 'afternoon' => 'Afternoon (12 PM onward)'] as $v => $l): ?>
          <option value="<?= $v ?>"<?= $pref === $v ? ' selected' : '' ?>><?= $l ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Save preference</button>
      </form>
      <h3>Read back</h3>
      <table class="kv">
        <tr><th>ms_pref_time</th><td><?= e($pref) ?></td></tr>
        <tr><th>ms_recent</th><td><?= $recent !== '' ? e($recent) . ' <span class="muted">(clinic IDs)</span>' : '<span class="muted">empty, view a clinic to fill it</span>' ?></td></tr>
        <tr><th>ms_remember</th><td><?= $remember ? 'Set (you chose "keep me logged in")' : '<span class="muted">Not set</span>' ?></td></tr>
      </table>
      <form method="post" action="<?= url('account/clear') ?>" data-confirm="Clear your saved preference and recently viewed clinics?"><?= csrf_field() ?><button class="btn ghost" type="submit">Clear saved cookies</button></form>
    </div>
  </div>
  <h2>3. Cookies this site uses</h2>
  <div class="tablewrap"><table>
    <tr><th>Cookie</th><th>Purpose</th><th>Lifetime</th><th>Flags</th><th>Now</th></tr>
    <?php foreach ($cookies as [$n, $purpose, $life, $flags]): ?>
    <tr><td><code><?= e($n) ?></code></td><td><?= e($purpose) ?></td><td><?= e($life) ?></td><td class="muted"><?= e($flags) ?></td><td><?= in_array($n, $present, true) ? '<span class="badge s-completed">Set</span>' : '<span class="muted">not set</span>' ?></td></tr>
    <?php endforeach; ?>
  </table></div>
</section>
