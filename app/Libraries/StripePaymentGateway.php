<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Exceptions\HTTPException;
use RuntimeException;

final class StripePaymentGateway
{
    public static function isConfigured(): bool
    {
        return self::hasMatchingKeys(
            (string) env('stripe.publishableKey', ''),
            (string) env('stripe.secretKey', ''),
            ENVIRONMENT,
        );
    }

    public static function hasMatchingKeys(string $publishableKey, string $secretKey, string $environment): bool
    {
        $publishablePrefix = $environment === 'production' ? 'pk_live_' : 'pk_test_';
        $secretPrefixes = $environment === 'production'
            ? ['sk_live_', 'rk_live_']
            : ['sk_test_', 'rk_test_'];
        $publishableKey = trim($publishableKey);
        $secretKey = trim($secretKey);

        return str_starts_with($publishableKey, $publishablePrefix)
            && (
                str_starts_with($secretKey, $secretPrefixes[0])
                || str_starts_with($secretKey, $secretPrefixes[1])
            );
    }

    /**
     * @param array<string, scalar|array> $parameters
     * @return array<string, mixed>
     */
    public function createPaymentIntent(array $parameters, string $idempotencyKey): array
    {
        if (preg_match('/\A[a-zA-Z0-9_-]{1,255}\z/', $idempotencyKey) !== 1) {
            throw new RuntimeException('Invalid Stripe idempotency key.');
        }

        return $this->request('POST', 'payment_intents', $parameters, $idempotencyKey);
    }

    /**
     * @return array<string, mixed>
     */
    public function retrievePaymentIntent(string $intentId): array
    {
        if (preg_match('/\Api_[A-Za-z0-9]+\z/', $intentId) !== 1) {
            throw new RuntimeException('Invalid Stripe payment intent ID.');
        }

        return $this->request('GET', 'payment_intents/' . rawurlencode($intentId));
    }

    /**
     * @param array<string, scalar|array> $parameters
     * @return array<string, mixed>
     */
    private function request(
        string $method,
        string $endpoint,
        array $parameters = [],
        ?string $idempotencyKey = null,
    ): array {
        $secretKey = trim((string) env('stripe.secretKey', ''));
        if (! self::isConfigured()) {
            throw new RuntimeException('Stripe keys are not configured for this environment.');
        }

        try {
            $options = [
                'auth'         => [$secretKey, ''],
                'http_errors'  => false,
                'timeout'      => 20,
            ];
            if ($idempotencyKey !== null) {
                $options['headers']['Idempotency-Key'] = $idempotencyKey;
            }
            if ($method === 'POST') {
                $options['form_params'] = $parameters;
            }
            $response = service('curlrequest')->request(
                $method,
                'https://api.stripe.com/v1/' . $endpoint,
                $options,
            );
        } catch (HTTPException $exception) {
            throw new RuntimeException('Stripe API request failed.', 0, $exception);
        }

        $data = json_decode((string) $response->getBody(), true);
        if (
            $response->getStatusCode() < 200
            || $response->getStatusCode() >= 300
            || ! is_array($data)
        ) {
            $message = is_array($data) ? (string) ($data['error']['message'] ?? 'Invalid provider response.') : 'Invalid provider response.';
            throw new RuntimeException('Stripe API error: ' . $message);
        }

        return $data;
    }
}
