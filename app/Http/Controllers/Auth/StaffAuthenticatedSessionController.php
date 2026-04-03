<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffAuthenticatedSessionController extends Controller
{
    /**
     * Display the staff login view.
     */
    public function create(): View
    {
        return view('auth.login-staff');
    }

    /**
     * Handle an incoming staff authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cari user berdasarkan email
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Alamat emel atau kata laluan tidak sah.',
            ])->onlyInput('email');
        }

        // Pastikan user bukan peserta
        if ($user->role === 'participant') {
            return back()->withErrors([
                'email' => 'Akaun peserta tidak boleh masuk melalui portal ini. Sila gunakan portal peserta.',
            ])->onlyInput('email');
        }

        // Login user
        Auth::guard('staff')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang kembali!');
    }

    /**
     * Display the login selection view.
     */
    public function selection(): View
    {
        return view('auth.login-selection');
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

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berjaya keluar dari sistem.');
    }
}
