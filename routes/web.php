<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerjanjianController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\StaffAuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Middleware\SetAuthGuard;
use App\Http\Middleware\AuthenticateWithEitherGuard;
use App\Models\Permohonan;



// Landing Page
Route::get('/', function () {
    $liveStats = [
        'direkod' => Permohonan::query()->count(),
        'dalam_semakan' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Semakan Perjanjian'])->count(),
        'lulus_selesai' => Permohonan::query()->whereIn('status', ['Diluluskan', 'Selesai Perjanjian'])->count(),
    ];

    return view('welcome', compact('liveStats'));
})->name('landing');

// Redirect root if already logged in
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::middleware('guest:participant,staff')->group(function () {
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

    // Email Verification Routes (accessible before verified)
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::middleware('participant.verified')->group(function () {
        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Modul Permohonan
        Route::resource('permohonan', PermohonanController::class);
        Route::patch('permohonan/{permohonan}/submit', [PermohonanController::class, 'submit'])->name('permohonan.submit');
        Route::get('permohonan/{permohonan}/status', [PermohonanController::class, 'status'])->name('permohonan.status');

        // Modul Perjanjian
        Route::get('permohonan/{permohonan}/perjanjian', [PerjanjianController::class, 'index'])->name('perjanjian.index');
        Route::get('permohonan/{permohonan}/perjanjian/template/{document}', [PerjanjianController::class, 'downloadTemplate'])->name('perjanjian.template.download');
        Route::post('permohonan/{permohonan}/perjanjian/upload/{document}', [PerjanjianController::class, 'uploadDocument'])->name('perjanjian.upload');
        Route::post('permohonan/{permohonan}/perjanjian/submit', [PerjanjianController::class, 'submitParticipantDocuments'])->name('perjanjian.submit');
        Route::patch('permohonan/{permohonan}/perjanjian/verify/{document}', [PerjanjianController::class, 'verifyDocument'])->name('perjanjian.verify');
        Route::get('permohonan/{permohonan}/perjanjian/dokumen/{document}', [PerjanjianController::class, 'downloadUploaded'])->name('perjanjian.document.download');
        Route::get('permohonan/{permohonan}/perjanjian/dokumen/{document}/preview', [PerjanjianController::class, 'previewUploaded'])->name('perjanjian.document.preview');
    });
});
