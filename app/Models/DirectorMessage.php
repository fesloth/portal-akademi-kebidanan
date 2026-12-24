<?php

namespace App\Models;

use App\Models\Concerns\HasContentImage;
use Illuminate\Database\Eloquent\Model;

/**
 * Sambutan direktur AKBIS.
 */
class DirectorMessage extends Model
{
    use HasContentImage;

    protected $fillable = [
        'name',
        'position',
        'title',
        'body',
        'image',
    ];

    public function imageUrl(): string
    {
        return $this->imageUrlFor('assets/images/direktur.png');
    }

    /**
     * @return list<string>
     */
    public function paragraphs(): array
    {
        $parts = preg_split('/\r\n|\r|\n/', trim((string) $this->body)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $line) => $line !== ''));
    }

    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }
}
