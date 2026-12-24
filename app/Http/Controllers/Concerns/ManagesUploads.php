<?php

namespace App\Http\Controllers\Concerns;

use App\Services\Storage\ImageStorage;
use App\Services\Storage\ImageStorageException;
use Illuminate\Http\UploadedFile;

/**
 * Helper unggah gambar konten admin melalui layanan ImageStorage
 * (lokal pada FILESYSTEM_DISK=public, Supabase Storage pada FILESYSTEM_DISK=supabase).
 */
trait ManagesUploads
{
    /**
     * Pesan kesalahan upload terakhir (aman ditampilkan, tanpa rahasia).
     */
    private ?string $lastUploadError = null;

    protected function storeUploadedImage(UploadedFile $file, string $directory): ?string
    {
        $this->lastUploadError = null;

        try {
            return app(ImageStorage::class)->store($file, $directory);
        } catch (ImageStorageException $exception) {
            $this->lastUploadError = $exception->getMessage();

            return null;
        }
    }

    protected function deleteUploadedImage(?string $path, string $directory): void
    {
        app(ImageStorage::class)->delete($path, $directory);
    }

    /**
     * Menggabungkan awalan pesan modul dengan penyebab kegagalan yang jelas.
     */
    protected function uploadErrorMessage(string $fallback): string
    {
        if (filled($this->lastUploadError)) {
            return $fallback.' '.$this->lastUploadError;
        }

        return $fallback.' Silakan coba lagi.';
    }
}
