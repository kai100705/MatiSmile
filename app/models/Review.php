<?php
class Review extends Model {
    public static function exists(int $userId, int $clinicId): bool { return (int)self::val('SELECT COUNT(*) FROM reviews WHERE user_id = ? AND clinic_id = ?', [$userId, $clinicId]) > 0; }
    public static function add(int $userId, int $clinicId, int $rating, ?string $comment): void {
        self::q('INSERT INTO reviews (user_id, clinic_id, rating, comment) VALUES (?,?,?,?)', [$userId, $clinicId, max(1, min(5, $rating)), $comment ?: null]);
    }
}
