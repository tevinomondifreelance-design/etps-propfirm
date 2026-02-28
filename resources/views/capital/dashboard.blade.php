<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Capital Provider Dashboard</h2>
            <p class="text-sm text-gray-500">Ranked traders, shortlists, and permissioned accounts.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif
        <div class="bg-slate-900 text-slate-100 border border-slate-800 px-4 py-3 rounded">
            <div class="text-sm font-semibold">Capital Provider Role</div>
            <div class="text-sm text-slate-200">
                You allocate capital into segregated trading accounts and select operators based on transparent metrics.
                You are not investing in ETPS, and ETPS does not pool or promise returns.
            </div>
            @if (!($termsAccepted ?? false))
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                    <span class="text-amber-200">Action required: accept the Capital Provider Terms to allocate capital.</span>
                    <a class="px-3 py-1.5 bg-amber-400 text-slate-900 rounded" href="{{ route('capital.terms') }}">
                        Review & Accept
                    </a>
                </div>
            @endif
            @if (!($terms ?? null))
                <div class="mt-3 text-sm text-amber-200">
                    Terms have not been published yet. Please contact ETPS Capital.
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow rounded-2xl p-5 border border-slate-700">
                <div class="text-xs uppercase tracking-widest text-slate-300">Shortlisting</div>
                <div class="text-lg font-semibold mt-2">Build your trader pool</div>
                <div class="text-sm text-slate-300 mt-3">
                    Use transparent metrics to curate a shortlist and issue permissioned funded accounts.
                </div>
            </div>
            <div class="bg-white shadow rounded-2xl p-5 border border-slate-100">
                <div class="text-xs uppercase tracking-widest text-slate-500">Risk Controls</div>
                <div class="text-lg font-semibold text-slate-800 mt-2">Define drawdown caps</div>
                <div class="text-sm text-slate-600 mt-3">
                    Each account sets max and daily drawdown limits tied to the allocated balance.
                </div>
            </div>
            <div class="bg-white shadow rounded-2xl p-5 border border-slate-100">
                <div class="text-xs uppercase tracking-widest text-slate-500">Daily Report</div>
                <div class="text-lg font-semibold text-slate-800 mt-2">Snapshot</div>
                <div class="text-sm text-slate-600 mt-3">
                    Funded: {{ $summary['funded_accounts'] ?? 0 }} · Allocations: {{ $summary['allocations'] ?? 0 }}
                </div>
                <div class="text-sm text-slate-600 mt-2">
                    Balance: {{ number_format($summary['total_balance'] ?? 0, 2) }} · Equity: {{ number_format($summary['total_equity'] ?? 0, 2) }}
                </div>
                <div class="text-xs text-slate-500 mt-2">
                    Breached: {{ $summary['breached_accounts'] ?? 0 }} · Email sent daily at 06:00
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('capital.dashboard') }}" class="bg-white shadow rounded-2xl border border-slate-100 p-4 text-sm flex flex-wrap gap-3 items-end">
            <div class="text-slate-600 font-semibold">Matching Preferences</div>
            <div>
                <label class="block text-xs text-slate-500">Max DD Limit</label>
                <input class="border rounded px-2 py-1 text-xs w-24" type="number" step="0.01" name="pref_max_drawdown" value="{{ $prefs['max_drawdown_limit'] ?? '' }}" placeholder="1000" />
            </div>
            <div>
                <label class="block text-xs text-slate-500">Min Consistency (%)</label>
                <input class="border rounded px-2 py-1 text-xs w-24" type="number" step="0.1" name="pref_min_consistency" value="{{ $prefs['min_consistency'] ?? '' }}" placeholder="55" />
            </div>
            <div>
                <label class="block text-xs text-slate-500">Min Win Rate (%)</label>
                <input class="border rounded px-2 py-1 text-xs w-24" type="number" step="0.1" name="pref_min_win_rate" value="{{ $prefs['min_win_rate'] ?? '' }}" placeholder="50" />
            </div>
            <div>
                <label class="block text-xs text-slate-500">Min Profit Factor</label>
                <input class="border rounded px-2 py-1 text-xs w-24" type="number" step="0.01" name="pref_min_profit_factor" value="{{ $prefs['min_profit_factor'] ?? '' }}" placeholder="1.2" />
            </div>
            <div>
                <label class="block text-xs text-slate-500">Min Match %</label>
                <input class="border rounded px-2 py-1 text-xs w-24" type="number" step="1" min="0" max="100" name="pref_min_match" value="{{ $prefs['min_match'] ?? '' }}" placeholder="60" />
            </div>
            <div>
                <label class="block text-xs text-slate-500">Sort</label>
                <select class="border rounded px-2 py-1 text-xs" name="sort">
                    <option value="match_desc" @selected(($prefs['sort'] ?? '') === 'match_desc')>Match (High → Low)</option>
                    <option value="match_asc" @selected(($prefs['sort'] ?? '') === 'match_asc')>Match (Low → High)</option>
                </select>
            </div>
            <button class="px-3 py-1.5 bg-slate-900 text-white rounded text-xs" type="submit">Apply</button>
            <a class="px-3 py-1.5 border rounded text-xs" href="{{ route('capital.dashboard') }}">Reset</a>
        </form>

        <div class="bg-white shadow rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Ranked Traders</div>
            <div class="text-xs text-slate-500">Metrics-driven discovery and funding.</div>
        </div>
        <div class="text-xs text-slate-500">Showing {{ $traders->count() }} traders</div>
    </div>
    <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="text-left px-4 py-2">Trader</th>
                        <th class="text-left px-4 py-2">Win Rate</th>
                        <th class="text-left px-4 py-2">Max DD</th>
                        <th class="text-left px-4 py-2">Consistency</th>
                        <th class="text-left px-4 py-2">Profit Factor</th>
                        <th class="text-left px-4 py-2">Score</th>
                        <th class="text-left px-4 py-2">Match</th>
                        <th class="text-left px-4 py-2">Shortlist</th>
                        <th class="text-left px-4 py-2">Fund Account</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($traders as $trader)
                        @php $metric = $trader->metric; @endphp
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-2">{{ $trader->name }}</td>
                            <td class="px-4 py-2">{{ $metric?->win_rate ?? 0 }}%</td>
                            <td class="px-4 py-2">{{ number_format($metric?->max_drawdown ?? 0, 2) }}</td>
                            <td class="px-4 py-2">{{ $metric?->consistency ?? 0 }}%</td>
                            <td class="px-4 py-2">{{ $metric?->profit_factor ?? 0 }}</td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full bg-slate-900 text-white text-xs">
                                    {{ $metric?->score ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs
                                    {{ ($matchScores[$trader->id] ?? 0) >= 70 ? 'bg-emerald-100 text-emerald-800' : (($matchScores[$trader->id] ?? 0) >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                    {{ $matchScores[$trader->id] ?? 0 }}%
                                </span>
                                <span class="ml-1 text-xs text-slate-500" title="{{ $matchExplanations[$trader->id] ?? 'No details available.' }}">
                                    i
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                @if (in_array($trader->id, $shortlisted))
                                    <form method="POST" action="{{ route('capital.unshortlist', $trader) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-gray-200 text-gray-800 rounded" type="submit">Remove</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('capital.shortlist', $trader) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-slate-900 text-white rounded" type="submit">Shortlist</button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('capital.allocate', $trader) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <select
                                        class="border rounded px-2 py-1 text-xs"
                                        name="template_id"
                                        onchange="this.form.querySelector('[name=amount]').value = this.options[this.selectedIndex]?.dataset?.amount || this.form.querySelector('[name=amount]').value;
                                            this.form.querySelector('[name=max_drawdown_pct]').value = this.options[this.selectedIndex]?.dataset?.maxdd || this.form.querySelector('[name=max_drawdown_pct]').value;
                                            this.form.querySelector('[name=daily_drawdown_pct]').value = this.options[this.selectedIndex]?.dataset?.dailydd || this.form.querySelector('[name=daily_drawdown_pct]').value;
                                            this.form.querySelector('[name=trader_split_pct]').value = this.options[this.selectedIndex]?.dataset?.split || this.form.querySelector('[name=trader_split_pct]').value;
                                            this.form.querySelector('[name=allowed_instruments]').value = this.options[this.selectedIndex]?.dataset?.instruments || this.form.querySelector('[name=allowed_instruments]').value;
                                            this.form.querySelector('[name=stop_conditions]').value = this.options[this.selectedIndex]?.dataset?.stops || this.form.querySelector('[name=stop_conditions]').value;">
                                        <option value="">Template</option>
                                        @foreach ($templates as $template)
                                            <option
                                                value="{{ $template->id }}"
                                                data-amount="{{ $template->amount }}"
                                                data-maxdd="{{ $template->max_drawdown_pct }}"
                                                data-dailydd="{{ $template->daily_drawdown_pct }}"
                                                data-split="{{ $template->trader_split_pct }}"
                                                data-instruments="{{ $template->allowed_instruments }}"
                                                data-stops="{{ $template->stop_conditions }}"
                                            >
                                                {{ $template->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input class="w-24 border rounded px-2 py-1 text-xs" type="number" step="0.01" min="100" name="amount" placeholder="Amount" required />
                                    <input class="w-16 border rounded px-2 py-1 text-xs" type="number" step="0.1" min="1" max="100" name="max_drawdown_pct" value="10" title="Max DD %" required />
                                    <input class="w-16 border rounded px-2 py-1 text-xs" type="number" step="0.1" min="1" max="100" name="daily_drawdown_pct" value="5" title="Daily DD %" />
                                    <input class="w-16 border rounded px-2 py-1 text-xs" type="number" step="1" min="0" max="100" name="trader_split_pct" value="80" title="Trader %" required />
                                    <input class="w-40 border rounded px-2 py-1 text-xs" type="text" name="allowed_instruments" placeholder="Instruments (e.g. FX, BTC)" />
                                    <input class="w-40 border rounded px-2 py-1 text-xs" type="text" name="stop_conditions" placeholder="Stop conditions (e.g. 3% DD)" />
                                    <button class="px-2 py-1 bg-emerald-600 text-white rounded text-xs" type="submit">Create</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="8">No traders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $traders->links() }}
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-5 py-3 border-b text-sm font-semibold text-slate-700">Permissioned Funded Accounts</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="text-left px-4 py-2">Account</th>
                            <th class="text-left px-4 py-2">Trader</th>
                            <th class="text-left px-4 py-2">Balance</th>
                            <th class="text-left px-4 py-2">Max DD</th>
                            <th class="text-left px-4 py-2">Daily DD</th>
                            <th class="text-left px-4 py-2">Status</th>
                            <th class="text-left px-4 py-2">Split</th>
                            <th class="text-left px-4 py-2">Rules</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fundedAccounts as $account)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-2">{{ $account->account_number }}</td>
                                <td class="px-4 py-2">{{ $account->user?->name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ number_format($account->balance, 2) }}</td>
                                <td class="px-4 py-2">{{ number_format($account->max_drawdown, 2) }}</td>
                                <td class="px-4 py-2">{{ $account->daily_drawdown !== null ? number_format($account->daily_drawdown, 2) : '-' }}</td>
                                <td class="px-4 py-2">{{ $account->status }}</td>
                                <td class="px-4 py-2">
                                    {{ $account->trader_split_pct ?? 0 }}% / {{ $account->provider_split_pct ?? 0 }}%
                                </td>
                                <td class="px-4 py-2 text-xs text-slate-600">
                                    <div>{{ $account->allowed_instruments ?? '-' }}</div>
                                    <div>{{ $account->stop_conditions ?? '-' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4 text-gray-500" colspan="8">No permissioned accounts yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-5 py-3 border-b text-sm font-semibold text-slate-700">Recent Allocations</div>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="text-left px-4 py-2">Trader</th>
                            <th class="text-left px-4 py-2">Amount</th>
                            <th class="text-left px-4 py-2">Max DD</th>
                            <th class="text-left px-4 py-2">Daily DD</th>
                            <th class="text-left px-4 py-2">Status</th>
                            <th class="text-left px-4 py-2">Account</th>
                            <th class="text-left px-4 py-2">Split</th>
                            <th class="text-left px-4 py-2">Rules</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($allocations as $allocation)
                            <tr class="border-t border-slate-100">
                                <td class="px-4 py-2">{{ $allocation->trader?->name ?? '-' }}</td>
                                <td class="px-4 py-2">{{ number_format($allocation->amount, 2) }}</td>
                                <td class="px-4 py-2">{{ number_format($allocation->max_drawdown, 2) }}</td>
                                <td class="px-4 py-2">{{ $allocation->daily_drawdown !== null ? number_format($allocation->daily_drawdown, 2) : '-' }}</td>
                                <td class="px-4 py-2">{{ $allocation->status }}</td>
                                <td class="px-4 py-2">{{ $allocation->tradingAccount?->account_number ?? '-' }}</td>
                                <td class="px-4 py-2">{{ $allocation->trader_split_pct }}% / {{ $allocation->provider_split_pct }}%</td>
                                <td class="px-4 py-2 text-xs text-slate-600">
                                    <div>{{ $allocation->allowed_instruments ?? '-' }}</div>
                                    <div>{{ $allocation->stop_conditions ?? '-' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-4 text-gray-500" colspan="8">No allocations recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white shadow rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-5 py-3 border-b text-sm font-semibold text-slate-700">Daily Report Archive (Last 7)</div>
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-700">
                    <tr>
                        <th class="text-left px-4 py-2">Date</th>
                        <th class="text-left px-4 py-2">Funded</th>
                        <th class="text-left px-4 py-2">Allocations</th>
                        <th class="text-left px-4 py-2">Balance</th>
                        <th class="text-left px-4 py-2">Equity</th>
                        <th class="text-left px-4 py-2">Breached</th>
                        <th class="text-left px-4 py-2">Trades</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reportHistory as $report)
                        <tr class="border-t border-slate-100">
                            <td class="px-4 py-2">{{ $report->report_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-2">{{ $report->summary['funded_accounts'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ $report->summary['allocations'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ number_format($report->summary['total_balance'] ?? 0, 2) }}</td>
                            <td class="px-4 py-2">{{ number_format($report->summary['total_equity'] ?? 0, 2) }}</td>
                            <td class="px-4 py-2">{{ $report->summary['breached_accounts'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ $report->summary['trades_today'] ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No reports yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
