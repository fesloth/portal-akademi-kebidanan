<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityServicePublicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Unggahan gambar saat pengujian disimpan di disk palsu, bukan storage asli.
        Storage::fake('uploads');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeService(array $attributes = []): CommunityService
    {
        $title = $attributes['title'] ?? 'Kegiatan Uji Publik';

        return CommunityService::query()->create(array_merge([
            'title' => $title,
            'slug' => $attributes['slug'] ?? 'kegiatan-uji-publik-'.uniqid(),
            'category' => 'Edukasi Kesehatan',
            'description' => "Paragraf pertama kegiatan {$title}.\n\nParagraf kedua kegiatan {$title}.",
            'location' => 'Balai Desa Uji, Sleman',
            'event_date' => '2026-12-20',
            'organizer' => 'LPPM AKBIS Bina Sehat',
            'image' => 'assets/images/ks-edukasi-ibu-hamil.png',
            'status' => 'published',
        ], $attributes));
    }

    public function test_halaman_daftar_hanya_menampilkan_kegiatan_published(): void
    {
        $this->makeService(['title' => 'Kegiatan Publik Tayang', 'slug' => 'kegiatan-publik-tayang']);
        $this->makeService(['title' => 'Kegiatan Draft Tersembunyi', 'slug' => 'kegiatan-draft-tersembunyi', 'status' => 'draft']);

        $this->get(route('pengabdian.index'))
            ->assertOk()
            ->assertSee('Pengabdian Masyarakat')
            ->assertSee('Kegiatan Publik Tayang')
            ->assertDontSee('Kegiatan Draft Tersembunyi');
    }

    public function test_halaman_daftar_menampilkan_empty_state_bila_tidak_ada_data(): void
    {
        $this->makeService(['title' => 'Kegiatan Draft Saja', 'status' => 'draft']);

        $this->get(route('pengabdian.index'))
            ->assertOk()
            ->assertSee('Belum Ada Kegiatan')
            ->assertDontSee('Kegiatan Draft Saja');
    }

    public function test_detail_kegiatan_published_dapat_diakses_dan_menampilkan_paragraf(): void
    {
        $service = $this->makeService([
            'title' => 'Edukasi Kesehatan Ibu Hamil',
            'slug' => 'edukasi-kesehatan-ibu-hamil',
            'category' => 'Kesehatan Ibu dan Anak',
            'location' => 'Balai Desa Banyuraden',
            'organizer' => 'HIMA Kebidanan AKBIS',
        ]);
        $this->makeService(['title' => 'Kegiatan Lain Terkait', 'slug' => 'kegiatan-lain-terkait']);

        $this->get(route('pengabdian.show', $service->slug))
            ->assertOk()
            ->assertSee('Edukasi Kesehatan Ibu Hamil')
            ->assertSee('Kesehatan Ibu dan Anak')
            ->assertSee('Balai Desa Banyuraden')
            ->assertSee('HIMA Kebidanan AKBIS')
            ->assertSee('Paragraf pertama kegiatan Edukasi Kesehatan Ibu Hamil.')
            ->assertSee('Paragraf kedua kegiatan Edukasi Kesehatan Ibu Hamil.')
            ->assertSee('Kegiatan Lain Terkait')
            ->assertSee('Kegiatan Lainnya');
    }

    public function test_detail_kegiatan_draft_mengembalikan_404_termasuk_akses_url_langsung(): void
    {
        $draft = $this->makeService([
            'title' => 'Kegiatan Draft Rahasia',
            'slug' => 'kegiatan-draft-rahasia',
            'status' => 'draft',
        ]);

        $this->get('/pengabdian/'.$draft->slug)->assertNotFound();
        $this->get(route('pengabdian.show', $draft->slug))->assertNotFound();
    }

    public function test_detail_slug_tidak_ada_mengembalikan_404(): void
    {
        $this->get('/pengabdian/slug-yang-tidak-pernah-ada')->assertNotFound();
    }

    public function test_pencarian_judul_pada_halaman_publik(): void
    {
        $this->makeService(['title' => 'Pelayanan Posyandu Balita', 'slug' => 'pelayanan-posyandu-balita']);
        $this->makeService(['title' => 'Sosialisasi ASI Eksklusif', 'slug' => 'sosialisasi-asi-eksklusif']);

        $this->get(route('pengabdian.index', ['q' => 'ASI']))
            ->assertOk()
            ->assertSee('Sosialisasi ASI Eksklusif')
            ->assertDontSee('Pelayanan Posyandu Balita')
            ->assertSee('value="ASI"', false);

        $this->get(route('pengabdian.index', ['q' => 'Tidak Ada Judul']))
            ->assertOk()
            ->assertSee('Kegiatan Tidak Ditemukan');
    }

    public function test_filter_kategori_pada_halaman_publik(): void
    {
        $this->makeService(['title' => 'Edukasi Gizi Keluarga', 'slug' => 'edukasi-gizi-keluarga', 'category' => 'Edukasi Kesehatan']);
        $this->makeService(['title' => 'Pemeriksaan Tekanan Darah', 'slug' => 'pemeriksaan-tekanan-darah', 'category' => 'Pelayanan Kesehatan']);

        $this->get(route('pengabdian.index', ['kategori' => 'Pelayanan Kesehatan']))
            ->assertOk()
            ->assertSee('Pemeriksaan Tekanan Darah')
            ->assertDontSee('Edukasi Gizi Keluarga')
            ->assertSee('<option value="Pelayanan Kesehatan" selected', false);
    }

    public function test_pagination_publik_dan_parameter_pencarian_dipertahankan(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $this->makeService([
                'title' => "Posyandu Balita Seri {$i}",
                'slug' => "posyandu-balita-seri-{$i}",
                'category' => 'Pelayanan Kesehatan',
                'event_date' => '2026-12-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $this->get(route('pengabdian.index', ['q' => 'Posyandu']))
            ->assertOk()
            ->assertSee('Posyandu Balita Seri 8')
            ->assertSee('Posyandu Balita Seri 3')
            ->assertDontSee('Posyandu Balita Seri 2')
            ->assertSee('dari')
            ->assertSee('page=2', false)
            ->assertSee('q=Posyandu', false);

        $this->get(route('pengabdian.index', ['q' => 'Posyandu', 'page' => 2]))
            ->assertOk()
            ->assertSee('Posyandu Balita Seri 2')
            ->assertSee('Posyandu Balita Seri 1')
            ->assertDontSee('Posyandu Balita Seri 8');
    }

    public function test_beranda_menampilkan_kegiatan_published_dari_database(): void
    {
        $this->makeService(['title' => 'Kegiatan Terbaru Beranda', 'slug' => 'kegiatan-terbaru-beranda', 'status' => 'published']);
        $this->makeService(['title' => 'Kegiatan Draft Beranda', 'slug' => 'kegiatan-draft-beranda', 'status' => 'draft']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kegiatan Terbaru Beranda')
            ->assertDontSee('Kegiatan Draft Beranda')
            ->assertSee(route('pengabdian.show', 'kegiatan-terbaru-beranda'), false);
    }

    public function test_kegiatan_baru_berstatus_draft_tidak_tampil_hingga_dipublikasikan_lewat_admin(): void
    {
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);

        $png = tempnam(sys_get_temp_dir(), 'akbis_');
        $img = imagecreatetruecolor(10, 10);
        imagepng($img, $png);
        imagedestroy($img);

        $this->actingAs($admin)->post(route('admin.pengabdian.store'), [
            'title' => 'Kegiatan Baru Status Draft',
            'category' => 'Edukasi Kesehatan',
            'description' => 'Deskripsi lengkap kegiatan baru yang masih berstatus draft di panel admin.',
            'location' => 'Aula AKBIS',
            'event_date' => '2027-03-01',
            'organizer' => 'LPPM AKBIS',
            'status' => 'draft',
            'image' => new \Illuminate\Http\UploadedFile($png, 'baru.png', 'image/png', null, true),
        ])->assertRedirect(route('admin.pengabdian.index'));

        $service = CommunityService::query()->where('title', 'Kegiatan Baru Status Draft')->firstOrFail();

        $this->get(route('pengabdian.index'))->assertOk()->assertDontSee('Kegiatan Baru Status Draft');
        $this->get(route('pengabdian.show', $service->slug))->assertNotFound();

        // Ubah status menjadi published lewat admin, lalu pastikan tampil di publik.
        $this->actingAs($admin)->put(route('admin.pengabdian.update', $service), [
            'title' => $service->title,
            'category' => $service->category,
            'description' => $service->description,
            'location' => $service->location,
            'event_date' => '2027-03-01',
            'organizer' => $service->organizer,
            'status' => 'published',
        ])->assertRedirect(route('admin.pengabdian.index'));

        $this->get(route('pengabdian.index'))->assertOk()->assertSee('Kegiatan Baru Status Draft');
        $this->get(route('pengabdian.show', $service->slug))->assertOk()->assertSee('Kegiatan Baru Status Draft');
    }
}
