<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penambahan fasilitas kampus.
 */
class StoreFacilityRequest extends FormRequest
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
            'category' => ['required', 'string', Rule::in(Facility::CATEGORIES)],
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
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.min' => 'Nama fasilitas minimal 3 karakter.',
            'name.max' => 'Nama fasilitas maksimal 255 karakter.',
            'category.required' => 'Kategori fasilitas wajib dipilih.',
            'category.in' => 'Kategori fasilitas tidak valid.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'description.min' => 'Deskripsi fasilitas minimal 20 karakter.',
            'image.image' => 'Foto harus berupa gambar.',
            'image.mimes' => 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto melebihi batas maksimal 2 MB.',
        ];
    }
}
