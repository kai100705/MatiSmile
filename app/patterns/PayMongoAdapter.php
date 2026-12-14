<?php
// PATTERN: Structural - Adapter (the adapter) and Behavioral - Strategy (a concrete strategy).
// PayMongo has its own REST format (checkout_sessions, amounts in centavos, nested JSON).
// This class "adapts" that third-party API to our simple PaymentGateway interface,
// so the controllers never see PayMongo-specific details.
class PayMongoAdapter implements PaymentGateway {
    private const BASE = 'https://api.paymongo.com/v1/';
    public function __construct(private string $secret) {}

    public function name(): string { return 'paymongo'; }
    public function isLive(): bool { return true; }

    public function createCheckout(array $a, string $successUrl, string $cancelUrl): array {
        $res = $this->call('POST', 'checkout_sessions', ['data' => ['attributes' => [
            'line_items' => [['currency' => 'PHP', 'amount' => (int)round($a['amount'] * 100), 'name' => 'Reservation fee: ' . $a['service'] . ' at ' . $a['clinic'], 'quantity' => 1]],
            'payment_method_types' => ['gcash', 'paymaya', 'card'],
            'description' => 'MatiSmile appointment #' . $a['id'],
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ]]]);
        $url = $res['data']['attributes']['checkout_url'] ?? null;
        if (!$url) throw new RuntimeException($res['errors'][0]['detail'] ?? 'Could not reach PayMongo. Check your internet connection and secret key.');
        return ['url' => $url, 'reference' => $res['data']['id']];
    }

    public function verify(string $reference): ?string {
        $r = $this->call('GET', 'checkout_sessions/' . rawurlencode($reference));
        $pay = $r['data']['attributes']['payments'][0]['attributes'] ?? null;
        return $pay && ($pay['status'] ?? '') === 'paid' ? ($pay['source']['type'] ?? 'online') : null;
    }

    private function call(string $method, string $path, ?array $body = null): array {
        if (!function_exists('curl_init')) throw new RuntimeException('Enable extension=curl in php.ini to use PayMongo.');
        $ch = curl_init(self::BASE . $path);
        $opts = [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Basic ' . base64_encode($this->secret . ':')]];
        if ($method === 'POST') { $opts[CURLOPT_POST] = true; $opts[CURLOPT_POSTFIELDS] = json_encode($body); }
        curl_setopt_array($ch, $opts);
        return json_decode((string)curl_exec($ch), true) ?: [];
    }
}
