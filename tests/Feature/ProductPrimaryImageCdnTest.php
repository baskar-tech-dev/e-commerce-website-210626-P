<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\CdnUrl;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPrimaryImageCdnTest extends TestCase
{
    use RefreshDatabase;

    public function test_cdn_url_helper_resolves_relative_and_absolute_paths(): void
    {
        config(['app.cdn_url' => 'https://cdn.example.com/']);

        $this->assertNull(CdnUrl::resolve(null));
        $this->assertNull(CdnUrl::resolve(''));

        $this->assertSame(
            'https://cdn.example.com/storage/products/1/webp/photo.webp',
            CdnUrl::resolve('/storage/products/1/webp/photo.webp')
        );

        $this->assertSame(
            'https://cdn.example.com/storage/products/1/webp/photo.webp',
            CdnUrl::resolve('storage/products/1/webp/photo.webp')
        );

        $this->assertSame(
            'https://other-cdn.example.com/img.webp',
            CdnUrl::resolve('https://other-cdn.example.com/img.webp')
        );

        $this->assertSame(
            '//cdn-protocol-relative.example.com/img.webp',
            CdnUrl::resolve('//cdn-protocol-relative.example.com/img.webp')
        );
    }

    public function test_product_primary_image_url_returns_full_cdn_url(): void
    {
        config(['app.cdn_url' => 'https://msf.bizlinkmini.com']);

        $category = Category::create([
            'name' => 'Sarees',
            'slug' => 'sarees',
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Silk Saree',
            'slug' => 'silk-saree',
            'mrp' => 2500,
            'selling_price' => 1999,
            'is_active' => true,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'url' => '/storage/products/' . $product->id . '/webp/secondary.webp',
            'is_primary' => false,
            'sort_order' => 2,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'url' => '/storage/products/' . $product->id . '/webp/primary.webp',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // Lazy-loaded relation
        $fresh = Product::findOrFail($product->id);
        $this->assertSame(
            'https://msf.bizlinkmini.com/storage/products/' . $product->id . '/webp/primary.webp',
            $fresh->primary_image_url
        );

        // Eager-loaded relation
        $eager = Product::with('images')->findOrFail($product->id);
        $this->assertSame(
            'https://msf.bizlinkmini.com/storage/products/' . $product->id . '/webp/primary.webp',
            $eager->primary_image_url
        );
    }
}
