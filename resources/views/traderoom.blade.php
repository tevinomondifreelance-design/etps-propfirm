<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Trade Room</h2>
            <p class="text-sm text-gray-500">Trade with simulated prices and real-time risk enforcement.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-slate-900 text-white shadow rounded" id="sim-terminal" data-account-id="{{ $accounts->first()?->id }}" data-low-usage="{{ $lowUsage ? '1' : '0' }}">
                <div class="px-4 py-3 border-b border-slate-800 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-semibold text-lg">Trading Terminal</h3>
                        <p class="text-sm text-slate-400">Live prices · 5s account sync · Market & Limit</p>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <div>Price: <span class="font-semibold" data-price>0.00000</span></div>
                        <div>Equity: <span class="font-semibold" data-equity>0.00</span></div>
                        <div>Balance: <span class="font-semibold" data-balance>0.00</span></div>
                        <div>Status: <span class="font-semibold" data-status>active</span></div>
                    </div>
                </div>

                                <div class="px-4 py-2 border-b border-slate-800 hidden" data-feed-status>
                    <div class="text-sm text-amber-200">Live feed unavailable. Showing cached prices.</div>
                    <div class="text-xs text-slate-400 mt-1" data-feed-debug>Feed status: unknown</div>
                </div>
<div class="p-4 hidden" data-terminal-empty>
                    <div class="bg-slate-950 border border-slate-800 rounded p-6 text-center text-slate-300 space-y-4">
                        <div>No trading accounts found. Create a challenge account to use the simulator.</div>
                        <form method="POST" action="{{ route('challenges.purchase') }}">
                            @csrf
                            <button class="px-4 py-2 rounded bg-cyan-400 text-slate-900 font-semibold hover:bg-cyan-300" type="submit">
                                Buy Challenge
                            </button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-4" data-terminal-body>
                    <div class="lg:col-span-2 space-y-4">
                        <div class="bg-slate-950 rounded border border-slate-800 p-3 space-y-2">
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-400">
                                <div class="flex items-center gap-2">
                                    <span>Timeframe</span>
                                    <select data-history-interval class="rounded bg-slate-900 border border-slate-700 text-white text-xs px-2 py-1">
                                    <option value="1min" selected>1m</option>
                                    <option value="5min">5m</option>
                                    <option value="15min">15m</option>
                                    <option value="1h">1h</option>
                                    <option value="4h">4h</option>
                                    <option value="1day">1d</option>
                                </select>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" data-draw-toggle class="px-2 py-1 rounded border border-slate-700 hover:border-slate-500">Draw Line</button>
                                    <button type="button" data-draw-clear class="px-2 py-1 rounded border border-slate-700 hover:border-slate-500">Clear</button>
                                    <button type="button" data-draw-edit class="px-2 py-1 rounded border border-slate-700 hover:border-slate-500">Edit Last</button>
                                    <button type="button" data-pan-toggle class="px-2 py-1 rounded border border-slate-700 hover:border-slate-500">Pan</button>
                                    <select data-draw-select class="px-2 py-1 rounded border border-slate-700 bg-slate-900 text-white">
                                        <option value="">Select line</option>
                                    </select>
                                    <input type="color" data-draw-color value="#60a5fa" class="h-8 w-8 rounded border border-slate-700 bg-slate-900" title="Line color" />
                                    <span class="text-slate-500" data-draw-status>Drawing off</span>
                                </div>
                            </div>
                            <div data-chart class="min-h-[320px]"></div>
                        </div>

                        <div class="bg-slate-950 rounded border border-slate-800">
                            <div class="px-3 py-2 border-b border-slate-800 font-semibold">Open Trades</div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="text-slate-400">
                                        <tr>
                                            <th class="text-left px-3 py-2">Symbol</th>
                                            <th class="text-left px-3 py-2">Side</th>
                                            <th class="text-left px-3 py-2">Entry</th>
                                            <th class="text-left px-3 py-2">TP</th>
                                            <th class="text-left px-3 py-2">SL</th>
                                            <th class="text-left px-3 py-2">Qty</th>
                                            <th class="text-left px-3 py-2">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody data-trades></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-slate-950 rounded border border-slate-800 p-4 space-y-3">
                            <div class="font-semibold">Order Ticket</div>
                            <form data-order-form class="space-y-3">
                                <div>
                                    <label class="text-xs text-slate-400">Symbol</label>
                                    <select data-symbol class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white">
                                        <optgroup label="Foreign Exchange (FX)">
                                            <option value="EURUSD">EURUSD</option>
                                            <option value="GBPUSD">GBPUSD</option>
                                            <option value="USDJPY">USDJPY</option>
                                            <option value="AUDUSD">AUDUSD</option>
                                            <option value="USDCAD">USDCAD</option>
                                            <option value="NZDUSD">NZDUSD</option>
                                            <option value="USDCHF">USDCHF</option>
                                            <option value="EURGBP">EURGBP</option>
                                            <option value="EURJPY">EURJPY</option>
                                            <option value="GBPJPY">GBPJPY</option>
                                            <option value="AUDJPY">AUDJPY</option>
                                            <option value="EURAUD">EURAUD</option>
                                        </optgroup>
                                        <optgroup label="Stocks (Equities)">
                                            <option value="AAPL">AAPL</option>
                                            <option value="MSFT">MSFT</option>
                                            <option value="TSLA">TSLA</option>
                                            <option value="AMZN">AMZN</option>
                                            <option value="NVDA">NVDA</option>
                                            <option value="GOOGL">GOOGL</option>
                                            <option value="META">META</option>
                                            <option value="NFLX">NFLX</option>
                                            <option value="AMD">AMD</option>
                                            <option value="INTC">INTC</option>
                                        </optgroup>
                                        <optgroup label="ETFs">
                                            <option value="SPY">SPY</option>
                                            <option value="QQQ">QQQ</option>
                                            <option value="IWM">IWM</option>
                                            <option value="GLD">GLD</option>
                                            <option value="TLT">TLT</option>
                                            <option value="DIA">DIA</option>
                                            <option value="XLK">XLK</option>
                                            <option value="XLF">XLF</option>
                                        </optgroup>
                                        <optgroup label="Commodities">
                                            <option value="XAUUSD">XAUUSD</option>
                                            <option value="XAGUSD">XAGUSD</option>
                                            <option value="WTI">WTI</option>
                                            <option value="BRENT">BRENT</option>
                                            <option value="NGAS">NGAS</option>
                                            <option value="COPPER">COPPER</option>
                                        </optgroup>
                                        <optgroup label="Futures">
                                            <option value="ES">ES</option>
                                            <option value="NQ">NQ</option>
                                            <option value="YM">YM</option>
                                            <option value="CL">CL</option>
                                            <option value="GC">GC</option>
                                            <option value="RTY">RTY</option>
                                        </optgroup>
                                        <optgroup label="Options">
                                            <option value="AAPL_OPT">AAPL_OPT</option>
                                            <option value="SPY_OPT">SPY_OPT</option>
                                            <option value="TSLA_OPT">TSLA_OPT</option>
                                            <option value="QQQ_OPT">QQQ_OPT</option>
                                        </optgroup>
                                        <optgroup label="Bonds">
                                            <option value="US10Y">US10Y</option>
                                            <option value="US30Y">US30Y</option>
                                            <option value="US2Y">US2Y</option>
                                            <option value="US5Y">US5Y</option>
                                        </optgroup>
                                        <optgroup label="Interest Rate Instruments">
                                            <option value="T-BILL">T-BILL</option>
                                            <option value="SOFR">SOFR</option>
                                            <option value="SWAP-5Y">SWAP-5Y</option>
                                            <option value="FEDFUNDS">FEDFUNDS</option>
                                        </optgroup>
                                        <optgroup label="Mutual Funds">
                                            <option value="VFINX">VFINX</option>
                                            <option value="VTSMX">VTSMX</option>
                                            <option value="FBGRX">FBGRX</option>
                                            <option value="SWPPX">SWPPX</option>
                                        </optgroup>
                                        <optgroup label="Cryptocurrencies">
                                            <option value="BTCUSD">BTCUSD</option>
                                            <option value="ETHUSD">ETHUSD</option>
                                            <option value="SOLUSD">SOLUSD</option>
                                            <option value="XRPUSD">XRPUSD</option>
                                            <option value="ADAUSD">ADAUSD</option>
                                            <option value="BNBUSD">BNBUSD</option>
                                            <option value="LTCUSD">LTCUSD</option>
                                        </optgroup>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs text-slate-400">Side</label>
                                    <select data-side class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white">
                                        <option value="buy">Buy</option>
                                        <option value="sell">Sell</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs text-slate-400">Order Type</label>
                                    <select data-order-type class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white">
                                        <option value="market">Market</option>
                                        <option value="limit">Limit</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs text-slate-400">Quantity (lots)</label>
                                    <input data-qty type="number" step="0.01" min="0.01" value="0.10" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                                </div>
                                <div class="space-y-1 hidden" data-limit-wrap>
                                    <label class="text-xs text-slate-400">Limit Price</label>
                                    <input data-limit type="number" step="0.00001" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                                </div>                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-xs text-slate-400">Take Profit</label>
                                        <input data-tp type="number" step="0.00001" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                                    </div>
                                    <div>
                                        <label class="text-xs text-slate-400">Stop Loss</label>
                                        <input data-sl type="number" step="0.00001" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                                    </div>
                                </div>
                                <button type="submit" data-order-submit class="w-full px-4 py-2 rounded bg-cyan-400 text-slate-900 font-semibold hover:bg-cyan-300">
                                    Place Order
                                </button>
                            </form>
                        </div>

                        <div class="bg-slate-950 rounded border border-slate-800">
                            <div class="px-3 py-2 border-b border-slate-800 font-semibold flex items-center justify-between">
                                <span>Pending Orders</span>
                                <button data-close-all class="text-xs px-2 py-1 rounded bg-red-600 text-white">Close All Trades</button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="text-slate-400">
                                        <tr>
                                            <th class="text-left px-3 py-2">Symbol</th>
                                            <th class="text-left px-3 py-2">Side</th>
                                            <th class="text-left px-3 py-2">Limit</th>
                                            <th class="text-left px-3 py-2">TP</th>
                                            <th class="text-left px-3 py-2">SL</th>
                                            <th class="text-left px-3 py-2">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody data-orders></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>















