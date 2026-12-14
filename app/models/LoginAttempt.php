<?php
// Throttles password guessing: too many recent failures for the same email + IP locks log-in for a while.
class LoginAttempt extends Model {
    public static function locked(string $email, string $ip): bool {
        $n = (int)self::val('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND attempted_at > (NOW() - INTERVAL ' . (int)LOGIN_LOCK_MINUTES . ' MINUTE)', [$email, $ip]);
        return $n >= LOGIN_MAX_FAILS;
    }
    public static function fail(string $email, string $ip): void {
        self::q('INSERT INTO login_attempts (email, ip, attempted_at) VALUES (?,?,NOW())', [$email, $ip]);
    }
    public static function clear(string $email, string $ip): void { self::q('DELETE FROM login_attempts WHERE email = ? AND ip = ?', [$email, $ip]); }
}
