<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BundleOfferRedemption extends Model
{
    use HasFactory;

    protected $fillable = [
        'bundle_offer_id',
        'customer_id',
        'order_id',
        'bundle_count',
        'original_amount',
        'discount_amount',
        'promotional_amount',
        'redeemed_at',
    ];

    protected $casts = [
        'bundle_count' => 'integer',
        'original_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'promotional_amount' => 'decimal:2',
        'redeemed_at' => 'datetime',
    ];

    public function bundleOffer(): BelongsTo
    {
        return $this->belongsTo(BundleOffer::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
