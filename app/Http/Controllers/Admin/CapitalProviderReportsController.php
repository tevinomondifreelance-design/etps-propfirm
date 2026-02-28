<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapitalProviderDailyReport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CapitalProviderReportsController extends Controller
{
    public function index(Request $request)
    {
        $reports = CapitalProviderDailyReport::query()
            ->with('capitalProvider')
            ->orderByDesc('report_date')
            ->paginate(25);

        return view('admin.capital-reports', compact('reports'));
    }

    public function exportCsv(): StreamedResponse
    {
        $reports = CapitalProviderDailyReport::query()
            ->with('capitalProvider')
            ->orderByDesc('report_date')
            ->get();

        $filename = 'capital-reports-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($reports) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'date',
                'provider_email',
                'funded_accounts',
                'allocations',
                'total_balance',
                'total_equity',
                'breached_accounts',
                'trades_today',
            ]);

            foreach ($reports as $report) {
                fputcsv($handle, [
                    $report->report_date?->format('Y-m-d'),
                    $report->capitalProvider?->email ?? '',
                    $report->summary['funded_accounts'] ?? 0,
                    $report->summary['allocations'] ?? 0,
                    $report->summary['total_balance'] ?? 0,
                    $report->summary['total_equity'] ?? 0,
                    $report->summary['breached_accounts'] ?? 0,
                    $report->summary['trades_today'] ?? 0,
                ]);
            }

            fclose($handle);
        }, $filename);
    }

    public function printView()
    {
        $reports = CapitalProviderDailyReport::query()
            ->with('capitalProvider')
            ->orderByDesc('report_date')
            ->limit(500)
            ->get();

        return view('admin.capital-reports-print', compact('reports'));
    }
}
