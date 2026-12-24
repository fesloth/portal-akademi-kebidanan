<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Visi, misi, dan nilai-nilai institusi AKBIS.
 * missions dan core_values disimpan sebagai array JSON.
 */
class VisionMission extends Model
{
    protected $fillable = [
        'vision',
        'missions',
        'core_values',
    ];

    protected function casts(): array
    {
        return [
            'missions' => 'array',
            'core_values' => 'array',
        ];
    }

    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }
}
