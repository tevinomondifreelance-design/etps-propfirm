<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Market Symbols</h2>
            <p class="text-sm text-gray-500">Map internal symbols to Twelve Data symbols.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-xl p-6 space-y-3">
            <div class="text-sm font-semibold text-gray-700">Symbol Lookup (Twelve Data)</div>
            <div class="flex flex-wrap items-center gap-3">
                <input id="symbolSearch" class="border rounded px-3 py-2 text-sm" placeholder="Search symbol e.g. EUR/USD, AAPL" />
                <button id="symbolSearchBtn" class="px-3 py-2 bg-slate-900 text-white rounded text-sm" type="button">Search</button>
                <button id="symbolCheckBtn" class="px-3 py-2 border rounded text-sm" type="button">Health Check</button>
            </div>
            <div id="symbolSearchResults" class="text-sm text-gray-600"></div>
        </div>

        <form method="POST" action="{{ route('admin.market-settings.update') }}" class="bg-white shadow rounded-xl p-6 space-y-4">
            @csrf
            <div class="text-sm font-semibold text-gray-700">Market Data Settings</div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="flex items-center gap-2 mt-2">
                    <input id="low_usage" name="low_usage" type="checkbox" value="1" @checked(($settings['low_usage'] ?? 'false') === 'true') />
                    <label class="text-sm text-gray-700" for="low_usage">Low-Usage Mode</label>
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="cache_seconds">Default Cache (sec)</label>
                    <input id="cache_seconds" name="cache_seconds" type="number" min="1" max="300" class="mt-1 w-full rounded border-gray-300"
                        value="{{ $settings['cache_seconds'] ?? config('marketdata.cache_seconds') }}" />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="low_usage_cache_seconds">Low-Usage Cache (sec)</label>
                    <input id="low_usage_cache_seconds" name="low_usage_cache_seconds" type="number" min="5" max="600" class="mt-1 w-full rounded border-gray-300"
                        value="{{ $settings['low_usage_cache_seconds'] ?? config('marketdata.low_usage_cache_seconds') }}" />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="regime">Market Regime (Sim)</label>
                    <select id="regime" name="regime" class="mt-1 w-full rounded border-gray-300">
                        @php
                            $currentRegime = $settings['regime'] ?? config('marketdata.regime', 'sideways');
                        @endphp
                        <option value="sideways" @selected($currentRegime === 'sideways')>Sideways</option>
                        <option value="bull" @selected($currentRegime === 'bull')>Bull</option>
                        <option value="bear" @selected($currentRegime === 'bear')>Bear</option>
                    </select>
                </div>
            </div>
            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">Save Settings</button>
        </form>

        <div class="bg-white shadow rounded-xl p-6">
            <div class="text-sm font-semibold text-gray-700">API Usage (Twelve Data)</div>
            <div class="mt-2 text-sm text-gray-600">
                Today: {{ $usageToday?->requests ?? 0 }} requests
                @if ($usageToday?->last_hit_at)
                    · Last hit {{ $usageToday->last_hit_at->format('H:i') }}
                @endif
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-gray-500">
                        <tr>
                            <th class="text-left px-3 py-2">Date</th>
                            <th class="text-left px-3 py-2">Requests</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usageHistory as $entry)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $entry->usage_date->format('Y-m-d') }}</td>
                                <td class="px-3 py-2">{{ $entry->requests }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-4 text-gray-500" colspan="2">No usage data yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.market-symbols.store') }}" class="bg-white shadow rounded-xl p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-700" for="internal_symbol">Internal Symbol</label>
                    <input id="internal_symbol" name="internal_symbol" class="mt-1 w-full rounded border-gray-300" placeholder="EURUSD" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="provider_symbol">Provider Symbol</label>
                    <input id="provider_symbol" name="provider_symbol" class="mt-1 w-full rounded border-gray-300" placeholder="EUR/USD" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="asset_class">Asset Class</label>
                    <input id="asset_class" name="asset_class" class="mt-1 w-full rounded border-gray-300" placeholder="FX / Crypto / Index" />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="cache_seconds">Cache TTL (sec)</label>
                    <input id="cache_seconds" name="cache_seconds" type="number" min="1" max="300" class="mt-1 w-full rounded border-gray-300" placeholder="5" />
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input id="is_active" name="is_active" type="checkbox" value="1" checked />
                    <label class="text-sm text-gray-700" for="is_active">Active</label>
                </div>
            </div>
            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">Add Symbol</button>
        </form>

        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-2">Internal</th>
                        <th class="text-left px-4 py-2">Provider</th>
                        <th class="text-left px-4 py-2">Asset Class</th>
                        <th class="text-left px-4 py-2">Active</th>
                        <th class="text-left px-4 py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($symbols as $symbol)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $symbol->internal_symbol }}</td>
                            <td class="px-4 py-2">{{ $symbol->provider_symbol }}</td>
                            <td class="px-4 py-2">{{ $symbol->asset_class ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $symbol->is_active ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('admin.market-symbols.update', $symbol) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input class="border rounded px-2 py-1 text-xs w-32" name="provider_symbol" value="{{ $symbol->provider_symbol }}" />
                                    <input class="border rounded px-2 py-1 text-xs w-24" name="asset_class" value="{{ $symbol->asset_class }}" />
                                    <input class="border rounded px-2 py-1 text-xs w-20" name="cache_seconds" value="{{ $symbol->cache_seconds }}" placeholder="TTL" />
                                    <label class="text-xs flex items-center gap-1">
                                        <input type="checkbox" name="is_active" value="1" @checked($symbol->is_active) />
                                        Active
                                    </label>
                                    <button class="px-2 py-1 border rounded text-xs" type="button" data-health="{{ $symbol->internal_symbol }}">Check</button>
                                    <button class="px-2 py-1 bg-blue-600 text-white rounded text-xs" type="submit">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="5">No symbols yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $symbols->links() }}
        </div>
    </div>

    <script>
        const searchBtn = document.getElementById('symbolSearchBtn');
        const searchInput = document.getElementById('symbolSearch');
        const checkBtn = document.getElementById('symbolCheckBtn');
        const resultsEl = document.getElementById('symbolSearchResults');

        function renderResults(items) {
            if (!items.length) {
                resultsEl.textContent = 'No results found.';
                return;
            }
            resultsEl.innerHTML = items.map((item) => {
                const label = `${item.symbol} · ${item.name || 'Unknown'} · ${item.exchange || '—'} · ${item.type || '—'}`;
                return `<div class="py-1">
                    <button type="button" class="text-left text-blue-600 hover:underline" data-symbol="${item.symbol}">
                        ${label}
                    </button>
                </div>`;
            }).join('');
        }

        searchBtn?.addEventListener('click', async () => {
            const q = searchInput.value.trim();
            if (q.length < 2) {
                resultsEl.textContent = 'Enter at least 2 characters.';
                return;
            }
            resultsEl.textContent = 'Searching...';
            const response = await fetch(`{{ route('admin.market-symbols.search') }}?q=${encodeURIComponent(q)}`);
            const data = await response.json();
            renderResults(data.results || []);
        });

        checkBtn?.addEventListener('click', async () => {
            const symbol = searchInput.value.trim();
            if (!symbol) {
                resultsEl.textContent = 'Enter a symbol to check.';
                return;
            }
            resultsEl.textContent = 'Checking...';
            const response = await fetch(`{{ route('admin.market-symbols.check') }}?symbol=${encodeURIComponent(symbol)}`);
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                resultsEl.textContent = 'Unavailable or invalid symbol.';
                return;
            }
            resultsEl.textContent = `${data.symbol}: ${Number(data.price).toFixed(5)} @ ${data.ts}`;
        });

        resultsEl?.addEventListener('click', (event) => {
            const btn = event.target.closest('button[data-symbol]');
            if (!btn) return;
            const providerInput = document.getElementById('provider_symbol');
            if (providerInput) {
                providerInput.value = btn.dataset.symbol;
                providerInput.focus();
            }
        });

        document.addEventListener('click', async (event) => {
            const btn = event.target.closest('button[data-health]');
            if (!btn) return;
            resultsEl.textContent = 'Checking...';
            const symbol = btn.dataset.health;
            const response = await fetch(`{{ route('admin.market-symbols.check') }}?symbol=${encodeURIComponent(symbol)}`);
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                resultsEl.textContent = `Unavailable for ${symbol}`;
                return;
            }
            resultsEl.textContent = `${data.symbol}: ${Number(data.price).toFixed(5)} @ ${data.ts}`;
        });
    </script>
</x-app-layout>
