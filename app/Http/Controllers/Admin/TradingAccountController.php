<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradingAccount;
use Illuminate\Http\Request;

class TradingAccountController extends Controller
{
    public function index()
    {
        $filters = [
            'search' => request('search'),
            'type' => request('type'),
            'status' => request('status'),
            'is_live' => request('is_live'),
        ];

        $accounts = TradingAccount::query()
            ->with('user')
            ->when($filters['search'], function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('account_number', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($filters['type'], function ($query, $type) {
                $query->where('type', $type);
            })
            ->when($filters['status'], function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['is_live'] !== null && $filters['is_live'] !== '', function ($query) use ($filters) {
                $query->where('is_live', (bool) $filters['is_live']);
            })
            ->orderByDesc('id')
            ->paginate(20);

        $accounts->appends($filters);

        $types = TradingAccount::query()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $statuses = TradingAccount::query()
            ->select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');

        return view('admin.accounts.index', compact('accounts', 'filters', 'types', 'statuses'));
    }

    public function updateStatus(Request $request, TradingAccount $account)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:passed,breached,disabled'],
        ]);

        $updates = ['status' => $validated['status']];

        if (in_array($validated['status'], ['breached', 'disabled'], true)) {
            $updates['is_live'] = false;
        }
        if (in_array($validated['status'], ['breached'], true)) {
            $updates['balance'] = 0;
            $updates['equity'] = 0;
        }

        $account->update($updates);

        return redirect()
            ->route('admin.accounts.index')
            ->with('status', "Account #{$account->account_number} marked as {$validated['status']}.");
    }
}
