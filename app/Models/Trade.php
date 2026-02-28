<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trade extends Model
{
    public static function profitMultiplier(string $symbol): float
    {
        $symbol = strtoupper($symbol);
        if (str_contains($symbol, 'BTC') || str_contains($symbol, 'ETH')) {
            return 1.0;
        }

        return 10000.0;
    }

    protected $fillable = [
        'trading_account_id',
        'symbol',
        'side',
        'lot_size',
        'entry_price',
        'take_profit',
        'stop_loss',
        'exit_price',
        'opened_at',
        'closed_at',
        'profit',
        'closed',
    ];

    protected $casts = [
        'closed' => 'boolean',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function tradingAccount()
    {
        return $this->belongsTo(TradingAccount::class);
    }
}
