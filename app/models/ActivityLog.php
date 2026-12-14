<?php
class ActivityLog extends Model {
    public static function add(string $event, ?int $userId, ?string $details): void {
        self::q('INSERT INTO activity_log (user_id, event, details) VALUES (?,?,?)', [$userId, $event, $details]);
    }
    public static function recent(int $limit = 100): array {
        return self::rows('SELECT l.*, u.name uname FROM activity_log l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.id DESC LIMIT ' . (int)$limit);
    }
}
