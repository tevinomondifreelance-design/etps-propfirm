<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalAllocationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_provider_id',
        'name',
        'amount',
        'max_drawdown_pct',
        'daily_drawdown_pct',
        'trader_split_pct',
        'allowed_instruments',
        'stop_conditions',
        'notes',
    ];

    public function capitalProvider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }
}
