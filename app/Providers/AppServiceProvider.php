<?php

namespace App\Providers;

use App\Models\InstitutionProfile;
use App\Services\Storage\ImageStorage;
use App\Services\Storage\ImageStorageService;
use App\Services\Storage\SupabaseStorageAdapter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Adapter Supabase Storage REST API (server-side saja).
        $this->app->singleton(SupabaseStorageAdapter::class);

        // Layanan gambar memilih lokal/Supabase dari FILESYSTEM_DISK saat dipanggil.
        $this->app->singleton(ImageStorage::class, ImageStorageService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Topbar, navbar, dan footer publik selalu memakai profil institusi terbaru dari database.
        View::composer(['partials.topbar', 'partials.navbar', 'partials.footer'], function ($view): void {
            $view->with('profile', InstitutionProfile::current());
        });
    }
}
