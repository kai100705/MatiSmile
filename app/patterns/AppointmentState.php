<?php
// PATTERN: Behavioral - State.
// Each appointment status is an object that knows which statuses it may move to next,
// so the "can this appointment be confirmed / completed / cancelled?" rules live in one place
// instead of if/else chains in controllers.
//   pending -> confirmed | cancelled      confirmed -> completed | cancelled      completed, cancelled -> (final)
abstract class AppointmentState {
    abstract public function name(): string;
    abstract public function next(): array;

    public function canMoveTo(string $status): bool { return in_array($status, $this->next(), true); }
    public function isFinal(): bool { return !$this->next(); }

    // Creates the state object that matches a status string.
    public static function for(string $status): AppointmentState {
        return match ($status) {
            'confirmed' => new ConfirmedState(),
            'completed' => new CompletedState(),
            'cancelled' => new CancelledState(),
            default => new PendingState(),
        };
    }
}
final class PendingState extends AppointmentState   { public function name(): string { return 'pending'; }   public function next(): array { return ['confirmed', 'cancelled']; } }
final class ConfirmedState extends AppointmentState { public function name(): string { return 'confirmed'; } public function next(): array { return ['completed', 'cancelled']; } }
final class CompletedState extends AppointmentState { public function name(): string { return 'completed'; } public function next(): array { return []; } }
final class CancelledState extends AppointmentState { public function name(): string { return 'cancelled'; } public function next(): array { return []; } }
