<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PythonAuthService
{
    /**
     * Create a short-lived one-time authentication code.
     */
    public function createCode(int $userId): string
    {
        $code = Str::random(64);

        Cache::put(
            'python_auth:' . $code,
            $userId,
            now()->addMinutes(2)
        );

        return $code;
    }

    /**
     * Consume one-time authentication code.
     */
    public function consumeCode(string $code): ?int
    {
        $key = 'python_auth:' . $code;

        $userId = Cache::get($key);

        if (!$userId) {
            return null;
        }

        // One-time use
        Cache::forget($key);

        return (int) $userId;
    }
}