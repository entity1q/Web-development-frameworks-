<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized. Please provide a valid JWT token.'], Response::HTTP_UNAUTHORIZED);
        }

        $allowedRoles = array_map('strtolower', $roles);

        if (!in_array(strtolower((string) $user->role), $allowedRoles, true)) {
            return response()->json([
                'error' => 'Forbidden. Your role (' . $user->role . ') does not have access to this action.',
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
