<?php

namespace App\Support;

/**
 * Sumber data dummy portal AKBIS (sementara, tanpa database).
 * Data dibaca dari resources/data/portal.json agar mudah diganti
 * dengan query Eloquent pada tahap berikutnya.
 */
class PortalData
{
    private static ?array $data = null;

    private static function load(): array
    {
        if (self::$data === null) {
            $path = resource_path('data/portal.json');
            self::$data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        }

        return self::$data;
    }

    /**
     * Mengubah path gambar relatif ("assets/images/...") menjadi absolut ("/assets/images/...")
     * agar tetap benar saat halaman detail berada di URL bertingkat.
     */
    private static function normalizeImages(array $item): array
    {
        foreach (['image', 'cardImage'] as $key) {
            if (isset($item[$key]) && ! str_starts_with($item[$key], '/')) {
                $item[$key] = '/'.$item[$key];
            }
        }

        if (isset($item['gallery']) && is_array($item['gallery'])) {
            $item['gallery'] = array_map(function (array $photo) {
                if (isset($photo['image']) && ! str_starts_with($photo['image'], '/')) {
                    $photo['image'] = '/'.$photo['image'];
                }

                return $photo;
            }, $item['gallery']);
        }

        return $item;
    }

    public static function communityServices(): array
    {
        return array_map(self::normalizeImages(...), self::load()['communityServices']);
    }

    public static function news(): array
    {
        return array_map(self::normalizeImages(...), self::load()['news']);
    }

    public static function announcements(): array
    {
        return self::load()['announcements'];
    }

    public static function findCommunityService(string $slug): ?array
    {
        foreach (self::communityServices() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function findNews(string $slug): ?array
    {
        foreach (self::news() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }
}
