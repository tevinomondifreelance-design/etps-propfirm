<?php

namespace App\Domains\Trading;

use App\Models\TradingAccount;
use App\Models\User;
use Illuminate\Support\Str;

class TradingAccountService
{
    public function createChallengeAccount(
        User $user,
        float $balance,
        float $maxDrawdown,
        ?float $dailyDrawdown = null,
        string $phase = 'challenge_phase_1'
    ): TradingAccount {
        return TradingAccount::create([
            'user_id' => $user->id,
            'account_number' => $this->generateAccountNumber(),
            'type' => $phase,
            'balance' => $balance,
            'equity' => $balance,
            'starting_balance' => $balance,
            'daily_drawdown' => $dailyDrawdown,
            'max_drawdown' => $maxDrawdown,
            'status' => 'active',
            'is_live' => false,
        ]);
    }

    public function createFundedAccount(
        User $trader,
        float $balance,
        float $maxDrawdown,
        ?float $dailyDrawdown = null,
        ?int $capitalProviderId = null,
        ?float $traderSplitPct = null,
        ?float $providerSplitPct = null,
        ?string $allowedInstruments = null,
        ?string $stopConditions = null
    ): TradingAccount {
        return TradingAccount::create([
            'user_id' => $trader->id,
            'capital_provider_id' => $capitalProviderId,
            'account_number' => $this->generateAccountNumber(),
            'type' => 'funded',
            'balance' => $balance,
            'equity' => $balance,
            'starting_balance' => $balance,
            'daily_drawdown' => $dailyDrawdown,
            'trader_split_pct' => $traderSplitPct,
            'provider_split_pct' => $providerSplitPct,
            'allowed_instruments' => $allowedInstruments,
            'stop_conditions' => $stopConditions,
            'max_drawdown' => $maxDrawdown,
            'status' => 'active',
            'is_live' => false,
        ]);
    }

    protected function generateAccountNumber(): string
    {
        return 'PF-' . strtoupper(Str::random(10));
    }
}
