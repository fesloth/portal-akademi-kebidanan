<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper unggah gambar konten admin ke disk "uploads".
 * Penggantian/penghapusan hanya menyentuh berkas di dalam folder modul,
 * sehingga aset bawaan public/assets/images tidak pernah ikut terhapus.
 */
trait ManagesUploads
{
    protected function storeUploadedImage(UploadedFile $file, string $directory): string|false
    {
        return $file->store($directory, 'uploads');
    }

    protected function deleteUploadedImage(?string $path, string $directory): void
    {
        if (filled($path) && Str::startsWith($path, $directory.'/')) {
            Storage::disk('uploads')->delete($path);
        }
    }
}
