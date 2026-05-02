<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateApiKey
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-Key');

        if (! $apiKey) {
            return response()->json([
                'message' => 'API key required',
            ], 401);
        }

        $validKey = config('app.api_key', env('API_KEY'));

        if ($apiKey !== $validKey) {
            return response()->json([
                'message' => 'Invalid API key',
            ], 401);
        }

        return $next($request);
    }
}
