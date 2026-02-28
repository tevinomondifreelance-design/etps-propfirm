<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_provider_id',
        'trader_id',
        'trading_account_id',
        'amount',
        'trader_split_pct',
        'provider_split_pct',
        'max_drawdown',
        'daily_drawdown',
        'allowed_instruments',
        'stop_conditions',
        'status',
        'notes',
    ];

    public function capitalProvider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }

    public function trader()
    {
        return $this->belongsTo(User::class, 'trader_id');
    }

    public function tradingAccount()
    {
        return $this->belongsTo(TradingAccount::class);
    }
}
