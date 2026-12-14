<?php
// PATTERN: Creational - Factory Method.
// Callers ask for "a payment gateway" and the factory decides which concrete class to build
// (PayMongoAdapter when a key is configured, otherwise DemoGateway) and wraps it in the logging Decorator.
final class PaymentGatewayFactory {
    public static function make(): PaymentGateway {
        $gateway = PAYMONGO_SECRET !== '' ? new PayMongoAdapter(PAYMONGO_SECRET) : new DemoGateway();
        return new LoggingGatewayDecorator($gateway);
    }
}
