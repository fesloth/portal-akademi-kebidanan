<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

/**
 * CRUD pengumuman pada panel admin.
 */
class AnnouncementController extends Controller
{
    private const PER_PAGE = 6;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        if (! in_array($category, Announcement::CATEGORIES, true)) {
            $category = '';
        }
        if (! in_array($status, Announcement::STATUSES, true)) {
            $status = '';
        }

        $query = Announcement::query();

        if ($search !== '') {
            $query->whereLike('title', '%'.$search.'%');
        }
        if ($category !== '') {
            $query->where('category', $category);
        }
        if ($status !== '') {
            $query->where('status', $status);
        }

        $announcements = $query->orderByDesc('is_priority')->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(self::PER_PAGE)->withQueryString();

        return view('admin.pengumuman', [
            'announcements' => $announcements,
            'search' => $search,
            'categoryFilter' => $category,
            'statusFilter' => $status,
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function create(): View
    {
        return view('admin.pengumuman-form', [
            'item' => new Announcement(['status' => 'draft', 'category' => Announcement::CATEGORIES[0]]),
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_priority'] = $request->boolean('is_priority');
        $data['slug'] = SlugHelper::unique($data['title'], Announcement::class, null, 'pengumuman');

        try {
            Announcement::query()->create($data);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Gagal menyimpan pengumuman. Silakan coba lagi.');
        }

        return redirect()->route('admin.pengumuman')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.pengumuman-form', [
            'item' => $announcement,
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['is_priority'] = $request->boolean('is_priority');

        try {
            $announcement->update($data);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Gagal memperbarui pengumuman. Silakan coba lagi.');
        }

        return redirect()->route('admin.pengumuman')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        try {
            $announcement->delete();
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.pengumuman')->with('error', 'Gagal menghapus pengumuman. Silakan coba lagi.');
        }

        return redirect()->route('admin.pengumuman')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
