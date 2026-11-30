<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Mendeteksi berkas APK Android yang tersedia.
 *
 * Berkas dibaca dari public/app/ (ikut ter-deploy lewat git) dan, bila ada,
 * storage/app/public/mobile/ (unggahan manual ke server). Rilis dipilih
 * berdasarkan nomor versi tertinggi, bukan tanggal berkas, supaya APK lama
 * yang baru diunggah ulang tidak menutupi versi yang lebih baru.
 */
class AppRelease
{
    /**
     * Folder relatif di disk "public" tempat berkas APK disimpan.
     */
    public const DIRECTORY = 'mobile';

    /**
     * Folder publik yang ikut masuk repositori, dibaca langsung dari disk lokal.
     */
    public const PUBLIC_DIRECTORY = 'app';

    /**
     * Rilis terbaru, atau null bila belum ada berkas APK.
     *
     * @return array<string, mixed>|null
     */
    public static function latest(): ?array
    {
        $latest = self::all()[0] ?? null;

        if ($latest !== null && filled($override = config('app_download.android.url'))) {
            $latest['url'] = $override;
        }

        return $latest;
    }

    /**
     * Semua rilis APK, terbaru lebih dulu.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        $releases = array_merge(self::fromStorage(), self::fromPublic());

        return collect($releases)
            ->sort(function (array $a, array $b) {
                $byVersion = version_compare($b['version'], $a['version']);

                return $byVersion !== 0
                    ? $byVersion
                    : $b['released_at']->getTimestamp() <=> $a['released_at']->getTimestamp();
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function fromStorage(): array
    {
        $disk = Storage::disk('public');

        if (! $disk->exists(self::DIRECTORY)) {
            return [];
        }

        return collect($disk->files(self::DIRECTORY))
            ->filter(fn (string $path) => self::isApk($path))
            ->map(fn (string $path) => self::describe(
                basename($path),
                (int) $disk->size($path),
                (int) $disk->lastModified($path),
                $disk->path($path),
                // APK tidak butuh CORS, jadi tetap dilayani statis oleh web server.
                asset('storage/' . self::DIRECTORY . '/' . rawurlencode(basename($path)))
            ))
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function fromPublic(): array
    {
        $folder = public_path(self::PUBLIC_DIRECTORY);

        if (! is_dir($folder)) {
            return [];
        }

        return collect(glob($folder . DIRECTORY_SEPARATOR . '*.apk') ?: [])
            ->map(fn (string $path) => self::describe(
                basename($path),
                (int) filesize($path),
                (int) filemtime($path),
                $path,
                asset(self::PUBLIC_DIRECTORY . '/' . rawurlencode(basename($path)))
            ))
            ->all();
    }

    private static function isApk(string $path): bool
    {
        return strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'apk';
    }

    /**
     * @return array<string, mixed>
     */
    private static function describe(string $filename, int $size, int $modified, string $absolutePath, string $url): array
    {
        return [
            'version' => self::versionFromFilename($filename, $modified),
            'filename' => $filename,
            'url' => $url,
            'size_bytes' => $size,
            'size_human' => self::humanSize($size),
            'released_at' => Carbon::createFromTimestamp($modified),
            'sha256' => self::checksum($absolutePath, $filename, $size, $modified),
        ];
    }

    /**
     * Ambil versi dari nama berkas, mis. "decor-v1.0.1.apk" => "1.0.1".
     * Suffix build diabaikan supaya "v1.0.1" dan "v1.0.1-build2" setara.
     * Bila tidak ada pola versi, pakai tanggal berkas sebagai label.
     */
    private static function versionFromFilename(string $filename, int $modified): string
    {
        $name = pathinfo($filename, PATHINFO_FILENAME);

        if (preg_match('/v?(\d+\.\d+\.\d+)(?:[-+][A-Za-z0-9.]+)?/i', $name, $matches)) {
            return $matches[1];
        }

        return date('Y.m.d', $modified);
    }

    /**
     * SHA-256 dihitung sekali per berkas lalu disimpan di cache, supaya
     * request berikutnya tidak membaca ulang seluruh isi APK.
     */
    private static function checksum(string $absolutePath, string $filename, int $size, int $modified): ?string
    {
        if (! is_file($absolutePath)) {
            return null;
        }

        $key = 'app-release:sha256:' . md5($absolutePath . '|' . $size . '|' . $modified);

        return Cache::remember($key, now()->addDays(7), function () use ($absolutePath) {
            $hash = @hash_file('sha256', $absolutePath);

            return $hash === false ? null : $hash;
        });
    }

    private static function humanSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0, ',', '.') . ' KB';
        }

        return $bytes . ' B';
    }
}
