<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PythonInternalToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = config('services.python.internal_token');

        $provided = $request->header('X-Python-Internal-Token');

        if (
            !is_string($expected) ||
            $expected === '' ||
            !is_string($provided) ||
            $provided === '' ||
            !hash_equals($expected, $provided)
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }
        return $next($request);
    }
}