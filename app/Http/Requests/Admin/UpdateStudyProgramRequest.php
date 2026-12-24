<?php

namespace App\Http\Requests\Admin;

/**
 * Validasi pengeditan program studi.
 */
class UpdateStudyProgramRequest extends StoreStudyProgramRequest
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
