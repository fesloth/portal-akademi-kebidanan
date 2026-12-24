<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD berita kampus pada panel admin.
 */
class NewsController extends Controller
{
    use ManagesUploads;

    private const PER_PAGE = 6;

    private const IMAGE_DIR = 'berita';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        if (! in_array($category, News::CATEGORIES, true)) {
            $category = '';
        }
        if (! in_array($status, News::STATUSES, true)) {
            $status = '';
        }

        $query = News::query();

        if ($search !== '') {
            $query->whereLike('title', '%'.$search.'%');
        }
        if ($category !== '') {
            $query->where('category', $category);
        }
        if ($status !== '') {
            $query->where('status', $status);
        }

        $news = $query->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(self::PER_PAGE)->withQueryString();

        return view('admin.berita', [
            'news' => $news,
            'search' => $search,
            'categoryFilter' => $category,
            'statusFilter' => $status,
            'categories' => News::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.berita-form', [
            'item' => new News(['status' => 'draft', 'category' => News::CATEGORIES[0]]),
            'categories' => News::CATEGORIES,
        ]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['slug'] = SlugHelper::unique($data['title'], News::class, null, 'berita');

        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto berita.'));
                }
                $data['image'] = $newImage;
            }

            News::query()->create($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan berita. Silakan coba lagi.');
        }

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.berita-form', [
            'item' => $news,
            'categories' => News::CATEGORIES,
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $news->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto berita.'));
                }
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }

            $news->update($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal memperbarui berita. Silakan coba lagi.');
        }

        if (($newImage !== null || $request->boolean('remove_image')) && $oldImage !== $newImage) {
            $this->deleteUploadedImage($oldImage, self::IMAGE_DIR);
        }

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $image = $news->image;

        try {
            $news->delete();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.berita')->with('error', 'Gagal menghapus berita. Silakan coba lagi.');
        }

        $this->deleteUploadedImage($image, self::IMAGE_DIR);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil dihapus.');
    }
}
