<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_date',
        'has_delivery',
        'delivery_fee',
        'total_lbp',
        'is_picked_up',
    ];
    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'has_delivery' => 'boolean',
            'delivery_fee' => 'decimal:2',
            'total_lbp' => 'decimal:2',
            'is_picked_up' => 'boolean',
            'is_archived' => 'boolean',
        ];
    }
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public function addOns(): HasMany
    {
        return $this->hasMany(OrderAddOn::class);
    }
}
