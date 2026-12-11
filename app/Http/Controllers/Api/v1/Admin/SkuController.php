<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Services\SkuGeneratorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SkuController extends Controller
{
    public function __construct(protected SkuGeneratorService $skuService)
    {
    }

    /**
     * Return active store-wide SKU configuration.
     */
    public function config(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->skuService->getConfig(),
        ]);
    }

    /**
     * Preview generated SKUs for a category + color/size matrix without saving.
     */
    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'nullable|integer|exists:categories,id',
            'category_name' => 'nullable|string|max:150',
            'style_number' => 'nullable|integer|min:1',
            'style_code' => 'nullable|string|max:30',
            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string|max:50',
            'sizes' => 'nullable|array',
            'sizes.*' => 'nullable|string|max:30',
        ]);

        $items = $this->skuService->previewMatrix($validated);

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }

    /**
     * Return read-only audit list of existing SKUs vs recommended SKUs.
     */
    public function audit(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $rows = $this->skuService->auditExistingSkus(is_string($search) ? $search : null);

        $standardizedCount = collect($rows)->where('matches_standard', true)->count();

        return response()->json([
            'success' => true,
            'data' => $rows,
            'summary' => [
                'total' => count($rows),
                'standardized' => $standardizedCount,
                'legacy' => count($rows) - $standardizedCount,
            ],
        ]);
    }

    /**
     * Atomically apply standardized SKUs to all legacy variants (saving old_sku).
     */
    public function standardize(): JsonResponse
    {
        $result = $this->skuService->standardizeExistingSkus();

        return response()->json([
            'success' => true,
            'message' => sprintf('Standardized %d variant SKUs (%d already up to date).', $result['updated'], $result['already_standard']),
            'data' => $result,
        ]);
    }
}
