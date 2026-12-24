<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CommunityServiceAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Jangan menulis berkas uji ke storage asli.
        Storage::fake('uploads');
    }

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Pengabdian',
            'email' => 'admin.pengabdian@example.test',
            'is_admin' => true,
        ]);
    }

    private function makeRegularUser(): User
    {
        return User::factory()->create([
            'name' => 'Pengguna Biasa',
            'email' => 'pengguna.biasa@example.test',
            'is_admin' => false,
        ]);
    }

    private function validPng(string $name = 'kegiatan.png'): UploadedFile
    {
        $image = imagecreatetruecolor(16, 16);
        $path = tempnam(sys_get_temp_dir(), 'akbis_png_');
        imagepng($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Penyuluhan Kesehatan Remaja',
            'category' => 'Penyuluhan Masyarakat',
            'description' => 'Kegiatan penyuluhan kesehatan reproduksi bagi remaja di sekolah mitra AKBIS Bina Sehat.',
            'location' => 'SMA Negeri 1 Sleman',
            'event_date' => '2027-01-15',
            'organizer' => 'Prodi D3 Kebidanan AKBIS Bina Sehat',
            'status' => 'published',
            'image' => $this->validPng(),
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeService(array $attributes = []): CommunityService
    {
        $title = $attributes['title'] ?? 'Kegiatan Uji '.Str::random(6);
        $slug = $attributes['slug'] ?? Str::slug($title).'-'.Str::lower(Str::random(4));

        return CommunityService::query()->create(array_merge([
            'title' => $title,
            'slug' => $slug,
            'category' => 'Edukasi Kesehatan',
            'description' => 'Deskripsi kegiatan pengabdian masyarakat untuk kebutuhan pengujian otomatis.',
            'location' => 'Balai Desa Uji, Sleman',
            'event_date' => '2026-12-20',
            'organizer' => 'LPPM AKBIS Bina Sehat',
            'image' => 'assets/images/ks-edukasi-ibu-hamil.png',
            'status' => 'published',
        ], $attributes));
    }

    public function test_tamu_tidak_dapat_mengakses_seluruh_aksi_crud_admin(): void
    {
        $service = $this->makeService();

        $this->get(route('admin.pengabdian.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.pengabdian.create'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.pengabdian.edit', $service))->assertRedirect(route('admin.login'));
        $this->post(route('admin.pengabdian.store'), $this->validPayload())->assertRedirect(route('admin.login'));
        $this->put(route('admin.pengabdian.update', $service), $this->validPayload())->assertRedirect(route('admin.login'));
        $this->delete(route('admin.pengabdian.destroy', $service))->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('community_services', ['id' => $service->id]);
        $this->assertDatabaseCount('community_services', 1);
    }

    public function test_pengguna_biasa_ditolak_dengan_403_pada_seluruh_aksi_crud(): void
    {
        $user = $this->makeRegularUser();
        $service = $this->makeService();

        $this->actingAs($user)->get(route('admin.pengabdian.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.pengabdian.create'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.pengabdian.edit', $service))->assertForbidden();
        $this->actingAs($user)->post(route('admin.pengabdian.store'), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->put(route('admin.pengabdian.update', $service), $this->validPayload())->assertForbidden();
        $this->actingAs($user)->delete(route('admin.pengabdian.destroy', $service))->assertForbidden();

        $this->assertDatabaseCount('community_services', 1);
    }

    public function test_admin_dapat_melihat_daftar_kegiatan_dari_database(): void
    {
        $admin = $this->makeAdmin();
        $this->makeService(['title' => 'Kegiatan dari Database Satu']);

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index'))
            ->assertOk()
            ->assertSee('Kelola Pengabdian Masyarakat')
            ->assertSee('Kegiatan dari Database Satu')
            ->assertSee('1 Kegiatan');
    }

    public function test_admin_dapat_menambah_kegiatan_dengan_data_valid_dan_slug_otomatis(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)->post(route('admin.pengabdian.store'), $this->validPayload());

        $response->assertRedirect(route('admin.pengabdian.index'));
        $response->assertSessionHas('success', 'Data kegiatan pengabdian masyarakat berhasil ditambahkan.');

        $service = CommunityService::query()->where('title', 'Penyuluhan Kesehatan Remaja')->first();

        $this->assertNotNull($service);
        $this->assertSame('penyuluhan-kesehatan-remaja', $service->slug);
        $this->assertSame('published', $service->status);
        $this->assertSame('SMA Negeri 1 Sleman', $service->location);
        $this->assertSame('2027-01-15', $service->event_date->format('Y-m-d'));
        $this->assertStringStartsWith('community-services/', $service->image);
        Storage::disk('uploads')->assertExists($service->image);
    }

    public function test_slug_tetap_unik_bila_judul_sama_ditambahkan_dua_kali(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.pengabdian.store'), $this->validPayload())->assertRedirect();
        $this->actingAs($admin)->post(route('admin.pengabdian.store'), $this->validPayload())->assertRedirect();

        $slugs = CommunityService::query()->orderBy('id')->pluck('slug')->all();

        $this->assertSame(['penyuluhan-kesehatan-remaja', 'penyuluhan-kesehatan-remaja-2'], $slugs);
    }

    public function test_tambah_kegiatan_dengan_data_tidak_lengkap_ditolak_validasi(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), []);

        $response->assertRedirect(route('admin.pengabdian.create'));
        $response->assertSessionHasErrors([
            'title', 'category', 'description', 'location', 'event_date', 'organizer', 'image', 'status',
        ]);

        $this->assertDatabaseCount('community_services', 0);
    }

    public function test_tambah_kegiatan_dengan_kategori_status_tanggal_dan_deskripsi_tidak_valid_ditolak(): void
    {
        $admin = $this->makeAdmin();

        $response = $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->validPayload([
                'title' => 'Abc',
                'category' => 'Kategori Tidak Ada',
                'description' => 'Terlalu pendek',
                'event_date' => 'bukan-tanggal',
                'status' => 'arsip',
            ]));

        $response->assertRedirect(route('admin.pengabdian.create'));
        $response->assertSessionHasErrors(['title', 'category', 'description', 'event_date', 'status']);
        $this->assertDatabaseCount('community_services', 0);
    }

    public function test_upload_gambar_dengan_format_tidak_valid_ditolak(): void
    {
        $admin = $this->makeAdmin();

        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->validPayload(['image' => $pdf]));

        $response->assertRedirect(route('admin.pengabdian.create'));
        $response->assertSessionHasErrors('image');

        $message = session('errors')->first('image');
        $this->assertStringContainsString('Gunakan JPG, JPEG, PNG, atau WEBP', $message);
        $this->assertDatabaseCount('community_services', 0);
    }

    public function test_upload_gambar_melebihi_2mb_ditolak(): void
    {
        $admin = $this->makeAdmin();

        $bigImage = UploadedFile::fake()->create('besar.png', 2049, 'image/png');

        $response = $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->validPayload(['image' => $bigImage]));

        $response->assertRedirect(route('admin.pengabdian.create'));
        $response->assertSessionHasErrors('image');

        $message = session('errors')->first('image');
        $this->assertStringContainsString('2 MB', $message);
        $this->assertDatabaseCount('community_services', 0);
    }

    public function test_form_tambah_dan_edit_menampilkan_csrf_dan_enctype(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService(['title' => 'Kegiatan untuk Formulir Edit']);

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.create'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->actingAs($admin)
            ->get(route('admin.pengabdian.edit', $service))
            ->assertOk()
            ->assertSee('Kegiatan untuk Formulir Edit')
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_admin_dapat_mengedit_kegiatan_dan_slug_dipertahankan(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService([
            'title' => 'Judul Lama Kegiatan',
            'slug' => 'judul-lama-kegiatan',
            'status' => 'draft',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.pengabdian.update', $service),
            $this->validPayload([
                'title' => 'Judul Baru Setelah Diedit',
                'category' => 'Pelayanan Kesehatan',
                'location' => 'Posyandu Melati, Bantul',
                'event_date' => '2027-02-20',
                'status' => 'published',
                'image' => null,
            ])
        );

        $response->assertRedirect(route('admin.pengabdian.index'));
        $response->assertSessionHas('success', 'Data kegiatan pengabdian masyarakat berhasil diperbarui.');

        $service->refresh();

        $this->assertSame('Judul Baru Setelah Diedit', $service->title);
        $this->assertSame('judul-lama-kegiatan', $service->slug);
        $this->assertSame('Pelayanan Kesehatan', $service->category);
        $this->assertSame('Posyandu Melati, Bantul', $service->location);
        $this->assertSame('2027-02-20', $service->event_date->format('Y-m-d'));
        $this->assertSame('published', $service->status);
        // Gambar lama dipertahankan bila tidak ada unggahan baru.
        $this->assertSame('assets/images/ks-edukasi-ibu-hamil.png', $service->image);
    }

    public function test_edit_dengan_mengganti_gambar_menghapus_gambar_lama_yang_dikelola(): void
    {
        $admin = $this->makeAdmin();
        Storage::disk('uploads')->put('community-services/gambar-lama.png', 'lama');

        $service = $this->makeService([
            'title' => 'Kegiatan Ganti Gambar',
            'slug' => 'kegiatan-ganti-gambar',
            'image' => 'community-services/gambar-lama.png',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.pengabdian.update', $service),
            $this->validPayload([
                'title' => 'Kegiatan Ganti Gambar',
                'image' => $this->validPng('gambar-baru.png'),
            ])
        );

        $response->assertRedirect(route('admin.pengabdian.index'));
        $service->refresh();

        $this->assertStringStartsWith('community-services/', $service->image);
        $this->assertNotSame('community-services/gambar-lama.png', $service->image);
        Storage::disk('uploads')->assertExists($service->image);
        Storage::disk('uploads')->assertMissing('community-services/gambar-lama.png');
    }

    public function test_edit_tidak_menghapus_aset_gambar_bawaan(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService([
            'title' => 'Kegiatan Aset Bawaan',
            'slug' => 'kegiatan-aset-bawaan',
            'image' => 'assets/images/ks-edukasi-ibu-hamil.png',
        ]);

        $this->actingAs($admin)->put(
            route('admin.pengabdian.update', $service),
            $this->validPayload([
                'title' => 'Kegiatan Aset Bawaan',
                'image' => $this->validPng(),
            ])
        )->assertRedirect(route('admin.pengabdian.index'));

        $service->refresh();

        $this->assertStringStartsWith('community-services/', $service->image);
        $this->assertFileExists(public_path('assets/images/ks-edukasi-ibu-hamil.png'));
    }

    public function test_edit_dengan_data_tidak_valid_ditolak(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService(['slug' => 'kegiatan-validasi-edit']);

        $response = $this->actingAs($admin)
            ->from(route('admin.pengabdian.edit', $service))
            ->put(route('admin.pengabdian.update', $service), [
                'title' => '',
                'category' => '',
                'description' => '',
                'location' => '',
                'event_date' => '',
                'organizer' => '',
                'status' => '',
            ]);

        $response->assertRedirect(route('admin.pengabdian.edit', $service));
        $response->assertSessionHasErrors([
            'title', 'category', 'description', 'location', 'event_date', 'organizer', 'status',
        ]);
        // Gambar tidak wajib saat edit.
        $response->assertSessionDoesntHaveErrors('image');
    }

    public function test_admin_dapat_menghapus_kegiatan_dan_gambarnya(): void
    {
        $admin = $this->makeAdmin();
        Storage::disk('uploads')->put('community-services/hapus-saya.png', 'berkas');
        $service = $this->makeService([
            'title' => 'Kegiatan Akan Dihapus',
            'slug' => 'kegiatan-akan-dihapus',
            'image' => 'community-services/hapus-saya.png',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengabdian.destroy', $service));

        $response->assertRedirect(route('admin.pengabdian.index'));
        $response->assertSessionHas('success', 'Data kegiatan pengabdian masyarakat berhasil dihapus.');
        $this->assertDatabaseMissing('community_services', ['id' => $service->id]);
        Storage::disk('uploads')->assertMissing('community-services/hapus-saya.png');
    }

    public function test_hapus_kegiatan_dengan_gambar_bawaan_tidak_menghapus_aset_publik(): void
    {
        $admin = $this->makeAdmin();
        $service = $this->makeService([
            'title' => 'Kegiatan Hapus Aset Bawaan',
            'slug' => 'kegiatan-hapus-aset-bawaan',
            'image' => 'assets/images/ks-posyandu-balita.png',
        ]);

        $this->actingAs($admin)->delete(route('admin.pengabdian.destroy', $service))->assertRedirect(route('admin.pengabdian.index'));

        $this->assertDatabaseMissing('community_services', ['id' => $service->id]);
        $this->assertFileExists(public_path('assets/images/ks-posyandu-balita.png'));
    }

    public function test_edit_atau_hapus_slug_tidak_ditemukan_mengembalikan_404(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get('/admin/pengabdian/slug-tidak-ada/edit')->assertNotFound();
        $this->actingAs($admin)->put('/admin/pengabdian/slug-tidak-ada', $this->validPayload())->assertNotFound();
        $this->actingAs($admin)->delete('/admin/pengabdian/slug-tidak-ada')->assertNotFound();
    }

    public function test_pencarian_judul_filter_kategori_dan_status_pada_tabel_admin(): void
    {
        $admin = $this->makeAdmin();

        $this->makeService(['title' => 'Edukasi Gizi Ibu Hamil', 'slug' => 'edukasi-gizi-ibu-hamil', 'category' => 'Kesehatan Ibu dan Anak', 'status' => 'published']);
        $this->makeService(['title' => 'Pelayanan Posyandu Balita', 'slug' => 'pelayanan-posyandu-balita', 'category' => 'Pelayanan Kesehatan', 'status' => 'published']);
        $this->makeService(['title' => 'Draft Penyuluhan Gizi', 'slug' => 'draft-penyuluhan-gizi', 'category' => 'Kesehatan Ibu dan Anak', 'status' => 'draft']);

        // Pencarian judul
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Posyandu']))
            ->assertOk()
            ->assertSee('Pelayanan Posyandu Balita')
            ->assertDontSee('Edukasi Gizi Ibu Hamil')
            ->assertDontSee('Draft Penyuluhan Gizi');

        // Filter kategori
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['kategori' => 'Kesehatan Ibu dan Anak']))
            ->assertOk()
            ->assertSee('Edukasi Gizi Ibu Hamil')
            ->assertSee('Draft Penyuluhan Gizi')
            ->assertDontSee('Pelayanan Posyandu Balita');

        // Filter status draft
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee('Draft Penyuluhan Gizi')
            ->assertDontSee('Edukasi Gizi Ibu Hamil')
            ->assertDontSee('Pelayanan Posyandu Balita');

        // Filter status published
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['status' => 'published']))
            ->assertOk()
            ->assertSee('Edukasi Gizi Ibu Hamil')
            ->assertSee('Pelayanan Posyandu Balita')
            ->assertDontSee('Draft Penyuluhan Gizi');

        // Kombinasi pencarian + kategori + status + pesan tidak ditemukan
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Posyandu', 'kategori' => 'Edukasi Kesehatan', 'status' => 'draft']))
            ->assertOk()
            ->assertSee('Kegiatan tidak ditemukan');
    }

    public function test_pagination_admin_dan_parameter_filter_dipertahankan(): void
    {
        $admin = $this->makeAdmin();

        for ($i = 1; $i <= 8; $i++) {
            $this->makeService([
                'title' => "Kegiatan Filter Posyandu {$i}",
                'slug' => "kegiatan-filter-posyandu-{$i}",
                'category' => 'Pelayanan Kesehatan',
                'event_date' => '2026-12-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        // Halaman 1: 6 baris
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Posyandu']))
            ->assertOk()
            ->assertSee('Kegiatan Filter Posyandu 8')
            ->assertSee('Kegiatan Filter Posyandu 3')
            ->assertDontSee('Kegiatan Filter Posyandu 2')
            ->assertSee('Menampilkan 1–6 dari 8 kegiatan')
            ->assertSee('page=2', false)
            ->assertSee('q=Posyandu', false);

        // Halaman 2: 2 baris, parameter q tetap terbawa
        $this->actingAs($admin)
            ->get(route('admin.pengabdian.index', ['q' => 'Posyandu', 'page' => 2]))
            ->assertOk()
            ->assertSee('Kegiatan Filter Posyandu 2')
            ->assertSee('Kegiatan Filter Posyandu 1')
            ->assertDontSee('Kegiatan Filter Posyandu 8')
            ->assertSee('Menampilkan 7–8 dari 8 kegiatan');
    }

    public function test_notifikasi_gagal_dapat_ditampilkan_dari_session(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->withSession(['error' => 'Gagal menghapus data kegiatan. Silakan coba lagi.'])
            ->get(route('admin.pengabdian.index'))
            ->assertOk()
            ->assertSee('Gagal Memproses')
            ->assertSee('Gagal menghapus data kegiatan. Silakan coba lagi.')
            ->assertDontSee('notif-success', false);
    }
}
