<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use Illuminate\Http\Request;

class ChallengeController extends Controller
{
    public function index()
    {
        $challenges = Challenge::query()
            ->with(['user', 'tradingAccount'])
            ->orderByDesc('id')
            ->paginate(20);

        return view('admin.challenges.index', compact('challenges'));
    }

    public function edit(Challenge $challenge)
    {
        $challenge->load(['user', 'tradingAccount']);

        return view('admin.challenges.edit', compact('challenge'));
    }

    public function update(Request $request, Challenge $challenge)
    {
        $validated = $request->validate([
            'min_trades' => ['required', 'integer', 'min:0'],
            'trade_window_days' => ['required', 'integer', 'min:1'],
        ]);

        $challenge->update($validated);

        return redirect()
            ->route('admin.challenges.edit', $challenge)
            ->with('status', 'Challenge rules updated.');
    }
}
