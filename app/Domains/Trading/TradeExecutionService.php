<?php

namespace App\Domains\Trading;

use App\Models\Trade;
use App\Models\TradingAccount;
use App\Domains\Challenge\ChallengeService;
use App\Domains\Risk\RiskEngine;
use Illuminate\Support\Carbon;

class TradeExecutionService
{
    public function openTrade(
        TradingAccount $account,
        string $symbol,
        string $side,
        float $lotSize,
        float $entryPrice,
        ?float $takeProfit = null,
        ?float $stopLoss = null
    ): Trade {
        return Trade::create([
            'trading_account_id' => $account->id,
            'symbol' => $symbol,
            'side' => $side,
            'lot_size' => $lotSize,
            'entry_price' => $entryPrice,
            'take_profit' => $takeProfit,
            'stop_loss' => $stopLoss,
            'closed' => false,
            'opened_at' => Carbon::now(),
        ]);
    }

    public function closeTrade(Trade $trade, float $exitPrice): void
    {
        if ($trade->closed) {
            return;
        }

        $profit = $this->calculateProfit($trade, $exitPrice);

        $trade->update([
            'exit_price' => $exitPrice,
            'profit' => $profit,
            'closed' => true,
            'closed_at' => Carbon::now(),
        ]);

        $this->applyProfit($trade->tradingAccount, $profit);
    }

    protected function calculateProfit(Trade $trade, float $exitPrice): float
    {
        $points = $trade->side === 'buy'
            ? ($exitPrice - $trade->entry_price)
            : ($trade->entry_price - $exitPrice);

        $multiplier = Trade::profitMultiplier($trade->symbol);

        return round($points * $trade->lot_size * $multiplier, 2);
    }

    protected function applyProfit(TradingAccount $account, float $profit): void
    {
        $account->increment('balance', $profit);
        $account->update(['equity' => $account->balance]);

        app(RiskEngine::class)->enforceAccount($account);

        if ($account->challenge) {
            app(ChallengeService::class)->evaluate($account->challenge);
        }
    }
}
