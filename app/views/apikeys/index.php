<?php
$title = 'API keys';
$base = (Cookie::isHttps() ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/api.php';
$isAdmin = $user['role'] === 'admin';
?>
<section class="page">
  <h1>API keys</h1>
  <p class="sub">Use a key to call the MatiSmile REST API from your own app or script. Keys act as you: <?= $isAdmin ? 'admin keys can create, update and delete clinics and services.' : 'patient keys can read clinics and manage your own appointments.' ?></p>

  <?php if ($newKey): ?>
  <div class="alert ok" role="status">
    <b>Copy your new key now. It will not be shown again.</b>
    <code class="keybox"><?= e($newKey) ?></code>
  </div>
  <?php endif; ?>

  <div class="two">
    <div class="panel">
      <h2>Create a key</h2>
      <form method="post" action="<?= url('apikey/create') ?>">
        <?= csrf_field() ?>
        <label for="label">Name</label>
        <input id="label" name="label" maxlength="80" placeholder="Example: my test script" required>
        <button class="btn" type="submit">Create key</button>
      </form>
    </div>
    <div class="panel">
      <h2>Your keys</h2>
      <?php if (!$keys): ?><p class="muted">No keys yet.</p><?php else: ?>
      <div class="tablewrap"><table>
        <tr><th>Name</th><th>Key</th><th>Last used</th><th></th></tr>
        <?php foreach ($keys as $k): ?>
        <tr><td><?= e($k['label']) ?></td><td><code><?= e($k['key_prefix']) ?>...</code></td>
          <td class="muted"><?= $k['last_used_at'] ? fdate($k['last_used_at']) : 'Never' ?></td>
          <td><?php if ($k['revoked']): ?><?= badge('cancelled') ?><?php else: ?>
            <form class="inline" method="post" action="<?= url('apikey/revoke') ?>" data-confirm="Revoke this key? Apps using it will stop working."><?= csrf_field() ?><input type="hidden" name="id" value="<?= $k['id'] ?>"><button class="btn ghost sm" type="submit">Revoke</button></form>
          <?php endif; ?></td></tr>
        <?php endforeach; ?>
      </table></div>
      <?php endif; ?>
    </div>
  </div>

  <h2>How to use the API</h2>
  <p>Send the key in the <code>X-API-Key</code> header. Requests and responses are JSON. Each key may make <?= (int)API_RATE_LIMIT ?> requests per minute.</p>
  <div class="tablewrap"><table class="endpoints">
    <tr><th>Method</th><th>Endpoint</th><th>What it does</th><th>Who</th></tr>
    <tr><td><b>GET</b></td><td><code>/clinics</code>, <code>/clinics/{id}</code></td><td>Read clinics (one clinic includes its services)</td><td>Any key</td></tr>
    <tr><td><b>POST</b></td><td><code>/clinics</code></td><td>Create a clinic</td><td>Admin</td></tr>
    <tr><td><b>PUT / PATCH</b></td><td><code>/clinics/{id}</code></td><td>Update a clinic (send only the fields that change)</td><td>Admin</td></tr>
    <tr><td><b>DELETE</b></td><td><code>/clinics/{id}</code></td><td>Delete a clinic</td><td>Admin</td></tr>
    <tr><td><b>GET</b></td><td><code>/services?clinic_id=1</code>, <code>/services/{id}</code></td><td>Read services</td><td>Any key</td></tr>
    <tr><td><b>POST, PUT, PATCH, DELETE</b></td><td><code>/services</code>, <code>/services/{id}</code></td><td>Create, update, delete services</td><td>Admin</td></tr>
    <tr><td><b>GET</b></td><td><code>/appointments</code>, <code>/appointments/{id}</code></td><td>Read your appointments (admin: all)</td><td>Any key</td></tr>
    <tr><td><b>POST</b></td><td><code>/appointments</code></td><td>Book an appointment</td><td>Patient</td></tr>
    <tr><td><b>PATCH</b></td><td><code>/appointments/{id}</code></td><td>Change status (patients: cancel only)</td><td>Patient, Admin</td></tr>
    <tr><td><b>DELETE</b></td><td><code>/appointments/{id}</code></td><td>Delete an appointment</td><td>Admin</td></tr>
  </table></div>
  <h3>Examples</h3>
<pre class="code">curl -H "X-API-Key: YOUR_KEY" <?= e($base) ?>/clinics

curl -X POST -H "X-API-Key: YOUR_KEY" -H "Content-Type: application/json" \
  -d '{"clinic_id":1,"service_id":1,"date":"2026-12-22","time":"10:00"}' \
  <?= e($base) ?>/appointments

curl -X PATCH -H "X-API-Key: YOUR_KEY" -H "Content-Type: application/json" \
  -d '{"status":"cancelled"}' <?= e($base) ?>/appointments/7</pre>
  <p class="muted">Errors use standard HTTP codes: 401 missing or bad key, 403 not allowed, 404 not found, 422 invalid data, 429 too many requests.</p>
</section>
