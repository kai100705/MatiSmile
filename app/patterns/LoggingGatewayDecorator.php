<?php
// PATTERN: Structural - Decorator.
// Wraps any PaymentGateway and adds behaviour (an audit event for every checkout and verification)
// without changing the gateway classes themselves. It also implements PaymentGateway,
// so the rest of the app cannot tell the difference.
class LoggingGatewayDecorator implements PaymentGateway {
    public function __construct(private PaymentGateway $inner) {}

    public function name(): string { return $this->inner->name(); }
    public function isLive(): bool { return $this->inner->isLive(); }

    public function createCheckout(array $appointment, string $successUrl, string $cancelUrl): array {
        $out = $this->inner->createCheckout($appointment, $successUrl, $cancelUrl);
        EventDispatcher::dispatch('payment.checkout_started', ['gateway' => $this->name(), 'appointment' => (int)$appointment['id']]);
        return $out;
    }
    public function verify(string $reference): ?string {
        $method = $this->inner->verify($reference);
        EventDispatcher::dispatch($method ? 'payment.verified' : 'payment.not_confirmed', ['gateway' => $this->name(), 'reference' => $reference]);
        return $method;
    }
}
