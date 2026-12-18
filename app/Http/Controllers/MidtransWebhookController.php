<?php

namespace App\Http\Controllers;

use App\Constants\KelasAutomation;
use App\Services\MidtransService;
use App\Services\SupabaseService;
use App\Services\WahaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function __construct(
        private readonly MidtransService $midtrans,
        private readonly SupabaseService $supabase,
        private readonly WahaService $waha,
    ) {}

    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ready',
            'service' => 'Midtrans Payment Webhook Listener',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Handle Midtrans payment notification, update transaction, generate 5-letter code, and notify via WAHA.
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = json_decode($request->getContent(), true);

        if (! is_array($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid JSON payload',
            ], 400);
        }

        if (! $this->midtrans->verifySignature($payload)) {
            Log::warning('Invalid Midtrans webhook signature.', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Invalid Midtrans signature',
            ], 401);
        }

        $orderId = (string) ($payload['order_id'] ?? '');

        if (str_starts_with($orderId, 'payment_notif_test_')) {
            return response()->json([
                'success' => true,
                'status' => 'test_notification_ok',
                'order_id' => $orderId,
                'message' => 'Midtrans test notification received',
            ]);
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = isset($payload['fraud_status']) ? (string) $payload['fraud_status'] : null;
        $paymentType = isset($payload['payment_type']) ? (string) $payload['payment_type'] : null;
        $midtransTxId = isset($payload['transaction_id']) ? (string) $payload['transaction_id'] : null;

        $existingTx = $this->supabase->getTransactionWithRegistrationByOrderId($orderId);

        if ($existingTx === null) {
            return response()->json([
                'success' => false,
                'status' => 'order_not_found',
                'order_id' => $orderId,
                'message' => "Transaction record {$orderId} not found",
            ], 404);
        }

        $incomingAmount = (int) round((float) ($payload['gross_amount'] ?? 0));
        $expectedAmount = (int) ($existingTx['gross_amount'] ?? 0);

        if ($incomingAmount !== $expectedAmount) {
            Log::warning('Midtrans gross amount mismatch.', [
                'order_id' => $orderId,
                'expected' => $expectedAmount,
                'received' => $incomingAmount,
            ]);

            return response()->json([
                'success' => false,
                'status' => 'amount_mismatch',
                'order_id' => $orderId,
                'message' => 'Gross amount does not match internal transaction record',
            ], 400);
        }

        $recordedMidtransId = isset($existingTx['midtrans_transaction_id']) ? (string) $existingTx['midtrans_transaction_id'] : '';

        if ($recordedMidtransId !== '' && $midtransTxId !== null && $midtransTxId !== '' && $recordedMidtransId !== $midtransTxId) {
            Log::warning('Midtrans transaction ID mismatch.', [
                'order_id' => $orderId,
                'recorded' => $recordedMidtransId,
                'received' => $midtransTxId,
            ]);

            return response()->json([
                'success' => false,
                'status' => 'transaction_id_mismatch',
                'order_id' => $orderId,
                'message' => 'Midtrans transaction ID does not match existing record',
            ], 400);
        }

        $newStatus = $this->midtrans->mapPaymentStatus($transactionStatus, $fraudStatus);
        $currentStatus = (string) ($existingTx['payment_status'] ?? 'pending');
        $registration = is_array($existingTx['registrations'] ?? null) ? $existingTx['registrations'] : [];
        $regStatus = (string) ($registration['status'] ?? 'pending');
        $registrationId = (int) $existingTx['registration_id'];

        // State machine protection against out-of-order / replay webhooks.
        if ($currentStatus === 'refund') {
            return response()->json([
                'success' => true,
                'status' => 'already_processed',
                'order_id' => $orderId,
                'payment_status' => $currentStatus,
                'is_paid' => false,
                'message' => 'Order already finalized as refunded',
            ]);
        }

        if ($this->midtrans->isTerminalFailure($currentStatus) && $newStatus === 'pending') {
            return response()->json([
                'success' => true,
                'status' => 'already_processed',
                'order_id' => $orderId,
                'payment_status' => $currentStatus,
                'is_paid' => false,
                'message' => 'Ignored delayed pending webhook for terminal failed order',
            ]);
        }

        if ($this->midtrans->isSettled($currentStatus) && $newStatus !== 'refund') {
            // Only treat as completely finalized when registration has also been marked paid (after code + WAHA succeeded).
            if ($regStatus === 'paid') {
                return response()->json([
                    'success' => true,
                    'status' => 'already_processed',
                    'order_id' => $orderId,
                    'payment_status' => $currentStatus,
                    'is_paid' => true,
                    'message' => 'Order already finalized as settled',
                ]);
            }
        }

        $isPaid = $this->midtrans->isSettled($newStatus);

        if (! ($this->midtrans->isSettled($currentStatus) && $isPaid)) {
            $paidAt = $isPaid ? now()->toIso8601String() : null;

            $updatedTx = $this->supabase->updateTransactionPayment(
                orderId: $orderId,
                paymentStatus: $newStatus,
                paymentType: $paymentType,
                midtransTransactionId: $midtransTxId,
                paidAt: $paidAt,
            );

            if ($updatedTx === null) {
                return response()->json([
                    'success' => false,
                    'status' => 'update_failed',
                    'order_id' => $orderId,
                    'message' => 'Failed updating transaction in Supabase',
                ], 500);
            }
        }

        if ($newStatus === 'refund') {
            $this->supabase->updateRegistrationStatus($registrationId, 'refunded');

            return response()->json([
                'success' => true,
                'status' => 'refunded',
                'order_id' => $orderId,
                'payment_status' => 'refund',
                'is_paid' => false,
            ]);
        }

        $accessCode = null;
        $wahaSent = false;

        if ($isPaid) {
            $accessCode = $this->assignUniqueFiveLetterCode($registrationId);

            if ($accessCode === null) {
                return response()->json([
                    'success' => false,
                    'status' => 'code_generation_failed',
                    'order_id' => $orderId,
                    'message' => 'Failed generating 5-letter access code; Midtrans should retry',
                ], 500);
            }

            $customerPhone = (string) ($registration['phone'] ?? '');
            $customerName = (string) ($registration['name'] ?? 'Kak');

            if ($customerPhone !== '') {
                $message = $this->waha->formatPaymentSuccessReply(
                    customerName: $customerName,
                    orderId: $orderId,
                    accessCode: $accessCode,
                    grossAmount: $expectedAmount,
                    paymentType: $paymentType,
                );

                $wahaSent = $this->waha->sendText($customerPhone.'@c.us', $message);
            }

            if (! $wahaSent) {
                return response()->json([
                    'success' => false,
                    'status' => 'waha_delivery_failed',
                    'order_id' => $orderId,
                    'access_code' => $accessCode,
                    'waha_sent' => false,
                    'message' => 'Failed delivering access code via WAHA; Midtrans should retry',
                ], 500);
            }

            // Mark registration as paid only after code assignment and WAHA notification both succeed.
            $this->supabase->updateRegistrationStatus($registrationId, 'paid');
        }

        return response()->json([
            'success' => true,
            'status' => $isPaid ? 'paid' : 'updated',
            'order_id' => $orderId,
            'payment_status' => $newStatus,
            'is_paid' => $isPaid,
            'access_code' => $accessCode,
            'waha_sent' => $wahaSent,
        ]);
    }

    private function assignUniqueFiveLetterCode(int $registrationId): ?string
    {
        $existingCode = $this->supabase->getAccessCodeByRegistrationId($registrationId);

        if ($existingCode !== null && isset($existingCode['code'])) {
            return (string) $existingCode['code'];
        }

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = $this->generateFiveLetterCode();
            $created = $this->supabase->createAccessCode($registrationId, $candidate);

            if ($created !== null && isset($created['code'])) {
                return (string) $created['code'];
            }

            $rechecked = $this->supabase->getAccessCodeByRegistrationId($registrationId);

            if ($rechecked !== null && isset($rechecked['code'])) {
                return (string) $rechecked['code'];
            }
        }

        Log::error('Failed assigning unique 5-letter access code after retries.', [
            'registration_id' => $registrationId,
        ]);

        return null;
    }

    private function generateFiveLetterCode(): string
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';

        for ($i = 0; $i < KelasAutomation::ACCESS_CODE_LENGTH; $i++) {
            $code .= $letters[random_int(0, 25)];
        }

        return $code;
    }
}
