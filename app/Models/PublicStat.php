<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicStat extends Model
{
    protected $fillable = [
        'pass_rate',
        'active_challenges',
        'top_traders',
        'updated_by',
    ];

    protected $casts = [
        'top_traders' => 'array',
    ];

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
