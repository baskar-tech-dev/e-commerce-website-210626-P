<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Occasion;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Resolve the canonical base URL without trailing slash.
     */
    public function baseUrl(?Request $request = null): string
    {
        $configured = rtrim((string) config('app.url', ''), '/');

        if ($request) {
            $requestBase = rtrim($request->getSchemeAndHttpHost(), '/');
            if (!app()->environment('production') || empty($configured) || str_contains($configured, 'localhost')) {
                return $requestBase ?: $configured;
            }
        }

        return $configured ?: 'http://localhost';
    }

    /**
     * Build a normalized canonical URL for a request or explicit path.
     */
    public function buildCanonicalUrl(Request $request, ?string $overridePath = null, array $allowedQueryKeys = []): string
    {
        $base = $this->baseUrl($request);
        $path = $overridePath ?? ('/' . ltrim($request->path(), '/'));
        $path = $path === '/' ? '/' : rtrim($path, '/');

        $query = [];
        foreach ($allowedQueryKeys as $key) {
            $val = $request->query($key);
            if ($val === null || $val === '') {
                continue;
            }
            if ($key === 'page' && (int) $val <= 1) {
                continue;
            }
            $query[$key] = $val;
        }

        $url = $path === '/' ? $base . '/' : $base . $path;
        if (!empty($query)) {
            ksort($query);
            $url .= '?' . http_build_query($query);
        }

        return $url;
    }

    /**
     * Resolve full SEO metadata, HTTP status code, and optional canonical redirect for a request.
     */
    public function resolveForRequest(Request $request): array
    {
        $path = '/' . ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $baseUrl = $this->baseUrl($request);
        $defaultImage = $this->absoluteUrl($baseUrl, config('seo.default_image'));

        // 1. Static indexable pages
        $pages = config('seo.pages', []);
        if ($path === '/shop') {
            return $this->resolveShopPage($request, $baseUrl, $defaultImage, $pages['/shop']);
        }

        if (isset($pages[$path])) {
            $page = $pages[$path];
            $canonical = $this->buildCanonicalUrl($request, $path);
            $jsonLd = $path === '/'
                ? $this->buildHomeJsonLd($baseUrl, $defaultImage)
                : $this->buildWebPageJsonLd($page['title'], $page['description'], $canonical);

            return [
                'title' => $page['title'],
                'description' => $page['description'],
                'keywords' => config('seo.default_keywords'),
                'canonical' => $canonical,
                'robots' => $page['robots'] ?? 'index, follow',
                'og_type' => $page['og_type'] ?? 'website',
                'og_image' => $defaultImage,
                'json_ld' => $jsonLd,
                'status_code' => 200,
                'redirect_to' => null,
            ];
        }

        // 2. Product detail route: /products/{identifier}
        if (preg_match('#^/products/([^/]+)$#', $path, $matches)) {
            return $this->resolveProductPage($request, $matches[1], $baseUrl, $defaultImage);
        }

        // 3. Valid non-indexable customer routes
        $noindexPages = config('seo.noindex_pages', []);
        if (isset($noindexPages[$path])) {
            return [
                'title' => $noindexPages[$path],
                'description' => config('seo.default_description'),
                'keywords' => '',
                'canonical' => $this->buildCanonicalUrl($request, $path),
                'robots' => 'noindex, nofollow',
                'og_type' => 'website',
                'og_image' => $defaultImage,
                'json_ld' => null,
                'status_code' => 200,
                'redirect_to' => null,
            ];
        }

        // 4. Admin SPA routes (valid routes, always noindex)
        if ($path === '/admin' || str_starts_with($path, '/admin/')) {
            return [
                'title' => 'Admin Portal | ' . config('seo.site_name'),
                'description' => 'Administrative portal for ' . config('seo.site_name') . '.',
                'keywords' => '',
                'canonical' => $this->buildCanonicalUrl($request, $path),
                'robots' => 'noindex, nofollow',
                'og_type' => 'website',
                'og_image' => $defaultImage,
                'json_ld' => null,
                'status_code' => 200,
                'redirect_to' => null,
            ];
        }

        // 5. Unknown path -> HTTP 404 (prevents soft-404s in Google Search Console)
        return [
            'title' => 'Page Not Found (404) | ' . config('seo.site_name'),
            'description' => 'The page you are looking for could not be found on ' . config('seo.site_name') . '.',
            'keywords' => '',
            'canonical' => $this->buildCanonicalUrl($request, $path),
            'robots' => 'noindex, nofollow',
            'og_type' => 'website',
            'og_image' => $defaultImage,
            'json_ld' => null,
            'status_code' => 404,
            'redirect_to' => null,
        ];
    }

    /**
     * Resolve SEO metadata for /shop catalog & filtered views.
     */
    protected function resolveShopPage(Request $request, string $baseUrl, string $defaultImage, array $defaults): array
    {
        $title = $defaults['title'];
        $description = $defaults['description'];
        $robots = 'index, follow';
        $allowedParams = [];

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $occasion = trim((string) $request->query('occasion', ''));
        $badge = trim((string) $request->query('badge', ''));

        if ($search !== '') {
            $title = "Search results for \"{$search}\" | " . config('seo.site_name');
            $description = "Explore ethnic wear, sarees, and designer blouses matching \"{$search}\" at " . config('seo.site_name') . '.';
            // Prevent indexing of internal search result pages (Google Search Essentials)
            $robots = 'noindex, follow';
        } elseif (!empty($categoryId) && is_numeric($categoryId) && Schema::hasTable('categories')) {
            $category = Category::where('id', (int) $categoryId)
                ->where('is_active', true)
                ->first();

            if ($category) {
                $allowedParams[] = 'category_id';
                $title = $category->meta_title ?: ($category->name . ' | Shop Online | ' . config('seo.site_name'));
                $description = $category->meta_description ?: Str::limit(
                    strip_tags((string) ($category->description ?: "Shop authentic {$category->name} online at " . config('seo.site_name') . '.')),
                    155
                );
            }
        } elseif ($occasion !== '') {
            $allowedParams[] = 'occasion';
            $label = ucwords(str_replace(['-', '_'], ' ', $occasion));
            $title = "{$label} Collection | " . config('seo.site_name');
            $description = "Shop curated {$label} ethnic wear, sarees, and designer blouses at " . config('seo.site_name') . '.';
        } elseif ($badge !== '') {
            $allowedParams[] = 'badge';
            $label = ucwords(str_replace(['-', '_'], ' ', $badge));
            $title = "{$label} | " . config('seo.site_name');
            $description = "Explore our {$label} ethnic fashion picks at " . config('seo.site_name') . '.';
        }

        if ((int) $request->query('page', 1) > 1) {
            $allowedParams[] = 'page';
        }

        $canonical = $this->buildCanonicalUrl($request, '/shop', $allowedParams);

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => config('seo.default_keywords'),
            'canonical' => $canonical,
            'robots' => $robots,
            'og_type' => 'website',
            'og_image' => $defaultImage,
            'json_ld' => $this->buildWebPageJsonLd($title, $description, $canonical),
            'status_code' => 200,
            'redirect_to' => null,
        ];
    }

    /**
     * Resolve SEO metadata for /products/{identifier}.
     */
    protected function resolveProductPage(Request $request, string $identifier, string $baseUrl, string $defaultImage): array
    {
        if (!Schema::hasTable('products')) {
            return $this->notFoundPayload($request, $defaultImage);
        }

        $query = Product::with(['category.parent', 'images', 'variants']);

        if (Str::isUuid($identifier)) {
            $product = $query->where('uuid', $identifier)->first();
        } elseif (is_numeric($identifier)) {
            $product = $query->where('id', (int) $identifier)->first();
        } else {
            $product = $query->where('slug', $identifier)->first();
        }

        if (
            !$product ||
            !$product->is_active ||
            !$product->category ||
            !$product->category->is_active ||
            ($product->category->parent && !$product->category->parent->is_active)
        ) {
            return $this->notFoundPayload($request, $defaultImage);
        }

        // Canonicalize /products/{id} or /products/{slug} to /products/{uuid} via 301 redirect
        if ($identifier !== $product->uuid && !empty($product->uuid)) {
            $target = $this->buildCanonicalUrl($request, '/products/' . $product->uuid);
            return [
                'title' => $product->name . ' | ' . config('seo.site_name'),
                'description' => '',
                'keywords' => '',
                'canonical' => $target,
                'robots' => 'index, follow',
                'og_type' => 'product',
                'og_image' => $defaultImage,
                'json_ld' => null,
                'status_code' => 301,
                'redirect_to' => $target,
            ];
        }

        $canonical = $this->buildCanonicalUrl($request, '/products/' . $product->uuid);
        $title = $product->meta_title ?: ($product->name . ' | ' . config('seo.site_name'));

        $rawDesc = $product->meta_description
            ?: $product->short_description
            ?: $product->description
            ?: "Shop {$product->name} at " . config('seo.site_name') . '.';
        $description = Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $rawDesc))), 155);

        $image = $product->primary_image_url
            ? $this->absoluteUrl($baseUrl, $product->primary_image_url)
            : $defaultImage;

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $product->meta_keywords ?: config('seo.default_keywords'),
            'canonical' => $canonical,
            'robots' => 'index, follow',
            'og_type' => 'product',
            'og_image' => $image,
            'json_ld' => $this->buildProductJsonLd($product, $canonical, $image, $description, $baseUrl),
            'status_code' => 200,
            'redirect_to' => null,
        ];
    }

    /**
     * Build robots.txt content.
     */
    public function generateRobotsTxt(string $baseUrl): string
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
        ];

        foreach (config('seo.robots_disallow', []) as $path) {
            $lines[] = 'Disallow: ' . $path;
        }

        $lines[] = '';
        $lines[] = 'Sitemap: ' . rtrim($baseUrl, '/') . '/sitemap.xml';

        return implode("\n", $lines) . "\n";
    }

    /**
     * Build XML sitemap content.
     */
    public function generateSitemapXml(string $baseUrl): string
    {
        $base = rtrim($baseUrl, '/');
        $urls = [];

        // 1. Static indexable pages
        foreach (config('seo.pages', []) as $path => $meta) {
            $loc = $path === '/' ? $base . '/' : $base . $path;
            $urls[] = [
                'loc' => $loc,
                'lastmod' => now()->startOfDay()->toAtomString(),
                'changefreq' => $meta['changefreq'] ?? 'weekly',
                'priority' => $meta['priority'] ?? '0.5',
            ];
        }

        // 2. Active categories
        if (Schema::hasTable('categories')) {
            Category::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'updated_at'])
                ->each(function ($category) use (&$urls, $base) {
                    $urls[] = [
                        'loc' => $base . '/shop?category_id=' . $category->id,
                        'lastmod' => ($category->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                });
        }

        // 3. Active occasions
        if (Schema::hasTable('occasions')) {
            Occasion::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['slug', 'updated_at'])
                ->each(function ($occasion) use (&$urls, $base) {
                    if (!empty($occasion->slug)) {
                        $urls[] = [
                            'loc' => $base . '/shop?occasion=' . urlencode($occasion->slug),
                            'lastmod' => ($occasion->updated_at ?? now())->toAtomString(),
                            'changefreq' => 'weekly',
                            'priority' => '0.7',
                        ];
                    }
                });
        }

        // 4. Active products
        if (Schema::hasTable('products')) {
            Product::with(['images', 'category'])
                ->active()
                ->orderByDesc('updated_at')
                ->get()
                ->each(function ($product) use (&$urls, $base) {
                    if (empty($product->uuid)) {
                        return;
                    }
                    $image = $product->primary_image_url
                        ? $this->absoluteUrl($base, $product->primary_image_url)
                        : null;

                    $urls[] = [
                        'loc' => $base . '/products/' . $product->uuid,
                        'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                        'image' => $image,
                        'image_title' => $product->name,
                    ];
                });
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        foreach ($urls as $entry) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . $this->escapeXml($entry['loc']) . '</loc>';
            if (!empty($entry['lastmod'])) {
                $xml[] = '    <lastmod>' . $this->escapeXml($entry['lastmod']) . '</lastmod>';
            }
            if (!empty($entry['changefreq'])) {
                $xml[] = '    <changefreq>' . $this->escapeXml($entry['changefreq']) . '</changefreq>';
            }
            if (!empty($entry['priority'])) {
                $xml[] = '    <priority>' . $this->escapeXml($entry['priority']) . '</priority>';
            }
            if (!empty($entry['image'])) {
                $xml[] = '    <image:image>';
                $xml[] = '      <image:loc>' . $this->escapeXml($entry['image']) . '</image:loc>';
                if (!empty($entry['image_title'])) {
                    $xml[] = '      <image:title>' . $this->escapeXml($entry['image_title']) . '</image:title>';
                }
                $xml[] = '    </image:image>';
            }
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml) . "\n";
    }

    protected function notFoundPayload(Request $request, string $defaultImage): array
    {
        $path = '/' . ltrim($request->path(), '/');
        return [
            'title' => 'Page Not Found (404) | ' . config('seo.site_name'),
            'description' => 'The requested page or product could not be found on ' . config('seo.site_name') . '.',
            'keywords' => '',
            'canonical' => $this->buildCanonicalUrl($request, $path),
            'robots' => 'noindex, nofollow',
            'og_type' => 'website',
            'og_image' => $defaultImage,
            'json_ld' => null,
            'status_code' => 404,
            'redirect_to' => null,
        ];
    }

    protected function buildHomeJsonLd(string $baseUrl, string $logoUrl): array
    {
        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    'name' => config('seo.site_name'),
                    'url' => $baseUrl . '/',
                    'logo' => $logoUrl,
                ],
                [
                    '@type' => 'WebSite',
                    'name' => config('seo.site_name'),
                    'url' => $baseUrl . '/',
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => $baseUrl . '/shop?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    }

    protected function buildWebPageJsonLd(string $title, string $description, string $canonical): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $title,
            'description' => $description,
            'url' => $canonical,
        ];
    }

    protected function buildProductJsonLd(Product $product, string $canonical, string $image, string $description, string $baseUrl): array
    {
        $price = $product->min_price > 0 ? $product->min_price : (float) $product->selling_price;
        $inStock = $product->total_stock > 0;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'image' => [$image],
            'description' => $description,
            'sku' => $product->uuid,
            'brand' => [
                '@type' => 'Brand',
                'name' => config('seo.site_name'),
            ],
            'offers' => [
                '@type' => 'Offer',
                'url' => $canonical,
                'priceCurrency' => 'INR',
                'price' => number_format($price, 2, '.', ''),
                'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
        ];

        if ($product->total_reviews > 0 && $product->avg_rating > 0) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $product->avg_rating,
                'reviewCount' => (int) $product->total_reviews,
            ];
        }

        return $schema;
    }

    protected function absoluteUrl(string $baseUrl, string $path): string
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
    }

    protected function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
