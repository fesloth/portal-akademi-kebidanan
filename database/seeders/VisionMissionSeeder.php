<?php

namespace Database\Seeders;

use App\Models\VisionMission;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class VisionMissionSeeder extends Seeder
{
    public function run(): void
    {
        $visionMission = PrototypeData::admin()['visionMission'];

        $record = VisionMission::query()->first() ?? new VisionMission();
        $record->fill([
            'vision' => $visionMission['vision'],
            'missions' => $visionMission['missions'] ?? [],
            'core_values' => $visionMission['values'] ?? [],
        ]);
        $record->save();
    }
}
