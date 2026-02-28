<?php

namespace App\Console\Commands;

use App\Models\MarketSymbol;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportTwelveDataSymbols extends Command
{
    protected $signature = 'market:import-twelvedata
        {--limit=30 : Limit symbols per category for testing}
        {--skip-stocks : Skip stock symbols to avoid timeouts}
        {--stocks-top=50 : Import a curated top-N stock list when skipping the full stocks endpoint}
        {--only-stocks : Only import the curated stock list}';
    protected $description = 'Import Forex, Stocks, and Crypto symbols from Twelve Data into Market Symbols';

    public function handle(): int
    {
        $apiKey = config('marketdata.twelvedata.api_key');
        if (!$apiKey) {
            $this->error('TWELVE_DATA_API_KEY is missing.');
            return Command::FAILURE;
        }

        $baseUrl = rtrim(config('marketdata.twelvedata.base_url'), '/');
        $verify = (bool) config('marketdata.twelvedata.verify_ssl', true);
        $client = $verify ? Http::class : Http::withoutVerifying();

        $limit = (int) $this->option('limit');

        if ($this->option('only-stocks')) {
            $this->importTopStocks((int) $this->option('stocks-top'));
            $this->info('Import completed.');
            return Command::SUCCESS;
        }

        $sources = [
            'forex' => $baseUrl . '/forex_pairs',
            'crypto' => $baseUrl . '/cryptocurrencies',
        ];

        if (!$this->option('skip-stocks')) {
            $sources['stocks'] = $baseUrl . '/stocks';
        }
        if ($this->option('skip-stocks')) {
            $this->importTopStocks((int) $this->option('stocks-top'));
        }

        foreach ($sources as $type => $url) {
            $this->info("Fetching {$type} symbols...");
            $response = $verify
                ? Http::timeout(30)->retry(2, 500)->get($url, ['apikey' => $apiKey])
                : Http::withoutVerifying()->timeout(30)->retry(2, 500)->get($url, ['apikey' => $apiKey]);

            if (!$response->ok()) {
                $this->error("Failed to fetch {$type} symbols: " . $response->status());
                continue;
            }

            $payload = $response->json();
            $items = $payload['data'] ?? $payload['values'] ?? $payload;
            if (!is_array($items)) {
                $this->error("Unexpected {$type} response format.");
                continue;
            }

            $count = 0;
            foreach ($items as $item) {
                $provider = $item['symbol'] ?? $item['currency_pair'] ?? null;
                if (!$provider) {
                    continue;
                }

                $internal = strtoupper(str_replace('/', '', $provider));
                $assetClass = $this->mapAssetClass($type, $item);

                MarketSymbol::updateOrCreate(
                    ['internal_symbol' => $internal],
                    [
                        'provider_symbol' => strtoupper($provider),
                        'asset_class' => $assetClass,
                        'is_active' => true,
                    ]
                );

                $count++;
                if ($limit > 0 && $count >= $limit) {
                    break;
                }
            }

            $this->info("Imported {$count} {$type} symbols.");
        }

        $this->info('Import completed.');
        return Command::SUCCESS;
    }

    private function importTopStocks(int $limit): void
    {
        $top = [
            'AAPL','MSFT','NVDA','AMZN','META','GOOGL','GOOG','TSLA','AVGO','BRK.B',
            'JPM','V','MA','UNH','HD','COST','LLY','XOM','JNJ','PG',
            'NFLX','ORCL','ADBE','CRM','BAC','KO','PEP','INTC','AMD','CSCO',
            'PFE','WMT','MCD','TMO','DIS','NKE','INTU','QCOM','TXN','ABT',
            'AMAT','CVX','LIN','MS','NOW','UPS','PM','SBUX','MDT','HON',
        ];

        $selected = array_slice($top, 0, max(1, $limit));
        $count = 0;
        foreach ($selected as $symbol) {
            MarketSymbol::updateOrCreate(
                ['internal_symbol' => $symbol],
                [
                    'provider_symbol' => $symbol,
                    'asset_class' => 'Equity',
                    'is_active' => true,
                ]
            );
            $count++;
        }

        $this->info("Imported {$count} curated stock symbols.");
    }
    private function mapAssetClass(string $type, array $item): string
    {
        if ($type === 'forex') {
            return 'FX';
        }
        if ($type === 'stocks') {
            return 'Equity';
        }
        if ($type === 'crypto') {
            return 'Crypto';
        }

        return $item['instrument_type'] ?? $type;
    }
}
