<?php
// API keys: the real key looks like "ms_" + 40 hex characters and is shown only once.
// The database keeps just its SHA-256 hash, so a leaked database does not leak usable keys.
class ApiKey extends Model {
    public static function hash(string $key): string { return hash('sha256', $key); }

    /** @return string the plain key (show it once, never store it) */
    public static function create(int $userId, string $label): string {
        $key = 'ms_' . bin2hex(random_bytes(20));
        self::q('INSERT INTO api_keys (user_id, label, key_prefix, key_hash) VALUES (?,?,?,?)', [$userId, $label, substr($key, 0, 8), self::hash($key)]);
        return $key;
    }
    public static function forUser(int $userId): array {
        return self::rows('SELECT id, label, key_prefix, last_used_at, revoked, created_at FROM api_keys WHERE user_id = ? ORDER BY id DESC', [$userId]);
    }
    public static function revoke(int $id, int $userId): bool {
        return self::q('UPDATE api_keys SET revoked = 1 WHERE id = ? AND user_id = ?', [$id, $userId])->rowCount() > 0;
    }
    // Finds the owner of a key. Returns null for unknown or revoked keys, or deactivated users.
    public static function authenticate(string $key): ?array {
        return self::row('SELECT k.id key_id, u.id, u.name, u.role FROM api_keys k JOIN users u ON u.id = k.user_id
            WHERE k.key_hash = ? AND k.revoked = 0 AND u.is_active = 1', [self::hash($key)]);
    }
    public static function touch(int $keyId): void { self::q('UPDATE api_keys SET last_used_at = NOW() WHERE id = ?', [$keyId]); }

    // Rate limit: counts calls in the last 60 seconds. Returns true if this call is allowed (and records it).
    public static function allow(int $keyId): bool {
        self::q('DELETE FROM api_requests WHERE requested_at < (NOW() - INTERVAL 10 MINUTE)');
        $n = (int)self::val('SELECT COUNT(*) FROM api_requests WHERE api_key_id = ? AND requested_at > (NOW() - INTERVAL 60 SECOND)', [$keyId]);
        if ($n >= API_RATE_LIMIT) return false;
        self::q('INSERT INTO api_requests (api_key_id, requested_at) VALUES (?, NOW())', [$keyId]);
        return true;
    }
}
