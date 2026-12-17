<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize incoming form fields before validation runs.
     */
    protected function prepareForValidation(): void
    {
        $rawName = trim((string) $this->input('name', ''));
        $normalizedName = (string) preg_replace('/\s+/u', ' ', $rawName);

        $rawEmail = trim((string) $this->input('email', ''));
        $normalizedEmail = Str::lower($rawEmail);

        $rawPhone = (string) $this->input('phone', '');
        $normalizedPhone = $this->normalizePhone($rawPhone);

        $this->merge([
            'name' => $normalizedName,
            'email' => $normalizedEmail,
            'phone' => $normalizedPhone,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[1-9][0-9]{8,14}$/'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:160'],
        ];
    }

    /**
     * Get custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'name.max' => 'Nama lengkap maksimal 120 karakter.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 160 karakter.',
        ];
    }

    /**
     * Convert Indonesian or international phone numbers into canonical digits (e.g. 62812...).
     */
    private function normalizePhone(string $rawPhone): string
    {
        $cleaned = (string) preg_replace('/[\s\-\.\(\)]+/', '', trim($rawPhone));

        if ($cleaned === '') {
            return '';
        }

        if (str_starts_with($cleaned, '+')) {
            $cleaned = substr($cleaned, 1);
        }

        if (str_starts_with($cleaned, '0')) {
            return '62'.substr($cleaned, 1);
        }

        if (str_starts_with($cleaned, '8')) {
            return '62'.$cleaned;
        }

        return $cleaned;
    }
}
