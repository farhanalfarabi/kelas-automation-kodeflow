<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    /**
     * Store a new class registration in Supabase via the Data API.
     */
    public function __invoke(StoreRegistrationRequest $request): JsonResponse
    {
        $supabaseUrl = (string) config('services.supabase.url', '');
        $supabaseKey = (string) config('services.supabase.key', '');

        if ($supabaseUrl === '' || $supabaseKey === '') {
            Log::error('Supabase credentials are missing in services.supabase configuration.');

            return response()->json([
                'message' => 'Layanan pendaftaran sedang dalam penyiapan. Silakan coba beberapa saat lagi.',
            ], 503);
        }

        /** @var array{name: string, phone: string, email: string} $validated */
        $validated = $request->validated();

        $baseUrl = (string) preg_replace('#/rest/v1/?$#', '', rtrim($supabaseUrl, '/'));

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'apikey' => $supabaseKey,
                    'Prefer' => 'return=minimal',
                ])
                ->acceptJson()
                ->post($baseUrl.'/rest/v1/registrations', [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                ]);
        } catch (ConnectionException $exception) {
            Log::error('Failed connecting to Supabase Data API.', [
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => 'Koneksi ke server pendaftaran sedang sibuk. Silakan coba lagi sebentar lagi.',
            ], 502);
        }

        if ($response->successful()) {
            return response()->json([
                'message' => 'Pendaftaran kamu berhasil disimpan! Tim Kodeflow akan segera menghubungi kamu melalui WhatsApp atau email untuk informasi selanjutnya.',
            ], 201);
        }

        $errorCode = (string) $response->json('code', '');
        $errorMessage = (string) $response->json('message', '');

        if ($response->status() === 409 || $errorCode === '23505') {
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
}
