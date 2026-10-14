<?php

namespace App\Http\Controllers;

use App\Models\Scalping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScalpingController extends Controller
{
    /**
     * API: Get scalping records.
     */
    public function index(Request $request)
    {
        $query = Scalping::query();


        // MARKET FILTER
        if ($request->filled('market')) {

            $query->where(
                'market',
                strtoupper($request->input('market'))
            );

        }


        // CE / PE FILTER
        if ($request->filled('option_type')) {

            $query->where(
                'option_type',
                strtoupper($request->input('option_type'))
            );

        }


        // LATEST FIRST
        $query->latest();


        // FILTERED STATS
        $slHitCount = (clone $query)
            ->where('sl_hit', true)
            ->count();


        $resistanceBreakCount = (clone $query)
            ->whereNotNull('resistance_break_pct')
            ->count();
        
        $totalCount = (clone $query)->count();

        $slHitRatio = $totalCount > 0
            ? round(($slHitCount / $totalCount) * 100, 2)
            : 0;


        // PAGINATION
        $scalpings = $query
            ->paginate(50)
            ->withQueryString();


        return view('scalping.index', [
            'scalpings' => $scalpings,
            'slHitCount' => $slHitCount,
            'slHitRatio' => $slHitRatio,
            'resistanceBreakCount' => $resistanceBreakCount,
        ]);
    }

    /**
     * API: Save Python scalping analysis.
     *
     * Python sends:
     * market, strike, option_type, timeframe,
     * support, resistance, sl
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'market' => 'required|string|max:20',

            'strike' => 'required|integer|min:0',

            'option_type' => 'required|in:CE,PE',

            'timeframes' => 'required|array|min:1|max:4',

            'timeframes.*.timeframe' =>
                'required|string|max:20',

            'timeframes.*.support' =>
                'nullable|numeric',

            'timeframes.*.resistance' =>
                'nullable|numeric',

            'timeframes.*.sl' =>
                'nullable|numeric',
        ]);

        $records = [];

        foreach ($validated['timeframes'] as $timeframe) {

            $records[] = Scalping::create([
                'market' => strtoupper(
                    $validated['market']
                ),

                'strike' =>
                    $validated['strike'],

                'option_type' => strtoupper(
                    $validated['option_type']
                ),

                'timeframe' =>
                    $timeframe['timeframe'],

                'support' =>
                    $timeframe['support'] ?? null,

                'resistance' =>
                    $timeframe['resistance'] ?? null,

                'sl' =>
                    $timeframe['sl'] ?? null,

                'sl_hit' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $records,
        ], 201);
    }

    /**
     * API: Update only the result.
     *
     * Python / monitoring logic decides:
     * - SL hit
     * - resistance break %
     * - support break %
     */
    public function updateResult(
        Request $request,
        int $id
    ): JsonResponse {
        $validated = $request->validate([
            'sl_hit' => 'nullable|boolean',
            'resistance_break_pct' => 'nullable|numeric|min:0',
            'support_break_pct' => 'nullable|numeric|min:0',
        ]);

        $scalping = Scalping::findOrFail($id);

        $scalping->update($validated);

        return response()->json([
            'success' => true,
            'data' => $scalping->fresh(),
        ]);
    }

    /**
     * Web: Scalping resource page.
    */
    public function view(): View
    {
        $scalpings = Scalping::query()
            ->latest('created_at')
            ->paginate(50);

        return view(
            'scalping.index',
            compact('scalpings')
        );
    }

    /**
     * API: Get one record.
     */
    public function show(int $id): JsonResponse
    {
        $scalping = Scalping::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $scalping,
        ]);
    }
}
