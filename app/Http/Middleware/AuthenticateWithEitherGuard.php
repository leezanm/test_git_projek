<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateWithEitherGuard
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated via either participant or staff guard
        if (Auth::guard('participant')->check() || Auth::guard('staff')->check()) {
            return $next($request);
        }

        // Recovery path for legacy sessions that were logged into the default web guard
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            Auth::guard('web')->logout();

            if ($user && $user->role === 'participant') {
                Auth::guard('participant')->login($user);
            } elseif ($user) {
                Auth::guard('staff')->login($user);
            }

            $request->session()->regenerate();

            return $next($request);
        }

        return redirect()->route('login.selection')->with('warning', 'Sila log masuk terlebih dahulu.');
    }
}
