<?php

namespace App\Providers;

use App\Models\InstitutionProfile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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
