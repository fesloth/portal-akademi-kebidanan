<?php

namespace Database\Seeders;

use App\Models\Facility;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (PrototypeData::admin()['facilities'] as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                [
                    'category' => $facility['category'],
                    'description' => $facility['description'] ?? null,
                    'image' => PrototypeData::imagePath($facility['image'] ?? null),
                ]
            );
        }
    }
}
