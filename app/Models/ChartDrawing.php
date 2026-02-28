<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChartDrawing extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'interval',
        'lines',
    ];

    protected $casts = [
        'lines' => 'array',
    ];
}
