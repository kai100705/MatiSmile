<?php $title = 'Payments'; ?>
<section class="page">
  <h1>Payments</h1>
  <?php if (!$rows): ?><p>No payments yet.</p><?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>Date</th><th>Patient</th><th>Clinic</th><th>Amount</th><th>Method</th><th>Reference</th><th>Status</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= fdate($r['created_at']) ?></td><td><?= e($r['uname']) ?></td><td><?= e($r['clinic']) ?></td><td><?= peso($r['amount']) ?></td><td><?= e($r['method']) ?></td><td><?= e($r['reference_no']) ?></td><td><?= badge($r['status']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
