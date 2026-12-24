<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD fasilitas kampus pada panel admin.
 */
class FacilityController extends Controller
{
    use ManagesUploads;

    private const PER_PAGE = 6;

    private const IMAGE_DIR = 'fasilitas';

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');

        if (! in_array($category, Facility::CATEGORIES, true)) {
            $category = '';
        }

        $query = Facility::query();
        if ($search !== '') {
            $query->whereLike('name', '%'.$search.'%');
        }
        if ($category !== '') {
            $query->where('category', $category);
        }

        return view('admin.fasilitas', [
            'facilities' => $query->orderBy('id')->paginate(self::PER_PAGE)->withQueryString(),
            'search' => $search,
            'categoryFilter' => $category,
            'categories' => Facility::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.fasilitas-form', [
            'item' => new Facility(['category' => Facility::CATEGORIES[0]]),
            'categories' => Facility::CATEGORIES,
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto fasilitas.'));
                }
                $data['image'] = $newImage;
            }
            Facility::query()->create($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan fasilitas. Silakan coba lagi.');
        }

        return redirect()->route('admin.fasilitas')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.fasilitas-form', [
            'item' => $facility,
            'categories' => Facility::CATEGORIES,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $oldImage = $facility->image;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = $this->storeUploadedImage($request->file('image'), self::IMAGE_DIR);
                if ($newImage === null) {
                    return back()->withInput()->with('error', $this->uploadErrorMessage('Gagal mengunggah foto fasilitas.'));
                }
                $data['image'] = $newImage;
            } elseif ($request->boolean('remove_image')) {
                $data['image'] = null;
            }
            $facility->update($data);
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                $this->deleteUploadedImage($newImage, self::IMAGE_DIR);
            }
            report($exception);

            return back()->withInput()->with('error', 'Gagal memperbarui fasilitas. Silakan coba lagi.');
        }

        if (($newImage !== null || $request->boolean('remove_image')) && $oldImage !== $newImage) {
            $this->deleteUploadedImage($oldImage, self::IMAGE_DIR);
        }

        return redirect()->route('admin.fasilitas')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $image = $facility->image;

        try {
            $facility->delete();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.fasilitas')->with('error', 'Gagal menghapus fasilitas. Silakan coba lagi.');
        }

        $this->deleteUploadedImage($image, self::IMAGE_DIR);

        return redirect()->route('admin.fasilitas')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
