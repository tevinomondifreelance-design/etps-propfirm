<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    private const IMPORT_COLUMNS = [
        'trader_name',
        'amount',
        'currency',
        'status',
        'paid_at',
        'proof_url',
        'notes',
        'is_published',
    ];

    public function index()
    {
        if (request('download') === 'template') {
            $headers = ['Content-Type' => 'text/csv'];
            $filename = 'payouts_template.csv';
            $content = implode(',', self::IMPORT_COLUMNS)."\n";

            return response($content, 200, array_merge($headers, [
                'Content-Disposition' => "attachment; filename={$filename}",
            ]));
        }

        $payouts = Payout::query()
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.payouts.index', compact('payouts'));
    }

    public function create()
    {
        return view('admin.payouts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'trader_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:pending,paid,failed'],
            'paid_at' => ['nullable', 'date'],
            'proof_url' => ['nullable', 'url'],
            'notes' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        Payout::create($validated);

        return redirect()
            ->route('admin.payouts.index')
            ->with('status', 'Payout created.');
    }

    public function edit(Payout $payout)
    {
        return view('admin.payouts.edit', compact('payout'));
    }

    public function update(Request $request, Payout $payout)
    {
        $validated = $request->validate([
            'trader_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'status' => ['required', 'in:pending,paid,failed'],
            'paid_at' => ['nullable', 'date'],
            'proof_url' => ['nullable', 'url'],
            'notes' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        $payout->update($validated);

        return redirect()
            ->route('admin.payouts.index')
            ->with('status', 'Payout updated.');
    }

    public function import(Request $request)
    {
        if ($request->boolean('confirm_import')) {
            $previewRows = $request->session()->get('payout_import_preview', []);
            if (empty($previewRows)) {
                return redirect()
                    ->route('admin.payouts.index')
                    ->with('status', 'No preview data found. Please upload CSV again.');
            }

            foreach ($previewRows as $row) {
                Payout::create($row);
            }

            $request->session()->forget('payout_import_preview');

            return redirect()
                ->route('admin.payouts.index')
                ->with('status', "Imported ".count($previewRows)." payouts.");
        }

        $validated = $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $path = $validated['csv_file']->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (!$lines) {
            return redirect()
                ->route('admin.payouts.index')
                ->with('status', 'CSV file is empty.');
        }

        $header = str_getcsv($lines[0]);
        $hasHeader = $this->isHeaderRow($header);
        $rows = $hasHeader ? array_slice($lines, 1) : $lines;

        $preview = $request->boolean('preview');
        $previewRows = [];
        $errors = [];
        $created = 0;
        foreach ($rows as $index => $line) {
            $row = str_getcsv($line);
            $data = $this->mapRow($row, $hasHeader ? $header : null);
            if (!$data) {
                $errors[] = "Row ".($index + 1).": missing trader_name or amount.";
                continue;
            }

            if (!empty($data['proof_url']) && !filter_var($data['proof_url'], FILTER_VALIDATE_URL)) {
                $errors[] = "Row ".($index + 1).": invalid proof_url.";
                continue;
            }

            if (!in_array($data['status'], ['pending', 'paid', 'failed'], true)) {
                $errors[] = "Row ".($index + 1).": invalid status.";
                continue;
            }

            if ($preview) {
                $previewRows[] = $data;
                continue;
            }

            $created++;
            Payout::create($data);
        }

        if ($preview) {
            $request->session()->put('payout_import_preview', $previewRows);
            return view('admin.payouts.preview', [
                'previewRows' => $previewRows,
                'errors' => $errors,
                'raw' => $lines,
            ]);
        }

        $message = "Imported {$created} payouts.";
        if (count($errors) > 0) {
            $message .= " Skipped ".count($errors)." rows.";
        }

        return redirect()
            ->route('admin.payouts.index')
            ->with('status', $message)
            ->with('import_errors', $errors);
    }

    private function isHeaderRow(array $header): bool
    {
        $normalized = array_map(fn ($v) => strtolower(trim($v)), $header);
        return count(array_intersect($normalized, self::IMPORT_COLUMNS)) >= 2;
    }

    private function mapRow(array $row, ?array $header): ?array
    {
        $data = [];
        if ($header) {
            $normalizedHeader = array_map(fn ($v) => strtolower(trim($v)), $header);
            foreach (self::IMPORT_COLUMNS as $col) {
                $index = array_search($col, $normalizedHeader, true);
                $data[$col] = $index === false ? null : ($row[$index] ?? null);
            }
        } else {
            foreach (self::IMPORT_COLUMNS as $index => $col) {
                $data[$col] = $row[$index] ?? null;
            }
        }

        if (empty($data['trader_name']) || empty($data['amount'])) {
            return null;
        }

        return [
            'trader_name' => (string) $data['trader_name'],
            'amount' => (float) $data['amount'],
            'currency' => $data['currency'] ?: 'USD',
            'status' => $data['status'] ?: 'pending',
            'paid_at' => $data['paid_at'] ?: null,
            'proof_url' => $data['proof_url'] ?: null,
            'notes' => $data['notes'] ?: null,
            'is_published' => $this->parseBoolean($data['is_published']),
        ];
    }

    private function parseBoolean($value): bool
    {
        $value = strtolower(trim((string) $value));
        return in_array($value, ['1', 'true', 'yes', 'y'], true);
    }
}
