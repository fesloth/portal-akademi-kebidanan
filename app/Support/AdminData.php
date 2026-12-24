<?php

namespace App\Support;

/**
 * Sumber data dummy panel administrator AKBIS (tanpa database).
 * Data dibaca dari resources/data/admin.json yang berasal dari prototipe admin.
 */
class AdminData
{
    private static ?array $data = null;

    private static function load(): array
    {
        if (self::$data === null) {
            $path = resource_path('data/admin.json');
            self::$data = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        }

        return self::$data;
    }

    public static function all(): array
    {
        return self::load();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::load()[$key] ?? $default;
    }

    public static function findService(string $slug): ?array
    {
        foreach (self::get('services', []) as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }
}
