<?php

namespace App\Http\Controllers;

use App\Models\Payout;

class PublicPayoutController extends Controller
{
    public function index()
    {
        $payouts = Payout::query()
            ->where('is_published', true)
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('payouts', compact('payouts'));
    }
}
