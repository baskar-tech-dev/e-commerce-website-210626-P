<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\Size;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SkuGeneratorService
{
    /**
     * Cached size name => code lookup map for the current request.
     *
     * @var array<string, string>|null
     */
    protected ?array $sizeCodeMap = null;

    /**
     * Default SKU configuration values.
     */
    public function getDefaults(): array
    {
        $maxProductId = (int) (Product::max('id') ?? 0);

        return [
            'brand_prefix' => 'MSF',
            'separator' => '-',
            'pattern' => '{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}',
            'style_seq_padding' => 4,
            'next_style_seq' => $maxProductId + 1,
            'category_code_length' => 3,
            'color_code_length' => 3,
            'fallback_color' => 'GEN',
            'fallback_size' => 'FS',
            'auto_generate_on_create' => true,
            'uppercase' => true,
        ];
    }

    /**
     * Load active SKU configuration from settings merged with defaults.
     */
    public function getConfig(): array
    {
        $defaults = $this->getDefaults();
        $rows = Setting::where('group', 'sku')->get()->keyBy('key');

        $getVal = function (string $key, $default) use ($rows) {
            if (!$rows->has($key)) {
                return $default;
            }
            $val = $rows->get($key)->value;
            return ($val === null || $val === '') && $key !== 'separator' ? $default : $val;
        };

        $separator = $rows->has('separator') ? (string) ($rows->get('separator')->value ?? '') : $defaults['separator'];

        return [
            'brand_prefix' => (string) $getVal('brand_prefix', $defaults['brand_prefix']),
            'separator' => $separator,
            'pattern' => (string) $getVal('pattern', $defaults['pattern']),
            'style_seq_padding' => max(2, min(8, (int) $getVal('style_seq_padding', $defaults['style_seq_padding']))),
            'next_style_seq' => max(1, (int) $getVal('next_style_seq', $defaults['next_style_seq'])),
            'category_code_length' => max(2, min(6, (int) $getVal('category_code_length', $defaults['category_code_length']))),
            'color_code_length' => max(2, min(6, (int) $getVal('color_code_length', $defaults['color_code_length']))),
            'fallback_color' => (string) $getVal('fallback_color', $defaults['fallback_color']),
            'fallback_size' => (string) $getVal('fallback_size', $defaults['fallback_size']),
            'auto_generate_on_create' => filter_var($getVal('auto_generate_on_create', $defaults['auto_generate_on_create']), FILTER_VALIDATE_BOOLEAN),
            'uppercase' => filter_var($getVal('uppercase', $defaults['uppercase']), FILTER_VALIDATE_BOOLEAN),
        ];
    }

    /**
     * Generate a short alphabetic code from a category or color name.
     */
    public function abbreviate(?string $text, int $length = 3, string $fallback = 'GEN'): string
    {
        if (!$text || trim($text) === '') {
            return $fallback;
        }

        $clean = strtoupper((string) preg_replace('/[^A-Za-z0-9\s]/', '', $text));
        $words = array_values(array_filter(explode(' ', trim($clean))));
        if (empty($words)) {
            return $fallback;
        }

        $stopWords = ['AND', 'OR', 'THE', 'WITH', 'FOR', 'IN', 'OF', 'COTTON', 'LYCRA', 'STRETCHABLE', 'READYMADE', 'WOMENS', 'WOMEN'];
        $meaningful = array_values(array_filter($words, fn ($w) => !in_array($w, $stopWords, true)));
        if (empty($meaningful)) {
            $meaningful = $words;
        }

        if (count($meaningful) >= $length) {
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $meaningful[$i][0];
            }
            return $code;
        }

        $joined = implode('', $meaningful);
        $consonants = (string) preg_replace('/[AEIOU]/', '', substr($joined, 1));
        $candidate = $joined[0] . $consonants;
        if (strlen($candidate) < $length) {
            $candidate = $joined;
        }

        return str_pad(substr($candidate, 0, $length), $length, 'X');
    }

    /**
     * Resolve category short code from a Category model or name.
     */
    public function formatCategoryCode(?Category $category = null, ?string $categoryName = null, ?int $length = null): string
    {
        $config = $this->getConfig();
        $len = $length ?? $config['category_code_length'];
        $name = $category ? $category->name : $categoryName;

        return $this->abbreviate($name, $len, 'GEN');
    }

    /**
     * Resolve color short code.
     */
    public function formatColorCode(?string $colorName, ?int $length = null, ?string $fallback = null): string
    {
        $config = $this->getConfig();
        $len = $length ?? $config['color_code_length'];
        $fb = $fallback ?? $config['fallback_color'];

        return $this->abbreviate($colorName, $len, $fb);
    }

    /**
     * Resolve size code using the Size master table first, then alphanumeric fallback.
     */
    public function formatSizeCode(?string $sizeName, ?string $fallback = null): string
    {
        $config = $this->getConfig();
        $fb = $fallback ?? $config['fallback_size'];

        if (!$sizeName || trim($sizeName) === '') {
            return $fb;
        }

        $map = $this->getSizeCodeMap();
        $key = strtoupper(trim($sizeName));

        if (isset($map[$key])) {
            return $map[$key];
        }

        $clean = strtoupper((string) preg_replace('/[^A-Z0-9]/', '', $key));
        return $clean !== '' ? $clean : $fb;
    }

    /**
     * Format the style sequence or custom style code.
     */
    public function formatStyleCode(?int $styleNumber = null, ?string $customStyle = null, ?array $config = null): string
    {
        $cfg = $config ?? $this->getConfig();

        if ($customStyle !== null && trim($customStyle) !== '') {
            $clean = (string) preg_replace('/[^A-Za-z0-9]/', '', trim($customStyle));
            if ($clean !== '') {
                return $cfg['uppercase'] ? strtoupper($clean) : $clean;
            }
        }

        $seq = $styleNumber ?? $cfg['next_style_seq'];
        return str_pad((string) $seq, $cfg['style_seq_padding'], '0', STR_PAD_LEFT);
    }

    /**
     * Assemble a SKU string from pattern and token values.
     */
    public function buildSkuFromTokens(array $tokens, ?array $config = null): string
    {
        $cfg = $config ?? $this->getConfig();
        $sep = $cfg['separator'];
        $pattern = $cfg['pattern'] ?: '{BRAND}-{CAT}-{STYLE}-{COLOR}-{SIZE}';

        // Replace default '-' separator in pattern with configured separator
        $normalizedPattern = str_replace('-', $sep, $pattern);

        $replacements = [
            '{BRAND}' => $this->sanitizeToken((string) ($tokens['brand'] ?? $cfg['brand_prefix'])),
            '{CAT}' => $this->sanitizeToken((string) ($tokens['category'] ?? 'GEN')),
            '{STYLE}' => $this->sanitizeToken((string) ($tokens['style'] ?? $this->formatStyleCode(null, null, $cfg))),
            '{COLOR}' => $this->sanitizeToken((string) ($tokens['color'] ?? $cfg['fallback_color'])),
            '{SIZE}' => $this->sanitizeToken((string) ($tokens['size'] ?? $cfg['fallback_size'])),
        ];

        $sku = strtr($normalizedPattern, $replacements);

        // Collapse duplicate separators if any token was empty
        if ($sep !== '') {
            $quotedSep = preg_quote($sep, '/');
            $sku = (string) preg_replace("/{$quotedSep}+/", $sep, $sku);
            $sku = trim($sku, $sep);
        }

        return $cfg['uppercase'] ? strtoupper($sku) : $sku;
    }

    /**
     * Ensure SKU uniqueness against the database and an in-memory reserved list.
     */
    public function ensureUniqueSku(string $baseSku, array $reservedSkus = [], ?int $excludeVariantId = null, string $separator = '-'): string
    {
        $candidate = $baseSku;
        $counter = 1;
        $sep = $separator !== '' ? $separator : '-';

        while (true) {
            $inReserved = in_array($candidate, $reservedSkus, true);
            $query = ProductVariant::where('sku', $candidate);
            if ($excludeVariantId !== null) {
                $query->where('id', '!=', $excludeVariantId);
            }

            if (!$inReserved && !$query->exists()) {
                return $candidate;
            }

            $candidate = $baseSku . $sep . $counter;
            $counter++;
        }
    }

    /**
     * Generate a unique variant SKU from product/category/color/size parameters.
     */
    public function generateVariantSku(array $params, array $reservedSkus = []): string
    {
        $config = $this->getConfig();

        $category = $params['category'] ?? null;
        if (!$category && !empty($params['category_id'])) {
            $category = Category::find($params['category_id']);
        }

        $styleNumber = isset($params['style_number']) ? (int) $params['style_number'] : null;
        $customStyle = $params['style_code'] ?? null;

        $baseSku = $this->buildSkuFromTokens([
            'brand' => $config['brand_prefix'],
            'category' => $this->formatCategoryCode($category, $params['category_name'] ?? null, $config['category_code_length']),
            'style' => $this->formatStyleCode($styleNumber, $customStyle, $config),
            'color' => $this->formatColorCode($params['color'] ?? null, $config['color_code_length'], $config['fallback_color']),
            'size' => $this->formatSizeCode($params['size'] ?? null, $config['fallback_size']),
        ], $config);

        return $this->ensureUniqueSku(
            $baseSku,
            $reservedSkus,
            $params['exclude_variant_id'] ?? null,
            $config['separator']
        );
    }

    /**
     * Preview a matrix of SKUs for given category, style, colors, and sizes without persisting.
     */
    public function previewMatrix(array $params): array
    {
        $config = $this->getConfig();
        $category = !empty($params['category_id']) ? Category::find($params['category_id']) : null;
        $colors = !empty($params['colors']) && is_array($params['colors']) ? $params['colors'] : [''];
        $sizes = !empty($params['sizes']) && is_array($params['sizes']) ? $params['sizes'] : [''];

        $reserved = [];
        $results = [];

        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $sku = $this->generateVariantSku([
                    'category' => $category,
                    'category_name' => $params['category_name'] ?? null,
                    'style_number' => $params['style_number'] ?? $config['next_style_seq'],
                    'style_code' => $params['style_code'] ?? null,
                    'color' => $color,
                    'size' => $size,
                ], $reserved);

                $reserved[] = $sku;
                $results[] = [
                    'color' => $color,
                    'size' => $size,
                    'sku' => $sku,
                ];
            }
        }

        return $results;
    }

    /**
     * Read-only audit of all existing product variants comparing current vs recommended SKU.
     */
    public function auditExistingSkus(?string $search = null): array
    {
        $config = $this->getConfig();
        $query = ProductVariant::with(['product.category'])->orderBy('product_id')->orderBy('id');

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term) {
                $q->where('sku', 'like', "%{$term}%")
                  ->orWhere('color', 'like', "%{$term}%")
                  ->orWhere('size', 'like', "%{$term}%")
                  ->orWhereHas('product', function ($pq) use ($term) {
                      $pq->where('name', 'like', "%{$term}%");
                  });
            });
        }

        $variants = $query->get();
        $reserved = [];
        $rows = [];

        foreach ($variants as $variant) {
            $product = $variant->product;
            $category = $product?->category;

            $baseRecommended = $this->buildSkuFromTokens([
                'brand' => $config['brand_prefix'],
                'category' => $this->formatCategoryCode($category, null, $config['category_code_length']),
                'style' => $this->formatStyleCode($variant->product_id, null, $config),
                'color' => $this->formatColorCode($variant->color, $config['color_code_length'], $config['fallback_color']),
                'size' => $this->formatSizeCode($variant->size, $config['fallback_size']),
            ], $config);

            $recommended = $baseRecommended;
            $counter = 1;
            $sep = $config['separator'] !== '' ? $config['separator'] : '-';
            while (in_array($recommended, $reserved, true)) {
                $recommended = $baseRecommended . $sep . $counter++;
            }
            $reserved[] = $recommended;

            $rows[] = [
                'variant_id' => $variant->id,
                'product_id' => $variant->product_id,
                'product_name' => $product?->name ?? 'Unknown Product',
                'category_name' => $category?->name ?? 'Uncategorized',
                'color' => $variant->color ?? '-',
                'size' => $variant->size ?? '-',
                'current_sku' => $variant->sku,
                'old_sku' => $variant->old_sku,
                'recommended_sku' => $recommended,
                'matches_standard' => $variant->sku === $recommended,
            ];
        }

        return $rows;
    }

    /**
     * Atomically standardize all non-matching variant SKUs, preserving old_sku if present.
     */
    public function standardizeExistingSkus(): array
    {
        $rows = $this->auditExistingSkus();
        $toChange = array_values(array_filter($rows, fn ($r) => !$r['matches_standard']));
        $alreadyStandard = count($rows) - count($toChange);

        if (empty($toChange)) {
            return [
                'total' => count($rows),
                'updated' => 0,
                'already_standard' => $alreadyStandard,
            ];
        }

        $hasOldSkuColumn = Schema::hasColumn('product_variants', 'old_sku');

        DB::transaction(function () use ($toChange, $hasOldSkuColumn) {
            foreach ($toChange as $row) {
                if ($hasOldSkuColumn) {
                    ProductVariant::where('id', $row['variant_id'])
                        ->whereNull('old_sku')
                        ->update(['old_sku' => $row['current_sku']]);
                }

                ProductVariant::where('id', $row['variant_id'])->update([
                    'sku' => '__TMP_SKU_' . $row['variant_id'],
                ]);
            }

            foreach ($toChange as $row) {
                ProductVariant::where('id', $row['variant_id'])->update([
                    'sku' => $row['recommended_sku'],
                ]);
            }

            $nextSeq = (int) (Product::max('id') ?? 0) + 1;
            Setting::set('next_style_seq', (string) $nextSeq, 'sku', 'number');
        });

        return [
            'total' => count($rows),
            'updated' => count($toChange),
            'already_standard' => $alreadyStandard,
        ];
    }

    /**
     * Advance next_style_seq in settings when a product is created.
     */
    public function advanceStyleSequenceIfMatches(int $usedSequence): void
    {
        $config = $this->getConfig();
        if ($usedSequence >= $config['next_style_seq']) {
            Setting::set('next_style_seq', (string) ($usedSequence + 1), 'sku', 'number');
        }
    }

    /**
     * Load and cache uppercase size name => code mapping.
     *
     * @return array<string, string>
     */
    protected function getSizeCodeMap(): array
    {
        if ($this->sizeCodeMap !== null) {
            return $this->sizeCodeMap;
        }

        $map = [];
        foreach (Size::all() as $size) {
            $key = strtoupper(trim($size->name));
            $code = $size->code ? strtoupper((string) preg_replace('/[^A-Z0-9]/', '', $size->code)) : strtoupper((string) preg_replace('/[^A-Z0-9]/', '', $key));
            if ($key !== '' && $code !== '') {
                $map[$key] = $code;
            }
        }

        $this->sizeCodeMap = $map;
        return $this->sizeCodeMap;
    }

    protected function sanitizeToken(string $value): string
    {
        return (string) preg_replace('/[^A-Za-z0-9]/', '', $value);
    }
}
