<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembaruan profil institusi.
 */
class UpdateInstitutionProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'short_name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:255'],
            'founded_year' => ['nullable', 'digits:4'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'operational_hours' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'url', 'max:255'],
            'history' => ['required', 'string', 'min:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama institusi wajib diisi.',
            'short_name.required' => 'Nama singkat wajib diisi.',
            'tagline.required' => 'Tagline wajib diisi.',
            'founded_year.digits' => 'Tahun berdiri harus terdiri dari 4 angka.',
            'address.required' => 'Alamat wajib diisi.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'website.url' => 'Format situs web tidak valid.',
            'history.required' => 'Sejarah singkat wajib diisi.',
            'history.min' => 'Sejarah singkat minimal 20 karakter.',
        ];
    }
}
