@php
    $appName = config('app.name', 'ETPS Capital');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $appName }} · Payouts</title>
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
                    <h1 class="text-3xl font-semibold">Payout Proofs</h1>
                    <p class="text-slate-300 mt-2">Verified payouts, published with anonymous trader IDs.</p>
                </div>

                <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-slate-300">
                                <tr>
                                    <th class="text-left px-3 py-2">Trader</th>
                                    <th class="text-left px-3 py-2">Amount</th>
                                    <th class="text-left px-3 py-2">Status</th>
                                    <th class="text-left px-3 py-2">Paid At</th>
                                    <th class="text-left px-3 py-2">Proof</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($payouts as $payout)
                                    <tr class="border-t border-white/10">
                                        <td class="px-3 py-2">{{ $payout->trader_name }}</td>
                                        <td class="px-3 py-2">{{ $payout->currency }} {{ number_format($payout->amount, 2) }}</td>
                                        <td class="px-3 py-2">{{ ucfirst($payout->status) }}</td>
                                        <td class="px-3 py-2">{{ $payout->paid_at?->format('Y-m-d') ?? '—' }}</td>
                                        <td class="px-3 py-2">
                                            @if ($payout->proof_url)
                                                <a class="underline hover:text-white" href="{{ $payout->proof_url }}" target="_blank" rel="noopener">View Proof</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="px-3 py-4 text-slate-400" colspan="5">No payouts published yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $payouts->links() }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>

