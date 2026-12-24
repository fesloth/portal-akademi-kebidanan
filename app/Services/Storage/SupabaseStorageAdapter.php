<?php

namespace App\Services\Storage;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Adapter Supabase Storage REST API memakai Laravel HTTP Client.
 *
 * Autentikasi server-side:
 * - Legacy service_role JWT: dikirim pada header "apikey" dan
 *   "Authorization: Bearer <jwt>".
 * - Secret key baru ("sb_secret_..."): dikirim pada header "apikey" dan
 *   "Authorization: Bearer <key>" seperti klien resmi Supabase; bila gateway
 *   menolak Bearer karena bukan JWT, adapter mencoba ulang hanya dengan
 *   header "apikey".
 * - Publishable key dan nilai yang bukan format key valid ditolak sebelum
 *   request dikirim agar penyebab error jelas dan tidak membocorkan nilai.
 *
 * Berkas hanya diunggah/dihapus dari server (panel admin). Tidak ada policy
 * Storage yang mengizinkan pengunjung umum melakukan upload atau delete.
 */
class SupabaseStorageAdapter
{
    /**
     * Apakah URL, secret key valid, dan bucket sudah terkonfigurasi.
     */
    public function isConfigured(): bool
    {
        return $this->configurationError() === null;
    }

    /**
     * Mengunggah berkas biner ke bucket. Path unik sudah dibuat oleh service.
     *
     * @throws ImageStorageException bila konfigurasi tidak valid atau upload gagal
     */
    public function upload(string $path, string $contents, string $mimeType): bool
    {
        $configurationError = $this->configurationError();
        if ($configurationError !== null) {
            Log::warning('Supabase Storage gagal: konfigurasi tidak valid.', [
                'path' => $path,
                'key_type' => $this->keyType(),
                'reason' => $configurationError,
            ]);

            throw new ImageStorageException($configurationError);
        }

        try {
            $response = $this->sendUpload($path, $contents, $mimeType, true);

            // Secret key baru bukan JWT. Bila gateway menolak Bearer, coba ulang
            // dengan header "apikey" saja (sesuai dokumentasi API key baru).
            $usedApikeyOnlyFallback = false;
            if ($this->isNewSecretKey() && $this->isAuthRejection($response)) {
                $usedApikeyOnlyFallback = true;
                $response = $this->sendUpload($path, $contents, $mimeType, false);
            }

            if ($response->successful()) {
                return true;
            }

            $sanitizedResponse = $this->sanitizeResponseBody($response->body());

            Log::warning('Supabase Storage gagal mengunggah gambar.', [
                'path' => $path,
                'status' => $response->status(),
                'content_type' => $mimeType,
                'bytes' => strlen($contents),
                'key_type' => $this->keyType(),
                'apikey_only_fallback' => $usedApikeyOnlyFallback,
                'response' => $sanitizedResponse,
            ]);

            throw new ImageStorageException($this->userMessageForHttpError($response->status(), $sanitizedResponse));
        } catch (ImageStorageException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::warning('Supabase Storage tidak dapat dihubungi saat mengunggah gambar.', [
                'path' => $path,
                'content_type' => $mimeType,
                'bytes' => strlen($contents),
                'exception' => $exception::class,
            ]);

            throw new ImageStorageException('Supabase Storage tidak dapat dihubungi. Periksa koneksi server dan coba lagi.');
        }
    }

    /**
     * Menghapus satu objek memakai endpoint delete massal Supabase Storage.
     */
    public function delete(string $path): bool
    {
        $configurationError = $this->configurationError();
        if ($configurationError !== null) {
            Log::warning('Supabase Storage belum dikonfigurasi. Hapus gambar dilewati.', [
                'path' => $path,
                'key_type' => $this->keyType(),
            ]);

            return false;
        }

        try {
            $response = $this->sendDelete($path, true);

            // Perlakuan sama seperti upload: secret key baru bukan JWT.
            if ($this->isNewSecretKey() && $this->isAuthRejection($response)) {
                $response = $this->sendDelete($path, false);
            }

            if ($response->successful()) {
                return true;
            }

            Log::warning('Supabase Storage gagal menghapus gambar.', [
                'path' => $path,
                'status' => $response->status(),
                'response' => $this->sanitizeResponseBody($response->body()),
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
     * Menjalankan request hapus objek memakai endpoint delete massal.
     */
    private function sendDelete(string $path, bool $includeBearer): \Illuminate\Http\Client\Response
    {
        return Http::withHeaders($this->authHeaders($includeBearer))
            ->timeout($this->timeout())
            ->delete($this->bucketEndpoint(), [
                'prefixes' => [$path],
            ]);
    }

    /**
     * Menjalankan request upload biner dengan Content-Type gambar yang tepat.
     */
    private function sendUpload(string $path, string $contents, string $mimeType, bool $includeBearer): \Illuminate\Http\Client\Response
    {
        $headers = $this->authHeaders($includeBearer) + [
            'x-upsert' => 'true',
            'Content-Type' => $mimeType,
        ];

        return Http::withHeaders($headers)
            ->timeout($this->timeout())
            ->withBody($contents, $mimeType)
            ->post($this->objectEndpoint($path));
    }

    /**
     * Header autentikasi server-side (tidak pernah dikirim ke frontend).
     *
     * @return array<string, string>
     */
    private function authHeaders(bool $includeBearer = true): array
    {
        $key = (string) $this->secretKey();

        $headers = [
            'apikey' => $key,
            'Accept' => 'application/json',
        ];

        if ($includeBearer) {
            $headers['Authorization'] = 'Bearer '.$key;
        }

        // Legacy service_role key berupa JWT; klien resmi mengirim X-Client-Info.
        if ($this->isLegacyJwt()) {
            $headers['X-Client-Info'] = 'akbis-portal-laravel';
        }

        return $headers;
    }

    /**
     * Pesan konfigurasi yang aman ditampilkan (tanpa nilai rahasia).
     */
    private function configurationError(): ?string
    {
        $url = $this->baseUrl();
        if (blank($url)) {
            return 'SUPABASE_URL belum diisi.';
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (filter_var($url, FILTER_VALIDATE_URL) === false || ! in_array($scheme, ['http', 'https'], true)) {
            return 'SUPABASE_URL tidak valid. Gunakan URL proyek Supabase (https://<project-ref>.supabase.co).';
        }

        if (blank($this->secretKey())) {
            return 'SUPABASE_SECRET_KEY belum diisi.';
        }

        if (blank($this->bucket())) {
            return 'SUPABASE_BUCKET belum diisi.';
        }

        return match ($this->keyType()) {
            'new_secret', 'legacy_jwt' => null,
            'missing' => 'SUPABASE_SECRET_KEY belum diisi.',
            'publishable' => 'SUPABASE_SECRET_KEY berisi publishable key. Gunakan secret key server-side (sb_secret_...).',
            'url_like' => 'SUPABASE_SECRET_KEY tidak valid: nilainya berupa URL, bukan secret key. Gunakan secret key Supabase (sb_secret_...) dari Settings > API Keys.',
            default => 'SUPABASE_SECRET_KEY tidak valid. Gunakan secret key Supabase (sb_secret_...) atau legacy service_role JWT.',
        };
    }

    /**
     * Jenis API key tanpa mengembalikan nilai key.
     */
    private function keyType(): string
    {
        $key = $this->secretKey();
        if (blank($key)) {
            return 'missing';
        }

        $key = (string) $key;

        if (str_starts_with($key, 'sb_publishable_')) {
            return 'publishable';
        }

        if (str_starts_with($key, 'sb_secret_')) {
            return preg_match('/^sb_secret_[A-Za-z0-9._-]{8,}$/', $key) === 1 ? 'new_secret' : 'invalid_new_secret';
        }

        if (str_starts_with($key, 'eyJ') && preg_match('/^eyJ[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]*$/', $key) === 1) {
            return 'legacy_jwt';
        }

        if (preg_match('#^https?://#i', $key) === 1 || str_contains($key, 'supabase.co')) {
            return 'url_like';
        }

        return 'invalid_format';
    }

    private function isNewSecretKey(): bool
    {
        return $this->keyType() === 'new_secret';
    }

    private function isLegacyJwt(): bool
    {
        return $this->keyType() === 'legacy_jwt';
    }

    private function isAuthRejection(\Illuminate\Http\Client\Response $response): bool
    {
        if (! in_array($response->status(), [400, 401, 403], true)) {
            return false;
        }

        $body = strtolower($response->body());

        foreach (['jws', 'jwt', 'compact jws', 'unauthorized', 'authorization', 'invalid api key', 'accessdenied'] as $needle) {
            if (str_contains($body, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function userMessageForHttpError(int $status, string $sanitizedResponse): string
    {
        $lower = strtolower($sanitizedResponse);

        if (str_contains($lower, 'invalidmimetype') || str_contains($lower, 'mime type')) {
            return 'Supabase Storage menolak tipe MIME gambar. Gunakan JPG, JPEG, PNG, atau WEBP.';
        }

        if (in_array($status, [400, 401, 403], true) && (
            str_contains($lower, 'jws') || str_contains($lower, 'jwt') ||
            str_contains($lower, 'unauthorized') || str_contains($lower, 'accessdenied') ||
            str_contains($lower, 'invalid api key')
        )) {
            return 'Supabase Storage menolak autentikasi (HTTP '.$status.'). Periksa SUPABASE_SECRET_KEY dan pastikan menggunakan secret key Supabase yang valid.';
        }

        if ($status === 409 || str_contains($lower, 'already exists') || str_contains($lower, 'keyalreadyexists')) {
            return 'Gambar dengan nama yang sama sudah ada di Supabase Storage.';
        }

        if ($status === 413) {
            return 'Ukuran gambar melebihi batas Supabase Storage.';
        }

        if ($status >= 500) {
            return 'Supabase Storage sedang mengalami gangguan (HTTP '.$status.'). Silakan coba lagi.';
        }

        $detail = $sanitizedResponse !== '' ? ' Detail: '.$sanitizedResponse : '';

        return 'Supabase Storage menolak unggahan gambar (HTTP '.$status.').'.$detail;
    }

    /**
     * Mengambil pesan error penting dari body respons dan menghapus data sensitif.
     */
    private function sanitizeResponseBody(string $body): string
    {
        $decoded = json_decode($body, true);

        if (is_array($decoded)) {
            $parts = [];
            foreach (['statusCode', 'code', 'error', 'message'] as $field) {
                if (! array_key_exists($field, $decoded) || ! is_scalar($decoded[$field])) {
                    continue;
                }
                $parts[] = $field.': '.(string) $decoded[$field];
            }
            $text = $parts !== [] ? implode(' | ', $parts) : $body;
        } else {
            $text = $body;
        }

        $key = (string) ($this->secretKey() ?? '');

        if ($key !== '') {
            $text = str_replace($key, '[REDACTED]', $text);
        }

        $text = preg_replace('/Bearer\s+[A-Za-z0-9._~+\/-]+=*/i', 'Bearer [REDACTED]', $text) ?? $text;
        $text = preg_replace('/\beyJ[A-Za-z0-9_-]*\.[A-Za-z0-9_-]+\.[A-Za-z0-9_-]*/', '[REDACTED_JWT]', $text) ?? $text;
        $text = preg_replace('/\bsb_(?:secret|publishable)_[A-Za-z0-9._-]+/', '[REDACTED_KEY]', $text) ?? $text;
        $text = preg_replace('/([?&](?:apikey|token|key)=)[^&\s]+/i', '$1[REDACTED]', $text) ?? $text;
        $text = preg_replace('#://[^/\s:@]+:[^/\s@]+@#', '://[REDACTED]@', $text) ?? $text;
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/', ' ', $text) ?? $text;
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        return mb_substr($text, 0, 500);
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

        return filled($url) ? trim((string) $url) : null;
    }

    private function secretKey(): ?string
    {
        $key = config('supabase.secret_key');

        return filled($key) ? trim((string) $key) : null;
    }

    private function bucket(): ?string
    {
        $bucket = config('supabase.bucket');

        return filled($bucket) ? trim((string) $bucket) : null;
    }

    private function timeout(): int
    {
        return max(5, (int) config('supabase.timeout', 30));
    }
}
