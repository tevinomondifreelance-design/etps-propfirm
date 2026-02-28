<?php

namespace App\Http\Controllers;

use App\Domains\Risk\RiskEngine;
use App\Domains\Trading\TradeExecutionService;
use App\Models\Trade;
use App\Models\TradingAccount;
use App\Services\MarketData\MarketDataService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SimTradingController extends Controller
{
    private const SPREAD = 0.0002;
    private const SLIPPAGE_MAX = 0.0001;
    private const MAX_CANDLES = 120;

    public function price(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
            'account_id' => ['required', 'integer'],
        ]);

        $account = TradingAccount::query()
            ->where('user_id', $user->id)
            ->where('id', $validated['account_id'])
            ->firstOrFail();

        $symbol = strtoupper($validated['symbol']);
        $price = $this->advancePrice($symbol);
        $candles = $this->updateCandles($symbol, $price);

        $this->processLimitOrders($user->id, $account, $symbol, $price);
        $this->processStopsAndTargets($account, $symbol, $price);

        $unrealized = $this->calculateUnrealized($account, $price);
        $equity = $account->balance + $unrealized;
        $equity = $this->clampEquity($equity);
        $account->update(['equity' => $equity]);

        app(RiskEngine::class)->enforceAccount($account, $price);
        $account->refresh();

        $openTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('closed', false)
            ->orderByDesc('id')
            ->get();

        $recentTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $pendingOrders = array_values(array_filter(
            Cache::get($this->ordersKey($user->id), []),
            fn ($order) => $order['account_id'] === $account->id && $order['symbol'] === $symbol
        ));

        return response()->json([
            'symbol' => $symbol,
            'price' => $price,
            'bid' => $price - (self::SPREAD / 2),
            'ask' => $price + (self::SPREAD / 2),
            'candles' => $candles,
            'openTrades' => $openTrades,
            'recentTrades' => $recentTrades,
            'pendingOrders' => $pendingOrders,
            'account' => [
                'balance' => $account->balance,
                'equity' => $account->equity,
                'status' => $account->status,
            ],
        ]);
    }

    public function order(Request $request, TradeExecutionService $executionService)
    {
        $user = $request->user();

        $validated = $request->validate([
            'account_id' => ['required', 'integer'],
            'symbol' => ['required', 'string', 'max:20'],
            'side' => ['required', 'in:buy,sell'],
            'type' => ['required', 'in:market,limit'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'limit_price' => ['required_if:type,limit', 'nullable', 'numeric', 'min:0'],
            'take_profit' => ['nullable', 'numeric', 'min:0'],
            'stop_loss' => ['nullable', 'numeric', 'min:0'],
        ]);

        $account = TradingAccount::query()
            ->where('user_id', $user->id)
            ->where('id', $validated['account_id'])
            ->firstOrFail();

        if (in_array($account->status, ['breached', 'disabled'], true)) {
            return response()->json([
                'status' => 'blocked',
                'message' => "Account is {$account->status}. Orders are disabled.",
            ], 422);
        }

        $symbol = strtoupper($validated['symbol']);

        $tp = $validated['take_profit'] ?? null;
        $sl = $validated['stop_loss'] ?? null;
        if ($tp !== null && (float) $tp <= 0) {
            $tp = null;
        }
        if ($sl !== null && (float) $sl <= 0) {
            $sl = null;
        }

        if ($validated['type'] === 'limit') {
            if ($validated['limit_price'] === null) {
                return response()->json(['status' => 'invalid'], 422);
            }

            [$tp, $sl] = $this->normalizeTargets(
                $validated['side'],
                (float) $validated['limit_price'],
                $tp !== null ? (float) $tp : null,
                $sl !== null ? (float) $sl : null
            );

            $orders = Cache::get($this->ordersKey($user->id), []);
            $orders[] = [
                'id' => (string) Str::uuid(),
                'account_id' => $account->id,
                'symbol' => $symbol,
                'side' => $validated['side'],
                'type' => 'limit',
                'quantity' => (float) $validated['quantity'],
                'limit_price' => (float) $validated['limit_price'],
                'take_profit' => $tp !== null ? (float) $tp : null,
                'stop_loss' => $sl !== null ? (float) $sl : null,
                'created_at' => now()->toDateTimeString(),
            ];
            Cache::put($this->ordersKey($user->id), $orders, now()->addHours(6));

            return response()->json(['status' => 'queued']);
        }

        $price = $this->getPrice($symbol);
        $fillPrice = $this->applyFillPrice($price, $validated['side']);

        [$tp, $sl] = $this->normalizeTargets(
            $validated['side'],
            $fillPrice,
            $tp !== null ? (float) $tp : null,
            $sl !== null ? (float) $sl : null
        );

        $trade = $executionService->openTrade(
            account: $account,
            symbol: $symbol,
            side: $validated['side'],
            lotSize: (float) $validated['quantity'],
            entryPrice: $fillPrice,
            takeProfit: $tp !== null ? (float) $tp : null,
            stopLoss: $sl !== null ? (float) $sl : null
        );

        return response()->json([
            'status' => 'filled',
            'price' => $fillPrice,
            'trade' => $trade->fresh(),
        ]);
    }

    public function close(Request $request, TradeExecutionService $executionService)
    {
        $user = $request->user();

        $validated = $request->validate([
            'trade_id' => ['required', 'integer'],
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $trade = Trade::query()
            ->where('id', $validated['trade_id'])
            ->where('closed', false)
            ->firstOrFail();

        $account = $trade->tradingAccount;
        if ($account->user_id !== $user->id) {
            abort(403);
        }

        $price = $this->getPrice(strtoupper($validated['symbol']));
        $exitPrice = $this->applyExitPrice($price, $trade->side);

        $executionService->closeTrade($trade, $exitPrice);

        return response()->json(['status' => 'closed', 'price' => $exitPrice]);
    }

    public function closeAll(Request $request, TradeExecutionService $executionService)
    {
        $user = $request->user();

        $validated = $request->validate([
            'account_id' => ['required', 'integer'],
            'symbol' => ['required', 'string', 'max:20'],
        ]);

        $account = TradingAccount::query()
            ->where('user_id', $user->id)
            ->where('id', $validated['account_id'])
            ->firstOrFail();

        $price = $this->getPrice(strtoupper($validated['symbol']));

        $openTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('closed', false)
            ->get();

        foreach ($openTrades as $trade) {
            $exitPrice = $this->applyExitPrice($price, $trade->side);
            $executionService->closeTrade($trade, $exitPrice);
        }

        return response()->json(['status' => 'closed']);
    }

    protected function advancePrice(string $symbol): float
    {
        $price = $this->getPrice($symbol);
        if ($this->useLiveData()) {
            return $price;
        }

        $delta = (mt_rand(-5, 5) / 100000);
        $price = max(0.0001, $price + $delta);

        Cache::put($this->priceKey($symbol), $price, now()->addHours(6));

        return $price;
    }

    protected function getPrice(string $symbol): float
    {
        if ($this->useLiveData()) {
            $live = app(MarketDataService::class)->getPrice($symbol);
            if ($live !== null) {
                Cache::put($this->priceKey($symbol), $live, now()->addMinutes(5));
                return $live;
            }
        }

        $key = $this->priceKey($symbol);
        $default = str_starts_with($symbol, 'BTC') ? 30000.0 : 1.1000;
        return (float) Cache::get($key, $default);
    }

    protected function useLiveData(): bool
    {
        return config('marketdata.driver') === 'twelvedata';
    }

    protected function updateCandles(string $symbol, float $price): array
    {
        $key = $this->candlesKey($symbol);
        $candles = Cache::get($key, []);
        $now = now()->startOfMinute()->timestamp;

        $last = end($candles);
        $epsilon = max(0.00001, self::SPREAD / 2);

        if (!$last || ($last['time'] ?? 0) !== $now) {
            $candles[] = [
                'time' => $now,
                'open' => $price,
                'high' => $price + $epsilon,
                'low' => max(0.00001, $price - $epsilon),
                'close' => $price,
                'volume' => mt_rand(10, 100),
            ];
        } else {
            $index = count($candles) - 1;
            $candles[$index]['high'] = max($candles[$index]['high'], $price);
            $candles[$index]['low'] = min($candles[$index]['low'], $price);
            $candles[$index]['close'] = $price;
            $candles[$index]['volume'] += mt_rand(1, 10);

            if ($candles[$index]['high'] === $candles[$index]['low']) {
                $candles[$index]['high'] = $candles[$index]['high'] + $epsilon;
                $candles[$index]['low'] = max(0.00001, $candles[$index]['low'] - $epsilon);
            }
        }

        if (count($candles) > self::MAX_CANDLES) {
            $candles = array_slice($candles, -self::MAX_CANDLES);
        }

        Cache::put($key, $candles, now()->addHours(6));

        return $candles;
    }

    protected function processLimitOrders(int $userId, TradingAccount $account, string $symbol, float $price): void
    {
        $key = $this->ordersKey($userId);
        $orders = Cache::get($key, []);
        if (empty($orders)) {
            return;
        }

        $remaining = [];
        foreach ($orders as $order) {
            if ($order['account_id'] !== $account->id || $order['symbol'] !== $symbol) {
                $remaining[] = $order;
                continue;
            }

            $hit = $order['side'] === 'buy'
                ? $price <= $order['limit_price']
                : $price >= $order['limit_price'];

            if (!$hit) {
                $remaining[] = $order;
                continue;
            }

            $fillBase = (float) $order['limit_price'];
            $fillPrice = $this->applyFillPrice($fillBase, $order['side']);

            [$tp, $sl] = $this->normalizeTargets(
                $order['side'],
                $fillPrice,
                $order['take_profit'] ?? null,
                $order['stop_loss'] ?? null
            );

            app(TradeExecutionService::class)->openTrade(
                account: $account,
                symbol: $symbol,
                side: $order['side'],
                lotSize: (float) $order['quantity'],
                entryPrice: $fillPrice,
                takeProfit: $tp,
                stopLoss: $sl
            );
        }

        Cache::put($key, $remaining, now()->addHours(6));
    }

    protected function processStopsAndTargets(TradingAccount $account, string $symbol, float $price): void
    {
        $openTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('symbol', $symbol)
            ->where('closed', false)
            ->get();

        foreach ($openTrades as $trade) {
            $tp = $trade->take_profit !== null ? (float) $trade->take_profit : null;
            $sl = $trade->stop_loss !== null ? (float) $trade->stop_loss : null;

            if ($tp !== null && $tp <= 0) {
                $tp = null;
            }
            if ($sl !== null && $sl <= 0) {
                $sl = null;
            }

            $hitTp = $tp !== null && (
                $trade->side === 'buy' ? $price >= $tp : $price <= $tp
            );
            $hitSl = $sl !== null && (
                $trade->side === 'buy' ? $price <= $sl : $price >= $sl
            );

            if ($hitTp || $hitSl) {
                $exitPrice = $this->applyExitPrice($price, $trade->side);
                app(TradeExecutionService::class)->closeTrade($trade, $exitPrice);
            }
        }
    }

    protected function normalizeTargets(string $side, float $entryPrice, ?float $takeProfit, ?float $stopLoss): array
    {
        $tp = $takeProfit !== null ? (float) $takeProfit : null;
        $sl = $stopLoss !== null ? (float) $stopLoss : null;

        if ($tp !== null && $tp <= 0) {
            $tp = null;
        }
        if ($sl !== null && $sl <= 0) {
            $sl = null;
        }

        if ($side === 'buy') {
            if ($tp !== null && $tp <= $entryPrice) {
                $tp = null;
            }
            if ($sl !== null && $sl >= $entryPrice) {
                $sl = null;
            }
        } else {
            if ($tp !== null && $tp >= $entryPrice) {
                $tp = null;
            }
            if ($sl !== null && $sl <= $entryPrice) {
                $sl = null;
            }
        }

        return [$tp, $sl];
    }

    protected function calculateUnrealized(TradingAccount $account, float $price): float
    {
        $openTrades = Trade::query()
            ->where('trading_account_id', $account->id)
            ->where('closed', false)
            ->get();

        $unrealized = 0.0;
        foreach ($openTrades as $trade) {
            $points = $trade->side === 'buy'
                ? ($price - $trade->entry_price)
                : ($trade->entry_price - $price);
            $multiplier = Trade::profitMultiplier($trade->symbol);
            $unrealized += $points * $trade->lot_size * $multiplier;
        }

        return round($unrealized, 2);
    }

    protected function clampEquity(float $equity): float
    {
        $min = -9999999999.99;
        $max = 9999999999.99;

        return max($min, min($max, $equity));
    }

    protected function applyFillPrice(float $price, string $side): float
    {
        $slippage = mt_rand(0, (int) (self::SLIPPAGE_MAX * 100000)) / 100000;
        if ($side === 'buy') {
            return round($price + (self::SPREAD / 2) + $slippage, 5);
        }

        return round($price - (self::SPREAD / 2) - $slippage, 5);
    }

    protected function applyExitPrice(float $price, string $side): float
    {
        if ($side === 'buy') {
            return round($price - (self::SPREAD / 2), 5);
        }

        return round($price + (self::SPREAD / 2), 5);
    }

    protected function priceKey(string $symbol): string
    {
        return "sim:price:{$symbol}";
    }

    protected function candlesKey(string $symbol): string
    {
        return "sim:candles:{$symbol}";
    }

    protected function ordersKey(int $userId): string
    {
        return "sim:orders:{$userId}";
    }
}
