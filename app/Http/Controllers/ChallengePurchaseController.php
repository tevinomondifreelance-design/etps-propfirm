<?php

namespace App\Http\Controllers;

use App\Domains\Challenge\ChallengeService;
use Illuminate\Http\Request;

class ChallengePurchaseController extends Controller
{
    public function store(Request $request, ChallengeService $challengeService)
    {
        $user = $request->user();

        $user->tradingAccounts()->update([
            'balance' => 0,
            'equity' => 0,
            'status' => 'disabled',
            'is_live' => false,
        ]);

        $challengeService->startPhaseOne($user);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Challenge account created.');
    }
}
