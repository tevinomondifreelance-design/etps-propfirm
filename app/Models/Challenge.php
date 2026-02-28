<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trading_account_id',
        'phase',
        'status',

        // ✅ REQUIRED risk fields

        'starting_balance',
        'profit_target',
        'max_drawdown',
        'daily_drawdown',
        'min_trading_days',
        'min_trades',
        'trade_window_days',
    ];

    public function tradingAccount()
    {
        return $this->belongsTo(\App\Models\TradingAccount::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function certificate()
    {
        return $this->hasOne(\App\Models\Certificate::class);
    }

    public function isPassed(): bool
    {
        return $this->status === 'passed';
    }
}
