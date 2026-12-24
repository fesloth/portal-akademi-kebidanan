<?php

namespace App\Models;

use App\Models\Concerns\HasContentImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Berita kampus AKBIS.
 */
class News extends Model
{
    use HasContentImage;

    public const STATUSES = ['draft', 'published'];

    public const CATEGORIES = ['Akademik', 'Kemahasiswaan', 'Kerja Sama', 'Prestasi'];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'image_alt',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    /**
     * Hanya berita yang berstatus published (tampil di halaman publik).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function imageUrl(): string
    {
        return $this->imageUrlFor('assets/images/hero-campus.png');
    }

    public function imageAlt(): string
    {
        return filled($this->image_alt) ? $this->image_alt : 'Foto '.$this->title;
    }

    public function formattedDate(string $format = 'd F Y'): string
    {
        return $this->published_at?->locale('id')->translatedFormat($format) ?? '-';
    }

    public function excerptText(int $limit = 160): string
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
