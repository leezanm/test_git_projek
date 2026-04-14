<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Papar profil pengguna semasa.
     */
    public function show(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $permohonan = $user->permohonan()
            ->with('ahliProjek')
            ->latest()
            ->first();

        return view('profile.show', compact('user', 'permohonan'));
    }
}
