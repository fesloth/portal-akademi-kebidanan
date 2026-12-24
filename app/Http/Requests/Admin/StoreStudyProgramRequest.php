<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penambahan program studi.
 */
class StoreStudyProgramRequest extends FormRequest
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
            'level' => ['required', 'string', Rule::in(StudyProgram::LEVELS)],
            'degree' => ['required', 'string', 'max:50'],
            'duration' => ['required', 'string', 'max:100'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.min' => 'Nama program studi minimal 3 karakter.',
            'name.max' => 'Nama program studi maksimal 255 karakter.',
            'level.required' => 'Jenjang wajib dipilih.',
            'level.in' => 'Jenjang tidak valid.',
            'degree.required' => 'Gelar lulusan wajib diisi.',
            'degree.max' => 'Gelar lulusan maksimal 50 karakter.',
            'duration.required' => 'Masa studi wajib diisi.',
            'duration.max' => 'Masa studi maksimal 100 karakter.',
            'accreditation.max' => 'Peringkat akreditasi maksimal 100 karakter.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'description.min' => 'Deskripsi program studi minimal 20 karakter.',
            'image.image' => 'Foto harus berupa gambar.',
            'image.mimes' => 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto melebihi batas maksimal 2 MB.',
        ];
    }
}
