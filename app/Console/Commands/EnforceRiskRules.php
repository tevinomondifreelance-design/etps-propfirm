<?php

namespace App\Console\Commands;

use App\Domains\Risk\RiskEngine;
use Illuminate\Console\Command;

class EnforceRiskRules extends Command
{
    protected $signature = 'risk:enforce';
    protected $description = 'Enforce risk rules across trading accounts';

    public function handle(RiskEngine $riskEngine): int
    {
        $riskEngine->enforceAll();

        $this->info('Risk enforcement completed.');

        return self::SUCCESS;
    }
}
