<?php
$title = $clinic['name'];
$head = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
$scripts = '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="' . asset('js/clinic-detail.js') . '"></script>';
?>
<section class="page clinic-detail">
  <a class="clinic-back" href="<?= url('clinic/index') ?>">&larr; Back to clinics</a>
  <div class="clinic-detail-hero">
    <?php if (!empty($clinic['photo'])): ?>
      <img class="clinic-detail-photo" src="<?= e(asset($clinic['photo'])) ?>" alt="Photo of <?= e($clinic['name']) ?>">
    <?php else: ?>
      <div class="clinic-detail-photo clinic-photo-placeholder" role="img" aria-label="No photo available for <?= e($clinic['name']) ?>">MatiSmile Clinic</div>
    <?php endif; ?>
    <div class="clinic-detail-heading">
      <h1><?= e($clinic['name']) ?></h1>
      <p class="sub"><?= e($clinic['address']) ?></p>
      <div class="clinic-facts">
        <?php if ($clinic['phone']): ?><span><b>Phone</b><?= e($clinic['phone']) ?></span><?php endif; ?>
        <span><b>Opening hours</b><?= e(ftime($clinic['opening_time'])) ?> – <?= e(ftime($clinic['closing_time'])) ?></span>
      </div>
      <?php if ($pageLink): ?><p><a class="clinic-page-link" href="<?= e($pageLink['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($pageLink['display_name']) ?></a></p><?php endif; ?>
      <a class="btn" href="<?= url('booking/create', ['clinic' => $clinic['id']]) ?>">Book this clinic</a>
    </div>
  </div>

  <div class="clinic-detail-columns">
    <section class="panel clinic-services">
      <h2>Services</h2>
      <?php if (!$services): ?>
        <p class="muted">This clinic has not listed any services yet.</p>
      <?php else: ?>
        <ul class="clinic-detail-service-list">
          <?php foreach ($services as $service): ?>
            <li>
              <span><b><?= e($service['name']) ?></b><small><?= (int)$service['duration_minutes'] ?> minutes</small></span>
              <b><?= number_format((float)$service['price'], 2) ?> PHP</b>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
    <section class="panel clinic-location">
      <h2>Location</h2>
      <p><?= e($clinic['address']) ?></p>
      <div id="clinic-map" class="clinic-detail-map" data-lat="<?= e($clinic['latitude']) ?>" data-lng="<?= e($clinic['longitude']) ?>" role="region" aria-label="Map showing <?= e($clinic['name']) ?>"></div>
      <a class="clinic-map-link" href="https://www.openstreetmap.org/?mlat=<?= rawurlencode((string)$clinic['latitude']) ?>&amp;mlon=<?= rawurlencode((string)$clinic['longitude']) ?>#map=16/<?= rawurlencode((string)$clinic['latitude']) ?>/<?= rawurlencode((string)$clinic['longitude']) ?>" target="_blank" rel="noopener noreferrer">Open location in OpenStreetMap</a>
    </section>
  </div>
</section>
