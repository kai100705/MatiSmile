<?php
// REST API front door. Examples:
//   GET    api.php/clinics            GET api.php/clinics/3
//   POST   api.php/appointments       PATCH api.php/appointments/7       DELETE api.php/clinics/3
// Send your key in the X-API-Key header (or Authorization: Bearer <key>). Create keys at index.php?r=apikey/index
define('BASE_PATH', __DIR__);
require BASE_PATH . '/app/bootstrap.php';
Security::hideErrors(true);
Security::headers(false);
ApiKernel::run();
