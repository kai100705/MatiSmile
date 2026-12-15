<?php
// "Remember me" tokens. The cookie holds selector:validator. The database holds the selector and a
// hash of the validator, so stealing the database does not give anyone a working cookie.
class AuthToken extends Model {
    const DAYS = 30;

    public static function issue(int $userId): string {
        $selector = bin2hex(random_bytes(12)); $validator = bin2hex(random_bytes(32));
        self::q('INSERT INTO auth_tokens (user_id, selector, validator_hash, expires_at) VALUES (?,?,?,?)',
            [$userId, $selector, hash('sha256', $validator), date('Y-m-d H:i:s', time() + self::DAYS * 86400)]);
        return $selector . ':' . $validator;
    }

    // Returns the active user for a cookie value, or null. A used token is deleted (the caller issues a fresh one).
    public static function consume(string $cookie): ?array {
        [$selector, $validator] = array_pad(explode(':', $cookie, 2), 2, '');
        if (!preg_match('/^[a-f0-9]{24}$/', $selector) || !preg_match('/^[a-f0-9]{64}$/', $validator)) return null;
        $row = self::row('SELECT * FROM auth_tokens WHERE selector = ? AND expires_at > NOW()', [$selector]);
        if (!$row) return null;
        self::q('DELETE FROM auth_tokens WHERE id = ?', [$row['id']]);
        if (!hash_equals($row['validator_hash'], hash('sha256', $validator))) {
            self::q('DELETE FROM auth_tokens WHERE user_id = ?', [$row['user_id']]);   // wrong validator: assume theft, end all remembered logins
            return null;
        }
        $u = User::find((int)$row['user_id']);
        return $u && $u['is_active'] ? $u : null;
    }

    public static function forget(string $cookie): void {
        $selector = explode(':', $cookie, 2)[0];
        self::q('DELETE FROM auth_tokens WHERE selector = ?', [$selector]);
    }
}
