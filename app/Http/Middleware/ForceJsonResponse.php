<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJsonResponse
{
    public function handle(Request $request, Closure $next)
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        // Handle validation errors to return JSON
        if ($response->status() === 422) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $response->getData()->errors ?? []
            ], 422);
        }

        return $response;
    }
}
