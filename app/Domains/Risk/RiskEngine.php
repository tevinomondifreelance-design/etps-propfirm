<?php

namespace App\Domains\Risk;

use App\Domains\Challenge\ChallengeService;
use App\Models\Trade;
use App\Models\TradingAccount;
use Illuminate\Support\Carbon;

class RiskEngine
{
    public function enforceAccount(TradingAccount $account, ?float $currentPrice = null): void
    {
        $account->loadMissing('challenge');

        if (in_array($account->status, ['breached', 'disabled'], true)) {
            return;
        }

        $breached = $this->isBreached($account);

        if ($breached) {
            if ($currentPrice !== null) {
                $this->closeOpenTradesAtPrice($account, $currentPrice);
            } else {
                $this->closeOpenTrades($account);
            }

            $account->update([
                'status' => 'breached',
                'is_live' => false,
                'balance' => 0,
                'equity' => 0,
            ]);

            if ($account->challenge && $account->challenge->status === 'active') {
                $account->challenge->update(['status' => 'failed']);
            }

            return;
        }

        if ($account->challenge) {
            app(ChallengeService::class)->evaluate($account->challenge);
        }
    }

    public function enforceAll(): void
    {
        TradingAccount::query()
            ->whereNotIn('status', ['disabled'])
            ->chunkById(100, function ($accounts) {
                foreach ($accounts as $account) {
                    $this->enforceAccount($account);
                }
            });
    }

    protected function isBreached(TradingAccount $account): bool
    {
        $equity = (float) $account->equity;
        $starting = (float) $account->starting_balance;

        if ($account->daily_drawdown !== null) {
            $dailyLimit = $starting - (float) $account->daily_drawdown;
            if ($equity < $dailyLimit) {
                return true;
            }
        }

        $maxLimit = $starting - (float) $account->max_drawdown;
        if ($equity < $maxLimit) {
            return true;
        }

        return false;
    }

    protected function closeOpenTrades(TradingAccount $account): void
    {
        Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('closed', false)
            ->chunkById(100, function ($trades) {
                foreach ($trades as $trade) {
                    $trade->update([
                        'exit_price' => $trade->entry_price,
                        'profit' => 0,
                        'closed' => true,
                        'closed_at' => Carbon::now(),
                    ]);
                }
            });
    }

    protected function closeOpenTradesAtPrice(TradingAccount $account, float $price): void
    {
        $openTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('closed', false)
            ->get();

        if ($openTrades->isEmpty()) {
            return;
        }

        $totalProfit = 0.0;
        foreach ($openTrades as $trade) {
            $profit = $this->calculateProfit($trade, $price);
            $trade->update([
                'exit_price' => $price,
                'profit' => $profit,
                'closed' => true,
                'closed_at' => Carbon::now(),
            ]);
            $totalProfit += $profit;
        }

        $account->increment('balance', $totalProfit);
        $account->update(['equity' => $account->balance]);
    }

    protected function calculateProfit(Trade $trade, float $exitPrice): float
    {
        $points = $trade->side === 'buy'
            ? ($exitPrice - $trade->entry_price)
            : ($trade->entry_price - $exitPrice);

        $multiplier = Trade::profitMultiplier($trade->symbol);

        return round($points * $trade->lot_size * $multiplier, 2);
    }
}
