<?php

namespace Database\Seeders;

use App\Models\Challenge;
use App\Models\TradingAccount;
use Illuminate\Database\Seeder;

class ChallengeSeeder extends Seeder
{
    public function run(): void
    {
        $challengeAccounts = TradingAccount::query()
            ->where('type', 'like', 'challenge%')
            ->get();

        foreach ($challengeAccounts as $account) {
            $alreadyHasChallenge = Challenge::where('trading_account_id', $account->id)->exists();
            if ($alreadyHasChallenge) {
                continue;
            }

            if (str_contains($account->type, 'phase_2')) {
                $phase = 'phase_2';
            } elseif (str_contains($account->type, 'phase_1')) {
                $phase = 'phase_1';
            } else {
                continue;
            }

            $startingBalance = $account->starting_balance ?? $account->balance ?? 0;
            $profitTarget = $phase === 'phase_1'
                ? $startingBalance + 1000
                : $startingBalance + 500;
            $minTrades = $phase === 'phase_1' ? 3 : 5;

            Challenge::create([
                'user_id' => $account->user_id,
                'trading_account_id' => $account->id,
                'phase' => $phase,
                'status' => 'active',
                'starting_balance' => $startingBalance,
                'profit_target' => $profitTarget,
                'max_drawdown' => $account->max_drawdown ?? 1000,
                'daily_drawdown' => $account->daily_drawdown ?? 500,
                'min_trading_days' => 5,
                'min_trades' => $minTrades,
                'trade_window_days' => 30,
            ]);
        }
    }
}
