<?php

namespace Database\Seeders;

use App\Models\DirectorMessage;
use Database\Seeders\Support\PrototypeData;
use Illuminate\Database\Seeder;

class DirectorMessageSeeder extends Seeder
{
    public function run(): void
    {
        $greeting = PrototypeData::admin()['greeting'];

        $record = DirectorMessage::query()->first() ?? new DirectorMessage();
        $record->fill([
            'name' => $greeting['name'],
            'position' => $greeting['position'],
            'title' => $greeting['title'],
            'body' => $greeting['body'],
            'image' => PrototypeData::imagePath($greeting['image'] ?? null),
        ]);
        $record->save();
    }
}
