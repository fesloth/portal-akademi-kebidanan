<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pengumuman akademik dan umum AKBIS.
 */
class Announcement extends Model
{
    public const STATUSES = ['draft', 'published'];

    public const CATEGORIES = ['Akademik', 'Kemahasiswaan', 'Beasiswa', 'Umum'];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'is_priority',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_priority' => 'boolean',
            'published_at' => 'date',
        ];
    }

    /**
     * Hanya pengumuman yang berstatus published (tampil di halaman publik).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function formattedDate(string $format = 'd F Y'): string
    {
        return $this->published_at?->locale('id')->translatedFormat($format) ?? '-';
    }

    public function excerptText(int $limit = 180): string
    {
        return Str::limit(Str::squish((string) $this->excerpt), $limit);
    }

    /**
     * @return list<string>
     */
    public function paragraphs(): array
    {
        $parts = preg_split('/\r\n|\r|\n/', trim((string) $this->content)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $line) => $line !== ''));
    }

    public function statusLabel(): string
    {
        return $this->status === 'published' ? 'Dipublikasikan' : 'Draft';
    }
}
