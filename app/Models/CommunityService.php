<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Modul khusus: kegiatan pengabdian masyarakat AKBIS.
 */
class CommunityService extends Model
{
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
     * Nama disk penyimpanan gambar kegiatan (lihat config/filesystems.php).
     */
    public const IMAGE_DISK = 'uploads';

    /**
     * Folder tempat gambar kegiatan disimpan di dalam disk.
     */
    public const IMAGE_DIRECTORY = 'community-services';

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
     * - Gambar unggahan admin memakai URL disk "uploads" (/storage/... atau URL remote).
     */
    public function imageUrl(): string
    {
        if (blank($this->image)) {
            return asset('assets/images/ks-hero.png');
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'assets/')) {
            return asset($this->image);
        }

        if (config('filesystems.disks.uploads.driver') === 'local') {
            return asset('storage/'.$this->image);
        }

        return Storage::disk(self::IMAGE_DISK)->url($this->image);
    }

    /**
     * Apakah gambar dikelola oleh aplikasi (tersimpan di disk uploads).
     * Gambar bawaan di public/assets tidak dianggap dikelola agar tidak ikut terhapus.
     */
    public function hasManagedImage(): bool
    {
        return filled($this->image)
            && ! Str::startsWith($this->image, ['assets/', 'http://', 'https://', '/']);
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
