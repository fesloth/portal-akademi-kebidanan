<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use App\Services\Storage\ImageStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Pengujian integrasi Supabase Storage dengan Http::fake() agar tidak
 * menyentuh bucket asli. Tidak ada secret key asli yang dipakai di sini.
 */
class SupabaseStorageTest extends TestCase
{
    use RefreshDatabase;

    private const FAKE_URL = 'https://contoh-proyek.supabase.co';

    private const FAKE_SECRET = 'sb_secret_contoh-uji-tidak-asli';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'filesystems.default' => 'supabase',
            'supabase.url' => self::FAKE_URL,
            'supabase.secret_key' => self::FAKE_SECRET,
            'supabase.bucket' => 'akbis-images',
        ]);
    }

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Storage',
            'email' => 'admin.storage@example.test',
            'is_admin' => true,
        ]);
    }

    private function validPng(string $name = 'berita.png'): UploadedFile
    {
        $image = imagecreatetruecolor(16, 16);
        $path = tempnam(sys_get_temp_dir(), 'akbis_supabase_');
        imagepng($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function newsPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Berita Uji Supabase Storage',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita uji Supabase Storage.',
            'content' => 'Isi berita uji Supabase Storage yang cukup panjang untuk validasi.',
            'image_alt' => 'Foto berita uji',
            'status' => 'published',
            'published_at' => '2026-12-20',
        ], $overrides);
    }

    public function test_unggah_gambar_tersimpan_di_supabase_dan_url_publik_benar(): void
    {
        Http::fake([
            '*' => Http::response(['Key' => 'akbis-images/berita/uji.png'], 200),
        ]);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.berita.store'), $this->newsPayload([
            'image' => $this->validPng(),
        ]))->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news = News::query()->where('title', 'Berita Uji Supabase Storage')->firstOrFail();

        // Database menyimpan path objek, bukan URL penuh.
        $this->assertStringStartsWith('berita/', $news->image);
        $this->assertStringEndsWith('.png', $news->image);
        $this->assertStringNotContainsString('http', $news->image);

        Http::assertSent(function (Request $request) use ($news) {
            return $request->method() === 'POST'
                && $request->url() === self::FAKE_URL.'/storage/v1/object/akbis-images/'.$news->image
                && $request->hasHeader('apikey', self::FAKE_SECRET)
                && $request->hasHeader('Authorization', 'Bearer '.self::FAKE_SECRET)
                && $request->hasHeader('x-upsert', 'true');
        });

        $expectedUrl = self::FAKE_URL.'/storage/v1/object/public/akbis-images/'.$news->image;
        $this->assertSame($expectedUrl, $news->imageUrl());
        $this->assertSame($expectedUrl, app(ImageStorage::class)->url($news->image));

        // URL publik tampil di halaman publik dan admin, secret tidak bocor.
        $this->get(route('berita.show', $news->slug))
            ->assertOk()
            ->assertSee($expectedUrl, false)
            ->assertDontSee(self::FAKE_SECRET);
        $this->actingAs($admin)->get(route('admin.berita'))
            ->assertOk()
            ->assertSee($expectedUrl, false)
            ->assertDontSee(self::FAKE_SECRET);
    }

    public function test_ganti_gambar_mengunggah_baru_lalu_menghapus_objek_lama(): void
    {
        Http::fake([
            '*' => Http::response([], 200),
        ]);

        $admin = $this->makeAdmin();
        $news = News::query()->create([
            'title' => 'Berita Ganti Gambar Supabase',
            'slug' => 'berita-ganti-gambar-supabase',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi berita yang cukup panjang untuk validasi data uji.',
            'image' => 'berita/gambar-lama.png',
            'status' => 'draft',
            'published_at' => '2026-12-20',
        ]);

        $this->actingAs($admin)->put(route('admin.berita.update', $news), $this->newsPayload([
            'title' => $news->title,
            'image' => $this->validPng('baru.png'),
        ]))->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news->refresh();

        $this->assertStringStartsWith('berita/', $news->image);
        $this->assertNotSame('berita/gambar-lama.png', $news->image);

        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && str_ends_with($request->url(), '/storage/v1/object/akbis-images/'.$news->image));

        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE'
            && $request->url() === self::FAKE_URL.'/storage/v1/object/akbis-images'
            && $request['prefixes'] === ['berita/gambar-lama.png']);
    }

    public function test_gagal_unggah_tidak_mengubah_data_dan_tidak_menghapus_gambar_lama(): void
    {
        Http::fake([
            '*' => Http::response(['message' => 'error'], 500),
        ]);

        $admin = $this->makeAdmin();
        $news = News::query()->create([
            'title' => 'Berita Gagal Unggah Supabase',
            'slug' => 'berita-gagal-unggah-supabase',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi berita yang cukup panjang untuk validasi data uji.',
            'image' => 'berita/gambar-tetap.png',
            'status' => 'draft',
            'published_at' => '2026-12-20',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.berita.edit', $news))
            ->put(route('admin.berita.update', $news), $this->newsPayload([
                'title' => $news->title,
                'image' => $this->validPng('gagal.png'),
            ]))
            ->assertRedirect(route('admin.berita.edit', $news))
            ->assertSessionHas('error');

        $news->refresh();
        $this->assertSame('berita/gambar-tetap.png', $news->image);

        Http::assertNotSent(fn (Request $request) => $request->method() === 'DELETE');
    }

    public function test_hapus_data_menghapus_objek_supabase_tetapi_tidak_menghapus_aset_bawaan(): void
    {
        Http::fake([
            '*' => Http::response([], 200),
        ]);

        $admin = $this->makeAdmin();

        $managed = News::query()->create([
            'title' => 'Berita Hapus Terkelola',
            'slug' => 'berita-hapus-terkelola',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi berita yang cukup panjang untuk validasi data uji.',
            'image' => 'berita/akan-dihapus.png',
            'status' => 'draft',
            'published_at' => '2026-12-20',
        ]);

        $this->actingAs($admin)->delete(route('admin.berita.destroy', $managed))
            ->assertRedirect(route('admin.berita'));
        $this->assertDatabaseMissing('news', ['id' => $managed->id]);

        Http::assertSent(fn (Request $request) => $request->method() === 'DELETE'
            && $request['prefixes'] === ['berita/akan-dihapus.png']);

        $builtIn = News::query()->create([
            'title' => 'Berita Hapus Aset Bawaan',
            'slug' => 'berita-hapus-aset-bawaan',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan.',
            'content' => 'Isi berita yang cukup panjang untuk validasi data uji.',
            'image' => 'assets/images/hero-campus.png',
            'status' => 'draft',
            'published_at' => '2026-12-20',
        ]);

        $this->actingAs($admin)->delete(route('admin.berita.destroy', $builtIn))
            ->assertRedirect(route('admin.berita'));

        // Tidak ada DELETE tambahan untuk aset bawaan.
        $this->assertCount(1, Http::recorded(fn (Request $request) => $request->method() === 'DELETE'));
        $this->assertFileExists(public_path('assets/images/hero-campus.png'));
    }

    public function test_konfigurasi_supabase_kosong_tidak_mengunggah_dan_memberi_pesan_aman(): void
    {
        config(['supabase.secret_key' => null]);
        Http::fake();

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), $this->newsPayload([
                'image' => $this->validPng(),
            ]))
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('news', ['title' => 'Berita Uji Supabase Storage']);
        Http::assertNothingSent();
    }

    public function test_validasi_tipe_dan_ukuran_gambar_tetap_berlaku(): void
    {
        Http::fake();

        $admin = $this->makeAdmin();

        $textFile = UploadedFile::fake()->createWithContent('dokumen.txt', 'bukan gambar');
        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), $this->newsPayload(['image' => $textFile]))
            ->assertSessionHasErrors('image');

        $oversize = UploadedFile::fake()->image('besar.png')->size(3000);
        $this->actingAs($admin)
            ->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), $this->newsPayload(['image' => $oversize]))
            ->assertSessionHasErrors('image');

        Http::assertNothingSent();
    }
}
