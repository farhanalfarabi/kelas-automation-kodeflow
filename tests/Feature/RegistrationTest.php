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
            'services.supabase.key' => 'sb_publishable_test_key',
        ]);
    }

    public function test_landing_page_renders_registration_modal_and_endpoint(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('registrations.store'), false);
        $response->assertSee('Daftar Kelas Sekarang');
        $response->assertSee('id="ds-reg-success"', false);
    }

    public function test_valid_registration_is_normalized_and_stored_in_supabase(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response('', 201),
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
                && $request->hasHeader('apikey', 'sb_publishable_test_key')
                && $request->hasHeader('Prefer', 'return=minimal')
                && $request['name'] === 'Budi Santoso'
                && $request['phone'] === '6281234567890'
                && $request['email'] === 'budi.santoso@example.com';
        });
    }

    public function test_duplicate_email_returns_validation_error(): void
    {
        Http::fake([
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                'code' => '23505',
                'details' => null,
                'hint' => null,
                'message' => 'duplicate key value violates unique constraint "registrations_email_unique"',
            ], 409),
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
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response([
                'code' => '23505',
                'details' => null,
                'hint' => null,
                'message' => 'duplicate key value violates unique constraint "registrations_phone_unique"',
            ], 409),
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Siti Aminah',
            'phone' => '+62 812 3456 7890',
            'email' => 'siti@example.com',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['phone']);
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
            'https://example-project.supabase.co/rest/v1/registrations' => Http::response('', 201),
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
}
