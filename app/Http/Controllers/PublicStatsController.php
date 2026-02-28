<?php

namespace App\Http\Controllers;

use App\Models\Challenge;
use App\Models\Trade;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PublicStatsController extends Controller
{
    public function show()
    {
        $manual = \App\Models\PublicStat::query()->latest()->first();

        $totalChallenges = Challenge::count();
        $passedChallenges = Challenge::where('status', 'passed')->count();
        $activeChallenges = Challenge::where('status', 'active')->count();

        $passRate = $totalChallenges > 0
            ? round(($passedChallenges / $totalChallenges) * 100, 1)
            : 0;

        $topTraders = Trade::query()
            ->select('trading_accounts.user_id', DB::raw('SUM(trades.profit) as total_profit'))
            ->join('trading_accounts', 'trades.trading_account_id', '=', 'trading_accounts.id')
            ->where('trades.closed', true)
            ->groupBy('trading_accounts.user_id')
            ->orderByDesc('total_profit')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                return [
                    'anon_id' => $this->anonId($row->user_id),
                    'profit' => (float) $row->total_profit,
                ];
            });

        if ($manual) {
            if ($manual->pass_rate !== null) {
                $passRate = (float) $manual->pass_rate;
            }
            if ($manual->active_challenges !== null) {
                $activeChallenges = (int) $manual->active_challenges;
            }
            if (!empty($manual->top_traders)) {
                $topTraders = collect($manual->top_traders);
            }
        }

        return view('stats', [
            'passRate' => $passRate,
            'activeChallenges' => $activeChallenges,
            'topTraders' => $topTraders,
        ]);
    }

    protected function anonId(int $userId): string
    {
        $adjectives = ['Silent', 'Crimson', 'Swift', 'Golden', 'Shadow', 'Lunar', 'Brave', 'Cobalt', 'Iron', 'Bright'];
        $animals = ['Fox', 'Wolf', 'Falcon', 'Otter', 'Lynx', 'Bear', 'Tiger', 'Raven', 'Eagle', 'Shark'];

        $adj = $adjectives[$userId % count($adjectives)];
        $animal = $animals[($userId * 7) % count($animals)];

        return "{$adj} {$animal}";
    }
}
