<?php $title = 'Appointments'; ?>
<section class="page">
  <h1>Appointments</h1>
  <?php if (!$rows): ?><p>No appointments yet.</p><?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>Patient</th><th>Clinic</th><th>Service</th><th>When</th><th>Payment</th><th>Status</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['uname']) ?><br><span class="muted"><?= e($r['uphone']) ?></span></td><td><?= e($r['clinic']) ?></td><td><?= e($r['service']) ?></td>
      <td><?= fdate($r['appointment_date']) ?><br><?= ftime($r['appointment_time']) ?></td>
      <td><?= badge($r['pstatus'] ?? 'unpaid') ?></td>
      <td><form method="post" action="<?= url('adminappointment/status') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <?php $next = AppointmentState::for($r['status'])->next(); ?>
        <?= badge($r['status']) ?>
        <?php if ($next): ?>
        <select name="status" aria-label="Move to"><?php foreach ($next as $s): ?><option value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?></select>
        <button class="btn sm" type="submit">Update</button>
        <?php endif; ?></form></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
