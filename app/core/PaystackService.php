<?php
// ============================================================
// app/core/PaystackService.php
// Thin HTTP wrapper around the Paystack REST API.
// Uses file_get_contents — no cURL dependency needed.
// ============================================================

class PaystackService
{
    private string $secretKey;
    private string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = PAYSTACK_SECRET_KEY;
    }

    // ── Initialise a transaction ──────────────────────────────
    // $amountGhs: float in Ghana Cedis — converted to pesewas internally
    // Returns stdClass with ->data->authorization_url and ->data->reference
    public function initialize(
        string $email,
        float  $amountGhs,
        string $reference,
        string $callbackUrl,
        array  $metadata = []
    ): ?object {
        return $this->request('POST', '/transaction/initialize', [
            'email'        => $email,
            'amount'       => (int) round($amountGhs * 100),   // pesewas
            'reference'    => $reference,
            'callback_url' => $callbackUrl,
            'currency'     => PAYSTACK_CURRENCY,
            'channels'     => ['card', 'mobile_money'],
            'metadata'     => (object) $metadata,
        ]);
    }

    // ── Verify a transaction by reference ─────────────────────
    // Returns stdClass — check ->data->status === 'success'
    public function verify(string $reference): ?object
    {
        return $this->request('GET', '/transaction/verify/' . rawurlencode($reference));
    }

    // ── Generate a unique reference ───────────────────────────
    public static function generateRef(string $prefix = 'TXN'): string
    {
        return strtoupper($prefix) . '-' . date('YmdHis') . '-' . strtoupper(substr(uniqid(), -6));
    }

    // ── Internal HTTP helper ──────────────────────────────────
    private function request(string $method, string $endpoint, array $data = []): ?object
    {
        $url     = $this->baseUrl . $endpoint;
        $headers = [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json',
            'Cache-Control: no-cache',
        ];

        $opts = [
            'http' => [
                'method'        => $method,
                'header'        => implode("\r\n", $headers),
                'ignore_errors' => true,
                'timeout'       => 15,
            ],
        ];

        if ($method === 'POST' && !empty($data)) {
            $opts['http']['content'] = json_encode($data);
        }

        $ctx      = stream_context_create($opts);
        $response = @file_get_contents($url, false, $ctx);

        if ($response === false) return null;

        return json_decode($response) ?? null;
    }
}
