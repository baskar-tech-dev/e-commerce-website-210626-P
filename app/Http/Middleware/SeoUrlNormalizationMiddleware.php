<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SeoUrlNormalizationMiddleware
{
    /**
     * Prevent duplicate URLs (trailing slashes, /index.php, uppercase paths, double slashes)
     * and handle permanent 301 redirects for legacy/alias paths.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $pathInfo = $request->getPathInfo();

        // Skip asset, storage, health, and SEO endpoints
        if (
            $request->is('api/*', 'storage/*', 'build/*', 'asset/*', 'assets/*', 'up', 'robots.txt', 'sitemap.xml')
        ) {
            return $next($request);
        }

        $normalized = $pathInfo;

        // 1. Strip /index.php prefix if present in raw request URI
        $rawUriPath = (string) parse_url($request->getRequestUri(), PHP_URL_PATH);
        if ($rawUriPath === '/index.php' || str_starts_with($rawUriPath, '/index.php/')) {
            $stripped = substr($rawUriPath, strlen('/index.php'));
            $normalized = $stripped === '' ? '/' : $stripped;
        }

        // 2. Collapse consecutive slashes
        $normalized = preg_replace('#/+#', '/', $normalized) ?: '/';

        // 3. Remove trailing slash (except root '/')
        if ($normalized !== '/' && str_ends_with($normalized, '/')) {
            $normalized = rtrim($normalized, '/');
        }

        // 4. Normalize uppercase characters in path to lowercase
        $normalized = strtolower($normalized);

        // 5. Apply configured 301 redirects
        $redirects = config('seo.redirects', []);
        if (isset($redirects[$normalized])) {
            $normalized = $redirects[$normalized];
        }

        // Redirect only if the target path actually differs from the incoming raw path
        $incomingComparisonPath = $rawUriPath !== '' ? $rawUriPath : $pathInfo;
        if ($normalized !== $incomingComparisonPath) {
            $queryString = $request->getQueryString();
            $targetUrl = $normalized . ($queryString ? '?' . $queryString : '');
            return redirect()->to($targetUrl, 301);
        }

        return $next($request);
    }
}
