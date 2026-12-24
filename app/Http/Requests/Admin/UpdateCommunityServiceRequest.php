<?php

namespace App\Http\Requests\Admin;

/**
 * Validasi pengeditan kegiatan pengabdian masyarakat.
 * Foto bersifat opsional: bila tidak diunggah, foto lama dipertahankan.
 */
class UpdateCommunityServiceRequest extends StoreCommunityServiceRequest
{
    /**
     * Aturan validasi edit kegiatan (gambar tidak wajib).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        $rules['image'] = ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $rules;
    }
}
