<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TraderDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tradeRange = (int) $request->query('trade_range', 30);
        if (!in_array($tradeRange, [7, 30, 90], true)) {
            $tradeRange = 30;
        }
        $mentorAccount = $request->query('mentor_account', 'all');

        $accounts = $user->tradingAccounts()
            ->with('challenge')
            ->orderByDesc('id')
            ->get();

        $challenges = $user->challenges()
            ->with('tradingAccount')
            ->orderByDesc('id')
            ->get();

        $accountIds = $accounts->pluck('id');

        $tradeSince = Carbon::now()->subDays($tradeRange);

        $recentTrades = $accountIds->isEmpty()
            ? collect()
            : Trade::query()
                ->whereIn('trading_account_id', $accountIds)
                ->where(function ($query) use ($tradeSince) {
                    $query->where('closed_at', '>=', $tradeSince)
                        ->orWhere(function ($query) use ($tradeSince) {
                            $query->whereNull('closed_at')
                                ->where('created_at', '>=', $tradeSince);
                        });
                })
                ->with('tradingAccount')
                ->orderByDesc('created_at')
                ->limit(20)
                ->get();

        $chartDays = 30;
        $chartStart = Carbon::now()->subDays($chartDays - 1)->startOfDay();
        $chartLabels = collect(range(0, $chartDays - 1))->map(function ($offset) use ($chartStart) {
            return $chartStart->copy()->addDays($offset)->format('M j');
        });

        $dailyPnl = collect();
        if ($accountIds->isNotEmpty()) {
            $closedTrades = Trade::query()
                ->whereIn('trading_account_id', $accountIds)
                ->where('closed', true)
                ->where('closed_at', '>=', $chartStart)
                ->get();

            $dailyPnl = $closedTrades->groupBy(function ($trade) {
                return optional($trade->closed_at)->format('Y-m-d');
            })->map(function ($trades) {
                return $trades->sum('profit');
            });
        }

        $dailyValues = collect(range(0, $chartDays - 1))->map(function ($offset) use ($chartStart, $dailyPnl) {
            $dateKey = $chartStart->copy()->addDays($offset)->format('Y-m-d');
            return (float) ($dailyPnl[$dateKey] ?? 0);
        });

        $cumulativeValues = collect();
        $running = 0.0;
        foreach ($dailyValues as $value) {
            $running += $value;
            $cumulativeValues->push($running);
        }

        $chartData = [
            'labels' => $chartLabels,
            'daily' => $dailyValues,
            'cumulative' => $cumulativeValues,
        ];

        $totals = [
            'balance' => $accounts->sum('balance'),
            'equity' => $accounts->sum('equity'),
        ];

        $mentor = $this->buildMentorDigestByAccount($accounts, $tradeRange, $mentorAccount);

        return view('dashboard', compact('accounts', 'challenges', 'recentTrades', 'totals', 'tradeRange', 'chartData', 'mentor', 'mentorAccount'));
    }

    protected function buildMentorDigestByAccount($accounts, int $tradeRange, string $mentorAccount): array
    {
        $riskLimitPct = 0.02;
        $since = now()->subDays($tradeRange);
        $aggregate = [
            'consistency' => 0,
            'stop_loss_rate' => 0,
            'within_risk' => 0,
            'total_trades' => 0,
            'streak' => 0,
            'strengths' => [],
            'tighten' => '',
            'next_focus' => '',
        ];

        $filteredAccounts = $accounts;
        if ($mentorAccount !== 'all') {
            $filteredAccounts = $accounts->where('id', (int) $mentorAccount);
        }

        foreach ($filteredAccounts as $account) {
            $closedTrades = $account->trades()
                ->where('closed', true)
                ->where('closed_at', '>=', $since)
                ->get();

            $total = $closedTrades->count();
            $withStop = 0;
            $withinRisk = 0;
            $perDay = [];

            $starting = (float) ($account->starting_balance ?? $account->challenge?->starting_balance ?? 0);
            $limit = $starting > 0 ? $starting * $riskLimitPct : 0;

            foreach ($closedTrades as $trade) {
                $hasStop = $trade->stop_loss !== null && $trade->entry_price !== null;
                if ($hasStop) {
                    $withStop++;
                }

                $riskDollar = null;
                if ($hasStop && $limit > 0) {
                    $points = abs($trade->entry_price - $trade->stop_loss);
                    $multiplier = \App\Models\Trade::profitMultiplier($trade->symbol);
                    $riskDollar = $points * $trade->lot_size * $multiplier;
                }

                $isWithin = $riskDollar !== null && $limit > 0 && $riskDollar <= $limit;
                if ($isWithin) {
                    $withinRisk++;
                }

                $dayKey = optional($trade->closed_at ?? $trade->created_at)->format('Y-m-d');
                if ($dayKey) {
                    $perDay[$dayKey][] = $isWithin;
                }
            }

            $consistencyScore = $total > 0 ? (int) round(($withinRisk / $total) * 100) : 0;
            $stopLossRate = $total > 0 ? (int) round(($withStop / $total) * 100) : 0;

            $streak = 0;
            for ($i = 0; $i < 7; $i++) {
                $day = now()->subDays($i)->format('Y-m-d');
                $flags = $perDay[$day] ?? null;
                if (!$flags || in_array(false, $flags, true)) {
                    break;
                }
                $streak++;
            }

            $strengths = [];
            if ($consistencyScore >= 80) {
                $strengths[] = 'Risk discipline is strong.';
            }
            if ($stopLossRate >= 80) {
                $strengths[] = 'You are using stop losses consistently.';
            }
            if ($streak >= 3) {
                $strengths[] = "Rule-compliant streak: {$streak} days.";
            }
            if (empty($strengths)) {
                $strengths[] = 'Keep sessions small and focused; the data will sharpen quickly.';
            }

            $tighten = 'Add a stop loss to every trade and cap risk at 2% of starting balance.';
            if ($stopLossRate >= 80 && $consistencyScore < 80) {
                $tighten = 'Reduce position size so each trade risks at most 2% of starting balance.';
            }
            if ($consistencyScore >= 80) {
                $tighten = 'Maintain your rules and reduce trade count on choppy days.';
            }

            $nextFocus = 'Plan the stop loss before entry and size to the 2% limit.';
            if ($consistencyScore >= 80) {
                $nextFocus = 'Aim for three rule‑perfect sessions this week.';
            }

            $aggregate['within_risk'] += $withinRisk;
            $aggregate['total_trades'] += $total;
            $aggregate['stop_loss_rate'] += $total > 0 ? ($stopLossRate * $total) : 0;

            if ($streak > $aggregate['streak']) {
                $aggregate['streak'] = $streak;
            }

            $aggregate['strengths'][] = [
                'consistency' => $consistencyScore,
                'stop_loss_rate' => $stopLossRate,
                'streak' => $streak,
            ];
        }

        $totalTrades = $aggregate['total_trades'];
        $aggregate['consistency'] = $totalTrades > 0 ? (int) round(($aggregate['within_risk'] / $totalTrades) * 100) : 0;
        $aggregate['stop_loss_rate'] = $totalTrades > 0 ? (int) round($aggregate['stop_loss_rate'] / $totalTrades) : 0;

        $strengths = [];
        if ($aggregate['consistency'] >= 80) {
            $strengths[] = 'Risk discipline is strong across accounts.';
        }
        if ($aggregate['stop_loss_rate'] >= 80) {
            $strengths[] = 'Stop‑loss usage is consistent.';
        }
        if ($aggregate['streak'] >= 3) {
            $strengths[] = "Rule‑compliant streak: {$aggregate['streak']} days.";
        }
        if (empty($strengths)) {
            $strengths[] = 'Keep sessions small and focused; the data will sharpen quickly.';
        }

        $tighten = 'Add a stop loss to every trade and cap risk at 2% of starting balance.';
        if ($aggregate['stop_loss_rate'] >= 80 && $aggregate['consistency'] < 80) {
            $tighten = 'Reduce position size so each trade risks at most 2% of starting balance.';
        }
        if ($aggregate['consistency'] >= 80) {
            $tighten = 'Maintain your rules and reduce trade count on choppy days.';
        }

        $nextFocus = 'Plan the stop loss before entry and size to the 2% limit.';
        if ($aggregate['consistency'] >= 80) {
            $nextFocus = 'Aim for three rule‑perfect sessions this week.';
        }

        return [
            'consistency' => $aggregate['consistency'],
            'stop_loss_rate' => $aggregate['stop_loss_rate'],
            'within_risk' => $aggregate['within_risk'],
            'total_trades' => $aggregate['total_trades'],
            'streak' => $aggregate['streak'],
            'strengths' => $strengths,
            'tighten' => $tighten,
            'next_focus' => $nextFocus,
        ];
    }
}
