<?php
// PATTERN: Behavioral - Observer (the "observer" interface).
// Anything that wants to react to an event implements handle().
interface EventListener {
    public function handle(string $event, array $payload): void;
}
