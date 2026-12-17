<?php

namespace App\Http\Controllers;

use App\Constants\KelasAutomation;
use App\Http\Requests\StoreRegistrationRequest;
use App\Services\MidtransService;
use App\Services\SupabaseService;
use App\Services\WahaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class RegistrationController extends Controller
{
    public function __construct(
        private readonly SupabaseService $supabase,
        private readonly WahaService $waha,
        private readonly MidtransService $midtrans,
    ) {}

    /**
     * Store a new class registration in Supabase and send payment link via WAHA.
     */
    public function __invoke(StoreRegistrationRequest $request): JsonResponse
    {
        if (! $this->supabase->isConfigured()) {
            Log::error('Supabase credentials are missing in services.supabase configuration.');

            return response()->json([
                'message' => 'Layanan pendaftaran sedang dalam penyiapan. Silakan coba beberapa saat lagi.',
            ], 503);
        }

        /** @var array{name: string, phone: string, email: string} $validated */
        $validated = $request->validated();

        try {
            $response = $this->supabase->createRegistration(
                $validated['name'],
                $validated['phone'],
                $validated['email'],
            );
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase Data API.', [
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Koneksi ke server pendaftaran sedang sibuk. Silakan coba lagi sebentar lagi.',
            ], 502);
        }

        if ($response->successful()) {
            $createdRow = $response->json();
            $createdRegistrationId = null;

            if (is_array($createdRow)) {
                $firstRow = array_is_list($createdRow) ? ($createdRow[0] ?? null) : $createdRow;
                if (is_array($firstRow) && isset($firstRow['id'])) {
                    $createdRegistrationId = (int) $firstRow['id'];
                }
            }

            $wahaSent = $this->dispatchPaymentWhatsApp(
                $validated['name'],
                $validated['phone'],
                $validated['email'],
                $createdRegistrationId,
            );

            if (! $wahaSent) {
                return response()->json([
                    'message' => KelasAutomation::REGISTER_FAILED_MESSAGE,
                    'waha_sent' => false,
                ], 502);
            }

            return response()->json([
                'message' => KelasAutomation::REGISTER_SUCCESS_WA_SENT_MESSAGE,
                'waha_sent' => true,
            ], 201);
        }

        $errorCode = (string) $response->json('code', '');
        $errorMessage = (string) $response->json('message', '');

        if ($response->status() === 409 || $errorCode === '23505') {
            $renewedResponse = $this->tryRenewExpiredPaymentLink($validated);

            if ($renewedResponse !== null) {
                return $renewedResponse;
            }

            if (str_contains($errorMessage, 'registrations_email_unique')) {
                return response()->json([
                    'message' => 'Alamat email ini sudah terdaftar di Kelas Automation.',
                    'errors' => [
                        'email' => ['Alamat email ini sudah terdaftar di Kelas Automation.'],
                    ],
                ], 422);
            }

            if (str_contains($errorMessage, 'registrations_phone_unique')) {
                return response()->json([
                    'message' => 'Nomor WhatsApp ini sudah terdaftar di Kelas Automation.',
                    'errors' => [
                        'phone' => ['Nomor WhatsApp ini sudah terdaftar di Kelas Automation.'],
                    ],
                ], 422);
            }

            return response()->json([
                'message' => 'Email atau nomor WhatsApp ini sudah terdaftar sebelumnya.',
            ], 422);
        }

        Log::error('Unexpected error response from Supabase Data API.', [
            'status' => $response->status(),
            'code' => $errorCode,
            'message' => $errorMessage,
        ]);

        return response()->json([
            'message' => 'Terjadi kendala saat menyimpan pendaftaran. Silakan coba lagi dalam beberapa saat.',
        ], 502);
    }

    /**
     * When a returning unpaid registrant's previous payment link has expired, generate a new Snap link without resending WhatsApp.
     *
     * @param  array{name: string, phone: string, email: string}  $validated
     */
    private function tryRenewExpiredPaymentLink(array $validated): ?JsonResponse
    {
        $existing = $this->supabase->getRegistrationByPhone($validated['phone']);

        if ($existing === null || ! isset($existing['id'])) {
            return null;
        }

        // Require both phone and email to match the existing registration to prevent unauthorized link regeneration.
        if (strtolower((string) ($existing['email'] ?? '')) !== $validated['email']) {
            return null;
        }

        $registrationId = (int) $existing['id'];

        if ((string) ($existing['status'] ?? '') === 'paid') {
            return null;
        }

        if ($this->supabase->getLatestPaidTransaction($registrationId) !== null) {
            return null;
        }

        if ($this->supabase->getActivePendingTransaction($registrationId) !== null) {
            return null;
        }

        try {
            $customerName = (string) ($existing['name'] ?? $validated['name']);
            $payment = $this->createMidtransTransactionForRegistrant(
                $registrationId,
                $customerName,
                $validated['phone'],
                $validated['email'],
            );

            if ($payment === null) {
                return response()->json([
                    'message' => 'Terjadi kendala saat membuat link pembayaran baru. Silakan coba lagi dalam beberapa saat.',
                ], 502);
            }

            return response()->json([
                'message' => KelasAutomation::REGISTER_RENEWED_LINK_MESSAGE,
                'payment_url' => $payment['redirect_url'],
                'order_id' => $payment['order_id'],
                'waha_sent' => false,
            ], 200);
        } catch (Throwable $exception) {
            Log::warning('Failed generating renewed Midtrans payment link for expired registrant.', [
                'registration_id' => $registrationId,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Terjadi kendala saat membuat link pembayaran baru. Silakan coba lagi dalam beberapa saat.',
            ], 502);
        }
    }

    /**
     * Create a Midtrans Snap transaction and send the payment link directly to the user's WhatsApp via WAHA.
     * Rolls back the transaction and registration records if any step fails.
     */
    private function dispatchPaymentWhatsApp(string $name, string $phone, string $email, ?int $registrationId = null): bool
    {
        try {
            if ($registrationId === null) {
                $registration = $this->supabase->getRegistrationByPhone($phone);

                if ($registration === null || ! isset($registration['id'])) {
                    $this->supabase->rollbackRegistrationByPhone($phone);

                    return false;
                }

                $registrationId = (int) $registration['id'];
            }

            $payment = $this->createMidtransTransactionForRegistrant(
                $registrationId,
                $name,
                $phone,
                $email,
            );

            if ($payment === null) {
                $this->supabase->rollbackRegistration($registrationId);

                return false;
            }

            $message = $this->waha->formatPaymentReply(
                $name,
                $payment['order_id'],
                $payment['redirect_url'],
                $payment['price'],
                $payment['expiry_hours'],
            );

            $sent = $this->waha->sendText($phone.'@c.us', $message);

            if (! $sent) {
                $this->supabase->rollbackRegistration($registrationId);

                return false;
            }

            return true;
        } catch (Throwable $exception) {
            Log::warning('Could not dispatch Midtrans/WAHA payment message after registration.', [
                'phone' => $phone,
                'registration_id' => $registrationId,
                'error' => $exception->getMessage(),
            ]);

            if ($registrationId !== null) {
                $this->supabase->rollbackRegistration($registrationId);
            } else {
                $this->supabase->rollbackRegistrationByPhone($phone);
            }

            return false;
        }
    }

    /**
     * Create a Midtrans Snap link and persist the transaction row in Supabase.
     *
     * @return array{order_id: string, redirect_url: string, price: int, expiry_hours: int}|null
     */
    private function createMidtransTransactionForRegistrant(
        int $registrationId,
        string $name,
        string $phone,
        string $email,
    ): ?array {
        $price = KelasAutomation::price();
        $expiryHours = (int) config('services.kelas.expiry_hours', KelasAutomation::PAYMENT_EXPIRY_HOURS);
        $orderId = 'KF-AUTO-'.now()->timestamp.'-'.random_int(1000, 9999);
        $expiredAt = now()->addHours($expiryHours)->toIso8601String();

        $snap = $this->midtrans->createSnapTransaction(
            orderId: $orderId,
            grossAmount: $price,
            customerDetails: [
                'first_name' => $name,
                'phone' => $phone,
                'email' => $email,
            ],
            itemDetails: [[
                'id' => (string) config('services.kelas.item_id', KelasAutomation::ITEM_ID),
                'price' => $price,
                'quantity' => 1,
                'name' => (string) config('services.kelas.item_name', KelasAutomation::ITEM_NAME),
            ]],
            expiryHours: $expiryHours,
        );

        $createdTx = $this->supabase->createTransactionRecord(
            registrationId: $registrationId,
            orderId: $orderId,
            grossAmount: $price,
            snapToken: $snap['token'],
            snapRedirectUrl: $snap['redirect_url'],
            expiredAt: $expiredAt,
        );

        if ($createdTx === null) {
            return null;
        }

        return [
            'order_id' => $orderId,
            'redirect_url' => $snap['redirect_url'],
            'price' => $price,
            'expiry_hours' => $expiryHours,
        ];
    }
}
