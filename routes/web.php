<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\StaffAuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Middleware\SetAuthGuard;
use App\Http\Middleware\AuthenticateWithEitherGuard;



// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Redirect root if already logged in
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Login Selection Page
    Route::get('login/selection', [StaffAuthenticatedSessionController::class, 'selection'])->name('login.selection');

    // Participant Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Staff Login
    Route::get('login/staff', [StaffAuthenticatedSessionController::class, 'create'])->name('login.staff');
    Route::post('login/staff', [StaffAuthenticatedSessionController::class, 'store'])->name('login.staff.store');

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

Route::middleware([AuthenticateWithEitherGuard::class, SetAuthGuard::class])->group(function () {
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Permohonan
    Route::resource('permohonan', PermohonanController::class);
    Route::patch('permohonan/{permohonan}/submit', [PermohonanController::class, 'submit'])->name('permohonan.submit');
    Route::get('permohonan/{permohonan}/status', [PermohonanController::class, 'status'])->name('permohonan.status');
});
