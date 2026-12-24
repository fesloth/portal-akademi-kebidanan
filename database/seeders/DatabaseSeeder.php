<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi data awal website AKBIS dari data dummy prototipe.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            InstitutionProfileSeeder::class,
            DirectorMessageSeeder::class,
            VisionMissionSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            CommunityServiceSeeder::class,
        ]);
    }
}
