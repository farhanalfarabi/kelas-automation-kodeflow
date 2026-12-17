<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SupabaseService
{
    private string $baseUrl;

    private string $apiKey;

    public function __construct()
    {
        $url = (string) config('services.supabase.url', '');
        $this->baseUrl = (string) preg_replace('#/rest/v1/?$#', '', rtrim($url, '/'));
        $this->apiKey = (string) config('services.supabase.key', '');
    }

    public function isConfigured(): bool
    {
        return $this->baseUrl !== '' && $this->apiKey !== '';
    }

    /**
     * Insert a new registration row into Supabase.
     *
     * @throws ConnectionException
     */
    public function createRegistration(string $name, string $phone, string $email): Response
    {
        return $this->client()
            ->withHeaders(['Prefer' => 'return=representation'])
            ->post($this->tableUrl('registrations'), [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
            ]);
    }

    /**
     * Fetch a registration record by normalized phone number.
     *
     * @return array<string, mixed>|null
     */
    public function getRegistrationByPhone(string $phone): ?array
    {
        return $this->selectFirst('registrations', [
            'select' => 'id,name,phone,email,status,created_at',
            'phone' => 'eq.'.$phone,
            'order' => 'created_at.desc',
            'limit' => 1,
        ]);
    }

    /**
     * Fetch the latest settled/captured transaction for a registration.
     *
     * @return array<string, mixed>|null
     */
    public function getLatestPaidTransaction(int $registrationId): ?array
    {
        return $this->selectFirst('transactions', [
            'select' => '*',
            'registration_id' => 'eq.'.$registrationId,
            'payment_status' => 'in.(settlement,capture)',
            'order' => 'paid_at.desc.nullslast,created_at.desc',
            'limit' => 1,
        ]);
    }

    /**
     * Fetch an active (unexpired) pending transaction for a registration.
     *
     * @return array<string, mixed>|null
     */
    public function getActivePendingTransaction(int $registrationId): ?array
    {
        return $this->selectFirst('transactions', [
            'select' => '*',
            'registration_id' => 'eq.'.$registrationId,
            'payment_status' => 'eq.pending',
            'expired_at' => 'gt.'.now()->toIso8601String(),
            'order' => 'created_at.desc',
            'limit' => 1,
        ]);
    }

    /**
     * Store a new Midtrans transaction record in Supabase.
     *
     * @return array<string, mixed>|null
     */
    public function createTransactionRecord(
        int $registrationId,
        string $orderId,
        int $grossAmount,
        string $snapToken,
        string $snapRedirectUrl,
        string $expiredAt,
    ): ?array {
        return $this->insertAndReturnFirst('transactions', [
            'registration_id' => $registrationId,
            'order_id' => $orderId,
            'gross_amount' => $grossAmount,
            'snap_token' => $snapToken,
            'snap_redirect_url' => $snapRedirectUrl,
            'expired_at' => $expiredAt,
        ]);
    }

    /**
     * Fetch a transaction joined with its registration by Midtrans order_id.
     *
     * @return array<string, mixed>|null
     */
    public function getTransactionWithRegistrationByOrderId(string $orderId): ?array
    {
        return $this->selectFirst('transactions', [
            'select' => '*,registrations(id,name,phone,email,status)',
            'order_id' => 'eq.'.$orderId,
            'limit' => 1,
        ]);
    }

    /**
     * Update transaction payment status and Midtrans metadata.
     *
     * @return array<string, mixed>|null
     */
    public function updateTransactionPayment(
        string $orderId,
        string $paymentStatus,
        ?string $paymentType,
        ?string $midtransTransactionId,
        ?string $paidAt,
    ): ?array {
        $payload = [
            'payment_status' => $paymentStatus,
        ];

        if ($paymentType !== null) {
            $payload['payment_type'] = $paymentType;
        }

        if ($midtransTransactionId !== null) {
            $payload['midtrans_transaction_id'] = $midtransTransactionId;
        }

        if ($paidAt !== null) {
            $payload['paid_at'] = $paidAt;
        }

        return $this->patchAndReturnFirst('transactions', ['order_id' => 'eq.'.$orderId], $payload);
    }

    /**
     * Update a registrant's status directly on the registrations table.
     *
     * @return array<string, mixed>|null
     */
    public function updateRegistrationStatus(int $registrationId, string $status): ?array
    {
        return $this->patchAndReturnFirst(
            'registrations',
            ['id' => 'eq.'.$registrationId],
            ['status' => $status],
        );
    }

    /**
     * Fetch an existing access code for a registrant.
     *
     * @return array<string, mixed>|null
     */
    public function getAccessCodeByRegistrationId(int $registrationId): ?array
    {
        return $this->selectFirst('access_codes', [
            'select' => 'id,registration_id,code,created_at',
            'registration_id' => 'eq.'.$registrationId,
            'limit' => 1,
        ]);
    }

    /**
     * Insert a new 5-letter access code for a registrant.
     *
     * @return array<string, mixed>|null
     */
    public function createAccessCode(int $registrationId, string $code): ?array
    {
        return $this->insertAndReturnFirst('access_codes', [
            'registration_id' => $registrationId,
            'code' => $code,
        ]);
    }

    /**
     * Roll back transactions and registration rows via Supabase REST API when post-registration steps fail.
     */
    public function rollbackRegistration(int $registrationId): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        try {
            $txResponse = $this->client()->delete(
                $this->tableUrl('transactions').'?registration_id=eq.'.$registrationId
            );

            $regResponse = $this->client()->delete(
                $this->tableUrl('registrations').'?id=eq.'.$registrationId
            );

            if (! $txResponse->successful() || ! $regResponse->successful()) {
                Log::error('Failed rolling back registration in Supabase.', [
                    'registration_id' => $registrationId,
                    'tx_status' => $txResponse->status(),
                    'reg_status' => $regResponse->status(),
                ]);

                return false;
            }

            return true;
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase during rollback.', [
                'registration_id' => $registrationId,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Fallback rollback by normalized phone when the inserted registration ID could not be read.
     */
    public function rollbackRegistrationByPhone(string $phone): bool
    {
        if (! $this->isConfigured() || $phone === '') {
            return false;
        }

        try {
            $response = $this->client()->delete(
                $this->tableUrl('registrations').'?phone=eq.'.$phone
            );

            if (! $response->successful()) {
                Log::error('Failed rolling back registration by phone in Supabase.', [
                    'phone' => $phone,
                    'status' => $response->status(),
                ]);

                return false;
            }

            return true;
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase during phone rollback.', [
                'phone' => $phone,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Execute a SELECT query on a Supabase table and return the first row if found.
     *
     * @param  array<string, scalar>  $query
     * @return array<string, mixed>|null
     */
    private function selectFirst(string $table, array $query): ?array
    {
        if (! $this->isConfigured()) {
            Log::error('Supabase credentials are missing in services.supabase configuration.');

            return null;
        }

        try {
            $response = $this->client()->get($this->tableUrl($table), $query);
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase REST API.', [
                'table' => $table,
                'method' => 'GET',
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        return $this->extractFirstRow($response, $table, 'GET');
    }

    /**
     * Execute an INSERT into a Supabase table and return the inserted row.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>|null
     */
    private function insertAndReturnFirst(string $table, array $payload): ?array
    {
        if (! $this->isConfigured()) {
            Log::error('Supabase credentials are missing in services.supabase configuration.');

            return null;
        }

        try {
            $response = $this->client()
                ->withHeaders(['Prefer' => 'return=representation'])
                ->post($this->tableUrl($table), $payload);
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase REST API.', [
                'table' => $table,
                'method' => 'POST',
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        return $this->extractFirstRow($response, $table, 'POST');
    }

    /**
     * Execute a PATCH update on a Supabase table and return the updated row.
     *
     * @param  array<string, scalar>  $filters
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>|null
     */
    private function patchAndReturnFirst(string $table, array $filters, array $payload): ?array
    {
        if (! $this->isConfigured()) {
            Log::error('Supabase credentials are missing in services.supabase configuration.');

            return null;
        }

        $url = $this->tableUrl($table).'?'.http_build_query($filters);

        try {
            $response = $this->client()
                ->withHeaders(['Prefer' => 'return=representation'])
                ->patch($url, $payload);
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase REST API.', [
                'table' => $table,
                'method' => 'PATCH',
                'error' => $exception->getMessage(),
            ]);

            return null;
        }

        return $this->extractFirstRow($response, $table, 'PATCH');
    }

    /**
     * @return array<string, mixed>|null
     */
    private function extractFirstRow(Response $response, string $table, string $method): ?array
    {
        if (! $response->successful()) {
            Log::error('Supabase REST request failed.', [
                'table' => $table,
                'method' => $method,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        }

        $data = $response->json();

        if (! is_array($data) || $data === []) {
            return null;
        }

        $first = array_is_list($data) ? ($data[0] ?? null) : $data;

        return is_array($first) ? $first : null;
    }

    private function tableUrl(string $table): string
    {
        return $this->baseUrl.'/rest/v1/'.$table;
    }

    private function client(): PendingRequest
    {
        $headers = [
            'apikey' => $this->apiKey,
        ];

        // Only send Authorization Bearer when using a legacy JWT key (not opaque sb_publishable_/sb_secret_ keys).
        if (str_starts_with($this->apiKey, 'eyJ')) {
            $headers['Authorization'] = 'Bearer '.$this->apiKey;
        }

        return Http::timeout(10)
            ->withHeaders($headers)
            ->acceptJson();
    }
}
