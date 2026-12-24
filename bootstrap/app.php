<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);

        // Tamu yang mengakses halaman admin diarahkan ke halaman login admin.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // Pengguna yang sudah login dan membuka halaman login diarahkan ke dashboard.
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        // Vercel meneruskan permintaan melalui reverse proxy (X-Forwarded-Proto/Host).
        // Mempercayai proxy membuat Laravel mendeteksi HTTPS dan IP klien dengan benar.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
