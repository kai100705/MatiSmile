<?php
return [
    'host' => getenv('MATISMILE_DB_HOST') ?: 'localhost',
    'name' => getenv('MATISMILE_DB_NAME') ?: 'matismile',
    'user' => getenv('MATISMILE_DB_USER') ?: 'root',
    'pass' => getenv('MATISMILE_DB_PASS') ?: '',
];
