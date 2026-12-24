<?php

namespace App\Services\Storage;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Layanan penyimpanan gambar konten AKBIS (lokal atau Supabase Storage).
 *
 * - FILESYSTEM_DISK=public   -> berkas disimpan di storage/app/public (disk "public").
 * - FILESYSTEM_DISK=supabase -> berkas disimpan di Supabase Storage REST API.
 * - Nilai default lain (mis. "local") tetap memakai penyimpanan lokal agar
 *   pengembangan lokal tidak berubah.
 *
 * Database hanya menyimpan path objek (contoh: "berita/uuid.png"), bukan URL penuh.
 */
class ImageStorageService implements ImageStorage
{
    /**
     * Folder yang diizinkan di dalam bucket akbis-images.
     */
    public const DIRECTORIES = [
        'pengabdian',
        'berita',
        'program-studi',
        'fasilitas',
        'direktur',
        'profil',
    ];

    /**
     * Folder lama (sebelum standarisasi) agar data lama tetap dapat dibaca
     * dan dihapus dengan aman saat diganti.
     */
    public const LEGACY_DIRECTORIES = [
        'pengabdian' => ['community-services'],
        'berita' => ['news'],
        'program-studi' => ['study-programs'],
        'fasilitas' => ['facilities'],
        'direktur' => ['director'],
    ];

    /**
     * Ekstensi yang diizinkan (validasi utama tetap di Form Request).
     */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function __construct(private readonly SupabaseStorageAdapter $supabase) {}

    public function store(UploadedFile $file, string $directory): ?string
    {
        if (! $this->isAllowedDirectory($directory)) {
            Log::warning('Folder penyimpanan gambar tidak diizinkan.', ['directory' => $directory]);

            return null;
        }

        $extension = $this->resolveExtension($file);
        if ($extension === null) {
            return null;
        }

        // Nama berkas unik berbasis UUID mencegah bentrok antar-unggahan.
        $filename = Str::uuid()->toString().'.'.$extension;
        $path = $directory.'/'.$filename;

        try {
            if ($this->usesSupabase()) {
                $contents = file_get_contents($file->getRealPath());
                if ($contents === false) {
                    return null;
                }

                $mimeType = $file->getMimeType() ?: 'application/octet-stream';

                return $this->supabase->upload($path, $contents, $mimeType) ? $path : null;
            }

            $stored = Storage::disk('public')->putFileAs($directory, $file, $filename);

            return $stored === false ? null : $path;
        } catch (Throwable $exception) {
            Log::warning('Gagal menyimpan gambar konten.', [
                'path' => $path,
                'exception' => $exception::class,
            ]);

            return null;
        }
    }

    public function delete(?string $path, ?string $directory = null): bool
    {
        if (! $this->isManaged($path)) {
            return false;
        }

        $path = (string) $path;

        if ($directory !== null && ! $this->pathBelongsToDirectory($path, $directory)) {
            return false;
        }

        try {
            if ($this->usesSupabase()) {
                return $this->supabase->delete($path);
            }

            return Storage::disk('public')->delete($path);
        } catch (Throwable $exception) {
            Log::warning('Gagal menghapus gambar konten.', [
                'path' => $path,
                'exception' => $exception::class,
            ]);

            return false;
        }
    }

    public function url(?string $path): string
    {
        if (blank($path)) {
            return '';
        }

        $path = (string) $path;

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'assets/')) {
            return asset($path);
        }

        if ($this->usesSupabase()) {
            return $this->supabase->publicUrl($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public function isManaged(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $path = (string) $path;

        if (Str::startsWith($path, ['assets/', 'http://', 'https://', '/'])) {
            return false;
        }

        if (str_contains($path, '..') || str_contains($path, '\\')) {
            return false;
        }

        $segment = explode('/', $path, 2)[0] ?? '';

        return in_array($segment, $this->allManagedDirectories(), true) && str_contains($path, '/');
    }

    public function usesSupabase(): bool
    {
        return config('filesystems.default') === 'supabase';
    }

    private function isAllowedDirectory(string $directory): bool
    {
        return in_array($directory, self::DIRECTORIES, true);
    }

    private function pathBelongsToDirectory(string $path, string $directory): bool
    {
        if (! $this->isAllowedDirectory($directory)) {
            return false;
        }

        $allowed = array_merge([$directory], self::LEGACY_DIRECTORIES[$directory] ?? []);

        foreach ($allowed as $prefix) {
            if (Str::startsWith($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return list<string>
     */
    private function allManagedDirectories(): array
    {
        $legacy = array_merge([], ...array_values(self::LEGACY_DIRECTORIES));

        return array_values(array_unique(array_merge(self::DIRECTORIES, $legacy)));
    }

    private function resolveExtension(UploadedFile $file): ?string
    {
        $extension = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension()));

        return in_array($extension, self::ALLOWED_EXTENSIONS, true) ? $extension : null;
    }
}
