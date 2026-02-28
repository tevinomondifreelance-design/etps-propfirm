<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Public Stats</h2>
            <p class="text-sm text-gray-500">Override public stats shown on the landing page and /stats.</p>
        </div>
    </x-slot>

    <div class="p-6 max-w-5xl space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.stats.update') }}" class="bg-white shadow rounded-xl p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700" for="pass_rate">Pass Rate (%)</label>
                <input
                    id="pass_rate"
                    name="pass_rate"
                    type="number"
                    step="0.1"
                    min="0"
                    max="100"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('pass_rate', $stats?->pass_rate) }}"
                />
                <p class="text-xs text-gray-500 mt-1">Leave empty to use live calculation.</p>
                @error('pass_rate')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="active_challenges">Active Challenges</label>
                <input
                    id="active_challenges"
                    name="active_challenges"
                    type="number"
                    min="0"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('active_challenges', $stats?->active_challenges) }}"
                />
                <p class="text-xs text-gray-500 mt-1">Leave empty to use live calculation.</p>
                @error('active_challenges')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="top_traders_text">Top 10 Traders (Anonymous)</label>
                <textarea
                    id="top_traders_text"
                    name="top_traders_text"
                    rows="8"
                    class="mt-1 block w-full rounded border-gray-300"
                    placeholder="Silent Fox | 1250.50&#10;Golden Wolf | 980.25"
                >{{ old('top_traders_text', collect($stats?->top_traders ?? [])->map(fn ($t) => $t['anon_id'].' | '.$t['profit'])->implode("\n")) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">One per line, format: Name | Profit. Leave empty to use live list.</p>
                @error('top_traders_text')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">
                Save Overrides
            </button>
        </form>

        <div class="bg-white shadow rounded-xl p-6">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">Version History</h3>
                <span class="text-xs text-gray-500">Most recent first</span>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-gray-500">
                        <tr>
                            <th class="text-left px-3 py-2">ID</th>
                            <th class="text-left px-3 py-2">Pass Rate</th>
                            <th class="text-left px-3 py-2">Active Challenges</th>
                            <th class="text-left px-3 py-2">Top Traders</th>
                            <th class="text-left px-3 py-2">Updated By</th>
                            <th class="text-left px-3 py-2">Updated At</th>
                            <th class="text-left px-3 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $entry)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $entry->id }}</td>
                                <td class="px-3 py-2">{{ $entry->pass_rate ?? '—' }}</td>
                                <td class="px-3 py-2">{{ $entry->active_challenges ?? '—' }}</td>
                                <td class="px-3 py-2">{{ is_array($entry->top_traders) ? count($entry->top_traders) : 0 }}</td>
                                <td class="px-3 py-2">{{ $entry->updatedByUser?->email ?? 'System' }}</td>
                                <td class="px-3 py-2">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-3 py-2">
                                    <form method="POST" action="{{ route('admin.stats.revert', $entry) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-slate-900 text-white rounded text-xs" type="submit">Revert</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-4 text-gray-500" colspan="7">No history yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $history->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
