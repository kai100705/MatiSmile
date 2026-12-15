<?php
// COOKIE MANAGEMENT: one place that sets, reads and deletes cookies with safe flags.
// Cookies used by MatiSmile:
//   MATISMILE_SID  session id (session cookie, HttpOnly)
//   ms_remember    "remember me" token, 30 days, HttpOnly
//   ms_recent      recently viewed clinic ids, 30 days
//   ms_pref_time   preferred time of day for booking, 1 year
class Cookie {
    public static function isHttps(): bool {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') == 443;
    }
    public static function set(string $name, string $value, int $days = 30, bool $httpOnly = true): void {
        setcookie($name, $value, ['expires' => time() + $days * 86400, 'path' => '/', 'secure' => self::isHttps(), 'httponly' => $httpOnly, 'samesite' => 'Lax']);
        $_COOKIE[$name] = $value;   // so the rest of this request can read it too
    }
    public static function get(string $name, ?string $default = null): ?string {
        return isset($_COOKIE[$name]) && is_string($_COOKIE[$name]) ? $_COOKIE[$name] : $default;
    }
    public static function forget(string $name): void {
        setcookie($name, '', ['expires' => time() - 3600, 'path' => '/', 'secure' => self::isHttps(), 'httponly' => true, 'samesite' => 'Lax']);
        unset($_COOKIE[$name]);
    }

    // Recently viewed clinics: a short comma-separated list of ids, newest first.
    public static function recentClinics(): array {
        $ids = array_filter(array_map('intval', explode(',', (string)self::get('ms_recent', ''))));
        return array_values(array_unique($ids));
    }
    public static function addRecentClinic(int $id): void {
        $ids = array_slice(array_values(array_unique([$id, ...self::recentClinics()])), 0, 5);
        self::set('ms_recent', implode(',', $ids));
    }
}
