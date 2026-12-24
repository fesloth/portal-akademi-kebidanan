<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembaruan visi, misi, dan nilai institusi.
 */
class UpdateVisionMissionRequest extends FormRequest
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
            'vision' => ['required', 'string', 'min:20'],
            'missions' => ['required', 'array', 'min:1'],
            'missions.*' => ['required', 'string', 'max:500'],
            'core_values' => ['nullable', 'array'],
            'core_values.*.title' => ['nullable', 'string', 'max:100'],
            'core_values.*.description' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'vision.required' => 'Visi institusi wajib diisi.',
            'vision.min' => 'Visi institusi minimal 20 karakter.',
            'missions.required' => 'Misi institusi minimal berisi satu poin.',
            'missions.min' => 'Misi institusi minimal berisi satu poin.',
            'missions.*.required' => 'Setiap poin misi wajib berisi teks.',
            'missions.*.max' => 'Setiap poin misi maksimal 500 karakter.',
            'core_values.*.max' => 'Nilai institusi terlalu panjang.',
        ];
    }
}
