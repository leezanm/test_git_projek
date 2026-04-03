<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetAuthGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Check which guard has an authenticated user
        if (Auth::guard('participant')->check()) {
            Auth::shouldUse('participant');
        } elseif (Auth::guard('staff')->check()) {
            Auth::shouldUse('staff');
        } else {
            // If no one is authenticated, default to participant
            Auth::shouldUse('participant');
        }

        return $next($request);
    }
}
