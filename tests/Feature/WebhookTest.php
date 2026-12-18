<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => 'https://example-project.supabase.co',
            'services.supabase.key' => 'sb_secret_test_key',
            'services.waha.base_url' => 'https://waha.example.com',
            'services.waha.api_key' => 'waha-secret-key',
            'services.waha.session' => 'default',
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.snap_url' => 'https://app.sandbox.midtrans.com/snap/v1/transactions',
            'services.kelas.price' => 100000,
            'services.kelas.expiry_hours' => 24,
        ]);
    }

    public function test_waha_webhook_endpoint_is_removed(): void
    {
        $this->postJson('/api/webhook/waha', [])->assertNotFound();
    }

    public function test_midtrans_webhook_health_endpoint_returns_ready(): void
    {
        $this->getJson(route('webhook.midtrans.health'))
            ->assertOk()
            ->assertJson(['status' => 'ready']);
    }

    public function test_midtrans_webhook_rejects_invalid_signature(): void
    {
        $this->postJson(route('webhook.midtrans.handle'), [
            'order_id' => 'KF-AUTO-123',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertUnauthorized();
    }

    public function test_midtrans_webhook_returns_ok_for_dashboard_test_notification(): void
    {
        Http::fake();

        $this->postMidtransWebhook([
            'order_id' => 'payment_notif_test_G638576142_e3520b17',
            'status_code' => '200',
            'gross_amount' => '105000.00',
            'transaction_status' => 'settlement',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'test_notification_ok',
            ]);

        Http::assertNothingSent();
    }

    public function test_midtrans_webhook_returns_not_found_for_unknown_order(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => Http::response([], 200),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-UNKNOWN',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
        ])
            ->assertNotFound()
            ->assertJson(['status' => 'order_not_found']);
    }

    public function test_midtrans_webhook_updates_transaction_assigns_5_letter_code_and_sends_waha(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        [
                            'id' => 10,
                            'registration_id' => 1,
                            'order_id' => 'KF-AUTO-123',
                            'gross_amount' => 100000,
                            'payment_status' => 'pending',
                            'midtrans_transaction_id' => null,
                            'registrations' => [
                                'id' => 1,
                                'name' => 'Budi Santoso',
                                'phone' => '6281234567890',
                                'email' => 'budi@example.com',
                                'status' => 'pending',
                            ],
                        ],
                    ], 200);
                }

                return Http::response([
                    ['id' => 10, 'order_id' => 'KF-AUTO-123', 'payment_status' => 'settlement'],
                ], 200);
            },
            'https://example-project.supabase.co/rest/v1/registrations*' => Http::response([
                ['id' => 1, 'status' => 'paid'],
            ], 200),
            'https://example-project.supabase.co/rest/v1/access_codes*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([], 200);
                }

                return Http::response([
                    [
                        'id' => 1,
                        'registration_id' => $request['registration_id'],
                        'code' => $request['code'],
                    ],
                ], 201);
            },
            'https://waha.example.com/api/sendText' => Http::response(['id' => 'msg-paid-1'], 201),
        ]);

        $response = $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-123',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'mid-tx-999',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'paid',
                'order_id' => 'KF-AUTO-123',
                'payment_status' => 'settlement',
                'is_paid' => true,
                'waha_sent' => true,
            ]);

        $accessCode = (string) $response->json('access_code');
        $this->assertMatchesRegularExpression('/^[A-Z]{5}$/', $accessCode);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && str_starts_with($request->url(), 'https://example-project.supabase.co/rest/v1/registrations')
            && $request['status'] === 'paid');

        Http::assertSent(function (Request $request) use ($accessCode): bool {
            return $request->url() === 'https://waha.example.com/api/sendText'
                && $request['chatId'] === '6281234567890@c.us'
                && str_contains((string) $request['text'], $accessCode);
        });
    }

    public function test_midtrans_webhook_returns_500_when_waha_fails_without_marking_paid(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        [
                            'id' => 10,
                            'registration_id' => 1,
                            'order_id' => 'KF-AUTO-123',
                            'gross_amount' => 100000,
                            'payment_status' => 'pending',
                            'midtrans_transaction_id' => null,
                            'registrations' => [
                                'id' => 1,
                                'name' => 'Budi Santoso',
                                'phone' => '6281234567890',
                                'status' => 'pending',
                            ],
                        ],
                    ], 200);
                }

                return Http::response([
                    ['id' => 10, 'order_id' => 'KF-AUTO-123', 'payment_status' => 'settlement'],
                ], 200);
            },
            'https://example-project.supabase.co/rest/v1/access_codes*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([], 200);
                }

                return Http::response([
                    ['id' => 1, 'registration_id' => 1, 'code' => 'KDFWX'],
                ], 201);
            },
            'https://waha.example.com/api/sendText' => Http::response(['error' => 'WAHA restarting'], 500),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-123',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'mid-tx-999',
        ])
            ->assertStatus(500)
            ->assertJson([
                'success' => false,
                'status' => 'waha_delivery_failed',
                'access_code' => 'KDFWX',
                'waha_sent' => false,
            ]);

        Http::assertNotSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && str_starts_with($request->url(), 'https://example-project.supabase.co/rest/v1/registrations'));
    }

    public function test_midtrans_webhook_retry_reuses_existing_code_and_marks_paid_after_waha_recovers(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => Http::response([
                [
                    'id' => 10,
                    'registration_id' => 1,
                    'order_id' => 'KF-AUTO-123',
                    'gross_amount' => 100000,
                    'payment_status' => 'settlement',
                    'midtrans_transaction_id' => 'mid-tx-999',
                    'registrations' => [
                        'id' => 1,
                        'name' => 'Budi Santoso',
                        'phone' => '6281234567890',
                        'status' => 'pending',
                    ],
                ],
            ], 200),
            'https://example-project.supabase.co/rest/v1/access_codes*' => Http::response([
                ['id' => 1, 'registration_id' => 1, 'code' => 'KDFWX'],
            ], 200),
            'https://example-project.supabase.co/rest/v1/registrations*' => Http::response([
                ['id' => 1, 'status' => 'paid'],
            ], 200),
            'https://waha.example.com/api/sendText' => Http::response(['id' => 'msg-retry-ok'], 201),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-123',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'mid-tx-999',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'paid',
                'access_code' => 'KDFWX',
                'waha_sent' => true,
            ]);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && str_starts_with($request->url(), 'https://example-project.supabase.co/rest/v1/registrations')
            && $request['status'] === 'paid');
    }

    public function test_midtrans_webhook_ignores_replay_on_already_settled_and_paid_order(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => Http::response([
                [
                    'id' => 10,
                    'registration_id' => 1,
                    'order_id' => 'KF-AUTO-123',
                    'gross_amount' => 100000,
                    'payment_status' => 'settlement',
                    'midtrans_transaction_id' => 'mid-tx-999',
                    'registrations' => [
                        'id' => 1,
                        'name' => 'Budi Santoso',
                        'phone' => '6281234567890',
                        'status' => 'paid',
                    ],
                ],
            ], 200),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-123',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'mid-tx-999',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'already_processed',
                'is_paid' => true,
            ]);

        Http::assertNotSent(fn (Request $request): bool => $request->url() === 'https://waha.example.com/api/sendText');
    }

    public function test_midtrans_webhook_ignores_delayed_pending_after_terminal_failure(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => Http::response([
                [
                    'id' => 10,
                    'registration_id' => 1,
                    'order_id' => 'KF-AUTO-EXPIRED',
                    'gross_amount' => 100000,
                    'payment_status' => 'expire',
                    'midtrans_transaction_id' => 'mid-tx-exp',
                    'registrations' => [
                        'id' => 1,
                        'name' => 'Budi Santoso',
                        'phone' => '6281234567890',
                        'status' => 'pending',
                    ],
                ],
            ], 200),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-EXPIRED',
            'status_code' => '201',
            'gross_amount' => '100000.00',
            'transaction_status' => 'pending',
            'transaction_id' => 'mid-tx-exp',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'already_processed',
                'payment_status' => 'expire',
                'is_paid' => false,
            ]);

        Http::assertNotSent(fn (Request $request): bool => $request->method() === 'PATCH');
    }

    public function test_midtrans_webhook_handles_refund_and_updates_registration_status(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        [
                            'id' => 11,
                            'registration_id' => 2,
                            'order_id' => 'KF-AUTO-REFUND',
                            'gross_amount' => 100000,
                            'payment_status' => 'settlement',
                            'midtrans_transaction_id' => 'mid-tx-ref',
                            'registrations' => [
                                'id' => 2,
                                'name' => 'Siti Aminah',
                                'phone' => '6281234567891',
                                'status' => 'paid',
                            ],
                        ],
                    ], 200);
                }

                return Http::response([
                    ['id' => 11, 'order_id' => 'KF-AUTO-REFUND', 'payment_status' => 'refund'],
                ], 200);
            },
            'https://example-project.supabase.co/rest/v1/registrations*' => Http::response([
                ['id' => 2, 'status' => 'refunded'],
            ], 200),
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-REFUND',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'refund',
            'transaction_id' => 'mid-tx-ref',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'refunded',
                'payment_status' => 'refund',
                'is_paid' => false,
            ]);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && str_starts_with($request->url(), 'https://example-project.supabase.co/rest/v1/registrations')
            && $request['status'] === 'refunded');
    }

    public function test_midtrans_webhook_treats_capture_with_fraud_deny_as_denied_not_paid(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/transactions*' => function (Request $request) {
                if ($request->method() === 'GET') {
                    return Http::response([
                        [
                            'id' => 12,
                            'registration_id' => 3,
                            'order_id' => 'KF-AUTO-FRAUD',
                            'gross_amount' => 100000,
                            'payment_status' => 'pending',
                            'midtrans_transaction_id' => null,
                            'registrations' => [
                                'id' => 3,
                                'name' => 'Test User',
                                'phone' => '6281234567892',
                                'status' => 'pending',
                            ],
                        ],
                    ], 200);
                }

                return Http::response([
                    ['id' => 12, 'order_id' => 'KF-AUTO-FRAUD', 'payment_status' => 'deny'],
                ], 200);
            },
        ]);

        $this->postMidtransWebhook([
            'order_id' => 'KF-AUTO-FRAUD',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'transaction_status' => 'capture',
            'fraud_status' => 'deny',
            'transaction_id' => 'mid-tx-fraud',
        ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'status' => 'updated',
                'payment_status' => 'deny',
                'is_paid' => false,
                'access_code' => null,
                'waha_sent' => false,
            ]);

        Http::assertNotSent(fn (Request $request): bool => $request->url() === 'https://waha.example.com/api/sendText');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postMidtransWebhook(array $payload)
    {
        $signature = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'SB-Mid-server-test',
        );

        return $this->postJson(route('webhook.midtrans.handle'), array_merge($payload, [
            'signature_key' => $signature,
        ]));
    }
}
