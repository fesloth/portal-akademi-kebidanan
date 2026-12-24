<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pembuat slug unik untuk konten yang memiliki URL publik (berita, pengumuman, pengabdian).
 */
class SlugHelper
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $title, string $modelClass, ?int $ignoreId = null, string $fallback = 'konten'): string
    {
        $base = Str::limit(Str::slug($title), 220, '');
        $base = $base !== '' ? rtrim($base, '-') : $fallback;

        $slug = $base;
        $counter = 2;

        while (
            $modelClass::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
