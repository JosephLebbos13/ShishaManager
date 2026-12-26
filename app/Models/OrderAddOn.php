<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAddOn extends Model
{
    protected $fillable = [
        'order_id',
        'type',
        'quantity',
        'unit_price_lbp',
    ];
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
