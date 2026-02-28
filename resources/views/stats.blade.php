@php
    $appName = config('app.name', 'ETPS Capital');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $appName }} · Stats</title>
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
                    <a class="px-4 py-2 rounded-full bg-white text-slate-900 hover:bg-slate-100" href="{{ route('login') }}">Login</a>
                </div>
            </header>

            <main class="max-w-6xl mx-auto px-6 py-10 space-y-10">
                <div>
                    <h1 class="text-3xl font-semibold">Public Performance</h1>
                    <p class="text-slate-300 mt-2">Anonymous stats for the community.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                        <div class="text-xs uppercase text-slate-300">Pass Rate</div>
                        <div class="text-3xl font-semibold mt-3">{{ $passRate }}%</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                        <div class="text-xs uppercase text-slate-300">Active Challenges</div>
                        <div class="text-3xl font-semibold mt-3">{{ $activeChallenges }}</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                        <div class="text-xs uppercase text-slate-300">Top Traders</div>
                        <div class="text-3xl font-semibold mt-3">{{ $topTraders->count() }}</div>
                    </div>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                    <div class="text-lg font-semibold mb-4">Top 10 Traders (Anonymous)</div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-slate-300">
                                <tr>
                                    <th class="text-left px-3 py-2">Trader</th>
                                    <th class="text-left px-3 py-2">Total Profit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topTraders as $trader)
                                    <tr class="border-t border-white/10">
                                        <td class="px-3 py-2">{{ $trader['anon_id'] }}</td>
                                        <td class="px-3 py-2">{{ number_format($trader['profit'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-3 py-4 text-slate-400" colspan="2">No data yet.</td>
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

