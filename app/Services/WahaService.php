<?php

namespace App\Services;

use App\Constants\KelasAutomation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WahaService
{
    private string $baseUrl;

    private string $apiKey;

    private string $session;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.waha.base_url', ''), '/');
        $this->apiKey = (string) config('services.waha.api_key', '');
        $this->session = (string) config('services.waha.session', 'default');
    }

    /**
     * Send a plain text WhatsApp message via WAHA POST /api/sendText.
     */
    public function sendText(string $chatId, string $text, ?string $session = null): bool
    {
        if ($this->baseUrl === '') {
            Log::error('WAHA base URL is not configured.');

            return false;
        }

        $headers = [];

        if ($this->apiKey !== '') {
            $headers['X-Api-Key'] = $this->apiKey;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($headers)
                ->acceptJson()
                ->post($this->baseUrl.'/api/sendText', [
                    'session' => $session ?: $this->session,
                    'chatId' => $chatId,
                    'text' => $text,
                ]);
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to WAHA API.', [
                'error' => $exception->getMessage(),
                'chat_id' => $chatId,
            ]);

            return false;
        }

        if (! $response->successful()) {
            Log::error('WAHA sendText request failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
                'chat_id' => $chatId,
            ]);

            return false;
        }

        return true;
    }

    public function formatPaymentReply(string $customerName, string $orderId, string $redirectUrl, int $price, int $expiryHours): string
    {
        return strtr(KelasAutomation::WA_PAYMENT_LINK_TEMPLATE, [
            '{name}' => $customerName,
            '{order_id}' => $orderId,
            '{redirect_url}' => $redirectUrl,
            '{price}' => KelasAutomation::formattedPrice($price),
            '{expiry_hours}' => (string) $expiryHours,
        ]);
    }

    public function formatPaymentSuccessReply(
        string $customerName,
        string $orderId,
        string $accessCode,
        int $grossAmount,
        ?string $paymentType = null,
    ): string {
        $methodLine = $paymentType ? "• Metode: {$paymentType}\n" : '';

        return strtr(KelasAutomation::WA_PAYMENT_SUCCESS_CODE_TEMPLATE, [
            '{name}' => $customerName,
            '{order_id}' => $orderId,
            '{access_code}' => $accessCode,
            '{price}' => KelasAutomation::formattedPrice($grossAmount),
            '{method_line}' => $methodLine,
        ]);
    }
}
