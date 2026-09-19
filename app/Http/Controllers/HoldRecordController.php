<?php

namespace App\Http\Controllers;

use App\Models\HoldRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HoldRecordController extends Controller
{
    /**
     * Get all HOLD records.
     */
    public function index(): JsonResponse
    {
        $records = HoldRecord::orderByDesc('hold_date')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $records,
        ]);
    }

    /**
     * Create a new HOLD record.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'string', 'max:20'],
            'strike' => ['required', 'string', 'max:50'],
            'expiry' => ['required', 'string', 'max:30'],
            'token' => ['nullable', 'string', 'max:100'],
            'symbol' => ['nullable', 'string', 'max:100'],

            'hold_date' => ['required', 'date'],
            'next_trading_date' => ['nullable', 'date'],

            'entry_price' => ['nullable', 'numeric'],
            'next_day_open' => ['nullable', 'numeric'],
            'peak_price' => ['nullable', 'numeric'],
            'final_price' => ['nullable', 'numeric'],

            'peak_gain_pct' => ['nullable', 'numeric'],
            'final_gain_pct' => ['nullable', 'numeric'],

            'result' => ['nullable', 'string', 'max:30'],
            'tracking' => ['nullable'],
        ]);

        $record = HoldRecord::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'HOLD record created successfully.',
            'data' => $record,
        ], 201);
    }

    /**
     * Get one HOLD record.
     */
    public function show(HoldRecord $holdRecord): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $holdRecord,
        ]);
    }

    /**
     * Update HOLD / next-day tracking data.
     */
    public function update(
        Request $request,
        HoldRecord $holdRecord
    ): JsonResponse {
        $validated = $request->validate([
            'next_trading_date' => ['nullable', 'date'],

            'entry_price' => ['nullable', 'numeric'],
            'next_day_open' => ['nullable', 'numeric'],
            'peak_price' => ['nullable', 'numeric'],
            'final_price' => ['nullable', 'numeric'],

            'peak_gain_pct' => ['nullable', 'numeric'],
            'final_gain_pct' => ['nullable', 'numeric'],

            'result' => ['nullable', 'string', 'max:30'],
            'tracking' => ['nullable', 'array'],
        ]);

        $holdRecord->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'HOLD record updated successfully.',
            'data' => $holdRecord->fresh(),
        ]);
    }
}