<?php

namespace App\Http\Controllers;

use App\Models\User;

class TraderRankingController extends Controller
{
    public function index()
    {
        $traders = User::query()
            ->where('role', 'trader')
            ->with('metric')
            ->orderByDesc('id')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        return view('rankings', compact('traders'));
    }
}
