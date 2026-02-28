@php
    $appName = config('app.name', 'ETPS Capital');
    $hasVite = file_exists(public_path('build/manifest.json'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $appName }}</title>
        @if ($hasVite)
            @vite(['resources/css/app.css'])
        @else
            <style>
                body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, sans-serif; background: #0f172a; color: #fff; }
                a { color: inherit; text-decoration: none; }
                .container { max-width: 960px; margin: 0 auto; padding: 24px; }
            </style>
        @endif
    </head>
    <body class="antialiased bg-slate-950 text-white">
        <div class="min-h-screen relative pointer-events-auto">
            <header class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between relative z-10 pointer-events-auto">
                <div class="flex items-center">
                    <x-brand-logo class="h-12 w-auto" />
                </div>
                <input id="nav-toggle" type="checkbox" class="peer hidden" />
                <label for="nav-toggle" class="md:hidden px-3 py-2 rounded-lg border border-white/20 text-sm">
                    Menu
                </label>
                <nav class="hidden md:flex items-center gap-3 text-sm">
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="#how">How It Works</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="#traders">For Traders</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="#capital">For Capital</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('stats') }}">Public Stats</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('payouts') }}">Payout Proofs</a>
                    <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('rankings') }}">Rankings</a>
                    @auth
                        <a class="px-4 py-2 rounded-full border border-white/20 hover:border-white/50" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="px-4 py-2 rounded-full bg-white text-slate-900 hover:bg-slate-100" href="{{ route('traderoom') }}">Trade Room</a>
                    @else
                        <a class="px-4 py-2 rounded-full bg-white text-slate-900 hover:bg-slate-100" href="{{ route('login') }}">Login</a>
                    @endauth
                </nav>
                <div class="md:hidden absolute right-6 top-16 bg-slate-900 border border-white/10 rounded-xl shadow-lg p-3 space-y-2 hidden peer-checked:block">
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="#how">How It Works</a>
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="#traders">For Traders</a>
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="#capital">For Capital</a>
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="{{ route('stats') }}">Public Stats</a>
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="{{ route('payouts') }}">Payout Proofs</a>
                    <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="{{ route('rankings') }}">Rankings</a>
                    @auth
                        <a class="block px-4 py-2 rounded-lg border border-white/20 hover:border-white/40 text-sm" href="{{ route('dashboard') }}">Dashboard</a>
                        <a class="block px-4 py-2 rounded-lg bg-white text-slate-900 text-sm" href="{{ route('traderoom') }}">Trade Room</a>
                    @else
                        <a class="block px-4 py-2 rounded-lg bg-white text-slate-900 text-sm" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </header>

            <main class="max-w-6xl mx-auto px-6 pb-20">
                <section class="pt-12 pb-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <div class="inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-cyan-300/10 px-3 py-1 text-xs uppercase tracking-[0.2em] text-cyan-200">
                            Rule-Based Execution
                        </div>
                        <h1 class="text-4xl md:text-5xl font-semibold leading-tight">
                            Where Proven Traders Meet Disciplined Capital
                        </h1>
                        <p class="text-lg text-slate-300">
                            ETPS Capital connects verified traders with capital under transparent, rule-based execution.
                        </p>
                        <p class="text-sm text-slate-400">
                            We mentor, fund, and empower traders to become consistently profitable through disciplined, rule‑based execution.
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a class="px-5 py-3 rounded-xl bg-cyan-400 text-slate-900 font-semibold hover:bg-cyan-300" href="{{ route('register') }}">
                                Get Evaluated
                            </a>
                            <a class="px-5 py-3 rounded-xl border border-white/20 text-white hover:border-white/50" href="{{ route('capital.apply') }}">
                                Allocate Capital
                            </a>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden border border-white/10">
                            <img src="/images/landing/hero.jpg" alt="Trading workspace" class="w-full h-64 object-cover" />
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                            <div class="text-xs uppercase tracking-widest text-slate-400">Trust Strip</div>
                            <div class="mt-4 space-y-2 text-sm text-slate-300">
                                <div>Performance-based evaluations</div>
                                <div>No pooled funds</div>
                                <div>Segregated broker accounts</div>
                                <div>Transparent risk rules</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="how" class="py-12 border-t border-white/10">
                    <div class="max-w-3xl">
                        <h2 class="text-2xl font-semibold">A Structured Path From Skill to Capital</h2>
                        <p class="text-slate-300 mt-2">
                            ETPS is designed for predictable, measurable outcomes with clear rules and oversight.
                        </p>
                    </div>
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                            <div class="text-xs uppercase tracking-widest text-slate-400">Step 1</div>
                            <h3 class="text-lg font-semibold mt-2">Trader Evaluation</h3>
                            <p class="text-sm text-slate-300 mt-2">Traders are assessed through objective performance metrics including drawdown control, consistency, and risk behavior.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                            <div class="text-xs uppercase tracking-widest text-slate-400">Step 2</div>
                            <h3 class="text-lg font-semibold mt-2">Verified Profiles</h3>
                            <p class="text-sm text-slate-300 mt-2">Traders earn an ETPS Performance Profile that reflects real trading behavior, not marketing claims.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                            <div class="text-xs uppercase tracking-widest text-slate-400">Step 3</div>
                            <h3 class="text-lg font-semibold mt-2">Capital Allocation</h3>
                            <p class="text-sm text-slate-300 mt-2">Capital providers select traders based on transparent rules and predefined risk parameters.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-5">
                            <div class="text-xs uppercase tracking-widest text-slate-400">Step 4</div>
                            <h3 class="text-lg font-semibold mt-2">Rule-Based Execution</h3>
                            <p class="text-sm text-slate-300 mt-2">Trading occurs in controlled broker environments with enforced limits and continuous monitoring.</p>
                        </div>
                    </div>
                    <div class="mt-6 text-sm text-slate-400">
                        No pooled capital. No discretionary trading. No guarantees.
                    </div>
                </section>

                <section id="traders" class="py-12 border-t border-white/10">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                        <div>
                            <h2 class="text-2xl font-semibold">For Traders Who Treat Trading as a Profession</h2>
                            <p class="text-slate-300 mt-2">ETPS is designed for disciplined traders seeking structured capital access without hype or shortcuts.</p>
                            <ul class="mt-4 space-y-2 text-sm text-slate-300">
                                <li>Objective evaluations</li>
                                <li>Clear, locked trading rules</li>
                                <li>Performance visibility</li>
                                <li>Scalable capital access</li>
                            </ul>
                            <a class="mt-6 inline-flex px-5 py-3 rounded-xl bg-cyan-400 text-slate-900 font-semibold hover:bg-cyan-300" href="{{ route('register') }}">
                                Start Your Evaluation
                            </a>
                        </div>
                        <div class="space-y-4">
                            <div class="rounded-2xl overflow-hidden border border-white/10">
                                <img src="/images/landing/trader.jpg" alt="Trader at desk" class="w-full h-64 object-cover" />
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                                <div class="text-xs uppercase tracking-widest text-slate-400">Trader Focus</div>
                                <p class="text-sm text-slate-300 mt-3">Show verifiable performance and earn access based on execution quality.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="capital" class="py-12 border-t border-white/10">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                        <div class="space-y-4">
                            <div class="rounded-2xl overflow-hidden border border-white/10">
                                <img src="/images/landing/capital.jpg" alt="Capital workspace" class="w-full h-64 object-cover" />
                            </div>
                            <div class="bg-white/5 border border-white/10 rounded-2xl p-6">
                                <div class="text-xs uppercase tracking-widest text-slate-400">Capital Focus</div>
                                <p class="text-sm text-slate-300 mt-3">Select traders by data, define constraints, and enforce execution policies.</p>
                            </div>
                        </div>
                        <div>
                            <h2 class="text-2xl font-semibold">For Capital Seeking Discipline, Not Noise</h2>
                            <p class="text-slate-300 mt-2">ETPS provides access to verified trading talent through transparent metrics and controlled execution environments.</p>
                            <ul class="mt-4 space-y-2 text-sm text-slate-300">
                                <li>Choose traders based on data</li>
                                <li>Define your own risk parameters</li>
                                <li>Capital remains segregated</li>
                                <li>Real-time performance visibility</li>
                            </ul>
                            <a class="mt-6 inline-flex px-5 py-3 rounded-xl border border-white/20 text-white hover:border-white/50" href="{{ route('capital.apply') }}">
                                Explore Capital Allocation
                            </a>
                        </div>
                    </div>
                </section>

                <section class="py-12 border-t border-white/10">
                    <div class="max-w-3xl">
                        <h2 class="text-2xl font-semibold">Built for Transparency</h2>
                        <div class="mt-4 space-y-3 text-sm text-slate-300">
                            <p>ETPS does not pool funds, manage external capital, or promise returns.</p>
                            <p>All trading activity occurs under predefined rules in segregated broker accounts.</p>
                            <p>Performance outcomes are variable and depend on market conditions and trader behavior.</p>
                        </div>
                    </div>
                </section>

                <section class="py-12 border-t border-white/10 text-center">
                    <div class="text-2xl md:text-3xl font-semibold text-slate-100">
                        Discipline earns access.<br />
                        Performance earns trust.<br />
                        Capital follows structure.
                    </div>
                </section>
            </main>

            <footer class="border-t border-white/10">
                <div class="max-w-6xl mx-auto px-6 py-8 text-sm text-slate-400 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>ETPS Capital · Elite Trading Performance Systems</div>
                    <div class="flex flex-wrap gap-4">
                        <span>Trader Evaluation Platform</span>
                        <span>Performance Analytics</span>
                        <span>Capital Allocation Infrastructure</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>


