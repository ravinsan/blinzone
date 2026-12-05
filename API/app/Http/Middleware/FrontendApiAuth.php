<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FrontendApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token || !hash_equals(
            config('app.frontend_api_token'),
            $token
        )) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized API Access'
            ], 401);
        }

        return $next($request);
    }
}