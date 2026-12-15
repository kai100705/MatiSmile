<?php
$title = $id ? 'Edit clinic' : 'Add clinic';
$head = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">';
$scripts = '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script><script src="' . asset('js/admin-map.js') . '"></script>';
?>
<div class="card wide">
  <h1><?= e($title) ?></h1>
  <?php foreach ($errors as $er): ?><div class="alert err" role="alert"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" action="<?= url('adminclinic/form') ?>" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>">
    <label for="name">Clinic name</label><input id="name" name="name" value="<?= e($c['name']) ?>" required>
    <label for="address">Address</label><input id="address" name="address" value="<?= e($c['address']) ?>" required>
    <label for="phone">Phone</label><input id="phone" name="phone" value="<?= e($c['phone']) ?>">
    <label for="page_link_name">Page link display name</label>
    <input id="page_link_name" name="page_link_name" value="<?= e($pageLink['display_name']) ?>" placeholder="e.g. Facebook page">
    <label for="page_link_url">Clinic page URL</label>
    <input id="page_link_url" name="page_link_url" type="url" value="<?= e($pageLink['url']) ?>" placeholder="https://example.com/clinic">
    <label for="photo">Clinic photo (JPG, PNG, or WebP; max 5 MB)</label>
    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
    <?php if (!empty($c['photo'])): ?><img class="clinic-photo-preview" src="<?= e(asset($c['photo'])) ?>" alt="Current photo of <?= e($c['name']) ?>"><?php endif; ?>
    <div class="grid2">
      <div><label for="opening_time">Opens</label><input id="opening_time" name="opening_time" type="time" value="<?= e(substr($c['opening_time'], 0, 5)) ?>" required></div>
      <div><label for="closing_time">Closes</label><input id="closing_time" name="closing_time" type="time" value="<?= e(substr($c['closing_time'], 0, 5)) ?>" required></div>
    </div>
    <label>Location</label>
    <button type="button" id="geo" class="btn ghost sm">Find pin from address</button> <span id="geostatus" class="muted" role="status"></span>
    <div id="pick" class="pick"></div>
    <div class="grid2">
      <div><label for="latitude">Latitude</label><input id="latitude" name="latitude" value="<?= e($c['latitude']) ?>"></div>
      <div><label for="longitude">Longitude</label><input id="longitude" name="longitude" value="<?= e($c['longitude']) ?>"></div>
    </div>
    <button class="btn" type="submit">Save clinic</button>
  </form>
</div>
