<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Challenges</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <div class="text-sm text-gray-600">
            Manage per-challenge trade rules.
        </div>

        <div class="bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="text-left px-4 py-2">ID</th>
                        <th class="text-left px-4 py-2">User</th>
                        <th class="text-left px-4 py-2">Account</th>
                        <th class="text-left px-4 py-2">Phase</th>
                        <th class="text-left px-4 py-2">Min Trades</th>
                        <th class="text-left px-4 py-2">Window (Days)</th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($challenges as $challenge)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $challenge->id }}</td>
                            <td class="px-4 py-2">{{ $challenge->user?->email ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $challenge->tradingAccount?->account_number ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $challenge->phase }}</td>
                            <td class="px-4 py-2">{{ $challenge->min_trades }}</td>
                            <td class="px-4 py-2">{{ $challenge->trade_window_days }}</td>
                            <td class="px-4 py-2">
                                @if (Auth::user()->isSuperAdmin())
                                    <a class="text-blue-600 hover:underline" href="{{ route('admin.challenges.edit', $challenge) }}">Edit</a>
                                @else
                                    <span class="text-xs text-gray-500">Read-only</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No challenges found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $challenges->links() }}
        </div>
    </div>
</x-app-layout>
