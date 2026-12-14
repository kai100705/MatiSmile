<?php $title = 'My appointments'; ?>
<section class="page">
  <h1>My appointments</h1>
  <?php if (!$rows): ?>
    <p>You have no appointments yet. <a href="<?= url('clinic/index') ?>">Find a clinic</a> to book your first visit.</p>
  <?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>Clinic</th><th>Service</th><th>When</th><th>Status</th><th>Payment</th><th>Actions</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['clinic']) ?></td><td><?= e($r['service']) ?></td>
      <td><?= fdate($r['appointment_date']) ?><br><?= ftime($r['appointment_time']) ?></td>
      <td><?= badge($r['status']) ?></td>
      <td><?= badge($r['pstatus'] ?? 'unpaid') ?><br><?= peso($r['amount'] ?? 0) ?></td>
      <td>
        <?php if ($r['status'] !== 'cancelled' && ($r['pstatus'] ?? '') !== 'paid'): ?><a class="btn sm" href="<?= url('payment/pay', ['appt' => $r['id']]) ?>">Pay now</a><?php endif; ?>
        <?php if (in_array($r['status'], ['pending', 'confirmed'], true)): ?>
          <form class="inline" method="post" action="<?= url('appointment/cancel') ?>" data-confirm="Cancel this appointment?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn ghost sm" type="submit">Cancel</button></form>
        <?php elseif ($r['status'] === 'completed' && !$r['reviewed']): ?>
          <form method="post" action="<?= url('appointment/review') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <select name="rating" aria-label="Rating"><option value="5">5 stars</option><option value="4">4 stars</option><option value="3">3 stars</option><option value="2">2 stars</option><option value="1">1 star</option></select>
            <input name="comment" placeholder="Short review (optional)" maxlength="200" aria-label="Review">
            <button class="btn sm" type="submit">Post review</button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
