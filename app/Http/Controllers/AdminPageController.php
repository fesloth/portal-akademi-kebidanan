<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;

/**
 * Controller halaman utama panel administrator AKBIS.
 * Halaman dilindungi middleware auth + admin pada routes/web.php.
 */
class AdminPageController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'news_total' => News::query()->count(),
            'news_published' => News::query()->published()->count(),
            'announcement_total' => Announcement::query()->count(),
            'announcement_published' => Announcement::query()->published()->count(),
            'program_total' => StudyProgram::query()->count(),
            'facility_total' => Facility::query()->count(),
            'service_total' => CommunityService::query()->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'totalServices' => $stats['service_total'],
            'latestServices' => CommunityService::query()
                ->orderByDesc('event_date')
                ->orderByDesc('id')
                ->take(5)
                ->get(),
            'latestNews' => News::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
            'latestAnnouncements' => Announcement::query()
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->take(3)
                ->get(),
        ]);
    }
}
