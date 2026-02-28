<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MarketDataSetting;

class TradeRoomController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $accounts = $user->tradingAccounts()->orderByDesc('id')->get();

        $settings = MarketDataSetting::query()->pluck('value', 'key')->toArray();
        $lowUsage = ($settings['low_usage'] ?? null) === 'true'
            ? true
            : (bool) config('marketdata.low_usage', false);

        return view('traderoom', compact('accounts', 'lowUsage'));
    }
}
