<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\DirectorMessage;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\VisionMission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
    }

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Konten',
            'email' => 'admin.konten@example.test',
            'is_admin' => true,
        ]);
    }

    private function makeRegularUser(): User
    {
        return User::factory()->create([
            'name' => 'Pengguna Biasa',
            'email' => 'pengguna.konten@example.test',
            'is_admin' => false,
        ]);
    }

    private function validPng(string $name = 'konten.png'): UploadedFile
    {
        $image = imagecreatetruecolor(16, 16);
        $path = tempnam(sys_get_temp_dir(), 'akbis_png_');
        imagepng($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeNews(array $attributes = []): News
    {
        return News::query()->create(array_merge([
            'title' => 'Berita Uji Portal',
            'slug' => 'berita-uji-portal-'.uniqid(),
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita uji portal AKBIS.',
            'content' => "Paragraf pertama berita.\n\nParagraf kedua berita.",
            'image' => 'assets/images/berita-wisuda.png',
            'image_alt' => 'Foto berita uji',
            'status' => 'published',
            'published_at' => '2026-12-10',
        ], $attributes));
    }

    public function test_seluruh_halaman_publik_dapat_diakses(): void
    {
        $profile = InstitutionProfile::query()->create([
            'name' => 'Akademi Kebidanan Bina Sehat',
            'short_name' => 'AKBIS Bina Sehat',
            'tagline' => 'Tagline Uji Institusi',
            'founded_year' => '2004',
            'accreditation' => 'Baik Sekali (LAM-PTKes)',
            'address' => 'Jl. Uji No. 1, Sleman',
            'phone' => '(0274) 000-111',
            'email' => 'uji@example.test',
            'operational_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'website' => 'https://example.test',
            'history' => 'Sejarah singkat institusi uji yang dibaca dari database.',
        ]);

        DirectorMessage::query()->create([
            'name' => 'Direktur Uji',
            'position' => 'Direktur',
            'title' => 'Judul Sambutan Uji',
            'body' => "Paragraf sambutan pertama.\n\nParagraf sambutan kedua.",
            'image' => 'assets/images/direktur.png',
        ]);

        VisionMission::query()->create([
            'vision' => 'Visi institusi uji yang dibaca dari database.',
            'missions' => ['Misi pertama uji', 'Misi kedua uji'],
            'core_values' => [['title' => 'Nilai Uji', 'description' => 'Deskripsi nilai uji']],
        ]);

        StudyProgram::query()->create([
            'name' => 'D3 Kebidanan Uji',
            'level' => 'Diploma III',
            'degree' => 'A.Md.Keb',
            'duration' => '3 Tahun (6 Semester)',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi program studi uji dari database.',
            'image' => 'assets/images/prodi-praktik.png',
        ]);

        Facility::query()->create([
            'name' => 'Laboratorium Uji',
            'category' => 'Laboratorium',
            'description' => 'Deskripsi fasilitas uji dari database.',
            'image' => 'assets/images/fasilitas-lab.png',
        ]);

        $news = $this->makeNews(['title' => 'Berita Tayang Uji', 'slug' => 'berita-tayang-uji']);

        Announcement::query()->create([
            'title' => 'Pengumuman Tayang Uji',
            'slug' => 'pengumuman-tayang-uji',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan pengumuman uji.',
            'content' => 'Isi pengumuman uji.',
            'is_priority' => true,
            'status' => 'published',
            'published_at' => '2026-12-12',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Tagline Uji Institusi')->assertSee('Judul Sambutan Uji')->assertSee('Berita Tayang Uji')->assertSee('Pengumuman Tayang Uji')->assertSee('D3 Kebidanan Uji');
        $this->get(route('profil'))->assertOk()->assertSee($profile->history)->assertSee('Misi pertama uji')->assertSee('Nilai Uji')->assertSee('Jl. Uji No. 1, Sleman');
        $this->get(route('program-studi'))->assertOk()->assertSee('D3 Kebidanan Uji')->assertSee('Deskripsi program studi uji');
        $this->get(route('fasilitas'))->assertOk()->assertSee('Laboratorium Uji')->assertSee('Deskripsi fasilitas uji');
        $this->get(route('berita.index'))->assertOk()->assertSee('Berita Tayang Uji');
        $this->get(route('berita.show', $news->slug))->assertOk()->assertSee('Paragraf kedua berita');
        $this->get(route('pengumuman'))->assertOk()->assertSee('Pengumuman Tayang Uji');
        $this->get(route('kontak'))->assertOk()->assertSee('(0274) 000-111')->assertSee('uji@example.test');
    }

    public function test_berita_draft_tidak_tampil_di_publik_dan_detailnya_404(): void
    {
        $draft = $this->makeNews([
            'title' => 'Berita Draft Rahasia',
            'slug' => 'berita-draft-rahasia',
            'status' => 'draft',
        ]);

        $this->get(route('berita.index'))->assertOk()->assertDontSee('Berita Draft Rahasia');
        $this->get(route('home'))->assertOk()->assertDontSee('Berita Draft Rahasia');
        $this->get(route('berita.show', $draft->slug))->assertNotFound();
    }

    public function test_pengumuman_draft_tidak_tampil_di_publik(): void
    {
        Announcement::query()->create([
            'title' => 'Pengumuman Draft Rahasia',
            'slug' => 'pengumuman-draft-rahasia',
            'category' => 'Umum',
            'excerpt' => 'Ringkasan draft.',
            'content' => 'Isi draft.',
            'status' => 'draft',
            'published_at' => '2026-12-12',
        ]);

        $this->get(route('pengumuman'))->assertOk()->assertDontSee('Pengumuman Draft Rahasia');
        $this->get(route('home'))->assertOk()->assertDontSee('Pengumuman Draft Rahasia');
    }

    public function test_tamu_dan_pengguna_biasa_tidak_dapat_mengakses_crud_admin(): void
    {
        $news = $this->makeNews();

        $this->get(route('admin.berita'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.berita.store'), [])->assertRedirect(route('admin.login'));

        $regular = $this->makeRegularUser();
        $this->actingAs($regular)->get(route('admin.berita'))->assertForbidden();
        $this->actingAs($regular)->delete(route('admin.berita.destroy', $news))->assertForbidden();
        $this->assertDatabaseHas('news', ['id' => $news->id]);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_berita(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.berita.create'))->assertOk()->assertSee('Tambah Berita');

        $this->actingAs($admin)->post(route('admin.berita.store'), [
            'title' => 'Berita Baru dari Admin',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan berita baru dari admin.',
            'content' => 'Isi berita baru yang cukup panjang untuk lolos validasi.',
            'image' => $this->validPng('berita.png'),
            'image_alt' => 'Foto berita baru',
            'status' => 'published',
            'published_at' => '2026-12-20',
        ])->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news = News::query()->where('title', 'Berita Baru dari Admin')->firstOrFail();
        $this->assertSame('berita-baru-dari-admin', $news->slug);
        Storage::disk('uploads')->assertExists($news->image);

        $this->get(route('admin.berita'))->assertOk()->assertSee('Berita Baru dari Admin');

        $this->actingAs($admin)->put(route('admin.berita.update', $news), [
            'title' => 'Berita Baru dari Admin (Revisi)',
            'category' => 'Prestasi',
            'excerpt' => 'Ringkasan revisi.',
            'content' => 'Isi berita revisi yang cukup panjang untuk lolos validasi.',
            'image_alt' => 'Foto revisi',
            'status' => 'draft',
            'published_at' => '2026-12-21',
        ])->assertRedirect(route('admin.berita'))->assertSessionHas('success');

        $news->refresh();
        $this->assertSame('draft', $news->status);
        $this->assertSame('Prestasi', $news->category);

        $this->actingAs($admin)->delete(route('admin.berita.destroy', $news))
            ->assertRedirect(route('admin.berita'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
        Storage::disk('uploads')->assertMissing($news->image);
    }

    public function test_validasi_form_berita_menolak_input_tidak_valid(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->from(route('admin.berita.create'))
            ->post(route('admin.berita.store'), [
                'title' => 'ab',
                'category' => 'Tidak Ada',
                'excerpt' => '',
                'content' => 'pendek',
                'status' => 'sembarang',
                'published_at' => 'bukan-tanggal',
            ])
            ->assertRedirect(route('admin.berita.create'))
            ->assertSessionHasErrors(['title', 'category', 'excerpt', 'content', 'status', 'published_at']);

        $this->assertSame(0, News::query()->count());
    }

    public function test_admin_dapat_mengelola_pengumuman(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.pengumuman.store'), [
            'title' => 'Pengumuman Baru dari Admin',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan pengumuman baru.',
            'content' => 'Isi pengumuman baru yang cukup panjang untuk validasi.',
            'is_priority' => '1',
            'status' => 'published',
            'published_at' => '2026-12-22',
        ])->assertRedirect(route('admin.pengumuman'))->assertSessionHas('success');

        $announcement = Announcement::query()->where('title', 'Pengumuman Baru dari Admin')->firstOrFail();
        $this->assertTrue($announcement->is_priority);

        $this->actingAs($admin)->put(route('admin.pengumuman.update', $announcement), [
            'title' => 'Pengumuman Baru dari Admin (Revisi)',
            'category' => 'Umum',
            'excerpt' => 'Ringkasan revisi.',
            'content' => 'Isi pengumuman revisi yang cukup panjang untuk validasi.',
            'status' => 'draft',
            'published_at' => '2026-12-23',
        ])->assertRedirect(route('admin.pengumuman'))->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('draft', $announcement->status);
        $this->assertFalse($announcement->is_priority);

        $this->actingAs($admin)->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman'));
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_program_studi(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.program-studi.store'), [
            'name' => 'D4 Kebidanan Terapan',
            'level' => 'Diploma IV',
            'degree' => 'S.Tr.Keb',
            'duration' => '4 Tahun (8 Semester)',
            'accreditation' => 'Baik',
            'description' => 'Deskripsi program studi baru yang cukup panjang untuk validasi.',
            'image' => $this->validPng('prodi.png'),
        ])->assertRedirect(route('admin.program-studi'))->assertSessionHas('success');

        $program = StudyProgram::query()->where('name', 'D4 Kebidanan Terapan')->firstOrFail();
        Storage::disk('uploads')->assertExists($program->image);

        $this->actingAs($admin)->put(route('admin.program-studi.update', $program), [
            'name' => 'D4 Kebidanan Terapan (Revisi)',
            'level' => 'Sarjana Terapan',
            'degree' => 'S.Tr.Keb',
            'duration' => '4 Tahun',
            'accreditation' => 'Baik Sekali',
            'description' => 'Deskripsi program studi revisi yang cukup panjang untuk validasi.',
        ])->assertRedirect(route('admin.program-studi'));

        $program->refresh();
        $this->assertSame('D4 Kebidanan Terapan (Revisi)', $program->name);
        $this->assertSame('Sarjana Terapan', $program->level);

        $this->actingAs($admin)->delete(route('admin.program-studi.destroy', $program))
            ->assertRedirect(route('admin.program-studi'));
        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
    }

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_fasilitas(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->post(route('admin.fasilitas.store'), [
            'name' => 'Ruang Diskusi Baru',
            'category' => 'Ruang Kuliah',
            'description' => 'Deskripsi fasilitas baru yang cukup panjang untuk validasi.',
            'image' => $this->validPng('fasilitas.png'),
        ])->assertRedirect(route('admin.fasilitas'))->assertSessionHas('success');

        $facility = Facility::query()->where('name', 'Ruang Diskusi Baru')->firstOrFail();
        Storage::disk('uploads')->assertExists($facility->image);

        $this->actingAs($admin)->put(route('admin.fasilitas.update', $facility), [
            'name' => 'Ruang Diskusi Baru (Revisi)',
            'category' => 'Ruang Praktik',
            'description' => 'Deskripsi fasilitas revisi yang cukup panjang untuk validasi.',
        ])->assertRedirect(route('admin.fasilitas'));

        $facility->refresh();
        $this->assertSame('Ruang Praktik', $facility->category);

        $this->actingAs($admin)->delete(route('admin.fasilitas.destroy', $facility))
            ->assertRedirect(route('admin.fasilitas'));
        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
    }

    public function test_admin_dapat_memperbarui_profil_sambutan_dan_visi_misi(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('admin.profil'))->assertOk()->assertSee('Kelola Profil Institusi');
        $this->actingAs($admin)->put(route('admin.profil.update'), [
            'name' => 'Akademi Kebidanan Bina Sehat',
            'short_name' => 'AKBIS Bina Sehat',
            'tagline' => 'Tagline Baru Institusi',
            'founded_year' => '2005',
            'accreditation' => 'Baik Sekali',
            'address' => 'Jl. Baru No. 9, Sleman',
            'phone' => '(0274) 111-222',
            'email' => 'baru@example.test',
            'operational_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            'website' => 'https://baru.example.test',
            'history' => 'Sejarah institusi yang diperbarui melalui panel administrator.',
        ])->assertRedirect(route('admin.profil'))->assertSessionHas('success');

        $this->assertDatabaseHas('institution_profiles', ['tagline' => 'Tagline Baru Institusi', 'founded_year' => '2005']);

        $this->actingAs($admin)->put(route('admin.sambutan.update'), [
            'name' => 'Direktur Baru',
            'position' => 'Direktur AKBIS',
            'title' => 'Judul Sambutan Baru',
            'body' => 'Isi sambutan direktur yang baru dan cukup panjang untuk validasi.',
            'image' => $this->validPng('direktur.png'),
        ])->assertRedirect(route('admin.sambutan'))->assertSessionHas('success');

        $greeting = DirectorMessage::query()->firstOrFail();
        $this->assertSame('Direktur Baru', $greeting->name);
        Storage::disk('uploads')->assertExists($greeting->image);

        $this->actingAs($admin)->put(route('admin.visi-misi.update'), [
            'vision' => 'Visi baru institusi yang cukup panjang untuk lolos validasi.',
            'missions' => ['Misi baru pertama', 'Misi baru kedua'],
            'core_values' => [
                ['title' => 'Profesional', 'description' => 'Deskripsi nilai profesional'],
                ['title' => 'Peduli', 'description' => 'Deskripsi nilai peduli'],
            ],
        ])->assertRedirect(route('admin.visi-misi'))->assertSessionHas('success');

        $visionMission = VisionMission::query()->firstOrFail();
        $this->assertSame(['Misi baru pertama', 'Misi baru kedua'], $visionMission->missions);
        $this->assertCount(2, $visionMission->core_values);
    }

    public function test_dashboard_admin_menampilkan_statistik_dari_database(): void
    {
        $admin = $this->makeAdmin();
        $this->makeNews(['title' => 'Berita Statistik', 'status' => 'published']);
        $this->makeNews(['title' => 'Berita Statistik Draft', 'status' => 'draft']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Statistik Konten AKBIS')
            ->assertSee('Berita Statistik')
            ->assertSee('1 Published');
    }
}
