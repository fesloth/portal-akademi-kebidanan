<?php

namespace App\Models;

use App\Models\Concerns\HasContentImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Modul khusus: kegiatan pengabdian masyarakat AKBIS.
 */
class CommunityService extends Model
{
    use HasContentImage;

    /**
     * Kategori kegiatan yang diizinkan pada formulir admin.
     */
    public const CATEGORIES = [
        'Edukasi Kesehatan',
        'Pelayanan Kesehatan',
        'Kesehatan Ibu dan Anak',
        'Penyuluhan Masyarakat',
    ];

    /**
     * Nilai status publikasi yang diizinkan.
     */
    public const STATUSES = ['draft', 'published'];

    /**
     * Folder gambar kegiatan di dalam bucket/penyimpanan konten.
     */
    public const IMAGE_DIRECTORY = 'pengabdian';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'location',
        'event_date',
        'organizer',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    /**
     * Route binding memakai slug agar URL admin dan publik berbasis slug.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Hanya kegiatan yang berstatus published (tampil di halaman publik).
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    /**
     * URL gambar kegiatan.
     * - Gambar bawaan ("assets/images/...") memakai aset publik aplikasi.
     * - Gambar unggahan admin memakai URL dari layanan ImageStorage.
     */
    public function imageUrl(): string
    {
        return $this->imageUrlFor('assets/images/ks-hero.png');
    }

    /**
     * Tanggal pelaksanaan dalam format Indonesia, contoh "14 November 2026".
     */
    public function formattedEventDate(string $format = 'd F Y'): string
    {
        return $this->event_date?->locale('id')->translatedFormat($format) ?? '-';
    }

    /**
     * Ringkasan deskripsi untuk kartu kegiatan.
     */
    public function excerpt(int $limit = 150): string
    {
        return Str::limit(Str::squish((string) $this->description), $limit);
    }

    /**
     * Memecah deskripsi menjadi paragraf berdasarkan baris baru.
     *
     * @return list<string>
     */
    public function descriptionParagraphs(): array
    {
        $parts = preg_split('/\r\n|\r|\n/', trim((string) $this->description)) ?: [];

        return array_values(array_filter(array_map('trim', $parts), static fn (string $line) => $line !== ''));
    }

    /**
     * Label status untuk ditampilkan ke pengguna.
     */
    public function statusLabel(): string
    {
        return $this->status === 'published' ? 'Dipublikasikan' : 'Draft';
    }
}
