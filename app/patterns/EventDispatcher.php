<?php
// PATTERN: Behavioral - Observer (the "subject").
// Controllers and models announce things that happened ("appointment.booked", "payment.paid", ...).
// Listeners registered here react without the sender knowing who they are, so new reactions
// (email, SMS, analytics) can be added without touching the booking or payment code.
final class EventDispatcher {
    private static array $listeners = [];
    private static bool $booted = false;

    public static function listen(string $event, EventListener $l): void { self::$listeners[$event][] = $l; }

    public static function dispatch(string $event, array $payload = []): void {
        self::boot();
        foreach ([...(self::$listeners[$event] ?? []), ...(self::$listeners['*'] ?? [])] as $l) {
            try { $l->handle($event, $payload); }
            catch (Throwable $e) { error_log('MatiSmile listener failed: ' . $e->getMessage()); }   // a failing observer must never break the request
        }
    }

    // Register the built-in listeners once.
    private static function boot(): void {
        if (self::$booted) return;
        self::$booted = true;
        self::listen('*', new ActivityLogListener());
    }
}
