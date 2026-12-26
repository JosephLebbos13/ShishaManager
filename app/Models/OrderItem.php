<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'flavor_id',
        'quantity',
        'unit_price_lbp',
    ];
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    public function flavor(): BelongsTo
    {
        return $this->belongsTo(Flavor::class);
    }
}
