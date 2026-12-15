<?php
date_default_timezone_set('Asia/Manila');
// PayMongo secret key (free test key from dashboard.paymongo.com, starts with sk_test_).
// Leave empty to use DEMO payment mode. You can also set the MATISMILE_PAYMONGO_SECRET environment variable.
define('PAYMONGO_SECRET', getenv('MATISMILE_PAYMONGO_SECRET') ?: '');
// Reservation fee in pesos (never more than the service price).
define('RESERVATION_FEE', 100);
// REST API: allowed requests per minute for each API key.
define('API_RATE_LIMIT', 60);
// Log-in protection: this many failed tries (per email + IP) locks log-in for LOGIN_LOCK_MINUTES.
define('LOGIN_MAX_FAILS', 5);
define('LOGIN_LOCK_MINUTES', 15);
