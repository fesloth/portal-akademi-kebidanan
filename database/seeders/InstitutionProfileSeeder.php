<?php

namespace Database\Seeders;

use App\Models\InstitutionProfile;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class InstitutionProfileSeeder extends Seeder
{
    public function run(): void
    {
        $profile = PrototypeData::admin()['profile'];

        $record = InstitutionProfile::query()->first() ?? new InstitutionProfile();
        $record->fill([
            'name' => $profile['name'],
            'short_name' => $profile['shortName'] ?? null,
            'tagline' => $profile['tagline'] ?? null,
            'founded_year' => $profile['founded'] ?? null,
            'accreditation' => $profile['accreditation'] ?? null,
            'address' => $profile['address'] ?? null,
            'phone' => $profile['phone'] ?? null,
            'email' => $profile['email'] ?? null,
            'operational_hours' => $profile['operationalHours'] ?? null,
            'website' => $profile['website'] ?? null,
            'history' => $profile['history'] ?? null,
        ]);
        $record->save();
    }
}
