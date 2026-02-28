<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TraderMetric extends Model
{
    protected $fillable = [
        'user_id',
        'win_rate',
        'max_drawdown',
        'consistency',
        'profit_factor',
        'score',
        'computed_at',
    ];

    protected $casts = [
        'computed_at' => 'datetime',
    ];
}
