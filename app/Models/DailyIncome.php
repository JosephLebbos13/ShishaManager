<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyIncome extends Model
{
    protected $fillable = [
        'income_date',
        'amount_usd',
        'amount_lbp',
    ];
    protected function casts(): array
    {
        return [
            'income_date' => 'date',
            'amount_usd' => 'decimal:2',
            'amount_lbp' => 'decimal:2',
        ];
    }
}
