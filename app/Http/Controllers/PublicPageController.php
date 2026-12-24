<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\DirectorMessage;
use App\Models\Facility;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\VisionMission;
use Illuminate\Http\Request;

/**
 * Controller halaman publik AKBIS.
 * Seluruh konten dibaca dari database; hanya konten berstatus published
 * yang ditampilkan pada halaman publik.
 */
class PublicPageController extends Controller
{
    private const SERVICES_PER_PAGE = 6;

    public function home()
    {
        return view('public.home', [
            'profile' => InstitutionProfile::current(),
            'director' => DirectorMessage::current(),
            'visionMission' => VisionMission::current(),
            'programs' => StudyProgram::query()->orderBy('id')->get(),
            'facilities' => Facility::query()->orderBy('id')->take(4)->get(),
            'latestServices' => CommunityService::query()
                ->published()
                ->orderByDesc('event_date')
                ->orderByDesc('id')
                ->take(4)
                ->get(),
            'latestNews' => News::query()
                ->published()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
            'latestAnnouncements' => Announcement::query()
                ->published()
                ->orderByDesc('is_priority')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(4)
                ->get(),
        ]);
    }

    public function profil()
    {
        return view('public.profil', [
            'profile' => InstitutionProfile::current(),
            'director' => DirectorMessage::current(),
            'visionMission' => VisionMission::current(),
        ]);
    }

    public function programStudi()
    {
        return view('public.program-studi', [
            'programs' => StudyProgram::query()->orderBy('id')->get(),
        ]);
    }

    public function fasilitas()
    {
        return view('public.fasilitas', [
            'facilities' => Facility::query()->orderBy('id')->get(),
        ]);
    }

    public function beritaIndex()
    {
        $news = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (News $item) => $this->newsToArray($item))
            ->values()
            ->all();

        return view('public.berita.index', [
            'profile' => InstitutionProfile::current(),
            'news' => $news,
        ]);
    }

    public function beritaShow(string $slug)
    {
        $item = News::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = News::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.berita.show', [
            'item' => $item,
            'related' => $related,
        ]);
    }

    public function pengumuman()
    {
        $announcements = Announcement::query()
            ->published()
            ->orderByDesc('is_priority')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Announcement $item) => [
                'id' => 'pengumuman-'.$item->id,
                'date' => $item->formattedDate('d F Y'),
                'category' => $item->category,
                'title' => $item->title,
                'pinned' => (bool) $item->is_priority,
                'excerpt' => $item->excerptText(),
                'content' => implode("\n\n", $item->paragraphs()),
            ])
            ->values()
            ->all();

        return view('public.pengumuman', [
            'profile' => InstitutionProfile::current(),
            'announcements' => $announcements,
        ]);
    }

    /**
     * Daftar kegiatan pengabdian masyarakat (hanya published) dengan
     * pencarian judul, filter kategori, dan pagination.
     */
    public function pengabdianIndex(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');

        if (! in_array($category, CommunityService::CATEGORIES, true)) {
            $category = '';
        }

        $query = CommunityService::query()->published();

        if ($search !== '') {
            $query->whereLike('title', '%'.$search.'%');
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $activities = $query
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->paginate(self::SERVICES_PER_PAGE)
            ->withQueryString();

        return view('public.pengabdian.index', [
            'activities' => $activities,
            'search' => $search,
            'categoryFilter' => $category,
            'categories' => CommunityService::CATEGORIES,
        ]);
    }

    /**
     * Detail kegiatan berdasarkan slug. Kegiatan draft atau slug yang tidak
     * ada mengembalikan halaman 404.
     */
    public function pengabdianShow(string $slug)
    {
        $item = CommunityService::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $related = CommunityService::query()
            ->published()
            ->where('slug', '!=', $slug)
            ->orderByDesc('event_date')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('public.pengabdian.show', [
            'item' => $item,
            'related' => $related,
        ]);
    }

    public function kontak()
    {
        return view('public.kontak', [
            'profile' => InstitutionProfile::current(),
        ]);
    }

    /**
     * Bentuk data berita untuk komponen Alpine daftar berita.
     *
     * @return array<string, string>
     */
    private function newsToArray(News $item): array
    {
        return [
            'slug' => $item->slug,
            'title' => $item->title,
            'category' => $item->category,
            'date' => $item->formattedDate('d F Y'),
            'excerpt' => $item->excerptText(),
            'image' => $item->imageUrl(),
            'imageAlt' => $item->imageAlt(),
        ];
    }
}
