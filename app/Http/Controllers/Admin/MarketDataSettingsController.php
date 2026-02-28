<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketDataSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MarketDataSettingsController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'low_usage' => ['nullable', 'boolean'],
            'cache_seconds' => ['required', 'integer', 'min:1', 'max:300'],
            'low_usage_cache_seconds' => ['required', 'integer', 'min:5', 'max:600'],
            'regime' => ['required', 'in:sideways,bull,bear'],
        ]);

        $this->set('low_usage', (bool) ($validated['low_usage'] ?? false) ? 'true' : 'false');
        $this->set('cache_seconds', (string) $validated['cache_seconds']);
        $this->set('low_usage_cache_seconds', (string) $validated['low_usage_cache_seconds']);
        $this->set('regime', (string) $validated['regime']);
        Cache::forget('marketdata:settings');

        return redirect()
            ->route('admin.market-symbols.index')
            ->with('status', 'Market data settings updated.');
    }

    private function set(string $key, string $value): void
    {
        MarketDataSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
