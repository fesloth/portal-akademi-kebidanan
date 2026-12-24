<?php

namespace App\Models\Concerns;

use App\Services\Storage\ImageStorage;
use Illuminate\Support\Str;

/**
 * Helper gambar konten untuk model yang memiliki kolom "image".
 * - Aset bawaan ("assets/images/...") memakai folder public aplikasi.
 * - URL penuh dan path absolut dipakai apa adanya.
 * - Berkas unggahan admin diubah menjadi URL oleh layanan ImageStorage
 *   (lokal /storage/... atau Supabase Storage public URL).
 */
trait HasContentImage
{
    public function imageUrlFor(?string $fallback = null): string
    {
        if (blank($this->image)) {
            return asset($fallback ?? 'assets/images/hero-campus.png');
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '/'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'assets/')) {
            return asset($this->image);
        }

        $url = app(ImageStorage::class)->url($this->image);

        return $url !== '' ? $url : asset($fallback ?? 'assets/images/hero-campus.png');
    }

    /**
     * Gambar dikelola aplikasi (tersimpan di penyimpanan konten) sehingga aman untuk dihapus.
     */
    public function hasManagedImage(): bool
    {
        return app(ImageStorage::class)->isManaged($this->image);
    }
}
