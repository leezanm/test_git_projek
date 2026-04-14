<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Papar halaman tetapan.
     */
    public function edit(Request $request): View
    {
        return view('settings.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Kemaskini kata laluan pengguna.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Ruangan kata laluan semasa diperlukan.',
            'current_password.current_password' => 'Kata laluan semasa tidak tepat.',
            'new_password.required' => 'Ruangan kata laluan baharu diperlukan.',
            'new_password.min' => 'Kata laluan baharu mesti sekurang-kurangnya 8 aksara.',
            'new_password.confirmed' => 'Pengesahan kata laluan baharu tidak sepadan.',
        ]);

        $request->user()->update([
            'password' => $validated['new_password'],
        ]);

        return back()->with('success', __('ui.password_updated'));
    }

    /**
     * Tukar tema antaramuka.
     */
    public function toggleTheme(Request $request): RedirectResponse
    {
        $user = $request->user();
        $nextTheme = $user->theme_preference === 'dark' ? 'light' : 'dark';

        $user->update([
            'theme_preference' => $nextTheme,
        ]);

        return back()->with('success', __('ui.preferences_updated'));
    }

    /**
     * Tukar bahasa antaramuka.
     */
    public function toggleLanguage(Request $request): RedirectResponse
    {
        $user = $request->user();
        $nextLocale = $user->locale_preference === 'en' ? 'ms' : 'en';

        $user->update([
            'locale_preference' => $nextLocale,
        ]);

        app()->setLocale($nextLocale);

        return back()->with('success', __('ui.preferences_updated'));
    }
}
