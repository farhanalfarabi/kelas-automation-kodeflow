<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    private string $serverKey;

    private string $snapUrl;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->snapUrl = (string) config('services.midtrans.snap_url', 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    }

    /**
     * Create a Midtrans Snap transaction and return token + redirect_url.
     *
     * @param  array{first_name: string, phone: string, email?: string}  $customerDetails
     * @param  array<int, array{id: string, price: int, quantity: int, name: string}>  $itemDetails
     * @return array{token: string, redirect_url: string}
     *
     * @throws ConnectionException
     */
    public function createSnapTransaction(
        string $orderId,
        int $grossAmount,
        array $customerDetails,
        array $itemDetails,
        int $expiryHours = 24,
    ): array {
        if ($this->serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di environment variable.');
        }

        $response = Http::timeout(10)
            ->withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->post($this->snapUrl, [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => $customerDetails,
                'item_details' => $itemDetails,
                'expiry' => [
                    'unit' => 'hours',
                    'duration' => $expiryHours,
                ],
            ]);

        $data = $response->json();

        if (! $response->successful() || ! is_array($data)) {
            $errorMessage = is_array($data['error_messages'] ?? null)
                ? implode(', ', $data['error_messages'])
                : $response->body();

            throw new RuntimeException("Midtrans API Error ({$response->status()}): {$errorMessage}");
        }

        $token = (string) ($data['token'] ?? '');
        $redirectUrl = (string) ($data['redirect_url'] ?? '');

        if ($token === '' || $redirectUrl === '') {
            throw new RuntimeException('Midtrans API response tidak menyertakan token atau redirect_url.');
        }

        return [
            'token' => $token,
            'redirect_url' => $redirectUrl,
        ];
    }

    /**
     * Determine whether a payment status represents a terminal failure state.
     */
    public function isTerminalFailure(string $status): bool
    {
        return in_array($status, ['deny', 'cancel', 'expire'], true);
    }

    /**
     * Verify Midtrans webhook SHA-512 signature: SHA512(order_id + status_code + gross_amount + ServerKey).
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifySignature(array $payload): bool
    {
        if ($this->serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $calculated = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals(strtolower($calculated), strtolower($signatureKey));
    }

    /**
     * Map Midtrans transaction_status + fraud_status to internal payment_status.
     */
    public function mapPaymentStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        if ($transactionStatus === 'capture') {
            return match ($fraudStatus) {
                'challenge' => 'pending',
                'deny' => 'deny',
                default => 'capture',
            };
        }

        return match ($transactionStatus) {
            'settlement', 'deny', 'cancel', 'expire', 'refund', 'pending' => $transactionStatus,
            'partial_refund' => 'refund',
            default => 'pending',
        };
    }

    /**
     * Determine whether a payment status represents a finalized paid state.
     */
    public function isSettled(string $status): bool
    {
        return in_array($status, ['settlement', 'capture'], true);
    }
}
