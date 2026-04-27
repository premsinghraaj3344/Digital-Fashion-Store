<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureShopOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->shop) {
            return response()->json([
                'success' => false,
                'message' => 'You must have a shop to perform this action',
            ], 403);
        }

        return $next($request);
    }
}
