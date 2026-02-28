@php
    $hasVite = file_exists(public_path('build/manifest.json'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Capital Provider Application</title>
        @if ($hasVite)
            @vite(['resources/css/app.css'])
        @endif
    </head>
    <body class="antialiased bg-slate-950 text-white">
        <div class="min-h-screen">
            <div class="max-w-3xl mx-auto px-6 py-10">
                <a class="text-sm text-slate-300 hover:text-white" href="/">Back to Home</a>

                <div class="mt-6 bg-white/5 border border-white/10 rounded-2xl p-6">
                    <div class="flex items-center gap-3">
                        <x-brand-icon class="h-10 w-10" />
                        <div>
                            <h1 class="text-2xl font-semibold">Capital Provider Application</h1>
                            <p class="text-sm text-slate-300">Apply to allocate capital through ETPS Capital.</p>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="mt-4 bg-emerald-500/10 border border-emerald-400/20 text-emerald-200 px-4 py-2 rounded">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('capital.apply.submit') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm text-slate-200" for="name">Full Name</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" required />
                            @error('name')
                                <div class="text-red-300 text-xs mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm text-slate-200" for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" required />
                            @error('email')
                                <div class="text-red-300 text-xs mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-slate-200" for="phone">Phone</label>
                                <input id="phone" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                            </div>
                            <div>
                                <label class="block text-sm text-slate-200" for="location">Location</label>
                                <input id="location" name="location" value="{{ old('location') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-slate-200" for="organization">Organization</label>
                                <input id="organization" name="organization" value="{{ old('organization') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                            </div>
                            <div>
                                <label class="block text-sm text-slate-200" for="website">Website</label>
                                <input id="website" name="website" value="{{ old('website') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" />
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-slate-200" for="allocation_range">Allocation Range</label>
                            <input id="allocation_range" name="allocation_range" value="{{ old('allocation_range') }}" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white" placeholder="$25k - $100k" />
                        </div>
                        <div>
                            <label class="block text-sm text-slate-200" for="experience">Experience & Allocation Intent</label>
                            <textarea id="experience" name="experience" rows="5" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white">{{ old('experience') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm text-slate-200" for="notes">Additional Notes</label>
                            <textarea id="notes" name="notes" rows="4" class="mt-1 w-full rounded bg-slate-900 border border-slate-700 text-white">{{ old('notes') }}</textarea>
                        </div>
                        <button class="px-5 py-2 bg-cyan-400 text-slate-900 font-semibold rounded-lg hover:bg-cyan-300" type="submit">
                            Submit Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
