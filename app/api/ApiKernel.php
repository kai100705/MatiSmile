<?php
// REST API engine: routing, API-key authentication, rate limiting, JSON in and out.
// Status codes used: 200 OK, 201 Created, 204 No Content, 400 Bad JSON, 401 No/invalid key, 403 Not allowed,
// 404 Not found, 405 Wrong method, 409 Conflict, 422 Validation failed, 429 Too many requests.
final class ApiKernel {
    private const RESOURCES = ['clinics' => 'ClinicsResource', 'services' => 'ServicesResource', 'appointments' => 'AppointmentsResource'];

    public static function run(): void {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        $method = $_SERVER['REQUEST_METHOD'];
        if ($method === 'OPTIONS') { header('Allow: GET, POST, PUT, PATCH, DELETE'); http_response_code(204); exit; }

        [$name, $id] = self::route();
        if ($name === '') self::send(200, ['name' => 'MatiSmile API', 'version' => 1, 'auth' => 'X-API-Key header',
            'resources' => ['clinics', 'services', 'appointments'], 'docs' => 'index.php?r=apikey/index']);
        if (!isset(self::RESOURCES[$name])) self::error(404, 'not_found', 'Unknown resource. Try clinics, services or appointments.');

        $user = self::authenticate();
        $body = in_array($method, ['POST', 'PUT', 'PATCH'], true) ? self::body() : [];
        $res = new (self::RESOURCES[$name])($user, $body);

        match (true) {
            $method === 'GET' && $id === null => $res->index(),
            $method === 'GET' => $res->show($id),
            $method === 'POST' && $id === null => $res->store(),
            in_array($method, ['PUT', 'PATCH'], true) && $id !== null => $res->update($id),
            $method === 'DELETE' && $id !== null => $res->destroy($id),
            default => self::methodNotAllowed($id === null ? ['GET', 'POST'] : ['GET', 'PUT', 'PATCH', 'DELETE']),
        };
    }

    // Works with api.php/clinics/3 and with api.php?resource=clinics&id=3 (for servers without PATH_INFO).
    private static function route(): array {
        $path = trim($_SERVER['PATH_INFO'] ?? '', '/');
        if ($path === '' && isset($_GET['resource'])) $path = trim($_GET['resource'] . '/' . ($_GET['id'] ?? ''), '/');
        [$name, $id] = array_pad(explode('/', $path, 3), 2, null);
        if ($id !== null && !ctype_digit($id)) self::error(404, 'not_found', 'The id must be a number.');
        return [strtolower((string)$name), $id !== null ? (int)$id : null];
    }

    // API KEY AUTHENTICATION + RATE LIMIT
    private static function authenticate(): array {
        $key = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if ($key === '' && preg_match('/^Bearer\s+(\S+)$/i', $_SERVER['HTTP_AUTHORIZATION'] ?? '', $m)) $key = $m[1];
        if ($key === '') { header('WWW-Authenticate: ApiKey realm="MatiSmile"'); self::error(401, 'unauthorized', 'Missing API key. Send it in the X-API-Key header.'); }
        $user = ApiKey::authenticate($key);
        if (!$user) { header('WWW-Authenticate: ApiKey realm="MatiSmile"'); self::error(401, 'unauthorized', 'Invalid or revoked API key.'); }
        if (!ApiKey::allow((int)$user['key_id'])) { header('Retry-After: 60'); self::error(429, 'rate_limited', 'Too many requests. Limit is ' . API_RATE_LIMIT . ' per minute.'); }
        ApiKey::touch((int)$user['key_id']);
        return $user;
    }

    private static function body(): array {
        if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
            $raw = file_get_contents('php://input', false, null, 0, 65537);
            if (strlen($raw) > 65536) self::error(400, 'too_large', 'Request body is too large.');
            $d = json_decode($raw, true);
            if (!is_array($d)) self::error(400, 'bad_json', 'The request body must be a JSON object.');
            return $d;
        }
        return $_POST;
    }

    public static function send(int $code, $data = null): void {
        http_response_code($code);
        if ($code !== 204) echo json_encode(['data' => $data], JSON_UNESCAPED_SLASHES);
        exit;
    }
    public static function error(int $code, string $type, string $message, array $fields = []): void {
        http_response_code($code);
        echo json_encode(['error' => array_filter(['code' => $type, 'message' => $message, 'fields' => $fields])], JSON_UNESCAPED_SLASHES);
        exit;
    }
    public static function methodNotAllowed(array $allowed): void {
        header('Allow: ' . implode(', ', $allowed));
        self::error(405, 'method_not_allowed', 'This method is not supported here. Allowed: ' . implode(', ', $allowed) . '.');
    }
}
