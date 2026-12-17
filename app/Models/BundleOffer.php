<?php

namespace App\Models;

use App\Support\CdnUrl;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BundleOffer extends Model
{
    use HasFactory, SoftDeletes;

    public const CACHE_KEY_ACTIVE = 'bundle_offers_active_v1';

    public const OFFER_TYPE_FIXED_BUNDLE = 'fixed_bundle';
    public const OFFER_TYPE_BUY_X_GET_Y = 'buy_x_get_y';
    public const OFFER_TYPE_QUANTITY_DISCOUNT = 'quantity_discount';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DISABLED = 'disabled';

    public const EFFECTIVE_DRAFT = 'draft';
    public const EFFECTIVE_SCHEDULED = 'scheduled';
    public const EFFECTIVE_ACTIVE = 'active';
    public const EFFECTIVE_EXPIRED = 'expired';
    public const EFFECTIVE_DISABLED = 'disabled';

    protected $fillable = [
        'name',
        'slug',
        'internal_reference',
        'description',
        'customer_title',
        'customer_description',
        'offer_type',
        'required_quantity',
        'bundle_price',
        'discount_type',
        'discount_value',
        'buy_quantity',
        'get_quantity',
        'eligibility_type',
        'min_product_price',
        'max_product_price',
        'require_active_products',
        'require_in_stock_variants',
        'start_at',
        'end_at',
        'timezone',
        'status',
        'priority',
        'min_cart_value',
        'max_bundles_per_order',
        'max_bundles_per_customer',
        'max_redemptions',
        'allow_multiple_bundles',
        'allow_duplicate_products',
        'allow_additional_non_bundle',
        'allow_coupon_combination',
        'allow_product_discount_combination',
        'logged_in_only',
        'eligible_customer_ids',
        'is_visible',
        'show_on_home',
        'show_in_announcement',
        'show_countdown',
        'banner_image',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'required_quantity' => 'integer',
        'bundle_price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'buy_quantity' => 'integer',
        'get_quantity' => 'integer',
        'min_product_price' => 'decimal:2',
        'max_product_price' => 'decimal:2',
        'require_active_products' => 'boolean',
        'require_in_stock_variants' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'priority' => 'integer',
        'min_cart_value' => 'decimal:2',
        'max_bundles_per_order' => 'integer',
        'max_bundles_per_customer' => 'integer',
        'max_redemptions' => 'integer',
        'allow_multiple_bundles' => 'boolean',
        'allow_duplicate_products' => 'boolean',
        'allow_additional_non_bundle' => 'boolean',
        'allow_coupon_combination' => 'boolean',
        'allow_product_discount_combination' => 'boolean',
        'logged_in_only' => 'boolean',
        'eligible_customer_ids' => 'array',
        'is_visible' => 'boolean',
        'show_on_home' => 'boolean',
        'show_in_announcement' => 'boolean',
        'show_countdown' => 'boolean',
    ];

    protected $appends = [
        'effective_status',
        'banner_image_url',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (BundleOffer $offer) {
            if (empty($offer->slug)) {
                $base = Str::slug($offer->name) ?: 'bundle-offer';
                $slug = $base;
                $i = 1;
                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$i}";
                    $i++;
                }
                $offer->slug = $slug;
            }
            if (empty($offer->timezone)) {
                $offer->timezone = 'Asia/Kolkata';
            }
        });

        static::saved(fn () => static::clearActiveCache());
        static::deleted(fn () => static::clearActiveCache());
    }

    public static function clearActiveCache(): void
    {
        Cache::forget(self::CACHE_KEY_ACTIVE);
    }

    public function getBannerImageUrlAttribute(): ?string
    {
        if (!$this->banner_image) {
            return null;
        }

        if (str_starts_with($this->banner_image, '/storage/') && file_exists(public_path(ltrim($this->banner_image, '/')))) {
            return $this->banner_image;
        }

        return CdnUrl::resolve($this->banner_image);
    }

    /**
     * Compute real-time effective lifecycle state from DB status + server time.
     */
    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === self::STATUS_DRAFT) {
            return self::EFFECTIVE_DRAFT;
        }
        if ($this->status === self::STATUS_DISABLED) {
            return self::EFFECTIVE_DISABLED;
        }

        $now = Carbon::now('UTC');

        if ($this->start_at && $this->start_at->copy()->utc()->gt($now)) {
            return self::EFFECTIVE_SCHEDULED;
        }

        if ($this->end_at && $this->end_at->copy()->utc()->lt($now)) {
            return self::EFFECTIVE_EXPIRED;
        }

        return self::EFFECTIVE_ACTIVE;
    }

    public function isCurrentlyActive(): bool
    {
        return $this->effective_status === self::EFFECTIVE_ACTIVE;
    }

    public function scopeCurrentlyActive($query)
    {
        $now = Carbon::now('UTC');

        return $query->where('status', self::STATUS_ACTIVE)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_at')->orWhere('start_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_at')->orWhere('end_at', '>=', $now);
            });
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'bundle_offer_categories');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'bundle_offer_products')
            ->withPivot('eligibility_type');
    }

    public function excludedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'bundle_offer_exclusions');
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(BundleOfferRedemption::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
