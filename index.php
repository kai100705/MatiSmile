<?php
// FRONT CONTROLLER: every page request comes through here.
// URL pattern: index.php?r=controller/action  (example: index.php?r=clinic/index)
define('BASE_PATH', __DIR__);
require BASE_PATH . '/app/bootstrap.php';

Security::hideErrors();
Security::headers();
Session::start();
Auth::restore();

[$c, $a] = array_pad(explode('/', trim($_GET['r'] ?? 'home/index', '/'), 2), 2, 'index');
$class = ucfirst(preg_replace('/[^a-z]/i', '', $c)) . 'Controller';
$action = preg_replace('/[^a-z]/i', '', $a) ?: 'index';

$ok = false;
if (class_exists($class)) {
    $ref = new ReflectionClass($class);
    if (!$ref->isAbstract() && $ref->hasMethod($action)) {
        $m = $ref->getMethod($action);
        $ok = $m->isPublic() && $m->getDeclaringClass()->getName() === $ref->getName();
    }
}
if (!$ok) { http_response_code(404); exit('Page not found.'); }
(new $class)->$action();
