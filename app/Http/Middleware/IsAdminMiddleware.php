<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user(); // عبر Sanctum

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // شرط job_id = 2 أو أن الوظيفة 'Admin'
        if ($user->job_id == 2 || optional($user->job_offer)->position === 'Admin' ||$user->job_id == 3 || optional($user->job_offer)->position === 'callcenter') {
            return $next($request);
        }

        return response()->json(['message' => 'Access denied..'], 403);
    }
}
