<?php

namespace Database\Seeders;

use App\Models\News;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PrototypeData::portal()['news'] as $news) {
            News::query()->updateOrCreate(
                ['slug' => $news['slug']],
                [
                    'title' => $news['title'],
                    'category' => $news['category'],
                    'excerpt' => $news['excerpt'] ?? null,
                    'content' => PrototypeData::paragraphs($news['content'] ?? null),
                    'image' => PrototypeData::imagePath($news['image'] ?? null),
                    'image_alt' => $news['imageAlt'] ?? null,
                    'status' => 'published',
                    'published_at' => PrototypeData::dateToIso($news['date'] ?? null),
                ]
            );
        }
    }
}
