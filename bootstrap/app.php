<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            // /media/* melayani gambar untuk app mobile. Sengaja di luar grup
            // "web" supaya tidak mengirim cookie sesi; respons ber-cookie tidak
            // di-cache oleh CDN (Cloudflare membalas cf-cache-status: BYPASS).
            Route::group([], base_path('routes/media.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Tunnel (ngrok/Cloudflare) mengirim request ke Apache sebagai HTTP
        // dan menandai protokol aslinya lewat header X-Forwarded-*. Tanpa ini
        // asset() tetap menghasilkan URL http:// walau halaman diakses via
        // https://, sehingga gambar diblokir browser (mixed content).
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Semua error pada route /api/* selalu dikembalikan sebagai JSON,
        // supaya client mobile (Dio) tidak menerima halaman HTML 500 yang
        // membuat pesan errornya tidak terbaca.
        $exceptions->shouldRenderJsonWhen(function ($request) {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();