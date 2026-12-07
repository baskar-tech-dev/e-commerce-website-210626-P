<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Services\ImsWebhookService;
use App\Support\CdnUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class EcommerceSyncObserver
{
    /**
     * Suppress observer dispatch when updates originate from IMS sync itself.
     */
    public static bool $suppressDispatch = false;

    public function creating(Model $model): void
    {
        if (empty($model->sync_uid)) {
            $model->sync_uid = ($model instanceof Product && ! empty($model->uuid))
                ? $model->uuid
                : (string) Str::uuid();
        }
    }

    public function created(Model $model): void
    {
        if (self::$suppressDispatch) {
            return;
        }

        if ($model instanceof Product) {
            // Delay slightly via afterCommit or dispatch directly with loaded relations
            $model->loadMissing(['category', 'variants', 'images']);
            app(ImsWebhookService::class)->dispatchEvent(
                'product',
                (int) $model->id,
                (string) $model->sync_uid,
                'created',
                $this->serializeEntity($model)
            );
        }
    }

    public function updated(Model $model): void
    {
        if (self::$suppressDispatch) {
            return;
        }

        $entityType = $this->resolveEntityType($model);
        if (! $entityType) {
            return;
        }

        $watched = $this->watchedFields($entityType);
        $changes = array_intersect_key($model->getChanges(), array_flip($watched));
        if (empty($changes)) {
            return;
        }

        $oldPayload = [];
        foreach (array_keys($changes) as $key) {
            $oldPayload[$key] = $model->getOriginal($key);
        }

        $diffSummary = [];
        foreach ($changes as $key => $newVal) {
            $diffSummary[$key] = [
                'from' => $model->getOriginal($key),
                'to' => $newVal,
            ];
        }

        app(ImsWebhookService::class)->dispatchEvent(
            $entityType,
            (int) $model->id,
            (string) $model->sync_uid,
            'updated',
            $this->serializeEntity($model),
            $oldPayload,
            $diffSummary
        );
    }

    protected function resolveEntityType(Model $model): ?string
    {
        return match (true) {
            $model instanceof Product => 'product',
            $model instanceof Category => 'category',
            $model instanceof Color => 'color',
            $model instanceof Size => 'size',
            default => null,
        };
    }

    protected function watchedFields(string $entityType): array
    {
        return match ($entityType) {
            'product' => ['name', 'category_id', 'selling_price', 'mrp', 'cost_price', 'gst_rate', 'hsn_code', 'is_active', 'description'],
            'category' => ['name', 'slug', 'parent_id', 'description', 'is_active', 'sort_order'],
            'color' => ['name', 'code', 'is_active', 'sort_order'],
            'size' => ['name', 'code', 'size_group_id', 'measurement_hint', 'is_active', 'sort_order'],
            default => [],
        };
    }

    protected function serializeEntity(Model $model): array
    {
        if ($model instanceof Product) {
            $model->loadMissing(['category', 'variants', 'images']);
            $cdnBase = config('services.ims.cdn_url');
            return [
                'id' => $model->id,
                'sync_uid' => $model->sync_uid,
                'name' => $model->name,
                'slug' => $model->slug,
                'category_id' => $model->category_id,
                'category_name' => $model->category?->name ?? 'General',
                'category_sync_uid' => $model->category?->sync_uid,
                'description' => $model->description,
                'selling_price' => (float) $model->selling_price,
                'mrp' => (float) $model->mrp,
                'cost_price' => (float) ($model->cost_price ?? 0),
                'gst_rate' => (float) ($model->gst_rate ?? 0),
                'hsn_code' => $model->hsn_code,
                'is_active' => (bool) $model->is_active,
                'primary_image_url' => CdnUrl::resolve($model->primary_image_url, $cdnBase),
                'variants' => $model->variants->map(fn ($v) => [
                    'id' => $v->id,
                    'sync_uid' => $v->sync_uid,
                    'sku' => $v->sku,
                    'size' => $v->size,
                    'color' => $v->color,
                    'color_code' => $v->color_code,
                    'selling_price' => (float) ($v->selling_price ?? $model->selling_price),
                    'mrp' => (float) ($v->mrp ?? $model->mrp),
                    'cost_price' => (float) ($v->cost_price ?? $model->cost_price ?? 0),
                    'barcode' => $v->barcode,
                    'is_active' => (bool) $v->is_active,
                ])->values()->toArray(),
            ];
        }

        if ($model instanceof Size) {
            $model->loadMissing('sizeGroup');
            return [
                'id' => $model->id,
                'sync_uid' => $model->sync_uid,
                'name' => $model->name,
                'code' => $model->code,
                'size_group' => $model->sizeGroup?->name ?? 'Apparel',
                'measurement_hint' => $model->measurement_hint,
                'is_active' => (bool) $model->is_active,
                'sort_order' => (int) $model->sort_order,
            ];
        }

        return $model->toArray();
    }
}
