<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketDataUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider',
        'usage_date',
        'requests',
        'last_hit_at',
    ];

    protected $casts = [
        'usage_date' => 'date',
        'last_hit_at' => 'datetime',
    ];
}
