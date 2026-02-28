<?php

namespace App\Http\Controllers;

use App\Services\MarketData\MarketDataService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Events\MarketPriceUpdated;

class MarketDataController extends Controller
{
    public function price(Request $request, MarketDataService $service)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $price = $service->getPrice($validated['symbol']);

        if ($price === null) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json([
            'symbol' => strtoupper($validated['symbol']),
            'price' => $price,
            'ts' => now()->toIso8601String(),
        ]);
    }

    public function history(Request $request, MarketDataService $service)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
            'interval' => ['nullable', 'string', 'max:10'],
            'outputsize' => ['nullable', 'integer', 'min:10', 'max:2000'],
        ]);

        $interval = $validated['interval'] ?? '1min';
        $allowed = ['1min', '5min', '15min', '30min', '1h', '4h', '1day'];
        if (!in_array($interval, $allowed, true)) {
            $interval = '1min';
        }

        $outputsize = $validated['outputsize'] ?? 500;
        $candles = $service->getHistoricalCandles($validated['symbol'], $interval, $outputsize);

        if ($candles === null) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        return response()->json([
            'symbol' => strtoupper($validated['symbol']),
            'interval' => $interval,
            'candles' => $candles,
        ]);
    }

    public function stream(Request $request, MarketDataService $service): StreamedResponse
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
            'symbols' => ['nullable', 'string', 'max:200'],
        ]);

        $symbols = [];
        if (!empty($validated['symbols'])) {
            $symbols = array_filter(array_map('trim', explode(',', $validated['symbols'])));
        }
        if (empty($symbols)) {
            $symbols = [$validated['symbol']];
        }
        $symbols = array_slice(array_values(array_unique($symbols)), 0, 10);

        return response()->stream(function () use ($service, $symbols) {
            while (true) {
                if (connection_aborted()) {
                    break;
                }

                foreach ($symbols as $symbol) {
                    $price = $service->getPrice($symbol);
                    if ($price === null) {
                        continue;
                    }
                    echo 'data: ' . json_encode([
                        'symbol' => strtoupper($symbol),
                        'price' => $price,
                        'ts' => now()->toIso8601String(),
                    ]) . "\n\n";
                }

                ob_flush();
                flush();
                usleep(1000000);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    public function broadcastOnce(Request $request, MarketDataService $service)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $price = $service->getPrice($validated['symbol']);
        if ($price === null) {
            return response()->json(['status' => 'unavailable'], 503);
        }

        broadcast(new MarketPriceUpdated(
            strtoupper($validated['symbol']),
            $price,
            now()->toIso8601String()
        ));

        return response()->json(['status' => 'broadcasted']);
    }
}
