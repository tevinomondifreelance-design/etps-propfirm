<?php

namespace App\Domains\Trading;

use App\Models\Trade;
use App\Models\TraderMetric;
use App\Models\User;
use Illuminate\Support\Carbon;

class TraderMetricsService
{
    public function computeForUser(User $user): TraderMetric
    {
        $trades = Trade::query()
            ->whereHas('tradingAccount', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('closed', true)
            ->get();

        $total = $trades->count();
        $wins = $trades->where('profit', '>', 0)->count();
        $losses = $trades->where('profit', '<', 0)->count();
        $winRate = $total > 0 ? round(($wins / $total) * 100, 2) : 0;

        $grossProfit = $trades->where('profit', '>', 0)->sum('profit');
        $grossLoss = abs($trades->where('profit', '<', 0)->sum('profit'));
        $profitFactor = $grossLoss > 0 ? round($grossProfit / $grossLoss, 2) : ($grossProfit > 0 ? 99.99 : 0);

        $maxDrawdown = $this->estimateMaxDrawdown($user);
        $consistency = $this->estimateConsistency($trades);

        $score = $this->score($winRate, $profitFactor, $consistency, $maxDrawdown);

        return TraderMetric::updateOrCreate(
            ['user_id' => $user->id],
            [
                'win_rate' => $winRate,
                'max_drawdown' => $maxDrawdown,
                'consistency' => $consistency,
                'profit_factor' => $profitFactor,
                'score' => $score,
                'computed_at' => Carbon::now(),
            ]
        );
    }

    public function computeAll(): void
    {
        User::query()
            ->where('role', 'trader')
            ->chunkById(100, function ($users) {
                foreach ($users as $user) {
                    $this->computeForUser($user);
                }
            });
    }

    private function estimateMaxDrawdown(User $user): float
    {
        $accounts = $user->tradingAccounts()->get();
        $max = $accounts->max('max_drawdown') ?? 0;

        return round($max, 2);
    }

    private function estimateConsistency($trades): float
    {
        if ($trades->isEmpty()) {
            return 0;
        }

        $daily = $trades->groupBy(function ($trade) {
            return optional($trade->closed_at)->format('Y-m-d');
        })->map(function ($group) {
            return $group->sum('profit');
        });

        $positiveDays = $daily->where('>', 0)->count();
        $totalDays = $daily->count();

        return $totalDays > 0 ? round(($positiveDays / $totalDays) * 100, 2) : 0;
    }

    private function score(float $winRate, float $profitFactor, float $consistency, float $maxDrawdown): float
    {
        $pfScore = min($profitFactor, 5) * 10;
        $ddPenalty = min($maxDrawdown / 1000, 20);

        return round(($winRate * 0.4) + ($consistency * 0.3) + ($pfScore * 0.3) - $ddPenalty, 2);
    }
}
