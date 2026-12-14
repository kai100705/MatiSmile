<?php
// Shared start-up used by index.php (website) and api.php (REST API).
require BASE_PATH . '/config/app.php';
require BASE_PATH . '/app/core/helpers.php';

// Class autoloader. File names are matched ignoring upper/lower case, so URLs such as
// ?r=adminclinic/index work on Linux hosting too (not only on Windows/XAMPP).
spl_autoload_register(function ($class) {
    static $map = null;
    if ($map === null) {
        $map = [];
        foreach (['core', 'models', 'controllers', 'patterns', 'listeners', 'api'] as $dir) {
            foreach (glob(BASE_PATH . "/app/$dir/*.php") as $f) $map[strtolower(basename($f, '.php'))] = $f;
        }
    }
    if (isset($map[strtolower($class)])) require $map[strtolower($class)];
});
