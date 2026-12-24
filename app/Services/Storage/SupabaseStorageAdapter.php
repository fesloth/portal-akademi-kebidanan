<?php

namespace App\Services\Storage;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Adapter Supabase Storage REST API memakai Laravel HTTP Client.
 *
 * Autentikasi:
 * - Secret key baru Supabase ("sb_secret_...") dan legacy service_role JWT
 *   sama-sama dikirim pada header "apikey" dan "Authorization: Bearer ...".
 *   Kedua header ini diterima oleh Storage REST API Supabase dan tidak pernah
 *   dikirim ke browser.
 *
 * Berkas hanya diunggah/dihapus dari server (panel admin). Tidak ada policy
 * Storage yang mengizinkan pengunjung umum melakukan upload atau delete.
 */
class SupabaseStorageAdapter
{
    /**
     * Apakah URL, secret key, dan bucket sudah terkonfigurasi.
     */
    public function isConfigured(): bool
    {
        return filled($this->baseUrl())
            && filled($this->secretKey())
            && filled($this->bucket());
    }

    /**
     * Mengunggah berkas biner ke bucket. Path unik sudah dibuat oleh service.
     */
    public function upload(string $path, string $contents, string $mimeType): bool
    {
        if (! $this->isConfigured()) {
            Log::warning('Supabase Storage belum dikonfigurasi. Unggah gambar dilewati.', [
                'path' => $path,
            ]);

            return false;
        }

        try {
            $response = Http::withHeaders($this->authHeaders() + ['x-upsert' => 'true'])
                ->timeout($this->timeout())
                ->withBody($contents, $mimeType)
                ->post($this->objectEndpoint($path));

            if ($response->successful()) {
                return true;
            }

            Log::warning('Supabase Storage gagal mengunggah gambar.', [
                'path' => $path,
                'status' => $response->status(),
            ]);

            return false;
        } catch (Throwable $exception) {
            Log::warning('Supabase Storage tidak dapat dihubungi saat mengunggah gambar.', [
                'path' => $path,
                'exception' => $exception::class,
            ]);

            return false;
        }
    }

    /**
     * Menghapus satu objek memakai endpoint delete massal Supabase Storage.
     */
    public function delete(string $path): bool
    {
        if (! $this->isConfigured()) {
            Log::warning('Supabase Storage belum dikonfigurasi. Hapus gambar dilewati.', [
                'path' => $path,
            ]);

            return false;
        }

        try {
            $response = Http::withHeaders($this->authHeaders())
                ->timeout($this->timeout())
                ->delete($this->bucketEndpoint(), [
                    'prefixes' => [$path],
                ]);

            if ($response->successful()) {
                return true;
            }

            Log::warning('Supabase Storage gagal menghapus gambar.', [
                'path' => $path,
                'status' => $response->status(),
            ]);

            return false;
        } catch (Throwable $exception) {
            Log::warning('Supabase Storage tidak dapat dihubungi saat menghapus gambar.', [
                'path' => $path,
                'exception' => $exception::class,
            ]);

            return false;
        }
    }

    /**
     * URL publik objek pada bucket public akbis-images.
     */
    public function publicUrl(string $path): string
    {
        if (blank($this->baseUrl()) || blank($this->bucket())) {
            return '';
        }

        $baseUrl = rtrim((string) $this->baseUrl(), '/');

        return $baseUrl.'/storage/v1/object/public/'
            .rawurlencode((string) $this->bucket()).'/'
            .$this->encodePath($path);
    }

    /**
     * Header autentikasi server-side (tidak pernah dikirim ke frontend).
     *
     * @return array<string, string>
     */
    private function authHeaders(): array
    {
        $key = (string) $this->secretKey();

        $headers = [
            'apikey' => $key,
            'Authorization' => 'Bearer '.$key,
            'Accept' => 'application/json',
        ];

        // Legacy service_role key berupa JWT (tiga bagian dipisah titik).
        // Secret key baru berawalan "sb_secret_" memakai mekanisme yang sama
        // pada header apikey + Bearer sehingga keduanya kompatibel.
        if (! Str::startsWith($key, 'sb_secret_')) {
            $headers['X-Client-Info'] = 'akbis-portal-laravel';
        }

        return $headers;
    }

    private function objectEndpoint(string $path): string
    {
        return $this->bucketEndpoint().'/'.$this->encodePath($path);
    }

    private function bucketEndpoint(): string
    {
        return rtrim((string) $this->baseUrl(), '/')
            .'/storage/v1/object/'
            .rawurlencode((string) $this->bucket());
    }

    /**
     * Mengodekan setiap segmen path tanpa mengubah pemisah folder "/".
     */
    private function encodePath(string $path): string
    {
        $segments = array_filter(explode('/', trim($path, '/')), static fn (string $segment) => $segment !== '');

        return implode('/', array_map('rawurlencode', $segments));
    }

    private function baseUrl(): ?string
    {
        $url = config('supabase.url');

        return filled($url) ? (string) $url : null;
    }

    private function secretKey(): ?string
    {
        $key = config('supabase.secret_key');

        return filled($key) ? (string) $key : null;
    }

    private function bucket(): ?string
    {
        $bucket = config('supabase.bucket');

        return filled($bucket) ? (string) $bucket : null;
    }

    private function timeout(): int
    {
        return max(5, (int) config('supabase.timeout', 30));
    }
}
