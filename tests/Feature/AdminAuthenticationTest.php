<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@example.test',
            'password' => 'KataSandiUji123',
            'is_admin' => true,
        ], $attributes));
    }

    private function makeRegularUser(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'name' => 'Pengguna Biasa',
            'email' => 'pengguna@example.test',
            'password' => 'KataSandiUji123',
            'is_admin' => false,
        ], $attributes));
    }

    public function test_halaman_login_dapat_diakses_tanpa_autentikasi(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Masuk ke panel administrator AKBIS');
    }

    public function test_administrator_dapat_login_dengan_kredensial_valid(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'KataSandiUji123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin Uji');
    }

    public function test_login_dengan_password_salah_menampilkan_pesan_error(): void
    {
        $admin = $this->makeAdmin();

        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_login_dengan_input_kosong_menampilkan_validasi(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_dengan_format_email_tidak_valid_ditolak(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => 'bukan-email',
                'password' => 'KataSandiUji123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Format alamat email tidak valid.']);

        $this->assertGuest();
    }

    public function test_dashboard_dan_seluruh_halaman_admin_harus_login(): void
    {
        $protectedPaths = [
            '/admin',
            '/admin/dashboard',
            '/admin/profil',
            '/admin/sambutan',
            '/admin/visi-misi',
            '/admin/program-studi',
            '/admin/fasilitas',
            '/admin/berita',
            '/admin/pengumuman',
            '/admin/pengabdian',
            '/admin/pengabdian/tambah',
            '/admin/pengabdian/edukasi-kesehatan-ibu-hamil/edit',
        ];

        foreach ($protectedPaths as $path) {
            $this->get($path)->assertRedirect(route('admin.login'));
        }

        $this->assertGuest();
    }

    public function test_pengguna_biasa_tidak_dapat_login_dan_ditolak_di_halaman_admin(): void
    {
        $user = $this->makeRegularUser();

        $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => $user->email,
                'password' => 'KataSandiUji123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.berita'))
            ->assertForbidden();
    }

    public function test_administrator_dapat_mengakses_halaman_admin_dan_nama_tampil_di_topbar(): void
    {
        $admin = $this->makeAdmin([
            'name' => 'Syahla Administrator',
            'email' => 'syahla.admin@example.test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Syahla Administrator')
            ->assertSee('syahla.admin@example.test')
            ->assertSee('SA');
    }

    public function test_pengguna_yang_sudah_login_diarahkan_dari_halaman_login(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_logout_menggunakan_post_dan_session_dihapus(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get('/admin/logout')
            ->assertStatus(405);

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_rate_limiting_memblokir_percobaan_login_berlebih(): void
    {
        $admin = $this->makeAdmin();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('admin.login'))
                ->post(route('admin.login.submit'), [
                    'email' => $admin->email,
                    'password' => 'password-salah',
                ])
                ->assertSessionHasErrors('email');
        }

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.submit'), [
                'email' => $admin->email,
                'password' => 'KataSandiUji123',
            ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');

        $message = session('errors')->first('email');
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $message);
        $this->assertGuest();
    }

    public function test_redirect_intended_setelah_login_berhasil(): void
    {
        $admin = $this->makeAdmin();

        $this->get(route('admin.berita'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'KataSandiUji123',
        ])->assertRedirect(route('admin.berita'));

        $this->assertAuthenticatedAs($admin);
    }
}
