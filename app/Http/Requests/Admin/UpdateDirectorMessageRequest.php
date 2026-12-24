<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi pembaruan sambutan direktur.
 */
class UpdateDirectorMessageRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'min:30'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama direktur wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'title.required' => 'Judul sambutan wajib diisi.',
            'body.required' => 'Isi sambutan wajib diisi.',
            'body.min' => 'Isi sambutan minimal 30 karakter.',
            'image.image' => 'Foto direktur harus berupa gambar.',
            'image.mimes' => 'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto melebihi batas maksimal 2 MB.',
        ];
    }
}
