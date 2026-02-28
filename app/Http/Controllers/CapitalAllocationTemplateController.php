<?php

namespace App\Http\Controllers;

use App\Models\CapitalAllocationTemplate;
use Illuminate\Http\Request;

class CapitalAllocationTemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = CapitalAllocationTemplate::query()
            ->where('capital_provider_id', $request->user()->id)
            ->orderByDesc('id')
            ->get();

        return view('capital.templates', compact('templates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:100'],
            'max_drawdown_pct' => ['required', 'numeric', 'min:1', 'max:100'],
            'daily_drawdown_pct' => ['nullable', 'numeric', 'min:1', 'max:100'],
            'trader_split_pct' => ['required', 'numeric', 'min:0', 'max:100'],
            'allowed_instruments' => ['nullable', 'string', 'max:2000'],
            'stop_conditions' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        CapitalAllocationTemplate::create([
            'capital_provider_id' => $request->user()->id,
            'name' => $validated['name'],
            'amount' => $validated['amount'],
            'max_drawdown_pct' => $validated['max_drawdown_pct'],
            'daily_drawdown_pct' => $validated['daily_drawdown_pct'] ?? null,
            'trader_split_pct' => $validated['trader_split_pct'],
            'allowed_instruments' => $validated['allowed_instruments'] ?? null,
            'stop_conditions' => $validated['stop_conditions'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('capital.templates')
            ->with('status', 'Allocation template saved.');
    }

    public function destroy(Request $request, CapitalAllocationTemplate $template)
    {
        if ($template->capital_provider_id !== $request->user()->id) {
            abort(403);
        }

        $template->delete();

        return redirect()
            ->route('capital.templates')
            ->with('status', 'Template deleted.');
    }
}
