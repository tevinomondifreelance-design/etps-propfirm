<?php

namespace App\Domains\Challenge;

use App\Models\Challenge;
use App\Models\Certificate;
use App\Models\User;
use App\Domains\Trading\TradingAccountService;
use Illuminate\Support\Str;

class ChallengeService
{
    public function startPhaseOne(User $user): Challenge
    {
        $accountService = new TradingAccountService();

        $startingBalance = 10000;

        $account = $accountService->createChallengeAccount(
            user: $user,
            balance: $startingBalance,
            maxDrawdown: 1000,
            dailyDrawdown: 500,
            phase: 'challenge_phase_1'
        );

        return Challenge::create([
            'user_id' => $user->id,
            'trading_account_id' => $account->id,
            'phase' => 'phase_1',
            'status' => 'active',

            'starting_balance' => $startingBalance,
            'profit_target' => $startingBalance + 1000,
            'max_drawdown' => 1000,
            'daily_drawdown' => 500,
            'min_trading_days' => 5,
            'min_trades' => 3,
            'trade_window_days' => 30,
        ]);
    }

    public function evaluate(Challenge $challenge): void
    {
        if ($challenge->status !== 'active') {
            return;
        }

        $account = $challenge->tradingAccount;

        // ❌ Daily drawdown breach
        if ($account->equity < ($challenge->starting_balance - $challenge->daily_drawdown)) {
            $this->fail($challenge);
            return;
        }

        // ❌ Max drawdown breach
        if ($account->equity < ($challenge->starting_balance - $challenge->max_drawdown)) {
            $this->fail($challenge);
            return;
        }

        // ✅ Profit target hit
        if ($account->equity >= $challenge->profit_target) {
            $closedTrades = $account->closedTradesInLastDays($challenge->trade_window_days);
            if ($closedTrades < $challenge->min_trades) {
                return;
            }

            $this->pass($challenge);
        }
    }

    protected function fail(Challenge $challenge): void
    {
        $challenge->update(['status' => 'failed']);
        $challenge->tradingAccount->update([
            'status' => 'breached',
            'balance' => 0,
            'equity' => 0,
        ]);
    }

    protected function pass(Challenge $challenge): void
    {
        $challenge->update(['status' => 'passed']);
        $this->issueCertificate($challenge);

        if ($challenge->phase === 'phase_1') {
            $this->advanceToPhaseTwo($challenge);
        } elseif ($challenge->phase === 'phase_2') {
            $this->fundTrader($challenge);
        }
    }

    protected function issueCertificate(Challenge $challenge): void
    {
        Certificate::firstOrCreate(
            ['challenge_id' => $challenge->id, 'user_id' => $challenge->user_id],
            [
                'certificate_number' => $this->makeCertificateNumber($challenge),
                'issued_at' => now(),
                'signed_by_name' => $this->defaultSignatory('signed_by_name'),
                'signed_by_title' => $this->defaultSignatory('signed_by_title'),
            ]
        );
    }

    protected function makeCertificateNumber(Challenge $challenge): string
    {
        $date = now()->format('Ymd');
        return 'ETPS-' . $date . '-' . strtoupper(Str::random(6));
    }

    protected function defaultSignatory(string $key): ?string
    {
        return Certificate::query()
            ->whereNotNull($key)
            ->orderByDesc('issued_at')
            ->value($key);
    }

        protected function advanceToPhaseTwo(Challenge $challenge): void
    {
        $accountService = new TradingAccountService();

        $startingBalance = $challenge->tradingAccount->starting_balance;

        $newAccount = $accountService->createChallengeAccount(
            user: $challenge->user,
            balance: $startingBalance,
            maxDrawdown: 1000,
            dailyDrawdown: 500,
            phase: 'challenge_phase_2'
        );

        Challenge::create([
            'user_id' => $challenge->user_id,
            'trading_account_id' => $newAccount->id,
            'phase' => 'phase_2',
            'status' => 'active',

            'starting_balance' => $startingBalance,
            'profit_target' => $startingBalance + 500,
            'max_drawdown' => 1000,
            'daily_drawdown' => 500,
            'min_trading_days' => 5,
            'min_trades' => 5,
            'trade_window_days' => 30,
        ]);
    }

    protected function fundTrader(Challenge $challenge): void
    {
        $accountService = new TradingAccountService();

        $accountService->createChallengeAccount(
            user: $challenge->user,
            balance: 20000,
            maxDrawdown: 2000,
            dailyDrawdown: null,
            phase: 'funded'
        );
    }
}
