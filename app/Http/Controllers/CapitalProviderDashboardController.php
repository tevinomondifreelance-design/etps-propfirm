<?php

namespace App\Http\Controllers;

use App\Domains\Trading\TradingAccountService;
use App\Models\CapitalAllocation;
use App\Models\CapitalShortlist;
use App\Models\CapitalProviderTerm;
use App\Models\CapitalProviderTermsAcceptance;
use App\Models\CapitalAllocationTemplate;
use App\Models\TradingAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\CapitalProviderDailyReport;

class CapitalProviderDashboardController extends Controller
{
    private function currentTerms()
    {
        return CapitalProviderTerm::query()->latest()->first();
    }

    public function index(Request $request)
    {
        $provider = $request->user();

        $prefs = [
            'max_drawdown_limit' => $request->input('pref_max_drawdown'),
            'min_consistency' => $request->input('pref_min_consistency'),
            'min_win_rate' => $request->input('pref_min_win_rate'),
            'min_profit_factor' => $request->input('pref_min_profit_factor'),
            'min_match' => $request->input('pref_min_match'),
            'sort' => $request->input('sort', 'match_desc'),
        ];

        $tradersQuery = User::query()
            ->where('role', 'trader')
            ->with('metric')
            ->orderByDesc('id')
            ->get();

        $shortlisted = CapitalShortlist::query()
            ->where('capital_provider_id', $provider->id)
            ->pluck('trader_id')
            ->toArray();

        $fundedAccounts = TradingAccount::query()
            ->where('capital_provider_id', $provider->id)
            ->with('user')
            ->orderByDesc('id')
            ->get();

        $allocations = CapitalAllocation::query()
            ->where('capital_provider_id', $provider->id)
            ->with(['trader', 'tradingAccount'])
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $summary = [
            'funded_accounts' => $fundedAccounts->count(),
            'allocations' => CapitalAllocation::query()->where('capital_provider_id', $provider->id)->count(),
            'total_balance' => $fundedAccounts->sum('balance'),
            'total_equity' => $fundedAccounts->sum('equity'),
            'breached_accounts' => $fundedAccounts->whereIn('status', ['breached', 'failed'])->count(),
        ];

        $reportHistory = CapitalProviderDailyReport::query()
            ->where('capital_provider_id', $provider->id)
            ->orderByDesc('report_date')
            ->limit(7)
            ->get();

        $terms = $this->currentTerms();
        $termsAccepted = false;

        if ($terms) {
            $termsAccepted = CapitalProviderTermsAcceptance::query()
                ->where('capital_provider_id', $provider->id)
                ->where('version', $terms->version)
                ->exists();
        }

        $matchScores = [];
        $matchExplanations = [];
        foreach ($tradersQuery as $trader) {
            $matchScores[$trader->id] = $this->matchScore($trader->metric, $prefs);
            $matchExplanations[$trader->id] = $this->matchExplanation($trader->metric, $prefs);
        }

        $filtered = $tradersQuery;
        if ($prefs['min_match'] !== null && $prefs['min_match'] !== '') {
            $threshold = (int) $prefs['min_match'];
            $filtered = $filtered->filter(function ($trader) use ($matchScores, $threshold) {
                return ($matchScores[$trader->id] ?? 0) >= $threshold;
            });
        }

        if ($prefs['sort'] === 'match_asc' || $prefs['sort'] === 'match_desc') {
            $desc = $prefs['sort'] === 'match_desc';
            $filtered = $filtered->sortBy(function ($trader) use ($matchScores) {
                return $matchScores[$trader->id] ?? 0;
            }, SORT_REGULAR, $desc)->values();
        }

        $perPage = 20;
        $page = (int) $request->input('page', 1);
        $items = $filtered->forPage($page, $perPage)->values();

        $traders = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $templates = CapitalAllocationTemplate::query()
            ->where('capital_provider_id', $provider->id)
            ->orderByDesc('id')
            ->get();

        return view('capital.dashboard', compact('traders', 'shortlisted', 'fundedAccounts', 'allocations', 'termsAccepted', 'terms', 'prefs', 'matchScores', 'matchExplanations', 'summary', 'templates', 'reportHistory'));
    }

    public function shortlist(Request $request, User $trader)
    {
        $provider = $request->user();

        CapitalShortlist::firstOrCreate([
            'capital_provider_id' => $provider->id,
            'trader_id' => $trader->id,
        ]);

        return back()->with('status', 'Trader added to shortlist.');
    }

    public function unshortlist(Request $request, User $trader)
    {
        $provider = $request->user();

        CapitalShortlist::query()
            ->where('capital_provider_id', $provider->id)
            ->where('trader_id', $trader->id)
            ->delete();

        return back()->with('status', 'Trader removed from shortlist.');
    }

    public function allocate(Request $request, User $trader, TradingAccountService $accountService)
    {
        $terms = $this->currentTerms();
        $accepted = false;

        if ($terms) {
            $accepted = CapitalProviderTermsAcceptance::query()
                ->where('capital_provider_id', $request->user()->id)
                ->where('version', $terms->version)
                ->exists();
        }

        if (!$terms || !$accepted) {
            return redirect()
                ->route('capital.terms')
                ->with('status', 'Please accept the Capital Provider Terms before allocating capital.');
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:100'],
            'max_drawdown_pct' => ['required', 'numeric', 'min:1', 'max:100'],
            'daily_drawdown_pct' => ['nullable', 'numeric', 'min:1', 'max:100'],
            'trader_split_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'allowed_instruments' => ['nullable', 'string', 'max:2000'],
            'stop_conditions' => ['nullable', 'string', 'max:2000'],
        ]);

        $amount = (float) $validated['amount'];
        $maxDrawdown = round($amount * ((float) $validated['max_drawdown_pct'] / 100), 2);
        $dailyDrawdown = null;
        $traderSplitPct = (float) $validated['trader_split_pct'];
        $providerSplitPct = max(0, 100 - $traderSplitPct);

        if (isset($validated['daily_drawdown_pct'])) {
            $dailyDrawdown = round($amount * ((float) $validated['daily_drawdown_pct'] / 100), 2);
        }

        $accountService->createFundedAccount(
            $trader,
            $amount,
            $maxDrawdown,
            $dailyDrawdown,
            $request->user()->id,
            $traderSplitPct,
            $providerSplitPct,
            $validated['allowed_instruments'] ?? null,
            $validated['stop_conditions'] ?? null
        );

        $account = TradingAccount::query()
            ->where('user_id', $trader->id)
            ->where('capital_provider_id', $request->user()->id)
            ->where('type', 'funded')
            ->latest('id')
            ->first();

        CapitalAllocation::create([
            'capital_provider_id' => $request->user()->id,
            'trader_id' => $trader->id,
            'trading_account_id' => $account?->id,
            'amount' => $amount,
            'trader_split_pct' => $traderSplitPct,
            'provider_split_pct' => $providerSplitPct,
            'max_drawdown' => $maxDrawdown,
            'daily_drawdown' => $dailyDrawdown,
            'allowed_instruments' => $validated['allowed_instruments'] ?? null,
            'stop_conditions' => $validated['stop_conditions'] ?? null,
            'status' => 'allocated',
        ]);

        return back()->with('status', "Permissioned funded account created for {$trader->name}.");
    }

    public function terms()
    {
        $terms = $this->currentTerms();

        return view('capital.terms', ['terms' => $terms]);
    }

    public function acceptTerms(Request $request)
    {
        $provider = $request->user();

        $terms = $this->currentTerms();

        if (!$terms) {
            return redirect()
                ->route('capital.dashboard')
                ->with('status', 'Terms are not available yet. Please contact ETPS.');
        }

        CapitalProviderTermsAcceptance::firstOrCreate(
            ['capital_provider_id' => $provider->id, 'version' => $terms->version],
            [
                'accepted_at' => Carbon::now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );

        return redirect()
            ->route('capital.dashboard')
            ->with('status', 'Terms accepted. You can now allocate capital.');
    }

    private function matchScore($metric, array $prefs): int
    {
        if (!$metric) {
            return 0;
        }

        $score = 50;

        if ($prefs['max_drawdown_limit'] !== null && $prefs['max_drawdown_limit'] !== '') {
            $limit = (float) $prefs['max_drawdown_limit'];
            if ($metric->max_drawdown <= $limit) {
                $score += 20;
            } else {
                $score -= 15;
            }
        }

        if ($prefs['min_consistency'] !== null && $prefs['min_consistency'] !== '') {
            $min = (float) $prefs['min_consistency'];
            $score += $metric->consistency >= $min ? 10 : -10;
        }

        if ($prefs['min_win_rate'] !== null && $prefs['min_win_rate'] !== '') {
            $min = (float) $prefs['min_win_rate'];
            $score += $metric->win_rate >= $min ? 10 : -10;
        }

        if ($prefs['min_profit_factor'] !== null && $prefs['min_profit_factor'] !== '') {
            $min = (float) $prefs['min_profit_factor'];
            $score += $metric->profit_factor >= $min ? 10 : -10;
        }

        return max(0, min(100, $score));
    }

    private function matchExplanation($metric, array $prefs): string
    {
        if (!$metric) {
            return 'No metric data available yet.';
        }

        $reasons = [];
        $hasPrefs = false;

        if ($prefs['max_drawdown_limit'] !== null && $prefs['max_drawdown_limit'] !== '') {
            $hasPrefs = true;
            $limit = (float) $prefs['max_drawdown_limit'];
            if ($metric->max_drawdown > $limit) {
                $reasons[] = "Max drawdown {$metric->max_drawdown} exceeds limit {$limit}.";
            }
        }

        if ($prefs['min_consistency'] !== null && $prefs['min_consistency'] !== '') {
            $hasPrefs = true;
            $min = (float) $prefs['min_consistency'];
            if ($metric->consistency < $min) {
                $reasons[] = "Consistency {$metric->consistency}% below {$min}%.";
            }
        }

        if ($prefs['min_win_rate'] !== null && $prefs['min_win_rate'] !== '') {
            $hasPrefs = true;
            $min = (float) $prefs['min_win_rate'];
            if ($metric->win_rate < $min) {
                $reasons[] = "Win rate {$metric->win_rate}% below {$min}%.";
            }
        }

        if ($prefs['min_profit_factor'] !== null && $prefs['min_profit_factor'] !== '') {
            $hasPrefs = true;
            $min = (float) $prefs['min_profit_factor'];
            if ($metric->profit_factor < $min) {
                $reasons[] = "Profit factor {$metric->profit_factor} below {$min}.";
            }
        }

        if (!$hasPrefs) {
            return 'No matching preferences set.';
        }

        if (empty($reasons)) {
            return 'Meets all matching preferences.';
        }

        return implode(' ', $reasons);
    }
}
