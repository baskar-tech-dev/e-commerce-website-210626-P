<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function robots(Request $request, SeoService $seo): Response
    {
        $content = $seo->generateRobotsTxt($seo->baseUrl($request));

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(Request $request, SeoService $seo): Response
    {
        $baseUrl = $seo->baseUrl($request);
        $ttl = (int) config('seo.sitemap_cache_ttl', 3600);

        if ($ttl > 0 && !app()->environment('testing')) {
            $cacheKey = 'seo.sitemap.xml.' . md5($baseUrl);
            $xml = Cache::remember($cacheKey, $ttl, fn () => $seo->generateSitemapXml($baseUrl));
        } else {
            $xml = $seo->generateSitemapXml($baseUrl);
        }

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function spa(Request $request, SeoService $seo)
    {
        $meta = $seo->resolveForRequest($request);

        if (!empty($meta['redirect_to'])) {
            return redirect()->to($meta['redirect_to'], 301);
        }

        $statusCode = (int) ($meta['status_code'] ?? 200);
        $response = response()->view('app', ['seo' => $meta], $statusCode);

        if (str_contains((string) ($meta['robots'] ?? ''), 'noindex')) {
            $response->headers->set('X-Robots-Tag', $meta['robots']);
        }

        return $response;
    }
}
