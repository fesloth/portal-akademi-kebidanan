<?php

namespace App\Models;

use App\Models\Concerns\HasContentImage;
use Illuminate\Database\Eloquent\Model;

/**
 * Fasilitas kampus AKBIS.
 */
class Facility extends Model
{
    use HasContentImage;

    public const CATEGORIES = ['Laboratorium', 'Perpustakaan', 'Ruang Praktik', 'Ruang Kuliah'];

    protected $fillable = [
        'name',
        'category',
        'description',
        'image',
    ];

    public function imageUrl(): string
    {
        return $this->imageUrlFor('assets/images/fasilitas-lab.png');
    }
}
