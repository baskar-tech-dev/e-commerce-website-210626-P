<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderBundleGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'bundle_offer_id',
        'bundle_group_uid',
        'campaign_name',
        'offer_type',
        'required_quantity',
        'bundle_count',
        'original_amount',
        'promotional_amount',
        'discount_amount',
        'offer_snapshot',
    ];

    protected $casts = [
        'required_quantity' => 'integer',
        'bundle_count' => 'integer',
        'original_amount' => 'decimal:2',
        'promotional_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'offer_snapshot' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function bundleOffer(): BelongsTo
    {
        return $this->belongsTo(BundleOffer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_bundle_group_id');
    }
}
