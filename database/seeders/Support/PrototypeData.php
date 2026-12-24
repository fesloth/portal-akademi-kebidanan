<?php

namespace Database\Seeders\Support;

/**
 * Pembaca data dummy prototipe (resources/data) untuk keperluan seeder.
 * Tidak berisi kredensial atau informasi rahasia.
 */
class PrototypeData
{
    private const MONTHS = [
        'Januari' => '01',
        'Februari' => '02',
        'Maret' => '03',
        'April' => '04',
        'Mei' => '05',
        'Juni' => '06',
        'Juli' => '07',
        'Agustus' => '08',
        'September' => '09',
        'Oktober' => '10',
        'November' => '11',
        'Desember' => '12',
    ];

    /**
     * Data dummy halaman publik (berita, pengumuman, pengabdian).
     */
    public static function portal(): array
    {
        static $data = null;

        if ($data === null) {
            $data = json_decode(
                file_get_contents(resource_path('data/portal.json')),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        }

        return $data;
    }

    /**
     * Data dummy panel admin (profil, sambutan, visi & misi, prodi, fasilitas, dll).
     */
    public static function admin(): array
    {
        static $data = null;

        if ($data === null) {
            $data = json_decode(
                file_get_contents(resource_path('data/admin.json')),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        }

        return $data;
    }

    /**
     * Mengubah tanggal berbahasa Indonesia ("14 November 2026") menjadi Y-m-d.
     */
    public static function dateToIso(?string $date): ?string
    {
        if ($date === null || trim($date) === '') {
            return null;
        }

        $parts = preg_split('/\s+/', trim($date));

        if (count($parts) === 3 && isset(self::MONTHS[$parts[1]])) {
            return sprintf('%04d-%s-%02d', (int) $parts[2], self::MONTHS[$parts[1]], (int) $parts[0]);
        }

        $timestamp = strtotime($date);

        return $timestamp !== false ? date('Y-m-d', $timestamp) : null;
    }

    /**
     * Menggabungkan paragraf array menjadi teks dengan pemisah baris baru.
     */
    public static function paragraphs(array|string|null $content): string
    {
        if (is_array($content)) {
            return implode("\n\n", array_map(static fn ($paragraph) => trim((string) $paragraph), $content));
        }

        return trim((string) $content);
    }

    /**
     * Menyeragamkan path gambar menjadi relatif terhadap folder public ("assets/images/...").
     */
    public static function imagePath(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        return ltrim($path, '/');
    }
}
