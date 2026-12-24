<?php

namespace App\Http\Requests\Admin;

/**
 * Validasi pengeditan berita kampus.
 * Foto opsional: bila tidak diunggah, foto lama dipertahankan.
 */
class UpdateNewsRequest extends StoreNewsRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['image'] = ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $rules['remove_image'] = ['nullable', 'boolean'];

        return $rules;
    }
}
