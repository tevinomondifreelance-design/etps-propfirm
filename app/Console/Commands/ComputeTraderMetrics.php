<?php

namespace App\Console\Commands;

use App\Domains\Trading\TraderMetricsService;
use Illuminate\Console\Command;

class ComputeTraderMetrics extends Command
{
    protected $signature = 'metrics:compute';
    protected $description = 'Compute trader performance metrics';

    public function handle(TraderMetricsService $service): int
    {
        $service->computeAll();
        $this->info('Trader metrics computed.');

        return self::SUCCESS;
    }
}
