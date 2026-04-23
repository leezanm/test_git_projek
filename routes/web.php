<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SystemManagementController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PerjanjianController;
use App\Http\Controllers\SerahanDokumenController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\GuestPreferenceController;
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
    app()->setLocale(session('guest_locale', config('app.locale')));

    $liveStats = [
        'direkod' => Permohonan::query()->count(),
        'dalam_semakan' => Permohonan::query()->whereIn('status', ['Baru', 'Sedang Diproses', 'Semakan Perjanjian'])->count(),
        'lulus_selesai' => Permohonan::query()->whereIn('status', ['Diluluskan', 'Selesai Perjanjian'])->count(),
    ];

    return view('welcome', compact('liveStats'));
})->name('landing');

Route::patch('preferences/guest-theme-toggle', [GuestPreferenceController::class, 'toggleTheme'])->name('guest.preferences.theme.toggle');
Route::patch('preferences/guest-language-toggle', [GuestPreferenceController::class, 'toggleLanguage'])->name('guest.preferences.language.toggle');

// Redirect root if already logged in
Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::middleware('guest:participant,staff')->group(function () {
    // Single unified Login Page
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

Route::middleware([AuthenticateWithEitherGuard::class, SetAuthGuard::class])->group(function () {
    // Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Email Verification Routes (accessible before verified)
    Route::get('/email/verify', function (\Illuminate\Http\Request $request) {
        if ($request->boolean('verified_via_link') && $request->user()?->hasVerifiedEmail()) {
            return view('auth.verify-email', ['verifiedViaLink' => true]);
        }

        if ($request->user()?->hasVerifiedEmail()) {
            return redirect()->route('dashboard', ['verified' => 1]);
        }

        return view('auth.verify-email', ['verifiedViaLink' => false]);
    })->name('verification.notice');

    Route::get('/email/verify/status', function (\Illuminate\Http\Request $request) {
        $verified = (bool) $request->user()?->hasVerifiedEmail();

        return response()->json([
            'verified' => $verified,
            'redirect_url' => $verified ? route('dashboard', ['verified' => 1]) : null,
        ]);
    })->name('verification.status');

    Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::middleware('participant.verified')->group(function () {
        // Dashboard
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('profil-saya', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('tetapan', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::patch('tetapan/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
        Route::patch('tetapan/theme-toggle', [SettingsController::class, 'toggleTheme'])->name('settings.theme.toggle');
        Route::patch('tetapan/language-toggle', [SettingsController::class, 'toggleLanguage'])->name('settings.language.toggle');

        // Admin module
        Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('users', AdminUserController::class)->except(['show']);
            Route::get('pengurusan-sistem', [SystemManagementController::class, 'index'])->name('system-management.index');
            Route::post('pengurusan-sistem/tahap-trl', [SystemManagementController::class, 'storeTahapTrl'])->name('system-management.tahap-trl.store');
            Route::delete('pengurusan-sistem/tahap-trl/{tahapTrl}', [SystemManagementController::class, 'destroyTahapTrl'])->name('system-management.tahap-trl.destroy');
            Route::post('pengurusan-sistem/kategori-cadangan', [SystemManagementController::class, 'storeKategoriCadangan'])->name('system-management.kategori-cadangan.store');
            Route::delete('pengurusan-sistem/kategori-cadangan/{kategoriCadangan}', [SystemManagementController::class, 'destroyKategoriCadangan'])->name('system-management.kategori-cadangan.destroy');
            Route::post('pengurusan-sistem/kategori-syarikat', [SystemManagementController::class, 'storeKategoriSyarikat'])->name('system-management.kategori-syarikat.store');
            Route::delete('pengurusan-sistem/kategori-syarikat/{kategoriSyarikat}', [SystemManagementController::class, 'destroyKategoriSyarikat'])->name('system-management.kategori-syarikat.destroy');
        });

        // Fasa Permohonan
        Route::resource('permohonan', PermohonanController::class);
        Route::patch('permohonan/{permohonan}/submit', [PermohonanController::class, 'submit'])->name('permohonan.submit');
        Route::get('permohonan/{permohonan}/ahli/{ahli}/cv', [PermohonanController::class, 'downloadAhliCv'])->name('permohonan.ahli-cv');
        Route::get('permohonan/{permohonan}/dokumen/{field}', [PermohonanController::class, 'downloadDokumen'])->name('permohonan.dokumen.download');
        Route::get('permohonan/{permohonan}/dokumen/{field}/preview', [PermohonanController::class, 'previewDokumen'])->name('permohonan.dokumen.preview');

        // Workflow actions
        Route::patch('permohonan/{permohonan}/semak', [PermohonanController::class, 'semak'])->name('permohonan.semak');
        Route::patch('permohonan/{permohonan}/sahkan', [PermohonanController::class, 'sahkan'])->name('permohonan.sahkan');
        Route::patch('permohonan/{permohonan}/hantar-balik', [PermohonanController::class, 'hantarBalik'])->name('permohonan.hantar-balik');
        Route::patch('permohonan/{permohonan}/pengesahan', [PermohonanController::class, 'pengesahan'])->name('permohonan.pengesahan');
        Route::patch('permohonan/{permohonan}/aktif-perjanjian', [PermohonanController::class, 'aktifPerjanjian'])->name('permohonan.aktif-perjanjian');
        Route::post('permohonan/{permohonan}/upload-surat-tawaran', [PermohonanController::class, 'uploadSuratTawaranPenawaran'])->name('permohonan.upload-surat-tawaran');
        Route::get('permohonan/{permohonan}/surat-tawaran/download', [PermohonanController::class, 'downloadSuratTawaranPenawaran'])->name('permohonan.surat-tawaran.download');
        Route::patch('permohonan/{permohonan}/aktif-serahan', [PermohonanController::class, 'aktifSerahan'])->name('permohonan.aktif-serahan');
        Route::patch('permohonan/{permohonan}/revert', [PermohonanController::class, 'revert'])->name('permohonan.revert');

        // Fasa Perjanjian
        Route::get('permohonan/{permohonan}/perjanjian', [PerjanjianController::class, 'index'])->name('perjanjian.index');
        Route::get('permohonan/{permohonan}/perjanjian/template/{document}', [PerjanjianController::class, 'downloadTemplate'])->name('perjanjian.template.download');
        Route::post('permohonan/{permohonan}/perjanjian/upload/{document}', [PerjanjianController::class, 'uploadDocument'])->name('perjanjian.upload');
        Route::post('permohonan/{permohonan}/perjanjian/submit', [PerjanjianController::class, 'submitParticipantDocuments'])->name('perjanjian.submit');
        Route::patch('permohonan/{permohonan}/perjanjian/verify/{document}', [PerjanjianController::class, 'verifyDocument'])->name('perjanjian.verify');
        Route::post('permohonan/{permohonan}/perjanjian/sekretariat-sahkan', [PerjanjianController::class, 'sekretariatSahkan'])->name('perjanjian.sekretariat-sahkan');
        Route::post('permohonan/{permohonan}/perjanjian/return-feedback', [PerjanjianController::class, 'returnFeedbackToParticipant'])->name('perjanjian.return-feedback');
        Route::patch('permohonan/{permohonan}/perjanjian/pengesahan', [PerjanjianController::class, 'pengesahanKetuaPmo'])->name('perjanjian.pengesahan');
        Route::get('permohonan/{permohonan}/perjanjian/dokumen/{document}', [PerjanjianController::class, 'downloadUploaded'])->name('perjanjian.document.download');
        Route::get('permohonan/{permohonan}/perjanjian/dokumen/{document}/preview', [PerjanjianController::class, 'previewUploaded'])->name('perjanjian.document.preview');

        // Fasa Serahan Dokumen
        Route::get('permohonan/{permohonan}/serahan-dokumen', [SerahanDokumenController::class, 'index'])->name('serahan.index');
        Route::get('permohonan/{permohonan}/serahan-dokumen/template/{document}', [SerahanDokumenController::class, 'downloadTemplate'])->name('serahan.template.download');
        Route::post('permohonan/{permohonan}/serahan-dokumen/upload/{document}', [SerahanDokumenController::class, 'uploadDocument'])->name('serahan.upload');
        Route::post('permohonan/{permohonan}/serahan-dokumen/submit', [SerahanDokumenController::class, 'submitParticipantDocuments'])->name('serahan.submit');
        Route::patch('permohonan/{permohonan}/serahan-dokumen/verify/{document}', [SerahanDokumenController::class, 'verifyDocument'])->name('serahan.verify');
        Route::patch('permohonan/{permohonan}/serahan-dokumen/pengesahan', [SerahanDokumenController::class, 'pengesahanKetuaPmo'])->name('serahan.pengesahan');
            Route::post('permohonan/{permohonan}/serahan-dokumen/sekretariat-sahkan', [SerahanDokumenController::class, 'sekretariatSahkan'])->name('serahan.sekretariat-sahkan');
        Route::get('permohonan/{permohonan}/serahan-dokumen/dokumen/{document}', [SerahanDokumenController::class, 'downloadUploaded'])->name('serahan.document.download');
        Route::get('permohonan/{permohonan}/serahan-dokumen/dokumen/{document}/preview', [SerahanDokumenController::class, 'previewUploaded'])->name('serahan.document.preview');
    });
});
