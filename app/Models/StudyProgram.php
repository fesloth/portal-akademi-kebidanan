<?php

namespace App\Models;

use App\Models\Concerns\HasContentImage;
use Illuminate\Database\Eloquent\Model;

/**
 * Program studi AKBIS.
 */
class StudyProgram extends Model
{
    use HasContentImage;

    public const LEVELS = ['Diploma III', 'Diploma IV', 'Sarjana Terapan'];

    protected $fillable = [
        'name',
        'level',
        'degree',
        'duration',
        'accreditation',
        'description',
        'image',
    ];

    public function imageUrl(): string
    {
        return $this->imageUrlFor('assets/images/prodi-praktik.png');
    }
}
