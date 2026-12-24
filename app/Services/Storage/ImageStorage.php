<?php

namespace App\Services\Storage;

use Illuminate\Http\UploadedFile;

/**
 * Kontrak penyimpanan gambar konten AKBIS.
 * Implementasi dipilih otomatis dari FILESYSTEM_DISK:
 * - "public"   -> penyimpanan lokal (storage/app/public)
 * - "supabase" -> Supabase Storage (REST API)
 */
interface ImageStorage
{
    /**
     * Menyimpan gambar ke folder modul dengan nama berkas unik.
     * Mengembalikan path objek yang disimpan, atau null bila gagal.
     */
    public function store(UploadedFile $file, string $directory): ?string;

    /**
     * Menghapus gambar yang dikelola aplikasi di dalam folder modul.
     * Aset bawaan ("assets/...") dan URL eksternal tidak pernah dihapus.
     */
    public function delete(?string $path, ?string $directory = null): bool;

    /**
     * Mengubah path objek menjadi URL yang dapat dibuka browser.
     */
    public function url(?string $path): string;

    /**
     * Menentukan apakah path merupakan gambar unggahan yang dikelola aplikasi.
     */
    public function isManaged(?string $path): bool;
}
