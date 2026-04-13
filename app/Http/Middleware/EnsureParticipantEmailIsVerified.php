<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class EnsureParticipantEmailIsVerified
{
    /**
     * Handle an incoming request.
     * Only enforce email verification for participants, not staff/admin.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::guard('participant')->user() ?? Auth::guard('staff')->user();

        if (!$user) {
            return $next($request);
        }

        // Skip verification check for staff and admin roles
        if (in_array($user->role, ['staff', 'admin'])) {
            return $next($request);
        }

        // Only enforce verification if the registration flow set the session flag.
        // This keeps email verification required after registration, but does
        // not block users who log in normally from accessing the dashboard.
        if ($request->session()->get('must_verify_email')) {
            if ($user instanceof MustVerifyEmail && !$user->hasVerifiedEmail()) {
                return $request->expectsJson()
                    ? abort(403, 'Your email address is not verified.')
                    : redirect()->route('verification.notice');
            }
        }

        return $next($request);
    }
}
