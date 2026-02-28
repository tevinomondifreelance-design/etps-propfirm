@php
    $appName = config('app.name', 'ETPS Capital');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $appName }} · Rankings</title>
        @vite(['resources/css/app.css'])
    </head>
    <body class="antialiased bg-slate-950 text-white">
        <div class="min-h-screen">
            <header class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
                <div class="flex items-center">
                    <x-brand-logo class="h-10 w-auto" />
                </div>
                <div class="flex items-center gap-3 text-sm">
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('stats') }}">Public Stats</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('payouts') }}">Payout Proofs</a>
                    <a class="px-4 py-2 rounded-full bg-white text-slate-900 hover:bg-slate-100" href="{{ route('login') }}">Login</a>
                </div>
            </header>

            <main class="max-w-6xl mx-auto px-6 py-10 space-y-10">
                <div>
                    <h1 class="text-3xl font-semibold">Trader Rankings</h1>
                    <p class="text-slate-300 mt-2">A transparent view of performance and consistency.</p>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                    <div class="flex flex-wrap items-center gap-3 text-sm text-slate-300">
                        <span>Top traders by latest performance snapshot.</span>
                        <span class="ml-auto">Metrics: Win rate · Max DD · Consistency · Profit Factor</span>
                    </div>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-slate-300">
                                <tr>
                                    <th class="text-left px-3 py-2">Trader</th>
                                    <th class="text-left px-3 py-2">Win Rate</th>
                                    <th class="text-left px-3 py-2">Max DD</th>
                                    <th class="text-left px-3 py-2">Consistency</th>
                                    <th class="text-left px-3 py-2">Profit Factor</th>
                                    <th class="text-left px-3 py-2">Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($traders as $trader)
                                    @php
                                        $metric = $trader->metric ?? null;
                                    @endphp
                                    <tr class="border-t border-white/10">
                                        <td class="px-3 py-2">{{ $trader->name }}</td>
                                        <td class="px-3 py-2">{{ $metric?->win_rate ?? 0 }}%</td>
                                        <td class="px-3 py-2">{{ number_format($metric?->max_drawdown ?? 0, 2) }}</td>
                                        <td class="px-3 py-2">{{ $metric?->consistency ?? 0 }}%</td>
                                        <td class="px-3 py-2">{{ $metric?->profit_factor ?? 0 }}</td>
                                        <td class="px-3 py-2">{{ $metric?->score ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-3 py-4 text-slate-400" colspan="6">No traders found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>

