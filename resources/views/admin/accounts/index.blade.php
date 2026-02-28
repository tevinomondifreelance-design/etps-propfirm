<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Trading Accounts</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="text-sm text-gray-600">
            View all trading accounts and their status.
        </div>

        <form class="bg-white shadow rounded p-4 grid grid-cols-1 md:grid-cols-4 gap-4" method="GET" action="{{ route('admin.accounts.index') }}">
            <div>
                <label class="block text-sm font-medium text-gray-700" for="search">Search</label>
                <input
                    id="search"
                    name="search"
                    type="text"
                    class="mt-1 block w-full rounded border-gray-300"
                    placeholder="Email or account #"
                    value="{{ $filters['search'] ?? '' }}"
                />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="type">Type</label>
                <select id="type" name="type" class="mt-1 block w-full rounded border-gray-300">
                    <option value="">All</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="status">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded border-gray-300">
                    <option value="">All</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="is_live">Live</label>
                <select id="is_live" name="is_live" class="mt-1 block w-full rounded border-gray-300">
                    <option value="">All</option>
                    <option value="1" @selected(($filters['is_live'] ?? '') === '1')>Yes</option>
                    <option value="0" @selected(($filters['is_live'] ?? '') === '0')>No</option>
                </select>
            </div>

            <div class="md:col-span-4 flex items-center gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit">Apply Filters</button>
                <a class="text-gray-600 hover:underline" href="{{ route('admin.accounts.index') }}">Reset</a>
            </div>
        </form>

        <div class="bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="text-left px-4 py-2">ID</th>
                        <th class="text-left px-4 py-2">User</th>
                        <th class="text-left px-4 py-2">Account #</th>
                        <th class="text-left px-4 py-2">Type</th>
                        <th class="text-left px-4 py-2">Balance</th>
                        <th class="text-left px-4 py-2">Equity</th>
                        <th class="text-left px-4 py-2">Status</th>
                        <th class="text-left px-4 py-2">Live</th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($accounts as $account)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $account->id }}</td>
                            <td class="px-4 py-2">{{ $account->user?->email ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $account->account_number }}</td>
                            <td class="px-4 py-2">{{ $account->type }}</td>
                            <td class="px-4 py-2">{{ number_format($account->balance, 2) }}</td>
                            <td class="px-4 py-2">{{ number_format($account->equity, 2) }}</td>
                            <td class="px-4 py-2">{{ $account->status }}</td>
                            <td class="px-4 py-2">{{ $account->is_live ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-2">
                                @if (Auth::user()->isSuperAdmin())
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.accounts.update-status', $account) }}" onsubmit="return confirm('Mark account as PASSED?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="passed" />
                                            <button
                                                class="px-3 py-1 bg-green-600 text-white rounded"
                                                type="submit"
                                            >
                                                Pass
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.accounts.update-status', $account) }}" onsubmit="return confirm('Mark account as FAILED (breached)?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="breached" />
                                            <button
                                                class="px-3 py-1 bg-red-600 text-white rounded"
                                                type="submit"
                                            >
                                                Fail
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.accounts.update-status', $account) }}" onsubmit="return confirm('Disable this account?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="disabled" />
                                            <button
                                                class="px-3 py-1 bg-gray-700 text-white rounded"
                                                type="submit"
                                            >
                                                Disable
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-500">Read-only</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="9">No accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $accounts->links() }}
        </div>
    </div>

</x-app-layout>
