<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl">Capital Daily Reports</h2>
            <p class="text-sm text-gray-500">Archive of daily summaries sent to capital providers.</p>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">
        <div class="flex flex-wrap items-center gap-3">
            <a class="px-3 py-2 bg-slate-900 text-white rounded text-xs" href="{{ route('admin.capital-reports.export') }}">Download CSV</a>
            <a class="px-3 py-2 border rounded text-xs" href="{{ route('admin.capital-reports.print') }}" target="_blank" rel="noopener">Print / PDF</a>
        </div>
        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-2">Date</th>
                        <th class="text-left px-4 py-2">Provider</th>
                        <th class="text-left px-4 py-2">Funded</th>
                        <th class="text-left px-4 py-2">Allocations</th>
                        <th class="text-left px-4 py-2">Balance</th>
                        <th class="text-left px-4 py-2">Equity</th>
                        <th class="text-left px-4 py-2">Breached</th>
                        <th class="text-left px-4 py-2">Trades</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr class="border-t">
                            <td class="px-4 py-2">{{ $report->report_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-2">{{ $report->capitalProvider?->email ?? '—' }}</td>
                            <td class="px-4 py-2">{{ $report->summary['funded_accounts'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ $report->summary['allocations'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ number_format($report->summary['total_balance'] ?? 0, 2) }}</td>
                            <td class="px-4 py-2">{{ number_format($report->summary['total_equity'] ?? 0, 2) }}</td>
                            <td class="px-4 py-2">{{ $report->summary['breached_accounts'] ?? 0 }}</td>
                            <td class="px-4 py-2">{{ $report->summary['trades_today'] ?? 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-4 text-gray-500" colspan="8">No reports yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $reports->links() }}
        </div>
    </div>
</x-app-layout>
