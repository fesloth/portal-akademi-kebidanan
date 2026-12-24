<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PrototypeData::portal()['announcements'] as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => Str::slug($announcement['title'])],
                [
                    'title' => $announcement['title'],
                    'category' => $announcement['category'],
                    'excerpt' => $announcement['excerpt'] ?? null,
                    'content' => PrototypeData::paragraphs($announcement['content'] ?? null),
                    'image' => null,
                    'is_priority' => (bool) ($announcement['pinned'] ?? false),
                    'status' => 'published',
                    'published_at' => PrototypeData::dateToIso($announcement['date'] ?? null),
                ]
            );
        }
    }
}
