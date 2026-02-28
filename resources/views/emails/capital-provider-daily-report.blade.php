<p>Hi {{ $name }},</p>

<p>Here is your daily ETPS Capital report:</p>

<ul>
    <li>Total funded accounts: {{ $summary['funded_accounts'] }}</li>
    <li>Total allocations: {{ $summary['allocations'] }}</li>
    <li>New allocations today: {{ $summary['new_allocations'] }}</li>
    <li>Total balance: {{ number_format($summary['total_balance'], 2) }}</li>
    <li>Total equity: {{ number_format($summary['total_equity'], 2) }}</li>
    <li>Breached accounts: {{ $summary['breached_accounts'] }}</li>
    <li>Trades today: {{ $summary['trades_today'] }}</li>
</ul>

<p>Log in to review your dashboards and allocations.</p>
