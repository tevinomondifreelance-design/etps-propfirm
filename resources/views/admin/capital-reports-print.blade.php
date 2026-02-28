<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Capital Reports (Print)</title>
        <style>
            body { font-family: Arial, sans-serif; color: #111; margin: 24px; }
            h1 { font-size: 18px; margin: 0 0 12px; }
            table { width: 100%; border-collapse: collapse; font-size: 12px; }
            th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
            th { background: #f3f4f6; }
            .muted { color: #6b7280; font-size: 11px; margin-bottom: 10px; }
        </style>
    </head>
    <body>
        <h1>Capital Daily Reports</h1>
        <div class="muted">Generated {{ now()->format('Y-m-d H:i') }} · Showing up to 500 records</div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Provider</th>
                    <th>Funded</th>
                    <th>Allocations</th>
                    <th>Balance</th>
                    <th>Equity</th>
                    <th>Breached</th>
                    <th>Trades</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $report)
                    <tr>
                        <td>{{ $report->report_date->format('Y-m-d') }}</td>
                        <td>{{ $report->capitalProvider?->email ?? '—' }}</td>
                        <td>{{ $report->summary['funded_accounts'] ?? 0 }}</td>
                        <td>{{ $report->summary['allocations'] ?? 0 }}</td>
                        <td>{{ number_format($report->summary['total_balance'] ?? 0, 2) }}</td>
                        <td>{{ number_format($report->summary['total_equity'] ?? 0, 2) }}</td>
                        <td>{{ $report->summary['breached_accounts'] ?? 0 }}</td>
                        <td>{{ $report->summary['trades_today'] ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
