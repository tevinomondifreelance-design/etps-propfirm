<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestTwelveData extends Command
{
    protected $signature = 'market:test-twelvedata {symbol}';
    protected $description = 'Test Twelve Data endpoints for a given symbol and print raw responses';

    public function handle(): int
    {
        $apiKey = config('marketdata.twelvedata.api_key');
        if (!$apiKey) {
            $this->error('TWELVE_DATA_API_KEY is missing.');
            return Command::FAILURE;
        }

        $symbol = strtoupper(trim((string) $this->argument('symbol')));
        $baseUrl = rtrim(config('marketdata.twelvedata.base_url'), '/');
        $verify = (bool) config('marketdata.twelvedata.verify_ssl', true);
        $client = $verify ? Http::class : Http::withoutVerifying();

        $this->info("Testing time_series for {$symbol}...");
        $timeSeries = $verify
            ? Http::get($baseUrl . '/time_series', [
                'symbol' => $symbol,
                'interval' => '1min',
                'outputsize' => 1,
                'apikey' => $apiKey,
            ])
            : Http::withoutVerifying()->get($baseUrl . '/time_series', [
                'symbol' => $symbol,
                'interval' => '1min',
                'outputsize' => 1,
                'apikey' => $apiKey,
            ]);

        $this->line('Status: ' . $timeSeries->status());
        $this->line('Body: ' . $timeSeries->body());

        $this->info("Testing exchange_rate for {$symbol}...");
        $pair = $this->toFxPair($symbol);
        if (!$pair) {
            $this->warn('Symbol is not a 6-letter FX pair; skipping exchange_rate.');
            return Command::SUCCESS;
        }

        $exchange = $verify
            ? Http::get($baseUrl . '/exchange_rate', [
                'symbol' => $pair,
                'apikey' => $apiKey,
            ])
            : Http::withoutVerifying()->get($baseUrl . '/exchange_rate', [
                'symbol' => $pair,
                'apikey' => $apiKey,
            ]);

        $this->line('Status: ' . $exchange->status());
        $this->line('Body: ' . $exchange->body());

        return Command::SUCCESS;
    }

    private function toFxPair(string $symbol): ?string
    {
        if (str_contains($symbol, '/')) {
            return $symbol;
        }
        if (strlen($symbol) === 6) {
            return substr($symbol, 0, 3) . '/' . substr($symbol, 3, 3);
        }
        return null;
    }
}
