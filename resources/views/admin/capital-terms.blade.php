<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Capital Provider Terms</h2>
            <p class="text-sm text-gray-500">Manage the versioned terms shown to capital providers.</p>
        </div>
    </x-slot>

    <div class="p-6 max-w-5xl space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.capital-terms.update') }}" class="bg-white shadow rounded-xl p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700" for="version">Version</label>
                <input
                    id="version"
                    name="version"
                    type="text"
                    class="mt-1 block w-full rounded border-gray-300"
                    value="{{ old('version', $current?->version ?? now()->format('Y-m-d')) }}"
                    required
                />
                <p class="text-xs text-gray-500 mt-1">Use a clear version string (e.g., 2026-02-06).</p>
                @error('version')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="body">Terms Text</label>
                <textarea
                    id="body"
                    name="body"
                    rows="10"
                    class="mt-1 block w-full rounded border-gray-300"
                    required
                >{{ old('body', $current?->body ?? '') }}</textarea>
                @error('body')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">
                Publish Terms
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
                            <th class="text-left px-3 py-2">Version</th>
                            <th class="text-left px-3 py-2">Updated By</th>
                            <th class="text-left px-3 py-2">Updated At</th>
                            <th class="text-left px-3 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($history as $entry)
                            <tr class="border-t">
                                <td class="px-3 py-2">{{ $entry->id }}</td>
                                <td class="px-3 py-2">{{ $entry->version }}</td>
                                <td class="px-3 py-2">{{ $entry->updatedByUser?->email ?? 'System' }}</td>
                                <td class="px-3 py-2">{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-3 py-2">
                                    <form method="POST" action="{{ route('admin.capital-terms.revert', $entry) }}">
                                        @csrf
                                        <button class="px-3 py-1 bg-slate-900 text-white rounded text-xs" type="submit">Revert</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-4 text-gray-500" colspan="5">No history yet.</td>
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
