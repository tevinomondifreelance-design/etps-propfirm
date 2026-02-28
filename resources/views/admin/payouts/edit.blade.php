<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Edit Payout</h2>
            <p class="text-sm text-gray-500">Update payout details and publish proof.</p>
        </div>
    </x-slot>

    <div class="p-6 max-w-xl">
        <form class="bg-white shadow rounded p-4 space-y-4" method="POST" action="{{ route('admin.payouts.update', $payout) }}">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700" for="trader_name">Trader Name (Anonymous)</label>
                <input id="trader_name" name="trader_name" class="mt-1 block w-full rounded border-gray-300" required value="{{ old('trader_name', $payout->trader_name) }}" />
                @error('trader_name')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="amount">Amount</label>
                <input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full rounded border-gray-300" required value="{{ old('amount', $payout->amount) }}" />
                @error('amount')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="currency">Currency</label>
                <input id="currency" name="currency" class="mt-1 block w-full rounded border-gray-300" value="{{ old('currency', $payout->currency) }}" />
                @error('currency')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="status">Status</label>
                <select id="status" name="status" class="mt-1 block w-full rounded border-gray-300">
                    <option value="pending" @selected(old('status', $payout->status) === 'pending')>Pending</option>
                    <option value="paid" @selected(old('status', $payout->status) === 'paid')>Paid</option>
                    <option value="failed" @selected(old('status', $payout->status) === 'failed')>Failed</option>
                </select>
                @error('status')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="paid_at">Paid At</label>
                <input id="paid_at" name="paid_at" type="date" class="mt-1 block w-full rounded border-gray-300" value="{{ old('paid_at', optional($payout->paid_at)->format('Y-m-d')) }}" />
                @error('paid_at')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="proof_url">Proof URL</label>
                <input id="proof_url" name="proof_url" type="url" class="mt-1 block w-full rounded border-gray-300" value="{{ old('proof_url', $payout->proof_url) }}" />
                @error('proof_url')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700" for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded border-gray-300">{{ old('notes', $payout->notes) }}</textarea>
                @error('notes')
                    <div class="text-red-600 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input id="is_published" name="is_published" type="checkbox" value="1" class="rounded border-gray-300" @checked(old('is_published', $payout->is_published)) />
                <label class="text-sm text-gray-700" for="is_published">Publish proof publicly</label>
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-slate-900 text-white rounded" type="submit">Update Payout</button>
                <a class="text-gray-600 hover:underline" href="{{ route('admin.payouts.index') }}">Back</a>
            </div>
        </form>
    </div>
</x-app-layout>
