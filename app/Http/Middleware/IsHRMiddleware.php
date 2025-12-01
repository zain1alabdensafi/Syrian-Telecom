<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsHRMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // تحقق من كونه موظف HR (job_id = 4 أو position = 'HR')
        if ($user->job_id == 4 || optional($user->job_offer)->position === 'HR') {
            return $next($request);
        }

        return response()->json(['message' => 'Access denied. CallCenter employees only.'], 403);
    }
}
