<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_membuat_administrator_baru_dengan_password_terhash(): void
    {
        $password = 'SandiUjiCoba123!';

        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Admin Baru')
            ->expectsQuestion('Email administrator', 'admin.baru@example.test')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', $password)
            ->expectsQuestion('Konfirmasi kata sandi', $password)
            ->expectsOutputToContain('Akun administrator berhasil dibuat')
            ->assertSuccessful();

        $user = User::query()->where('email', 'admin.baru@example.test')->first();

        $this->assertNotNull($user);
        $this->assertSame('Admin Baru', $user->name);
        $this->assertTrue($user->is_admin);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_command_dapat_memperbarui_akun_yang_sudah_ada_setelah_konfirmasi(): void
    {
        $existing = User::factory()->create([
            'name' => 'Bukan Admin',
            'email' => 'akun.lama@example.test',
            'password' => 'password-lama',
            'is_admin' => false,
        ]);

        $password = 'SandiBaruUji456!';

        $this->artisan('admin:create')
            ->expectsQuestion('Nama administrator', 'Administrator Diperbarui')
            ->expectsQuestion('Email administrator', 'akun.lama@example.test')
            ->expectsConfirmation('Email akun.lama@example.test sudah terdaftar. Perbarui akun tersebut menjadi administrator dan atur ulang kata sandi?', 'yes')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', $password)
            ->expectsQuestion('Konfirmasi kata sandi', $password)
            ->expectsOutputToContain('Akun administrator berhasil diperbarui')
            ->assertSuccessful();

        $existing->refresh();

        $this->assertSame('Administrator Diperbarui', $existing->name);
        $this->assertTrue($existing->is_admin);
        $this->assertTrue(Hash::check($password, $existing->password));
    }
}
