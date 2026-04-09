<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Send after response — non-blocking
        $user = $request->user();
        dispatch(function () use ($user) {
            $user->sendEmailVerificationNotification();
        })->afterResponse();

        return back()->with('status', 'verification-link-sent');
    }
}
