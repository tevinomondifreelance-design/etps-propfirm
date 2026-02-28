<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Allocation Templates</h2>
            <p class="text-sm text-gray-500">Save reusable allocation rule sets.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('capital.templates.store') }}" class="bg-white shadow rounded-2xl p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-700" for="name">Template Name</label>
                    <input id="name" name="name" class="mt-1 w-full rounded border-gray-300" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="amount">Amount</label>
                    <input id="amount" name="amount" type="number" step="0.01" min="100" class="mt-1 w-full rounded border-gray-300" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="max_drawdown_pct">Max DD %</label>
                    <input id="max_drawdown_pct" name="max_drawdown_pct" type="number" step="0.1" min="1" max="100" class="mt-1 w-full rounded border-gray-300" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="daily_drawdown_pct">Daily DD %</label>
                    <input id="daily_drawdown_pct" name="daily_drawdown_pct" type="number" step="0.1" min="1" max="100" class="mt-1 w-full rounded border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="trader_split_pct">Trader Split %</label>
                    <input id="trader_split_pct" name="trader_split_pct" type="number" step="1" min="0" max="100" class="mt-1 w-full rounded border-gray-300" required />
                </div>
                <div>
                    <label class="block text-sm text-gray-700" for="allowed_instruments">Allowed Instruments</label>
                    <input id="allowed_instruments" name="allowed_instruments" class="mt-1 w-full rounded border-gray-300" />
                </div>
            </div>
            <div>
                <label class="block text-sm text-gray-700" for="stop_conditions">Stop Conditions</label>
                <input id="stop_conditions" name="stop_conditions" class="mt-1 w-full rounded border-gray-300" />
            </div>
            <div>
                <label class="block text-sm text-gray-700" for="notes">Notes</label>
                <input id="notes" name="notes" class="mt-1 w-full rounded border-gray-300" />
            </div>
            <button class="px-4 py-2 bg-slate-900 text-white rounded-lg" type="submit">Save Template</button>
        </form>

        <div class="bg-white shadow rounded-2xl overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="text-left px-4 py-2">Name</th>
                        <th class="text-left px-4 py-2">Amount</th>
                        <th class="text-left px-4 py-2">Max DD %</th>
                        <th class="text-left px-4 py-2">Daily DD %</th>
                        <th class="text-left px-4 py-2">Split</th>
                        <th class="text-left px-4 py-2">Rules</th>
                        <th class="text-left px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $template->name }}</td>
                            <td class="px-4 py-2">{{ number_format($template->amount, 2) }}</td>
                            <td class="px-4 py-2">{{ $template->max_drawdown_pct }}</td>
                            <td class="px-4 py-2">{{ $template->daily_drawdown_pct ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $template->trader_split_pct }}%</td>
                            <td class="px-4 py-2 text-xs text-slate-600">
                                <div>{{ $template->allowed_instruments ?? '-' }}</div>
                                <div>{{ $template->stop_conditions ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-2">
                                <form method="POST" action="{{ route('capital.templates.destroy', $template) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-rose-600 text-white rounded text-xs" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="7">No templates yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
