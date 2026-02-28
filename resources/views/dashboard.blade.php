<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trader Dashboard</h2>
            <p class="text-sm text-gray-500">Your performance, challenges, and recent activity.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif
            <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded">
                <div class="text-sm font-semibold">Trader Role</div>
                <div class="text-sm">
                    You are evaluated by ETPS Capital and ranked by performance metrics. Traders do not access investor funds directly.
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                <div class="lg:col-span-2 bg-white shadow rounded-xl p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="text-xs uppercase text-gray-500">Performance</div>
                            <div class="text-2xl font-semibold text-gray-800">Account Snapshot</div>
                            <div class="text-sm text-gray-500 mt-1">Track balance, equity, and challenge activity.</div>
                        </div>
                        <form method="POST" action="{{ route('challenges.purchase') }}">
                            @csrf
                            <button class="px-5 py-3 rounded-lg bg-cyan-500 text-white font-semibold hover:bg-cyan-400" type="submit">
                                Buy Challenge
                            </button>
                        </form>
                    </div>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-slate-50 border border-slate-100 rounded-lg p-4">
                            <div class="text-xs uppercase text-gray-500">Total Balance</div>
                            <div class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ number_format($totals['balance'] ?? 0, 2) }}
                            </div>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-lg p-4">
                            <div class="text-xs uppercase text-gray-500">Total Equity</div>
                            <div class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ number_format($totals['equity'] ?? 0, 2) }}
                            </div>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 rounded-lg p-4">
                            <div class="text-xs uppercase text-gray-500">Active Challenges</div>
                            <div class="text-2xl font-semibold text-gray-800 mt-2">
                                {{ ($challenges ?? collect())->where('status', 'active')->count() }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="bg-white shadow rounded-xl p-6">
                        <div class="text-xs uppercase text-gray-500">Quick Links</div>
                        <div class="text-xl font-semibold text-gray-800 mt-2">Trade Room</div>
                        <p class="text-sm text-gray-500 mt-2">Launch the simulator and manage your orders.</p>
                        <a class="mt-4 inline-flex items-center px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" href="{{ route('traderoom') }}">
                            Enter Trade Room
                        </a>
                        <div class="mt-6 space-y-2 text-sm text-gray-600">
                            <div class="flex items-center justify-between">
                                <span>Open trades</span>
                                <span>{{ $recentTrades->where('closed', false)->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Recent trades</span>
                                <span>{{ $recentTrades->count() }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white shadow rounded-xl p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <div class="text-xs uppercase text-gray-500">Mentor Digest</div>
                                <div class="text-xl font-semibold text-gray-800 mt-2">Consistency Score</div>
                            </div>
                            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm">
                                <input type="hidden" name="trade_range" value="{{ $tradeRange }}">
                                <label for="mentor_account" class="text-gray-500">Scope</label>
                                <select id="mentor_account" name="mentor_account" class="rounded border-gray-300" onchange="this.form.submit()">
                                    <option value="all" @selected(($mentorAccount ?? 'all') === 'all')>All accounts</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}" @selected((string) ($mentorAccount ?? 'all') === (string) $account->id)>
                                            {{ $account->account_number }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                        <div class="mt-3 flex items-center gap-3">
                            <div class="text-3xl font-semibold text-slate-900">{{ $mentor['consistency'] ?? 0 }}%</div>
                            <div class="text-sm text-gray-500">
                                Within risk: {{ $mentor['within_risk'] ?? 0 }}/{{ $mentor['total_trades'] ?? 0 }} trades
                            </div>
                        </div>
                        <div class="mt-4 space-y-2 text-sm text-gray-600">
                            <div class="flex items-center justify-between">
                                <span>Stop‑loss usage</span>
                                <span>{{ $mentor['stop_loss_rate'] ?? 0 }}%</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Rule‑compliant streak</span>
                                <span>{{ $mentor['streak'] ?? 0 }} days</span>
                            </div>
                        </div>
                        <div class="mt-4 rounded-lg border border-slate-100 bg-slate-50 p-3 text-sm text-slate-700">
                            <div class="font-semibold text-slate-800">What you did well</div>
                            <ul class="mt-2 space-y-1">
                                @foreach (($mentor['strengths'] ?? []) as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-3 text-sm text-slate-700">
                            <div class="font-semibold text-slate-800">One rule to tighten</div>
                            <div class="mt-1">{{ $mentor['tighten'] ?? '' }}</div>
                        </div>
                        <div class="mt-3 text-sm text-slate-700">
                            <div class="font-semibold text-slate-800">Next session focus</div>
                            <div class="mt-1">{{ $mentor['next_focus'] ?? '' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow rounded">
                    <div class="px-4 py-3 border-b">
                        <h3 class="font-semibold text-gray-800">Your Challenges</h3>
                    </div>
                    <div class="p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-gray-600 bg-gray-50">
                                    <tr>
                                        <th class="text-left px-3 py-2">Phase</th>
                                        <th class="text-left px-3 py-2">Status</th>
                                        <th class="text-left px-3 py-2">Min Trades</th>
                                        <th class="text-left px-3 py-2">Window</th>
                                        <th class="text-left px-3 py-2">Account</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($challenges as $challenge)
                                        @php
                                            $equity = $challenge->tradingAccount?->equity ?? 0;
                                            $starting = $challenge->starting_balance ?? 0;
                                            $target = $challenge->profit_target ?? 0;
                                            $denominator = max(1, $target - $starting);
                                            $progressRaw = ($equity - $starting) / $denominator;
                                            $progress = max(0, min(1, $progressRaw));
                                        @endphp
                                        <tr class="border-t">
                                            <td class="px-3 py-2">{{ $challenge->phase }}</td>
                                            <td class="px-3 py-2">{{ $challenge->status }}</td>
                                            <td class="px-3 py-2">{{ $challenge->min_trades }}</td>
                                            <td class="px-3 py-2">{{ $challenge->trade_window_days }} days</td>
                                            <td class="px-3 py-2">{{ $challenge->tradingAccount?->account_number ?? 'N/A' }}</td>
                                        </tr>
                                        <tr class="border-b">
                                            <td class="px-3 pb-3 text-sm text-gray-600" colspan="5">
                                                <div class="flex items-center justify-between">
                                                    <span>Progress: {{ number_format($progress * 100, 1) }}%</span>
                                                    <span>Equity {{ number_format($equity, 2) }} / Target {{ number_format($target, 2) }}</span>
                                                </div>
                                                <div class="mt-2 h-2 bg-gray-100 rounded">
                                                    <div class="h-2 bg-blue-600 rounded" style="width: {{ $progress * 100 }}%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="px-3 py-4 text-gray-500" colspan="5">No challenges found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded">
                    <div class="px-4 py-3 border-b">
                        <h3 class="font-semibold text-gray-800">30-Day P/L</h3>
                    </div>
                    <div class="p-4">
                        @php
                            $daily = $chartData['daily'] ?? collect();
                            $cumulative = $chartData['cumulative'] ?? collect();

                            $cumMin = $cumulative->min() ?? 0;
                            $cumMax = $cumulative->max() ?? 0;
                            $cumRange = max(1, $cumMax - $cumMin);

                            $points = $cumulative->map(function ($value, $index) use ($cumulative, $cumMin, $cumRange) {
                                $x = $cumulative->count() > 1 ? ($index / ($cumulative->count() - 1)) * 100 : 0;
                                $y = 100 - ((($value - $cumMin) / $cumRange) * 100);
                                return $x . ',' . $y;
                            })->implode(' ');

                            $absMaxDaily = max(1, $daily->map(fn ($v) => abs($v))->max() ?? 1);
                            $totalPnL = $daily->sum();
                        @endphp

                        <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                            <span>Total P/L: {{ number_format($totalPnL, 2) }}</span>
                            <span>{{ $chartData['labels']->first() ?? '' }} - {{ $chartData['labels']->last() ?? '' }}</span>
                        </div>

                        <div class="bg-gray-50 rounded p-3">
                            <svg viewBox="0 0 100 100" class="w-full h-40">
                                @foreach ($daily as $index => $value)
                                    @php
                                        $x = $daily->count() > 0 ? ($index / $daily->count()) * 100 : 0;
                                        $width = $daily->count() > 0 ? 100 / $daily->count() : 100;
                                        $height = (abs($value) / $absMaxDaily) * 40;
                                        $y = $value >= 0 ? 60 - $height : 60;
                                        $fill = $value >= 0 ? '#16a34a' : '#dc2626';
                                    @endphp
                                    <rect x="{{ $x }}" y="{{ $y }}" width="{{ $width }}" height="{{ $height }}" fill="{{ $fill }}" opacity="0.7"></rect>
                                @endforeach

                                <line x1="0" y1="60" x2="100" y2="60" stroke="#d1d5db" stroke-width="0.5"></line>
                                <polyline
                                    fill="none"
                                    stroke="#2563eb"
                                    stroke-width="2"
                                    points="{{ $points }}"
                                />
                            </svg>
                            <div class="mt-2 flex items-center gap-4 text-xs text-gray-600">
                                <span class="flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 bg-green-600 rounded-sm"></span> Positive day
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 bg-red-600 rounded-sm"></span> Negative day
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="inline-block w-2 h-2 bg-blue-600 rounded-sm"></span> Cumulative P/L
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded">
                    <div class="px-4 py-3 border-b">
                        <h3 class="font-semibold text-gray-800">Your Accounts</h3>
                    </div>
                    <div class="p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-gray-600 bg-gray-50">
                                    <tr>
                                        <th class="text-left px-3 py-2">Account #</th>
                                        <th class="text-left px-3 py-2">Type</th>
                                        <th class="text-left px-3 py-2">Balance</th>
                                        <th class="text-left px-3 py-2">Equity</th>
                                        <th class="text-left px-3 py-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($accounts as $account)
                                        <tr class="border-t">
                                            <td class="px-3 py-2">{{ $account->account_number }}</td>
                                            <td class="px-3 py-2">{{ $account->type }}</td>
                                            <td class="px-3 py-2">{{ number_format($account->balance, 2) }}</td>
                                            <td class="px-3 py-2">{{ number_format($account->equity, 2) }}</td>
                                            <td class="px-3 py-2">{{ $account->status }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="px-3 py-4 text-gray-500" colspan="5">No accounts found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-white shadow rounded">
                <div class="px-4 py-3 border-b flex flex-wrap items-center justify-between gap-3">
                    <h3 class="font-semibold text-gray-800">Recent Trades</h3>
                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm">
                        <label for="trade_range" class="text-gray-600">Range</label>
                        <select
                            id="trade_range"
                            name="trade_range"
                            class="rounded border-gray-300"
                            onchange="this.form.submit()"
                        >
                            <option value="7" @selected($tradeRange === 7)>Last 7 days</option>
                            <option value="30" @selected($tradeRange === 30)>Last 30 days</option>
                            <option value="90" @selected($tradeRange === 90)>Last 90 days</option>
                        </select>
                    </form>
                </div>
                <div class="p-4">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-gray-600 bg-gray-50">
                                <tr>
                                    <th class="text-left px-3 py-2">Account</th>
                                    <th class="text-left px-3 py-2">Symbol</th>
                                    <th class="text-left px-3 py-2">Side</th>
                                    <th class="text-left px-3 py-2">Profit</th>
                                    <th class="text-left px-3 py-2">Closed</th>
                                    <th class="text-left px-3 py-2">Date</th>
                                </tr>
                            </thead>
                            <tbody data-recent-trades>
                                @forelse ($recentTrades as $trade)
                                    <tr class="border-t">
                                        <td class="px-3 py-2">{{ $trade->tradingAccount?->account_number ?? 'N/A' }}</td>
                                        <td class="px-3 py-2">{{ $trade->symbol }}</td>
                                        <td class="px-3 py-2">{{ $trade->side }}</td>
                                        <td class="px-3 py-2">{{ number_format($trade->profit, 2) }}</td>
                                        <td class="px-3 py-2">{{ $trade->closed ? 'Yes' : 'No' }}</td>
                                        <td class="px-3 py-2">{{ $trade->created_at?->format('Y-m-d') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-3 py-4 text-gray-500" colspan="6">No trades found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
