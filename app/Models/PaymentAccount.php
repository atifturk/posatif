<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAccount extends Model
{
    protected $fillable = [
        'name',
        'type',
        'balance',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];
}
