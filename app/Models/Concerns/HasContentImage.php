<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper gambar konten untuk model yang memiliki kolom "image".
 * - Aset bawaan ("assets/images/...") memakai folder public aplikasi.
 * - URL penuh dan path absolut dipakai apa adanya.
 * - Berkas unggahan admin memakai disk "uploads" (lokal / Supabase Storage).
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

        if (config('filesystems.disks.uploads.driver') === 'local') {
            return asset('storage/'.$this->image);
        }

        return Storage::disk('uploads')->url($this->image);
    }

    /**
     * Gambar dikelola aplikasi (tersimpan di disk uploads) sehingga aman untuk dihapus.
     */
    public function hasManagedImage(): bool
    {
        return filled($this->image)
            && ! Str::startsWith($this->image, ['assets/', 'http://', 'https://', '/']);
    }
}
