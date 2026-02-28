<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            $stats = [
                'users' => \App\Models\User::count(),
                'active_challenges' => \App\Models\Challenge::where('status', 'active')->count(),
                'breached_accounts' => \App\Models\TradingAccount::where('status', 'breached')->count(),
                'total_trades' => \App\Models\Trade::count(),
            ];

            $certificates = \App\Models\Certificate::query()
                ->orderByDesc('issued_at')
                ->limit(20)
                ->get();

            return view('admin.superadmin-dashboard', compact('stats', 'certificates'));
        }

        return view('admin.dashboard');
    }
}
