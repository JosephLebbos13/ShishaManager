<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $fillable = [
        'shisha_price',
        'charcoal_price',
        'extra_head_price',
        'delivery_fee',
        'usd_exchange_rate',
    ];
}
