<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $fillable = [
        'trader_name',
        'amount',
        'currency',
        'status',
        'paid_at',
        'proof_url',
        'notes',
        'is_published',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'is_published' => 'boolean',
    ];
}
