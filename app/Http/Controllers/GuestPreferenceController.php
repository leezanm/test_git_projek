<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GuestPreferenceController extends Controller
{
    public function toggleTheme(Request $request): RedirectResponse
    {
        $currentTheme = $request->session()->get('guest_theme', 'light');
        $nextTheme = $currentTheme === 'dark' ? 'light' : 'dark';

        $request->session()->put('guest_theme', $nextTheme);

        return back();
    }

    public function toggleLanguage(Request $request): RedirectResponse
    {
        $currentLocale = $request->session()->get('guest_locale', 'ms');
        $nextLocale = $currentLocale === 'en' ? 'ms' : 'en';

        $request->session()->put('guest_locale', $nextLocale);

        return back();
    }
}