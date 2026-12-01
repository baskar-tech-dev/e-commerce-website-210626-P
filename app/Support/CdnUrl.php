<?php

namespace App\Support;

use Illuminate\Support\Str;

class CdnUrl
{
    /**
     * Resolve a relative storage/asset path into a full CDN URL.
     * Already-absolute URLs (http://, https://, //) are returned unchanged.
     */
    public static function resolve(?string $path, ?string $baseOverride = null): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $base = $baseOverride
            ?: config('app.cdn_url')
            ?: config('services.ims.cdn_url')
            ?: config('app.url')
            ?: url('/');

        return rtrim((string) $base, '/') . '/' . ltrim($path, '/');
    }
}
