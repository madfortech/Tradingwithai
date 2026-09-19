<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PythonInternalToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = env('PYTHON_INTERNAL_TOKEN');

        $provided = $request->header('X-Python-Internal-Token');

        if (!$expected || !$provided || !hash_equals($expected, $provided)) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        return $next($request);
    }
}