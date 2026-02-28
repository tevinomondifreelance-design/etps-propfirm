<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Payouts</h2>
            <p class="text-sm text-gray-500">Create and publish payout proofs.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">Manage payout records.</div>
            <a class="px-4 py-2 bg-slate-900 text-white rounded" href="{{ route('admin.payouts.create') }}">Create Payout</a>
        </div>

        <div class="bg-white shadow rounded p-4">
            <div class="text-sm font-semibold text-gray-800">Bulk Import (CSV)</div>
            <div class="text-xs text-gray-500 mt-1">Columns: trader_name, amount, currency, status, paid_at, proof_url, notes, is_published</div>
            <form class="mt-3 flex flex-wrap items-center gap-3" method="POST" action="{{ route('admin.payouts.import') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="csv_file" accept=".csv,text/csv" class="text-sm" required />
                <button class="px-4 py-2 bg-blue-600 text-white rounded" type="submit" name="preview" value="1">Preview</button>
                <a class="px-4 py-2 border rounded" href="{{ route('admin.payouts.index', ['download' => 'template']) }}">Download Template</a>
            </form>
            @error('csv_file')
                <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
            @enderror
            @if (session('import_errors'))
                <div class="text-red-600 text-sm mt-2">
                    Skipped rows: {{ count(session('import_errors')) }}
                </div>
            @endif
        </div>

        <div class="bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="text-left px-4 py-2">ID</th>
                        <th class="text-left px-4 py-2">Trader</th>
                        <th class="text-left px-4 py-2">Amount</th>
                        <th class="text-left px-4 py-2">Status</th>
                        <th class="text-left px-4 py-2">Paid At</th>
                        <th class="text-left px-4 py-2">Published</th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payouts as $payout)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $payout->id }}</td>
                            <td class="px-4 py-2">{{ $payout->trader_name }}</td>
                            <td class="px-4 py-2">{{ $payout->currency }} {{ number_format($payout->amount, 2) }}</td>
                            <td class="px-4 py-2">{{ $payout->status }}</td>
                            <td class="px-4 py-2">{{ $payout->paid_at?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $payout->is_published ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-2">
                                <a class="text-blue-600 hover:underline" href="{{ route('admin.payouts.edit', $payout) }}">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No payouts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $payouts->links() }}
        </div>
    </div>
</x-app-layout>
