<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'no_ssm' => ['required', 'string', 'max:20', 'alpha_num', 'unique:'.User::class],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $normalizedNoSsm = strtoupper($request->string('no_ssm')->trim()->value());
        $pqcId = User::generatePqcId($normalizedNoSsm);

        $user = User::create([
        'name' => $request->company_name,
        'no_ssm' => $normalizedNoSsm,
        'pqc_id' => $pqcId,
        'company_name' => $request->company_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'participant',
    ]);

        Auth::guard('participant')->login($user);
        $request->session()->regenerate();

        // Mark that the registration flow requires email verification for this session.
        $request->session()->put('must_verify_email', true);

        // Send verification email after the response is returned — non-blocking
        dispatch(function () use ($user) {
            $user->sendEmailVerificationNotification();
        })->afterResponse();

        return redirect()->route('verification.notice')->with('success', 'Akaun berjaya dibuat sebagai ' . $request->company_name . '. ID log masuk anda: ' . $pqcId . '. Sila semak e-mel anda untuk mengesahkan akaun dalam tempoh 24 jam.');
    }
}
