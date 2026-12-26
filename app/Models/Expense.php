<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'description',
        'amount_usd',
        'amount_lbp',
        'expense_date',
    ];
    protected function casts(): array
    {
        return [
            'amount_usd' => 'decimal:2',
            'amount_lbp' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }
}
