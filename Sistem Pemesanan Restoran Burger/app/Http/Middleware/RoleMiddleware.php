<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $allowed = array_map(fn(string $role) => UserRole::from($role), $roles);
        $user = $request->user();

        if ($user === null || ! in_array($user->role, $allowed, true)) {
            return response()->json(['message' => 'Anda tidak memiliki akses ke endpoint ini'], 403);
        }

        return $next($request);
    }
}
