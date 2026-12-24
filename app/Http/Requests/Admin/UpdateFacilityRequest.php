<?php

namespace App\Http\Requests\Admin;

/**
 * Validasi pengeditan fasilitas kampus.
 */
class UpdateFacilityRequest extends StoreFacilityRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['remove_image'] = ['nullable', 'boolean'];

        return $rules;
    }
}
