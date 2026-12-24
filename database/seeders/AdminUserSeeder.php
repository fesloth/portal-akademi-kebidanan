<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Membuat akun administrator awal tanpa password hardcoded.
     * Password dibuat acak saat seeding dan tidak ditampilkan/dicatat di repo.
     */
    public function run(): void
    {
        $user = User::query()->firstOrNew(['email' => 'admin@akbisbinasehat.ac.id']);

        if (! $user->exists) {
            $user->name = 'Administrator';
            $user->password = Str::password(32);
        }

        $user->is_admin = true;
        $user->save();
    }
}
