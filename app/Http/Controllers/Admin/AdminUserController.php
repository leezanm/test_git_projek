<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->whereIn('role', User::manageableRoles())
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $roles = User::manageableRoles();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $roles = User::manageableRoles();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in($roles)],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ], [
            'role.in' => 'Peranan tidak sah. Sila pilih salah satu peranan yang disediakan.',
            'password.min' => 'Kata laluan mesti sekurang-kurangnya 12 aksara.',
        ]);

        try {
            $createdUser = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'no_ssm' => null,
                'pqc_id' => null,
                'company_name' => null,
            ]);
        } catch (Throwable $e) {
            Log::error('Admin gagal cipta akaun.', [
                'email' => $validated['email'] ?? null,
                'role' => $validated['role'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['user' => 'Akaun tidak berjaya disimpan. Sila cuba semula atau hubungi pentadbir sistem.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'Akaun '.$createdUser->name.' ('.$createdUser->role_label.') berjaya dicipta.');
    }

    public function edit(User $user): View
    {
        abort_unless(in_array($user->role, User::manageableRoles(), true), 404);

        $roles = User::manageableRoles();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role, User::manageableRoles(), true), 404);

        $roles = User::manageableRoles();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in($roles)],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ], [
            'role.in' => 'Peranan tidak sah. Sila pilih salah satu peranan yang disediakan.',
            'password.min' => 'Kata laluan mesti sekurang-kurangnya 12 aksara.',
        ]);

        $oldName = $user->name;

        $user->name = $validated['name'];
        $user->email = strtolower($validated['email']);
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        try {
            $user->save();
        } catch (Throwable $e) {
            Log::error('Admin gagal kemas kini akaun.', [
                'user_id' => $user->id,
                'email' => $validated['email'] ?? null,
                'role' => $validated['role'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['user' => 'Akaun tidak berjaya dikemas kini. Sila cuba semula.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'Akaun '.$oldName.' berjaya dikemas kini kepada '.$user->name.' ('.$user->role_label.').');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless(in_array($user->role, array_merge(User::manageableRoles(), [User::ROLE_PARTICIPANT]), true), 404);

        if (Auth::id() === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak boleh padam akaun sendiri.']);
        }

        if ($user->isAdmin() && User::query()->where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->withErrors(['user' => 'Sistem mesti mempunyai sekurang-kurangnya seorang admin.']);
        }

        $deletedName = $user->name;
        $deletedRole = $user->role_label;

        $user->delete();

        $redirectTo = $request->input('redirect_to');

        return redirect()->to($redirectTo ?: route('admin.users.index'))
            ->with('success', 'Akaun '.$deletedName.' ('.$deletedRole.') berjaya dipadam.');
    }
}
