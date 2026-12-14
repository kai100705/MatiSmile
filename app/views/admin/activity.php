<?php $title = 'Activity log'; ?>
<section class="page">
  <h1>Activity log</h1>
  <p class="sub">Every important action is announced as an event and saved here by the Observer pattern.</p>
  <?php if (!$rows): ?><p>Nothing has happened yet.</p><?php else: ?>
  <div class="tablewrap"><table>
    <tr><th>When</th><th>Who</th><th>Event</th><th>Details</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= fdate($r['created_at']) ?><br><span class="muted"><?= ftime($r['created_at']) ?></span></td><td><?= e($r['uname'] ?? 'Guest') ?></td><td><code><?= e($r['event']) ?></code></td><td class="muted"><?= e($r['details']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php endif; ?>
</section>
