<?php

namespace App\Http\Controllers\Concerns;

use App\Services\Storage\ImageStorage;
use Illuminate\Http\UploadedFile;

/**
 * Helper unggah gambar konten admin melalui layanan ImageStorage
 * (lokal pada FILESYSTEM_DISK=public, Supabase Storage pada FILESYSTEM_DISK=supabase).
 */
trait ManagesUploads
{
    protected function storeUploadedImage(UploadedFile $file, string $directory): ?string
    {
        return app(ImageStorage::class)->store($file, $directory);
    }

    protected function deleteUploadedImage(?string $path, string $directory): void
    {
        app(ImageStorage::class)->delete($path, $directory);
    }
}
