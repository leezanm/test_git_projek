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
            'no_ssm' => ['required', 'string', 'alpha_num'],
            'password' => ['required'],
        ]);

        // Cari user berdasarkan no_ssm
        $user = \App\Models\User::where('no_ssm', $request->no_ssm)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'no_ssm' => 'No. SSM atau kata laluan tidak sah.',
            ])->onlyInput('no_ssm');
        }

        // Pastikan user adalah peserta
        if ($user->role !== 'participant') {
            return back()->withErrors([
                'no_ssm' => 'Akaun kakitangan tidak boleh masuk melalui portal ini. Sila gunakan portal kakitangan.',
            ])->onlyInput('no_ssm');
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

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah berjaya keluar dari sistem.');
    }
}
//guard('participant')->
