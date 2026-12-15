<?php
// PATTERN: Behavioral - Strategy (a concrete strategy). No money moves: used when no PayMongo key is set.
class DemoGateway implements PaymentGateway {
    public function name(): string { return 'demo'; }
    public function isLive(): bool { return false; }
    public function createCheckout(array $appointment, string $successUrl, string $cancelUrl): array {
        return ['url' => $successUrl, 'reference' => 'DEMO-' . $appointment['pid']];
    }
    public function verify(string $reference): ?string { return str_starts_with($reference, 'DEMO-') ? 'demo' : null; }
}
