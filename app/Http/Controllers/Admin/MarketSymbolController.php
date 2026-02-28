<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketSymbol;
use App\Services\MarketData\MarketDataService;
use Illuminate\Http\Request;
use App\Models\MarketDataSetting;
use App\Models\MarketDataUsage;
use Illuminate\Support\Facades\Cache;

class MarketSymbolController extends Controller
{
    public function index()
    {
        $symbols = MarketSymbol::query()
            ->orderBy('internal_symbol')
            ->paginate(25);

        $settings = MarketDataSetting::query()->pluck('value', 'key')->toArray();
        $usageToday = MarketDataUsage::query()
            ->where('usage_date', now()->toDateString())
            ->where('provider', 'twelvedata')
            ->first();
        $usageHistory = MarketDataUsage::query()
            ->where('provider', 'twelvedata')
            ->orderByDesc('usage_date')
            ->limit(7)
            ->get();

        return view('admin.market-symbols', compact('symbols', 'settings', 'usageToday', 'usageHistory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'internal_symbol' => ['required', 'string', 'max:20'],
            'provider_symbol' => ['required', 'string', 'max:50'],
            'asset_class' => ['nullable', 'string', 'max:50'],
            'cache_seconds' => ['nullable', 'integer', 'min:1', 'max:300'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        MarketSymbol::create([
            'internal_symbol' => strtoupper($validated['internal_symbol']),
            'provider_symbol' => strtoupper($validated['provider_symbol']),
            'asset_class' => $validated['asset_class'] ?? null,
            'cache_seconds' => $validated['cache_seconds'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);
        Cache::forget('marketdata:settings');

        return redirect()
            ->route('admin.market-symbols.index')
            ->with('status', 'Market symbol added.');
    }

    public function update(Request $request, MarketSymbol $symbol)
    {
        $validated = $request->validate([
            'provider_symbol' => ['required', 'string', 'max:50'],
            'asset_class' => ['nullable', 'string', 'max:50'],
            'cache_seconds' => ['nullable', 'integer', 'min:1', 'max:300'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $symbol->update([
            'provider_symbol' => strtoupper($validated['provider_symbol']),
            'asset_class' => $validated['asset_class'] ?? null,
            'cache_seconds' => $validated['cache_seconds'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);
        Cache::forget('marketdata:settings');

        return redirect()
            ->route('admin.market-symbols.index')
            ->with('status', 'Market symbol updated.');
    }

    public function search(Request $request, MarketDataService $service)
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:30'],
        ]);

        return response()->json([
            'results' => $service->searchSymbols($validated['q']),
        ]);
    }

    public function check(Request $request, MarketDataService $service)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        if (config('marketdata.driver') !== 'twelvedata') {
            return response()->json([
                'status' => 'disabled',
                'message' => 'Market data driver is not set to twelvedata.',
            ], 400);
        }

        if (!config('marketdata.twelvedata.api_key')) {
            return response()->json([
                'status' => 'missing_key',
                'message' => 'Twelve Data API key is missing.',
            ], 400);
        }

        $price = $service->getPrice($validated['symbol']);

        if ($price === null) {
            return response()->json([
                'status' => 'unavailable',
                'message' => 'No price returned for this symbol. Check mapping or provider coverage.',
            ], 503);
        }

        return response()->json([
            'status' => 'ok',
            'symbol' => strtoupper($validated['symbol']),
            'price' => $price,
            'ts' => now()->toIso8601String(),
        ]);
    }
}
