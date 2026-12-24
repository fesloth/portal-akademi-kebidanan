<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PrototypeData::admin()['programs'] as $program) {
            StudyProgram::query()->updateOrCreate(
                ['name' => $program['name']],
                [
                    'level' => $program['level'],
                    'degree' => $program['degree'],
                    'duration' => $program['duration'],
                    'accreditation' => $program['accreditation'] ?? null,
                    'description' => $program['description'] ?? null,
                    'image' => PrototypeData::imagePath($program['image'] ?? null),
                ]
            );
        }
    }
}
