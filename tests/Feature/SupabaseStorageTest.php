<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\News;
use App\Models\User;
use App\Services\Storage\ImageStorage;
use App\Services\Storage\ImageStorageException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

    private function validJpeg(string $name = 'berita.jpg'): UploadedFile
    {
        $image = imagecreatetruecolor(16, 16);
        $path = tempnam(sys_get_temp_dir(), 'akbis_supabase_');
        imagejpeg($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/jpeg', null, true);
    }

    private function validWebp(string $name = 'berita.webp'): UploadedFile
    {
        $image = imagecreatetruecolor(16, 16);
        $path = tempnam(sys_get_temp_dir(), 'akbis_supabase_');
        imagewebp($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/webp', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function servicePayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Edukasi Kesehatan Ibu Hamil Uji Storage',
            'category' => 'Edukasi Kesehatan',
            'description' => 'Kegiatan edukasi kesehatan ibu hamil untuk pengujian unggah gambar Supabase Storage.',
            'location' => 'Balai Desa Sukamaju, Sleman',
            'event_date' => '2026-12-24',
            'organizer' => 'Prodi D3 Kebidanan AKBIS Bina Sehat',
            'status' => 'published',
            'image' => $this->validPng('kegiatan.png'),
        ], $overrides);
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
                && $request->hasHeader('x-upsert', 'true')
                && $request->hasHeader('Content-Type', 'image/png');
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

    public function test_upload_jpeg_mengirim_content_type_image_jpeg(): void
    {
        Http::fake([
            '*' => Http::response(['Key' => 'akbis-images/berita/uji.jpg'], 200),
        ]);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.berita.store'), $this->newsPayload([
            'title' => 'Berita Uji JPEG Supabase Storage',
            'image' => $this->validJpeg(),
        ]))->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news = News::query()->where('title', 'Berita Uji JPEG Supabase Storage')->firstOrFail();
        $this->assertStringEndsWith('.jpg', $news->image);

        Http::assertSent(function (Request $request) use ($news) {
            return $request->method() === 'POST'
                && $request->url() === self::FAKE_URL.'/storage/v1/object/akbis-images/'.$news->image
                && $request->hasHeader('Content-Type', 'image/jpeg');
        });
    }

    public function test_upload_webp_mengirim_content_type_image_webp(): void
    {
        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('Ekstensi GD tanpa dukungan WebP.');
        }

        Http::fake([
            '*' => Http::response(['Key' => 'akbis-images/berita/uji.webp'], 200),
        ]);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.berita.store'), $this->newsPayload([
            'title' => 'Berita Uji WEBP Supabase Storage',
            'image' => $this->validWebp(),
        ]))->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news = News::query()->where('title', 'Berita Uji WEBP Supabase Storage')->firstOrFail();
        $this->assertStringEndsWith('.webp', $news->image);

        Http::assertSent(function (Request $request) use ($news) {
            return $request->method() === 'POST'
                && $request->url() === self::FAKE_URL.'/storage/v1/object/akbis-images/'.$news->image
                && $request->hasHeader('Content-Type', 'image/webp');
        });
    }

    public function test_service_menolak_mime_tidak_didukung_dan_ukuran_lebih_dari_2_mb(): void
    {
        Http::fake();
        $storage = app(ImageStorage::class);

        try {
            $storage->store(
                UploadedFile::fake()->createWithContent('dokumen.txt', 'bukan gambar'),
                'pengabdian'
            );
            $this->fail('MIME tidak didukung seharusnya ditolak.');
        } catch (ImageStorageException $exception) {
            $this->assertStringContainsString('Format gambar tidak didukung', $exception->getMessage());
        }

        try {
            $storage->store(
                UploadedFile::fake()->image('besar.png')->size(3000),
                'pengabdian'
            );
            $this->fail('Berkas lebih dari 2 MB seharusnya ditolak.');
        } catch (ImageStorageException $exception) {
            $this->assertStringContainsString('melebihi batas maksimal 2 MB', $exception->getMessage());
        }

        Http::assertNothingSent();
    }

    public function test_http_400_supabase_dicatat_tersanitasi_dan_data_kegiatan_tidak_tersimpan(): void
    {
        config([
            'supabase.secret_key' => 'eyJhbGciOiJIUzI1NiJ9.eyJyb2xlIjoic2VydmljZV9yb2xlIn0.c2lnbmF0dXJl',
        ]);

        Log::spy();
        Http::fake([
            '*' => Http::response([
                'statusCode' => '403',
                'error' => 'Unauthorized',
                'message' => 'JWS Protected Header is invalid for key '.self::FAKE_SECRET,
            ], 400),
        ]);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->servicePayload())
            ->assertRedirect(route('admin.pengabdian.create'))
            ->assertSessionHas('error', fn (string $message) => str_contains($message, 'Gagal mengunggah foto kegiatan')
                && str_contains($message, 'menolak autentikasi')
                && str_contains($message, 'SUPABASE_SECRET_KEY'));

        $this->assertDatabaseMissing('community_services', [
            'title' => 'Edukasi Kesehatan Ibu Hamil Uji Storage',
        ]);
        Log::shouldHaveReceived('warning')->withArgs(function (string $message, array $context) {
            $encoded = json_encode($context) ?: '';

            return str_contains($message, 'Supabase Storage gagal mengunggah gambar')
                && ($context['status'] ?? null) === 400
                && ($context['content_type'] ?? null) === 'image/png'
                && str_contains($context['response'] ?? '', 'JWS Protected Header is invalid')
                && str_contains($context['response'] ?? '', '[REDACTED_KEY]')
                && ! str_contains($encoded, self::FAKE_SECRET)
                && ! str_contains($encoded, 'eyJhbGciOiJIUzI1NiJ9');
        })->once();
    }

    public function test_secret_key_berupa_url_ditolak_sebelum_request_dengan_pesan_jelas(): void
    {
        config([
            'supabase.secret_key' => 'https://contoh-proyek.supabase.co/rest/v1/',
        ]);

        Log::spy();
        Http::fake();

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->from(route('admin.pengabdian.create'))
            ->post(route('admin.pengabdian.store'), $this->servicePayload())
            ->assertRedirect(route('admin.pengabdian.create'))
            ->assertSessionHas('error', fn (string $message) => str_contains($message, 'SUPABASE_SECRET_KEY tidak valid')
                && str_contains($message, 'berupa URL'));

        $this->assertDatabaseMissing('community_services', [
            'title' => 'Edukasi Kesehatan Ibu Hamil Uji Storage',
        ]);
        Http::assertNothingSent();

        Log::shouldHaveReceived('warning')->withArgs(function (string $message, array $context) {
            $encoded = json_encode($context) ?: '';

            return str_contains($message, 'konfigurasi tidak valid')
                && ($context['key_type'] ?? null) === 'url_like'
                && ! str_contains($encoded, 'contoh-proyek.supabase.co')
                && ! str_contains($encoded, 'rest/v1');
        })->once();
    }

    public function test_secret_key_baru_mencoba_ulang_dengan_header_apikey_saja_saat_bearer_ditolak(): void
    {
        Http::fakeSequence('*')
            ->push(['statusCode' => '403', 'error' => 'Unauthorized', 'message' => 'Invalid Compact JWS'], 400)
            ->push(['Key' => 'akbis-images/berita/uji.png'], 200);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.berita.store'), $this->newsPayload([
            'title' => 'Berita Uji Fallback Header Supabase',
            'image' => $this->validPng('fallback.png'),
        ]))->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $requests = Http::recorded()->map(fn (array $pair) => $pair[0])->values();

        $this->assertCount(2, $requests);
        $this->assertTrue($requests[0]->hasHeader('Authorization', 'Bearer '.self::FAKE_SECRET));
        $this->assertFalse($requests[1]->hasHeader('Authorization'));
        $this->assertTrue($requests[1]->hasHeader('apikey', self::FAKE_SECRET));
        $this->assertTrue($requests[1]->hasHeader('Content-Type', 'image/png'));
        $this->assertDatabaseHas('news', ['title' => 'Berita Uji Fallback Header Supabase']);
    }

    public function test_kegiatan_pengabdian_tersimpan_setelah_upload_supabase_berhasil(): void
    {
        Http::fake([
            '*' => Http::response(['Key' => 'akbis-images/pengabdian/uji.png'], 200),
        ]);

        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.pengabdian.store'), $this->servicePayload())
            ->assertRedirect(route('admin.pengabdian.index'))
            ->assertSessionHas('success', 'Data kegiatan pengabdian masyarakat berhasil ditambahkan.');

        $service = CommunityService::query()->where('title', 'Edukasi Kesehatan Ibu Hamil Uji Storage')->first();

        $this->assertNotNull($service);
        $this->assertSame('pengabdian', explode('/', $service->image)[0]);
        $this->assertStringEndsWith('.png', $service->image);
        $this->assertStringStartsWith(self::FAKE_URL.'/storage/v1/object/public/akbis-images/pengabdian/', $service->imageUrl());
    }
}
