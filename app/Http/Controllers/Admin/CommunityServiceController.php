<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCommunityServiceRequest;
use App\Http\Requests\Admin\UpdateCommunityServiceRequest;
use App\Models\CommunityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Resource controller CRUD Kegiatan Pengabdian Masyarakat (panel admin).
 * Seluruh aksi dilindungi middleware auth + admin pada routes/web.php.
 */
class CommunityServiceController extends Controller
{
    /**
     * Jumlah baris per halaman pada tabel admin.
     */
    private const PER_PAGE = 6;

    /**
     * Daftar kegiatan dengan pencarian judul, filter kategori, filter status,
     * dan pagination (parameter query dipertahankan).
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        if (! in_array($category, CommunityService::CATEGORIES, true)) {
            $category = '';
        }

        if (! in_array($status, CommunityService::STATUSES, true)) {
            $status = '';
        }

        $query = CommunityService::query();

        if ($search !== '') {
            // whereLike portabel: LIKE di MySQL, ILIKE (tanpa peka huruf) di PostgreSQL.
            $query->whereLike('title', '%'.$search.'%');
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $services = $query
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.pengabdian.index', [
            'services' => $services,
            'search' => $search,
            'categoryFilter' => $category,
            'statusFilter' => $status,
            'categories' => CommunityService::CATEGORIES,
            'stats' => [
                'total' => CommunityService::query()->count(),
                'published' => CommunityService::query()->where('status', 'published')->count(),
                'draft' => CommunityService::query()->where('status', 'draft')->count(),
            ],
        ]);
    }

    /**
     * Formulir tambah kegiatan.
     */
    public function create(): View
    {
        return view('admin.pengabdian.create', [
            'categories' => CommunityService::CATEGORIES,
            'statuses' => CommunityService::STATUSES,
        ]);
    }

    /**
     * Menyimpan kegiatan baru beserta unggahan gambarnya.
     */
    public function store(StoreCommunityServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['slug'] = $this->uniqueSlug($data['title']);

        $path = $request->file('image')->store(
            CommunityService::IMAGE_DIRECTORY,
            CommunityService::IMAGE_DISK
        );

        if ($path === false) {
            return back()->withInput()->with('error', 'Gagal mengunggah foto kegiatan. Silakan coba lagi.');
        }

        $data['image'] = $path;

        try {
            CommunityService::query()->create($data);
        } catch (Throwable $exception) {
            // Bersihkan berkas yang sudah terunggah bila penyimpanan data gagal.
            Storage::disk(CommunityService::IMAGE_DISK)->delete($path);
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan data kegiatan. Silakan coba lagi.');
        }

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('success', 'Data kegiatan pengabdian masyarakat berhasil ditambahkan.');
    }

    /**
     * Formulir edit kegiatan (route binding berdasarkan slug).
     */
    public function edit(CommunityService $communityService): View
    {
        return view('admin.pengabdian.edit', [
            'service' => $communityService,
            'categories' => CommunityService::CATEGORIES,
            'statuses' => CommunityService::STATUSES,
        ]);
    }

    /**
     * Memperbarui kegiatan. Slug dipertahankan agar URL lama tidak rusak.
     * Bila gambar baru diunggah, gambar lama yang dikelola aplikasi dihapus
     * setelah pembaruan berhasil; aset gambar bawaan tidak pernah dihapus.
     */
    public function update(UpdateCommunityServiceRequest $request, CommunityService $communityService): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $oldImage = $communityService->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store(
                CommunityService::IMAGE_DIRECTORY,
                CommunityService::IMAGE_DISK
            );

            if ($newImage === false) {
                return back()->withInput()->with('error', 'Gagal mengunggah foto kegiatan. Silakan coba lagi.');
            }

            $data['image'] = $newImage;
        }

        try {
            $communityService->update($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                Storage::disk(CommunityService::IMAGE_DISK)->delete($newImage);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal memperbarui data kegiatan. Silakan coba lagi.');
        }

        // Hapus gambar lama hanya jika tersimpan di disk uploads (bukan aset bawaan).
        if (
            $newImage !== null
            && filled($oldImage)
            && $oldImage !== $newImage
            && Str::startsWith($oldImage, CommunityService::IMAGE_DIRECTORY.'/')
        ) {
            Storage::disk(CommunityService::IMAGE_DISK)->delete($oldImage);
        }

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('success', 'Data kegiatan pengabdian masyarakat berhasil diperbarui.');
    }

    /**
     * Menghapus kegiatan beserta gambarnya yang dikelola aplikasi.
     */
    public function destroy(CommunityService $communityService): RedirectResponse
    {
        $image = $communityService->image;

        try {
            $communityService->delete();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.pengabdian.index')
                ->with('error', 'Gagal menghapus data kegiatan. Silakan coba lagi.');
        }

        if (filled($image) && Str::startsWith($image, CommunityService::IMAGE_DIRECTORY.'/')) {
            Storage::disk(CommunityService::IMAGE_DISK)->delete($image);
        }

        return redirect()
            ->route('admin.pengabdian.index')
            ->with('success', 'Data kegiatan pengabdian masyarakat berhasil dihapus.');
    }

    /**
     * Membuat slug unik berdasarkan judul kegiatan.
     */
    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 220, '');
        $base = $base !== '' ? rtrim($base, '-') : 'kegiatan';

        $slug = $base;
        $counter = 2;

        while (CommunityService::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
