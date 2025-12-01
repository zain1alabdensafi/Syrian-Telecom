<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCallCenterMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // تحقق من كونه موظف callcenter (job_id = 3 أو position = 'callcenter')
        if ($user->job_id == 3 || optional($user->job_offer)->position === 'callcenter') {
            return $next($request);
        }

        return response()->json(['message' => 'Access denied. CallCenter employees only.'], 403);
    }
}
