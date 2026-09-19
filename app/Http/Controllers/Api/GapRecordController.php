<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GapRecord;
use Illuminate\Http\Request;

class GapRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = GapRecord::query();

        if ($request->filled('token')) {
            $query->where('token', $request->token);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('interval')) {
            $query->where('interval', $request->interval);
        }

        return response()->json(
            $query->orderByDesc('gap_date')
                  ->orderByDesc('id')
                  ->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'token'       => 'required|string',
            'symbol'      => 'nullable|string',
            'type'        => 'nullable|string|max:10',
            'gap_date'    => 'required|date',
            'interval'    => 'required|string|max:30',
            'gap_type'    => 'required|string|max:20',
            'gap_from'    => 'required|numeric',
            'gap_to'      => 'required|numeric',
            'gap_size'    => 'required|numeric',
            'status'      => 'nullable|string|max:30',
            'filled_date' => 'nullable|date',
        ]);

        /*
         * Default status
         */
        if (empty($data['status'])) {
            $data['status'] = 'open';
        }

        /*
         * Prevent duplicate Gap records.
         *
         * Same:
         * token + interval + gap_date + gap_type + gap_from + gap_to
         *
         * will return the existing record instead of creating duplicate.
         */
        $record = GapRecord::firstOrCreate(
            [
                'token'     => $data['token'],
                'interval'  => $data['interval'],
                'gap_date'  => $data['gap_date'],
                'gap_type'  => $data['gap_type'],
                'gap_from'  => $data['gap_from'],
                'gap_to'    => $data['gap_to'],
            ],
            $data
        );

        return response()->json([
            'success' => true,
            'created' => $record->wasRecentlyCreated,
            'data'    => $record,
        ], $record->wasRecentlyCreated ? 201 : 200);
    }

    public function show(GapRecord $gapRecord)
    {
        return response()->json([
            'success' => true,
            'data'    => $gapRecord,
        ]);
    }

    public function update(Request $request, GapRecord $gapRecord)
    {
        $data = $request->validate([
            'status'      => 'sometimes|string|max:30',
            'filled_date' => 'nullable|date',
            'gap_from'    => 'sometimes|numeric',
            'gap_to'      => 'sometimes|numeric',
            'gap_size'    => 'sometimes|numeric',
        ]);

        $gapRecord->update($data);

        return response()->json([
            'success' => true,
            'data'    => $gapRecord->fresh(),
        ]);
    }
}