<?php
// PATTERN: Structural - Adapter (the "target" interface) and Behavioral - Strategy.
// The rest of the app only knows this interface. Which gateway does the work (demo or PayMongo)
// is chosen at run time by PaymentGatewayFactory, and the gateways can be swapped freely.
interface PaymentGateway {
    public function name(): string;
    // true when the customer is sent to an external checkout page; false for the built-in demo.
    public function isLive(): bool;
    /** @return array{url:string, reference:string} @throws RuntimeException with a message safe to show */
    public function createCheckout(array $appointment, string $successUrl, string $cancelUrl): array;
    // Returns the payment method (gcash, paymaya, card, ...) when the reference is paid, otherwise null.
    public function verify(string $reference): ?string;
}
