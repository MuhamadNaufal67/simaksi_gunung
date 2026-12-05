<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IntegrationTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = (string) config('services.integration_token');

        // Refuse everything while no token is configured, so an empty
        // "Bearer" header can never match.
        if ($token === '') {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $header = trim((string) $request->header('Authorization'));

        if (! hash_equals('Bearer '.$token, $header)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
