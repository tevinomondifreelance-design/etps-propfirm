<?php

namespace App\Console\Commands;

use App\Mail\CapitalProviderDailyReportMail;
use App\Models\CapitalAllocation;
use App\Models\CapitalProviderDailyReport;
use App\Models\Trade;
use App\Models\TradingAccount;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class SendCapitalProviderDailyReport extends Command
{
    protected $signature = 'capital:daily-report';
    protected $description = 'Send daily summary report to capital providers';

    public function handle(): int
    {
        $today = Carbon::today();

        $providers = User::query()
            ->where('role', 'capital_provider')
            ->get();

        foreach ($providers as $provider) {
            $accounts = TradingAccount::query()
                ->where('capital_provider_id', $provider->id)
                ->get();

            $accountIds = $accounts->pluck('id')->all();

            $allocations = CapitalAllocation::query()
                ->where('capital_provider_id', $provider->id);

            $summary = [
                'funded_accounts' => $accounts->count(),
                'allocations' => $allocations->count(),
                'new_allocations' => (clone $allocations)->whereDate('created_at', $today)->count(),
                'total_balance' => $accounts->sum('balance'),
                'total_equity' => $accounts->sum('equity'),
                'breached_accounts' => $accounts->whereIn('status', ['breached', 'failed'])->count(),
                'trades_today' => empty($accountIds)
                    ? 0
                    : Trade::query()
                        ->whereIn('trading_account_id', $accountIds)
                        ->whereDate('created_at', $today)
                        ->count(),
            ];

            Mail::to($provider->email)->send(new CapitalProviderDailyReportMail(
                $provider->name,
                $summary
            ));

            CapitalProviderDailyReport::updateOrCreate(
                ['capital_provider_id' => $provider->id, 'report_date' => $today->toDateString()],
                ['summary' => $summary]
            );
        }

        $this->info('Capital provider daily reports sent.');

        return Command::SUCCESS;
    }
}
