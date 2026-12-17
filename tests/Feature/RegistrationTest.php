<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RegistrationTest extends TestCase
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
        ]);
    }

    public function test_landing_page_renders_registration_modal_and_endpoint(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('registrations.store'), false);
        $response->assertSee('Daftar Kelas Sekarang');
        $response->assertSee('id="ds-reg-success"', false);
        $response->assertSee('id="ds-reg-pay-btn"', false);
        $response->assertSee('Rp 100.000');
    }

    public function test_valid_registration_is_normalized_and_stored_in_supabase(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                ['id' => 1, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi.santoso@example.com'],
            ], 201),
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-1',
            ], 201),
            'https://example-project.supabase.co/rest/v1/transactions' => Http::response([
                ['id' => 1, 'order_id' => 'KF-AUTO-1'],
            ], 201),
            'https://waha.example.com/api/sendText' => Http::response(['id' => 'msg-1'], 201),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => '  Budi   Santoso  ',
            'phone' => '0812-3456-7890',
            'email' => '  Budi.Santoso@Example.COM ',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['message']);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://example-project.supabase.co/rest/v1/registrations'
                && $request->method() === 'POST'
                && $request->hasHeader('apikey', 'sb_secret_test_key')
                && ! $request->hasHeader('Authorization')
                && $request->hasHeader('Prefer', 'return=representation')
                && $request['name'] === 'Budi Santoso'
                && $request['phone'] === '6281234567890'
                && $request['email'] === 'budi.santoso@example.com';
        });
    }

    public function test_duplicate_email_returns_validation_error(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response([
                        'code' => '23505',
                        'details' => null,
                        'hint' => null,
                        'message' => 'duplicate key value violates unique constraint "registrations_email_unique"',
                    ], 409);
                }

                return Http::response([], 200);
            },
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_duplicate_phone_returns_validation_error(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response([
                        'code' => '23505',
                        'details' => null,
                        'hint' => null,
                        'message' => 'duplicate key value violates unique constraint "registrations_phone_unique"',
                    ], 409);
                }

                return Http::response([
                    ['id' => 3, 'name' => 'Other User', 'phone' => '6281234567890', 'email' => 'other@example.com', 'status' => 'pending'],
                ], 200);
            },
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Siti Aminah',
            'phone' => '+62 812 3456 7890',
            'email' => 'siti@example.com',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['phone']);
    }

    public function test_expired_unpaid_registrant_gets_new_payment_link_without_resending_whatsapp(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response([
                        'code' => '23505',
                        'message' => 'duplicate key value violates unique constraint "registrations_phone_unique"',
                    ], 409);
                }

                return Http::response([
                    ['id' => 7, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi@example.com', 'status' => 'pending'],
                ], 200);
            },
            'https://example-project.supabase.co/rest/v1/transactions*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response([['id' => 12, 'order_id' => 'KF-AUTO-RENEWED']], 201);
                }

                return Http::response([], 200);
            },
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-new',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-new',
            ], 201),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertOk()
            ->assertJson([
                'payment_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-new',
                'waha_sent' => false,
            ]);

        Http::assertNotSent(fn (Request $request): bool => $request->url() === 'https://waha.example.com/api/sendText');
    }

    public function test_already_paid_registrant_cannot_renew_payment_link(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response([
                        'code' => '23505',
                        'message' => 'duplicate key value violates unique constraint "registrations_phone_unique"',
                    ], 409);
                }

                return Http::response([
                    ['id' => 7, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi@example.com', 'status' => 'paid'],
                ], 200);
            },
        ]);

        $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['phone']);

        Http::assertNotSent(fn (Request $request): bool => $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions');
    }

    public function test_invalid_inputs_are_rejected_before_calling_supabase(): void
    {
        Http::fake();

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'A',
            'phone' => '123',
            'email' => 'bukan-email',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'email']);

        Http::assertNothingSent();
    }

    public function test_missing_supabase_configuration_returns_service_unavailable(): void
    {
        Http::fake();

        config([
            'services.supabase.url' => '',
            'services.supabase.key' => '',
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertStatus(503);
        Http::assertNothingSent();
    }

    public function test_supabase_url_with_rest_v1_suffix_is_normalized(): void
    {
        config([
            'services.supabase.url' => 'https://example-project.supabase.co/rest/v1/',
        ]);

        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                ['id' => 1, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi@example.com'],
            ], 201),
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-1',
            ], 201),
            'https://example-project.supabase.co/rest/v1/transactions' => Http::response([
                ['id' => 1, 'order_id' => 'KF-AUTO-1'],
            ], 201),
            'https://waha.example.com/api/sendText' => Http::response(['id' => 'msg-1'], 201),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertCreated();

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://example-project.supabase.co/rest/v1/registrations';
        });
    }

    public function test_registration_dispatches_midtrans_link_to_user_whatsapp_via_waha(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                ['id' => 7, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi@example.com'],
            ], 201),
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-abc',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-abc',
            ], 201),
            'https://example-project.supabase.co/rest/v1/transactions' => Http::response([
                ['id' => 11, 'order_id' => 'KF-AUTO-TEST'],
            ], 201),
            'https://waha.example.com/api/sendText' => Http::response(['id' => 'msg-99'], 201),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertCreated()
            ->assertJson([
                'waha_sent' => true,
            ]);

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://waha.example.com/api/sendText'
                && $request->hasHeader('X-Api-Key', 'waha-secret-key')
                && $request['session'] === 'default'
                && $request['chatId'] === '6281234567890@c.us'
                && str_contains((string) $request['text'], 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-abc');
        });
    }

    public function test_registration_rolls_back_transaction_and_registrant_when_waha_fails(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                ['id' => 7, 'name' => 'Budi Santoso', 'phone' => '6281234567890', 'email' => 'budi@example.com'],
            ], 201),
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-abc',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-abc',
            ], 201),
            'https://example-project.supabase.co/rest/v1/transactions' => Http::response([
                ['id' => 11, 'order_id' => 'KF-AUTO-TEST'],
            ], 201),
            'https://waha.example.com/api/sendText' => Http::response(['error' => 'WAHA down'], 500),
            'https://example-project.supabase.co/rest/v1/transactions?registration_id=eq.7' => Http::response('', 204),
            'https://example-project.supabase.co/rest/v1/registrations?id=eq.7' => Http::response('', 204),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ]);

        $response->assertStatus(502)
            ->assertJson([
                'waha_sent' => false,
            ]);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'DELETE'
            && $request->url() === 'https://example-project.supabase.co/rest/v1/transactions?registration_id=eq.7');

        Http::assertSent(fn (Request $request): bool => $request->method() === 'DELETE'
            && $request->url() === 'https://example-project.supabase.co/rest/v1/registrations?id=eq.7');
    }

    public function test_registration_rolls_back_by_phone_when_inserted_id_and_lookup_both_fail(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations*' => function (Request $request) {
                if ($request->method() === 'POST') {
                    return Http::response('', 201);
                }

                if ($request->method() === 'GET') {
                    return Http::response([], 200);
                }

                return Http::response('', 204);
            },
        ]);

        $this->postJson(route('registrations.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
        ])
            ->assertStatus(502)
            ->assertJson(['waha_sent' => false]);

        Http::assertSent(fn (Request $request): bool => $request->method() === 'DELETE'
            && $request->url() === 'https://example-project.supabase.co/rest/v1/registrations?phone=eq.6281234567890');
    }
}
