<?php
// SESSION MANAGEMENT: starts the PHP session with safe settings and keeps the data we store in it.
// Stored in $_SESSION: user (id, name, role), csrf, flash, started_at, last_seen, ua (browser fingerprint).
class Session {
    const IDLE_SECONDS = 1800;   // log out after 30 minutes of no activity

    public static function start(): void {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        ini_set('session.use_strict_mode', '1');      // reject session IDs the server did not create
        ini_set('session.use_only_cookies', '1');     // never accept the ID from the URL
        session_name('MATISMILE_SID');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => Cookie::isHttps(), 'httponly' => true, 'samesite' => 'Lax']);
        session_start();

        $ua = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        $expired = isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > self::IDLE_SECONDS;
        $hijack = isset($_SESSION['ua']) && !hash_equals($_SESSION['ua'], $ua);
        if ($expired || $hijack) {            // stale or suspicious session: throw it away
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['ua'] = $ua;
        $_SESSION['started_at'] ??= time();
        $_SESSION['last_seen'] = time();
    }

    public static function get(string $key, $default = null) { return $_SESSION[$key] ?? $default; }
    public static function set(string $key, $value): void { $_SESSION[$key] = $value; }
    public static function forget(string $key): void { unset($_SESSION[$key]); }

    public static function destroy(): void {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();
    }
}
