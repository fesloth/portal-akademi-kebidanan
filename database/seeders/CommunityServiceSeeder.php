<?php

namespace Database\Seeders;

use App\Models\CommunityService;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class CommunityServiceSeeder extends Seeder
{
    /**
     * Data awal pengabdian masyarakat sesuai kebutuhan proyek (4 kegiatan published).
     */
    private const INITIAL_SLUGS = [
        'edukasi-kesehatan-ibu-hamil',
        'pelayanan-posyandu-balita',
        'sosialisasi-asi-eksklusif',
        'pemeriksaan-kesehatan-gratis',
    ];

    public function run(): void
    {
        $portalServices = collect(PrototypeData::portal()['communityServices'])->keyBy('slug');
        $adminServices = collect(PrototypeData::admin()['services'])->keyBy('slug');

        foreach (self::INITIAL_SLUGS as $slug) {
            $service = $portalServices->get($slug);

            if ($service === null) {
                continue;
            }

            $adminMeta = $adminServices->get($slug, []);

            CommunityService::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $service['title'],
                    'category' => $service['category'],
                    'description' => PrototypeData::paragraphs($service['description'] ?? null),
                    'location' => $service['location'],
                    'event_date' => $adminMeta['dateISO'] ?? PrototypeData::dateToIso($service['date'] ?? null),
                    'organizer' => $service['organizer'],
                    'image' => PrototypeData::imagePath($service['cardImage'] ?? $service['image'] ?? null),
                    'status' => 'published',
                ]
            );
        }
    }
}
