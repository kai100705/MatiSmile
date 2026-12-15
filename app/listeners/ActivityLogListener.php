<?php
// PATTERN: Behavioral - Observer (a concrete observer).
// Writes every event to the activity_log table, which admins can read at "Activity log".
class ActivityLogListener implements EventListener {
    public function handle(string $event, array $payload): void {
        $uid = $payload['user_id'] ?? (Auth::user()['id'] ?? null);
        unset($payload['user_id']);
        $details = $payload ? substr(json_encode($payload, JSON_UNESCAPED_SLASHES), 0, 255) : null;
        ActivityLog::add($event, $uid ? (int)$uid : null, $details);
    }
}
