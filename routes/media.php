<?php

use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

/*
 * Berkas publik dari disk "public" untuk konsumen lintas-origin (app mobile /
 * Flutter Web). /storage/ dilayani langsung oleh web server sehingga tidak
 * pernah melewati Laravel dan tidak mendapat header CORS; browser lalu
 * memblokir gambar yang dimuat lewat fetch/CanvasKit.
 *
 * Route ini sengaja berada di luar grup "web" agar tidak mengirim cookie sesi:
 * respons ber-cookie tidak di-cache CDN, padahal gambar perlu di-cache.
 */
Route::match(['get', 'head', 'options'], '/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.show');
