<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Payout Import Preview</h2>
            <p class="text-sm text-gray-500">Review rows before importing.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-4">
        @if (!empty($errors))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded">
                <div class="font-semibold">Validation issues</div>
                <ul class="list-disc pl-5 mt-2 text-sm">
                    @foreach ($errors as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-700">
                    <tr>
                        <th class="text-left px-4 py-2">Trader</th>
                        <th class="text-left px-4 py-2">Amount</th>
                        <th class="text-left px-4 py-2">Currency</th>
                        <th class="text-left px-4 py-2">Status</th>
                        <th class="text-left px-4 py-2">Paid At</th>
                        <th class="text-left px-4 py-2">Proof URL</th>
                        <th class="text-left px-4 py-2">Published</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($previewRows as $row)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $row['trader_name'] }}</td>
                            <td class="px-4 py-2">{{ number_format($row['amount'], 2) }}</td>
                            <td class="px-4 py-2">{{ $row['currency'] }}</td>
                            <td class="px-4 py-2">{{ $row['status'] }}</td>
                            <td class="px-4 py-2">{{ $row['paid_at'] ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $row['proof_url'] ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $row['is_published'] ? 'Yes' : 'No' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No valid rows to import.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.payouts.import') }}">
            @csrf
            <input type="hidden" name="confirm_import" value="1" />
            <button class="px-4 py-2 bg-slate-900 text-white rounded" type="submit">
                Confirm Import
            </button>
            <a class="ml-3 text-gray-600 hover:underline" href="{{ route('admin.payouts.index') }}">Cancel</a>
        </form>
    </div>
</x-app-layout>
