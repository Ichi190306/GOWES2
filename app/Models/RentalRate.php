<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalRate extends Model
{
    protected $fillable = [
        'rate_key',
        'label',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }
}
