<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradingAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_number',
        'type',
        'balance',
        'equity',
        'starting_balance',
        'daily_drawdown',
        'max_drawdown',
        'status',
        'is_live',
        'capital_provider_id',
        'trader_split_pct',
        'provider_split_pct',
        'allowed_instruments',
        'stop_conditions',
    ];

    protected $casts = [
        'is_live' => 'boolean',
    ];

    /* ==========================
       Relationships
    ========================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function capitalProvider()
    {
        return $this->belongsTo(User::class, 'capital_provider_id');
    }

    public function trades()
    {
        return $this->hasMany(Trade::class);
    }

    /* ==========================
       Helpers
    ========================== */

    public function isFunded(): bool
    {
        return $this->type === 'funded';
    }

    public function isChallenge(): bool
    {
        return str_contains($this->type, 'challenge');
    }

    public function challenge()
    {
        return $this->hasOne(\App\Models\Challenge::class);
    }

    public function closedTradesInLastDays(int $days): int
    {
        $since = now()->subDays($days);

        return $this->trades()
            ->where('closed', true)
            ->where(function ($query) use ($since) {
                $query->where('closed_at', '>=', $since)
                    ->orWhere(function ($query) use ($since) {
                        $query->whereNull('closed_at')
                            ->where('updated_at', '>=', $since);
                    });
            })
            ->count();
    }

}
