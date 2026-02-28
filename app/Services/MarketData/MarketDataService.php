<?php

namespace App\Services\MarketData;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\MarketSymbol;
use App\Models\MarketDataSetting;
use App\Models\MarketDataUsage;

class MarketDataService
{
    public function getPrice(string $symbol): ?float
    {
        $driver = config('marketdata.driver', 'sim');
        if ($driver === 'twelvedata') {
            return $this->getTwelveDataPrice($symbol);
        }

        if ($driver === 'sim') {
            return $this->getSimPrice($symbol);
        }

        return null;
    }

    public function getHistoricalCandles(string $symbol, string $interval = '1min', int $outputsize = 500): ?array
    {
        $driver = config('marketdata.driver', 'sim');
        if ($driver === 'twelvedata') {
            $apiKey = config('marketdata.twelvedata.api_key');
            if (!$apiKey) {
                return null;
            }

            $outputsize = max(10, min(2000, $outputsize));
            $normalized = $this->normalizeSymbol($symbol);
            $cacheKey = "marketdata:twelvedata:history:{$normalized}:{$interval}:{$outputsize}";
            $settings = $this->settings();
            $lowUsage = $settings['low_usage'] ?? (bool) config('marketdata.low_usage', false);
            $ttl = $lowUsage ? max(60, $this->cacheTtl($symbol) * 12) : max(30, $this->cacheTtl($symbol) * 6);

            return Cache::remember($cacheKey, now()->addSeconds($ttl), function () use ($normalized, $interval, $outputsize, $apiKey) {
                $baseUrl = rtrim(config('marketdata.twelvedata.base_url'), '/');
                $verify = (bool) config('marketdata.twelvedata.verify_ssl', true);
                $this->recordUsage('twelvedata');
                $request = [
                    'symbol' => $normalized,
                    'interval' => $interval,
                    'outputsize' => $outputsize,
                    'apikey' => $apiKey,
                ];

                $response = $verify
                    ? Http::get($baseUrl . '/time_series', $request)
                    : Http::withoutVerifying()->get($baseUrl . '/time_series', $request);

                if (!$response->ok()) {
                    return null;
                }

                $payload = $response->json();
                $values = $payload['values'] ?? null;
                if (!is_array($values) || empty($values)) {
                    return null;
                }

                $candles = [];
                foreach ($values as $value) {
                    if (!isset($value['datetime'])) {
                        continue;
                    }
                    $time = strtotime($value['datetime']);
                    if ($time === false) {
                        continue;
                    }

                    $candles[] = [
                        'time' => $time,
                        'open' => isset($value['open']) ? (float) $value['open'] : null,
                        'high' => isset($value['high']) ? (float) $value['high'] : null,
                        'low' => isset($value['low']) ? (float) $value['low'] : null,
                        'close' => isset($value['close']) ? (float) $value['close'] : null,
                        'volume' => isset($value['volume']) ? (float) $value['volume'] : 0,
                    ];
                }

                $candles = array_values(array_filter($candles, function ($candle) {
                    return $candle['open'] !== null && $candle['high'] !== null
                        && $candle['low'] !== null && $candle['close'] !== null;
                }));

                usort($candles, fn ($a, $b) => $a['time'] <=> $b['time']);

                return $candles;
            });
        }

        if ($driver === 'sim') {
            return $this->getSimHistoricalCandles($symbol, $interval, $outputsize);
        }

        return null;
    }

    protected function getSimPrice(string $symbol): float
    {
        $symbol = strtoupper($symbol);
        $cacheKey = "marketdata:sim:price:{$symbol}";
        $base = $this->simBasePrice($symbol);
        $price = (float) Cache::get($cacheKey, $base);

        $vol = $this->simVolatility($symbol);
        $drift = $this->simDrift($symbol);
        $delta = ($drift + (mt_rand(-100, 100) / 100) * $vol) * $base;

        $next = max(0.0001, $price + $delta);
        Cache::put($cacheKey, $next, now()->addHours(6));

        return round($next, 5);
    }

    protected function getSimHistoricalCandles(string $symbol, string $interval, int $outputsize): array
    {
        $symbol = strtoupper($symbol);
        $outputsize = max(50, min(2000, $outputsize));
        $bucket = $this->intervalSeconds($interval);
        $cacheKey = "marketdata:sim:history:{$symbol}:{$interval}:{$outputsize}";

        $ttl = max(5, (int) config('marketdata.sim_history_cache_seconds', 15));

        return Cache::remember($cacheKey, now()->addSeconds($ttl), function () use ($symbol, $outputsize, $bucket, $interval) {
            $base = $this->simBasePrice($symbol);
            $scale = $this->simIntervalScale($interval);
            $vol = $this->simVolatility($symbol) * $scale;
            $drift = $this->simDrift($symbol) * $scale;
            $price = $base;

            $now = time();
            $candles = [];

            if (in_array($interval, ['5min', '15min', '30min', '1h'], true)) {
                $multiplier = match ($interval) {
                    '5min' => 5,
                    '15min' => 15,
                    '30min' => 30,
                    '1h' => 60,
                    default => 1,
                };
                $baseBucket = 60;
                $baseCount = min(2000, $outputsize * $multiplier);
                $alignedNow = (int) floor($now / $baseBucket) * $baseBucket;
                $baseCandles = [];

                for ($i = $baseCount - 1; $i >= 0; $i--) {
                    $time = $alignedNow - ($i * $baseBucket);
                    $open = $price;
                    $move = ($drift + (mt_rand(-100, 100) / 100) * $vol) * $base;
                    $close = max(0.0001, $open + $move);
                    $high = max($open, $close) + abs($move) * 0.6;
                    $low = min($open, $close) - abs($move) * 0.6;
                    $volume = mt_rand(10, 50);

                    $baseCandles[] = [
                        'time' => $time,
                        'open' => round($open, 5),
                        'high' => round(max($high, $open, $close), 5),
                        'low' => round(max(0.0001, min($low, $open, $close)), 5),
                        'close' => round($close, 5),
                        'volume' => $volume,
                    ];
                    $price = $close;
                }

                $candles = $this->aggregateSimCandles($baseCandles, $bucket);
                $candles = array_slice($candles, -$outputsize);
            } else {
                $alignedNow = (int) floor($now / $bucket) * $bucket;
                for ($i = $outputsize - 1; $i >= 0; $i--) {
                    $time = $alignedNow - ($i * $bucket);
                    $open = $price;
                    $move = ($drift + (mt_rand(-100, 100) / 100) * $vol) * $base;
                    $close = max(0.0001, $open + $move);
                    $high = max($open, $close) + abs($move) * 0.6;
                    $low = min($open, $close) - abs($move) * 0.6;
                    $volume = mt_rand(50, 200);

                    $candles[] = [
                        'time' => $time,
                        'open' => round($open, 5),
                        'high' => round(max($high, $open, $close), 5),
                        'low' => round(max(0.0001, min($low, $open, $close)), 5),
                        'close' => round($close, 5),
                        'volume' => $volume,
                    ];

                    $price = $close;
                }
            }

            Cache::put("marketdata:sim:price:{$symbol}", $price, now()->addHours(6));

            return $candles;
        });
    }

    protected function aggregateSimCandles(array $candles, int $bucket): array
    {
        $map = [];
        foreach ($candles as $candle) {
            $bucketTime = (int) floor($candle['time'] / $bucket) * $bucket;
            if (!isset($map[$bucketTime])) {
                $map[$bucketTime] = [
                    'time' => $bucketTime,
                    'open' => $candle['open'],
                    'high' => $candle['high'],
                    'low' => $candle['low'],
                    'close' => $candle['close'],
                    'volume' => $candle['volume'] ?? 0,
                ];
                continue;
            }
            $map[$bucketTime]['high'] = max($map[$bucketTime]['high'], $candle['high']);
            $map[$bucketTime]['low'] = min($map[$bucketTime]['low'], $candle['low']);
            $map[$bucketTime]['close'] = $candle['close'];
            $map[$bucketTime]['volume'] += $candle['volume'] ?? 0;
        }

        $result = array_values($map);
        usort($result, fn ($a, $b) => $a['time'] <=> $b['time']);
        return $result;
    }

    protected function simBasePrice(string $symbol): float
    {
        if (str_contains($symbol, '/')) {
            $symbol = str_replace('/', '', $symbol);
        }
        if (str_starts_with($symbol, 'BTC')) {
            return 30000.0;
        }
        if (str_starts_with($symbol, 'ETH')) {
            return 1800.0;
        }
        if (strlen($symbol) === 6) {
            return 1.1;
        }
        if (str_ends_with($symbol, 'USD')) {
            return 100.0;
        }
        return 50.0;
    }

    protected function simVolatility(string $symbol): float
    {
        if (str_starts_with($symbol, 'BTC') || str_starts_with($symbol, 'ETH')) {
            return 0.0008;
        }
        if (strlen(str_replace('/', '', $symbol)) === 6) {
            return 0.0002;
        }
        return 0.0005;
    }

    protected function simDrift(string $symbol): float
    {
        $seed = crc32(strtoupper($symbol));
        $base = (($seed % 200) - 100) / 1000000;
        $regime = strtolower((string) config('marketdata.regime', 'sideways'));

        return match ($regime) {
            'bull', 'bullish' => abs($base) + 0.000003,
            'bear', 'bearish' => -abs($base) - 0.000003,
            default => $base,
        };
    }

    protected function simIntervalScale(string $interval): float
    {
        return match ($interval) {
            '5min' => 5.0,
            '15min' => 10.0,
            '30min' => 15.0,
            '1h' => 25.0,
            '4h' => 40.0,
            '1day' => 60.0,
            default => 1.0,
        };
    }

    protected function intervalSeconds(string $interval): int
    {
        return match ($interval) {
            '5min' => 300,
            '15min' => 900,
            '30min' => 1800,
            '1h' => 3600,
            '4h' => 14400,
            '1day' => 86400,
            default => 60,
        };
    }

    protected function getTwelveDataPrice(string $symbol): ?float
    {
        $apiKey = config('marketdata.twelvedata.api_key');
        if (!$apiKey) {
            return null;
        }

        $normalized = $this->normalizeSymbol($symbol);
        $cacheKey = "marketdata:twelvedata:price:{$normalized}";
        $ttl = $this->cacheTtl($symbol);

        return Cache::remember($cacheKey, now()->addSeconds($ttl), function () use ($normalized, $apiKey) {
            $baseUrl = rtrim(config('marketdata.twelvedata.base_url'), '/');
            $verify = (bool) config('marketdata.twelvedata.verify_ssl', true);
            $this->recordUsage('twelvedata');
            $response = $verify
                ? Http::get($baseUrl . '/time_series', [
                    'symbol' => $normalized,
                    'interval' => '1min',
                    'outputsize' => 1,
                    'apikey' => $apiKey,
                ])
                : Http::withoutVerifying()->get($baseUrl . '/time_series', [
                    'symbol' => $normalized,
                    'interval' => '1min',
                    'outputsize' => 1,
                    'apikey' => $apiKey,
                ]);

            if (!$response->ok()) {
                return $this->fallbackExchangeRate($normalized, $apiKey, $verify, $baseUrl);
            }

            $payload = $response->json();
            $values = $payload['values'] ?? null;
            if (!is_array($values) || empty($values)) {
                return $this->fallbackExchangeRate($normalized, $apiKey, $verify, $baseUrl);
            }

            $latest = $values[0];
            if (!isset($latest['close'])) {
                return $this->fallbackExchangeRate($normalized, $apiKey, $verify, $baseUrl);
            }

            return (float) $latest['close'];
        });
    }

    protected function fallbackExchangeRate(string $normalized, string $apiKey, bool $verify, string $baseUrl): ?float
    {
        $pair = $this->parseFxPair($normalized);
        if (!$pair) {
            return null;
        }

        [$from, $to] = $pair;
        $this->recordUsage('twelvedata');
        $response = $verify
            ? Http::get($baseUrl . '/exchange_rate', [
                'symbol' => $from . '/' . $to,
                'apikey' => $apiKey,
            ])
            : Http::withoutVerifying()->get($baseUrl . '/exchange_rate', [
                'symbol' => $from . '/' . $to,
                'apikey' => $apiKey,
            ]);

        if (!$response->ok()) {
            return null;
        }

        $payload = $response->json();
        if (!isset($payload['rate'])) {
            return null;
        }

        return (float) $payload['rate'];
    }

    private function cacheTtl(string $symbol): int
    {
        $settings = $this->settings();
        $lowUsage = $settings['low_usage'] ?? (bool) config('marketdata.low_usage', false);

        $symbolMap = MarketSymbol::query()
            ->where('internal_symbol', strtoupper($symbol))
            ->where('is_active', true)
            ->first();

        if ($symbolMap && $symbolMap->cache_seconds) {
            return max(1, (int) $symbolMap->cache_seconds);
        }

        $ttl = $lowUsage
            ? (int) ($settings['low_usage_cache_seconds'] ?? config('marketdata.low_usage_cache_seconds', 30))
            : (int) ($settings['cache_seconds'] ?? config('marketdata.cache_seconds', 5));

        return max(1, $ttl);
    }

    private function settings(): array
    {
        return Cache::remember('marketdata:settings', now()->addSeconds(30), function () {
            return MarketDataSetting::query()
                ->pluck('value', 'key')
                ->map(function ($value) {
                    if ($value === 'true' || $value === 'false') {
                        return $value === 'true';
                    }
                    if (is_numeric($value)) {
                        return (int) $value;
                    }
                    return $value;
                })
                ->toArray();
        });
    }

    private function recordUsage(string $provider): void
    {
        $today = now()->toDateString();
        $usage = MarketDataUsage::query()
            ->where('provider', $provider)
            ->where('usage_date', $today)
            ->first();

        if ($usage) {
            $usage->increment('requests');
            $usage->update(['last_hit_at' => now()]);
            return;
        }

        MarketDataUsage::create([
            'provider' => $provider,
            'usage_date' => $today,
            'requests' => 1,
            'last_hit_at' => now(),
        ]);
    }

    protected function parseFxPair(string $symbol): ?array
    {
        $symbol = strtoupper($symbol);
        if (str_contains($symbol, '/')) {
            $parts = explode('/', $symbol);
            if (count($parts) === 2 && strlen($parts[0]) === 3 && strlen($parts[1]) === 3) {
                return [$parts[0], $parts[1]];
            }
        }

        if (strlen($symbol) === 6) {
            return [substr($symbol, 0, 3), substr($symbol, 3, 3)];
        }

        return null;
    }

    public function searchSymbols(string $query): array
    {
        $apiKey = config('marketdata.twelvedata.api_key');
        if (!$apiKey) {
            return [];
        }

        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $cacheKey = 'marketdata:twelvedata:symbol_search:' . md5($query);

        return Cache::remember($cacheKey, now()->addSeconds(60), function () use ($query, $apiKey) {
            $baseUrl = rtrim(config('marketdata.twelvedata.base_url'), '/');
            $verify = (bool) config('marketdata.twelvedata.verify_ssl', true);
            $this->recordUsage('twelvedata');
            $response = $verify
                ? Http::get($baseUrl . '/symbol_search', [
                    'symbol' => $query,
                    'outputsize' => 10,
                    'apikey' => $apiKey,
                ])
                : Http::withoutVerifying()->get($baseUrl . '/symbol_search', [
                    'symbol' => $query,
                    'outputsize' => 10,
                    'apikey' => $apiKey,
                ]);

            if (!$response->ok()) {
                return [];
            }

            $payload = $response->json();
            $data = $payload['data'] ?? [];
            if (!is_array($data)) {
                return [];
            }

            return array_map(function ($item) {
                return [
                    'symbol' => $item['symbol'] ?? '',
                    'name' => $item['instrument_name'] ?? '',
                    'exchange' => $item['exchange'] ?? '',
                    'type' => $item['instrument_type'] ?? '',
                    'currency' => $item['currency'] ?? '',
                ];
            }, $data);
        });
    }

    protected function normalizeSymbol(string $symbol): string
    {
        $symbol = strtoupper(trim($symbol));
        $map = config('marketdata.symbol_map', []);
        if (isset($map[$symbol])) {
            return $map[$symbol];
        }

        $dbMap = MarketSymbol::query()
            ->where('internal_symbol', $symbol)
            ->where('is_active', true)
            ->first();
        if ($dbMap) {
            return $dbMap->provider_symbol;
        }

        if (str_contains($symbol, '/')) {
            return $symbol;
        }

        if (strlen($symbol) === 6) {
            return substr($symbol, 0, 3) . '/' . substr($symbol, 3, 3);
        }

        return $symbol;
    }
}
