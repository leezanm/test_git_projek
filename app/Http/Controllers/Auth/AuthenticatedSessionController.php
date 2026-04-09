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
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request for participants.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'pqc_id' => ['required', 'string', 'max:30', 'regex:/^[Pp][Qq][Cc][A-Za-z0-9]+$/'],
            'password' => ['required'],
        ]);

        $pqcId = strtoupper(trim($request->string('pqc_id')->value()));

        // Cari user berdasarkan pqc_id
        $user = \App\Models\User::where('pqc_id', $pqcId)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'pqc_id' => 'ID PQC atau kata laluan tidak sah.',
            ])->onlyInput('pqc_id');
        }

        // Pastikan user adalah peserta
        if ($user->role !== 'participant') {
            return back()->withErrors([
                'pqc_id' => 'Akaun kakitangan tidak boleh masuk melalui portal ini. Sila gunakan portal kakitangan.',
            ])->onlyInput('pqc_id');
        }

        // Login user
        Auth::guard('participant')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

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
