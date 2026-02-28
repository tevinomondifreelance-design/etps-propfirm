<?php

namespace App\Http\Controllers;

use App\Models\ChartDrawing;
use Illuminate\Http\Request;

class ChartDrawingController extends Controller
{
    public function show(Request $request)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
            'interval' => ['required', 'string', 'max:10'],
        ]);

        $drawing = ChartDrawing::query()
            ->where('user_id', $request->user()->id)
            ->where('symbol', strtoupper($validated['symbol']))
            ->where('interval', $validated['interval'])
            ->first();

        return response()->json([
            'symbol' => strtoupper($validated['symbol']),
            'interval' => $validated['interval'],
            'lines' => $drawing?->lines ?? [],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'symbol' => ['required', 'string', 'max:20'],
            'interval' => ['required', 'string', 'max:10'],
            'lines' => ['present', 'array'],
            'lines.*.start' => ['sometimes', 'array'],
            'lines.*.start.time' => ['sometimes', 'integer'],
            'lines.*.start.value' => ['sometimes', 'numeric'],
            'lines.*.end' => ['sometimes', 'array'],
            'lines.*.end.time' => ['sometimes', 'integer'],
            'lines.*.end.value' => ['sometimes', 'numeric'],
        ]);

        $drawing = ChartDrawing::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'symbol' => strtoupper($validated['symbol']),
                'interval' => $validated['interval'],
            ],
            [
                'lines' => $validated['lines'],
            ]
        );

        return response()->json([
            'status' => 'saved',
            'id' => $drawing->id,
        ]);
    }
}
