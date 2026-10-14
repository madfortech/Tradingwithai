<?php

namespace App\Http\Controllers;

use App\Models\StrikeHold;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StrikeHoldController extends Controller
{

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'market' => [
                'required',
                'string',
                'in:NIFTY,SENSEX,BANKNIFTY',
            ],
        ]);

        $records = StrikeHold::query()
            ->where('market', $validated['market'])
            ->latest('hold_date')
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $records,
        ]);
    }

    /**
     * Save Next Day HOLD.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'market' => [
                'required',
                'string',
                'max:20',
                'in:NIFTY,SENSEX,BANKNIFTY',
            ],

            'strike' => [
                'required',
                'integer',
                'min:1',
            ],

            'option_type' => [
                'required',
                'string',
                'in:CE,PE',
            ],

            'expiry' => [
                'nullable',
                'string',
                'max:20',
            ],

            'token' => [
                'nullable',
                'string',
                'max:50',
            ],

            'hold_date' => [
                'required',
                'date',
            ],

            'current_day_price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $strikeHold = StrikeHold::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Strike HOLD saved successfully.',
            'data' => $strikeHold,
        ], 201);
    }

    /**
     * Update next trading day opening price and result.
     */
    public function updateResult(
        Request $request,
        int $id
    ): JsonResponse {

        $validated = $request->validate([
            'contract_next_open' => [
                'required',
                'numeric',
                'min:0',
            ],

            'result' => [
                'required',
                'string',
                'in:GOOD,LOSS',
            ],
        ]);

        $strikeHold = StrikeHold::findOrFail($id);

        $strikeHold->update([
            'contract_next_open' => $validated['contract_next_open'],
            'result' => $validated['result'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Strike HOLD result updated successfully.',
            'data' => $strikeHold,
        ]);
    }

    public function active(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'market' => [
                'required',
                'string',
                'in:NIFTY,SENSEX,BANKNIFTY',
            ],
        ]);

        $hold = StrikeHold::query()
            ->where('market', $validated['market'])
            ->whereNull('result')
            ->latest('hold_date')
            ->latest('id')
            ->first();

        return response()->json([
            'success' => true,
            'data' => $hold,
        ]);
    }
}