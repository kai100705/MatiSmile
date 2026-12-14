<?php
class User extends Model {
    public static function find(int $id): ?array { return self::row('SELECT * FROM users WHERE id = ?', [$id]); }
    public static function findByEmail(string $email): ?array { return self::row('SELECT * FROM users WHERE email = ?', [$email]); }
    public static function create(string $name, string $email, string $phone, string $pass, string $role = 'user'): int {
        self::q('INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)', [$name, $email, $phone ?: null, password_hash($pass, PASSWORD_DEFAULT), $role]);
        return (int)self::db()->lastInsertId();
    }
    public static function adminExists(): bool { return (int)self::val("SELECT COUNT(*) FROM users WHERE role = 'admin'") > 0; }
    public static function patients(): array { return self::rows("SELECT * FROM users WHERE role = 'user' ORDER BY created_at DESC"); }
    public static function countPatients(): int { return (int)self::val("SELECT COUNT(*) FROM users WHERE role = 'user'"); }
    public static function toggle(int $id): void { self::q("UPDATE users SET is_active = 1 - is_active WHERE id = ? AND role = 'user'", [$id]); }
}
