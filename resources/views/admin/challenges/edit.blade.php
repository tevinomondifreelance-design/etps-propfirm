<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Challenge #{{ $challenge->id }}</h2>
    </x-slot>

    <div class="p-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded p-4 space-y-2 text-sm text-gray-700">
            <div><span class="font-semibold">User:</span> {{ $challenge->user?->email ?? 'N/A' }}</div>
            <div><span class="font-semibold">Account:</span> {{ $challenge->tradingAccount?->account_number ?? 'N/A' }}</div>
            <div><span class="font-semibold">Phase:</span> {{ $challenge->phase }}</div>
        </div>

        <form class="bg-white shadow rounded p-4 space-y-4" method="POST" action="{{ route('admin.challenges.update', $challenge) }}">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700" for="min_trades">Minimum Closed Trades</label>
                <input
                    id="min_trades"
                    name="min_trades"
                    type="number"
                    min="0"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('min_trades', $challenge->min_trades) }}"
                    required
                />
                @error('min_trades')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="trade_window_days">Trade Window (Days)</label>
                <input
                    id="trade_window_days"
                    name="trade_window_days"
                    type="number"
                    min="1"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('trade_window_days', $challenge->trade_window_days) }}"
                    required
                />
                @error('trade_window_days')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">Save</button>
                <a class="text-gray-600 hover:underline" href="{{ route('admin.challenges.index') }}">Back to list</a>
            </div>
        </form>
    </div>
</x-app-layout>
