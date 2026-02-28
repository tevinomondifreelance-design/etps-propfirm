<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalShortlist extends Model
{
    protected $fillable = [
        'capital_provider_id',
        'trader_id',
    ];

    public function provider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }

    public function trader()
    {
        return $this->belongsTo(User::class, 'trader_id');
    }
}
