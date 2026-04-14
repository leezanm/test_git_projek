<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        app()->setLocale(session('guest_locale', config('app.locale')));

        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request for participants.
     */
    public function store(Request $request): RedirectResponse
    {
        // Unified login: accept either PQC ID (participant) or email (staff).
        // Support legacy form which posts `pqc_id` (participant-only view).
        $messages = [
            'identifier.required' => 'Ruangan pengenalan diperlukan.',
            'identifier.string' => 'Ruangan pengenalan mesti teks.',
            'identifier.max' => 'Ruangan pengenalan terlalu panjang.',
            'identifier.email' => 'Sila masukkan alamat emel yang sah.',
            'pqc_id.required' => 'Ruangan ID PQC diperlukan.',
            'pqc_id.regex' => 'Format ID PQC tidak sah.',
            'password.required' => 'Ruangan kata laluan diperlukan.',
        ];

        if ($request->filled('pqc_id')) {
            $request->validate([
                'pqc_id' => ['required', 'string', 'max:30', 'regex:/^[Pp][Qq][Cc][A-Za-z0-9]+$/'],
                'password' => ['required'],
            ], $messages);

            $identifier = strtoupper(trim($request->string('pqc_id')->value()));

            // Treat as PQC ID participant login below by normal flow
            $isPqcId = true;
        } else {
            $request->validate([
                'identifier' => ['required', 'string', 'max:255'],
                'password' => ['required'],
            ], $messages);

            $identifier = trim($request->string('identifier')->value());
            $isPqcId = false;
        }

        // Determine if identifier looks like an email
        if (!$isPqcId && str_contains($identifier, '@')) {
            $request->validate(['identifier' => ['required', 'email']]);

            $user = \App\Models\User::where('email', $identifier)->first();

            if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
                return back()->withErrors([
                    'identifier' => 'Alamat emel atau kata laluan tidak sah.',
                ])->onlyInput('identifier');
            }

            // Prevent participants logging in with email on staff flow
            if ($user->role === 'participant') {
                return back()->withErrors([
                    'identifier' => 'Akaun peserta tidak boleh masuk menggunakan emel. Sila gunakan ID PQC.',
                ])->onlyInput('identifier');
            }

            // Staff login
            Auth::guard('staff')->login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Ensure any leftover registration verification flag is removed for normal logins
            $request->session()->forget('must_verify_email');

            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali!');
        }

        // Otherwise treat as PQC ID for participant
        $pqcId = strtoupper($identifier);

        $user = \App\Models\User::where('pqc_id', $pqcId)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'identifier' => 'ID atau kata laluan tidak sah.',
            ])->onlyInput('identifier');
        }

        if ($user->role !== 'participant') {
            return back()->withErrors([
                'identifier' => 'Akaun kakitangan tidak boleh masuk menggunakan ID PQC.',
            ])->onlyInput('identifier');
        }

        Auth::guard('participant')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Ensure any leftover registration verification flag is removed for normal logins
        $request->session()->forget('must_verify_email');

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali!');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Determine which guard needs to be logged out
        if (Auth::guard('participant')->check()) {
            Auth::guard('participant')->logout();
        } elseif (Auth::guard('staff')->check()) {
            Auth::guard('staff')->logout();
        }

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berjaya keluar dari sistem.');
    }
}
//guard('participant')->
