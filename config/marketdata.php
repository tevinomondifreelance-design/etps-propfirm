<?php

return [
    'driver' => env('MARKET_DATA_DRIVER', 'sim'),
    'cache_seconds' => (int) env('MARKET_DATA_CACHE_SECONDS', 5),
    'low_usage' => (bool) env('MARKET_DATA_LOW_USAGE', false),
    'low_usage_cache_seconds' => (int) env('MARKET_DATA_LOW_USAGE_CACHE_SECONDS', 30),
    'sim_history_cache_seconds' => (int) env('MARKET_DATA_SIM_HISTORY_CACHE_SECONDS', 15),
    'regime' => env('MARKET_DATA_REGIME', 'sideways'),

    'twelvedata' => [
        'base_url' => env('TWELVE_DATA_BASE_URL', 'https://api.twelvedata.com'),
        'api_key' => env('TWELVE_DATA_API_KEY'),
        'verify_ssl' => env('MARKET_DATA_SSL_VERIFY', true),
    ],

    'symbol_map' => [
        // 'EURUSD' => 'EUR/USD',
        // 'BTCUSD' => 'BTC/USD',
    ],
];
