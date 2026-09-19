<?php

namespace App\Http\Controllers;

use App\Services\PythonAuthService;
use App\Services\UniqueKeyService;
use Illuminate\Http\Request;

class PythonAuthController extends Controller
{
    /**
     * Start Python authentication.
     *
     * User must already be logged into Laravel.
     */
    public function authorize(
        Request $request,
        PythonAuthService $pythonAuthService
    ) {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $code = $pythonAuthService->createCode(
            $user->id
        );

        $pythonUrl = rtrim(
            config('app.python_url', 'http://127.0.0.1:8000'),
            '/'
        );

        return redirect(
            $pythonUrl . '/auth/callback?code=' . urlencode($code)
        );
    }


    /**
     * Exchange one-time code for authenticated user/API key.
     */
    public function exchange(
        Request $request,
        PythonAuthService $pythonAuthService,
        UniqueKeyService $uniqueKeyService
    ) {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        $userId = $pythonAuthService->consumeCode(
            $request->input('code')
        );

        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired authentication code',
            ], 401);
        }

        $user = \App\Models\User::find($userId);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $apiKey = \App\Models\UniqueKey::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->first();

        if (!$apiKey) {
            $plainKey = $uniqueKeyService->generate(
                $user->id
            );
        } else {
            /*
             * Existing API key cannot be recovered because
             * only its hash is stored.
             *
             * For this reason, create a fresh key.
             */
            $plainKey = $uniqueKeyService->regenerate(
                $user->id
            );
        }

        return response()->json([
            'status' => true,
            'authenticated' => true,
            'api_key' => $plainKey,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}