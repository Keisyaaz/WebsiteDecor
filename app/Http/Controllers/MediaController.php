<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Melayani berkas dari disk "public" lewat Laravel agar bisa diberi header CORS.
 *
 * Web server melayani /storage/ secara statis sehingga header dari Laravel
 * tidak pernah ikut terkirim. Aplikasi mobile (Flutter Web/CanvasKit) memuat
 * gambar lewat fetch dan membutuhkan Access-Control-Allow-Origin, jadi URL
 * dari storage_url() diarahkan ke /media/ yang melewati Laravel.
 */
class MediaController extends Controller
{
    public function show(string $path): BinaryFileResponse|Response
    {
        if (request()->isMethod('OPTIONS')) {
            return $this->corsHeaders(response()->noContent());
        }

        $relative = ltrim(rawurldecode($path), '/');

        // Tolak path yang mencoba keluar dari folder storage.
        if ($relative === '' || str_contains($relative, '..') || str_contains($relative, "\0")) {
            abort(404);
        }

        $root = realpath(storage_path('app/public'));

        if ($root === false) {
            abort(404);
        }

        $absolute = realpath($root . DIRECTORY_SEPARATOR . $relative);

        // realpath() mengembalikan false untuk berkas yang tidak ada, sekaligus
        // merapikan symlink, sehingga pengecekan prefix ini menutup path traversal.
        if ($absolute === false || ! str_starts_with($absolute, $root . DIRECTORY_SEPARATOR) || ! is_file($absolute)) {
            abort(404);
        }

        $response = response()->file($absolute, [
            'Access-Control-Expose-Headers' => 'Content-Length, Content-Range',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);

        return $this->corsHeaders($response);
    }

    /**
     * Header yang sama dipakai respons berkas maupun preflight OPTIONS.
     */
    private function corsHeaders($response)
    {
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, HEAD, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', '*');
        $response->headers->set('Cross-Origin-Resource-Policy', 'cross-origin');

        return $response;
    }
}
