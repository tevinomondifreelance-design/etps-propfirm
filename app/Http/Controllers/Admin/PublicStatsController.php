<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PublicStat;
use Illuminate\Http\Request;

class PublicStatsController extends Controller
{
    public function edit()
    {
        $stats = PublicStat::query()->latest()->first();
        $history = PublicStat::query()
            ->with('updatedByUser')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.stats', compact('stats', 'history'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'pass_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'active_challenges' => ['nullable', 'integer', 'min:0'],
            'top_traders_text' => ['nullable', 'string'],
        ]);

        $topTraders = $this->parseTopTraders($validated['top_traders_text'] ?? '');

        PublicStat::create([
            'pass_rate' => $validated['pass_rate'],
            'active_challenges' => $validated['active_challenges'],
            'top_traders' => $topTraders,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.stats.edit')
            ->with('status', 'Public stats updated.');
    }

    public function revert(Request $request, PublicStat $stat)
    {
        PublicStat::create([
            'pass_rate' => $stat->pass_rate,
            'active_challenges' => $stat->active_challenges,
            'top_traders' => $stat->top_traders,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.stats.edit')
            ->with('status', 'Public stats reverted to selected version.');
    }

    private function parseTopTraders(string $input): array
    {
        $lines = preg_split("/\r\n|\n|\r/", trim($input));
        $result = [];

        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            $name = $parts[0] ?? null;
            $profit = isset($parts[1]) ? (float) $parts[1] : null;

            if (!$name || $profit === null) {
                continue;
            }

            $result[] = [
                'anon_id' => $name,
                'profit' => $profit,
            ];
        }

        return $result;
    }
}
