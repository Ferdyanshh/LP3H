<?php

use App\Http\Controllers\Admin\EvaluasiController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\PenilaianController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\TesController;
use App\Http\Controllers\UjiPraktikController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.index')->name('index');
Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::view('/layanan', 'pages.layanan')->name('layanan');
Route::view('/kontak', 'pages.kontak')->name('kontak');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('daftar.store');

    Route::get('/lupa-password', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetOtp'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/lupa-password/otp', [AuthController::class, 'showOtpForm'])->name('password.otp.form');
    Route::post('/lupa-password/otp', [AuthController::class, 'resetPasswordWithOtp'])
        ->middleware('throttle:10,1')
        ->name('password.otp.reset');
    Route::post('/lupa-password/otp/kirim-ulang', [AuthController::class, 'resendResetOtp'])
        ->middleware('throttle:5,1')
        ->name('password.otp.resend');
});

Route::middleware('auth')->group(function () {
    Route::get('/email/verifikasi', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verifikasi/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verifikasi/kirim-ulang', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::post('/email/verifikasi/lewati-demo', [EmailVerificationController::class, 'skipLocalDemo'])
        ->middleware('throttle:6,1')
        ->name('verification.skip-local-demo');

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('verified')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout_user');

    Route::get('/profil', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [UserProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/tugas/{tugas}/lampiran/{field}', [UjiPraktikController::class, 'download'])
        ->name('tugas.attachment');

    Route::middleware(['verified', 'role:peserta'])->group(function () {
        Route::view('/module', 'modul.index')->name('module');
        Route::view('/module1', 'modul.modul1')->name('module1');
        Route::view('/module2', 'modul.modul2')->name('module2');
        Route::view('/module3', 'modul.modul3')->name('module3');

        Route::get('/pre-test', [TesController::class, 'show'])->defaults('jenis', 'pre')->name('pre_test');
        Route::get('/post-test', [TesController::class, 'show'])->defaults('jenis', 'post')->name('post_test');
        Route::post('/submit_pre_test', [TesController::class, 'submit'])->defaults('jenis', 'pre')->name('submit_pre_test');
        Route::post('/submit_post_test', [TesController::class, 'submit'])->defaults('jenis', 'post')->name('submit_post_test');

        Route::view('/uji-praktik', 'uji_praktik.index')->name('uji_praktik');
        Route::view('/katalog-bahan', 'uji_praktik.katalog-bahan')->name('katalog_bahan');
        Route::view('/daftar-kbli', 'uji_praktik.daftar-kbli')->name('daftar_kbli');
        Route::view('/pelatihan-nib', 'uji_praktik.pelatihan-nib')->name('pelatihan_nib');
        Route::view('/pelatihan-sihalal', 'uji_praktik.pelatihan-sihalal')->name('pelatihan_sihalal');
        Route::get('/input-tugas', [UjiPraktikController::class, 'create'])->name('input_tugas');
        Route::post('/input-tugas', [UjiPraktikController::class, 'store'])->name('input_tugas.store');

        Route::view('/kontak-us', 'peserta.kontak')->name('kontak_us');

        Route::prefix('simulasi/sihalal')->name('simulasi.sihalal.')->group(function () {
            Route::view('/login', 'simulasi.sihalal.login')->name('login');
            Route::view('/daftar', 'simulasi.sihalal.daftar')->name('daftar');
            Route::view('/verifikasi', 'simulasi.sihalal.verifikasi')->name('verifikasi');
            Route::view('/onboarding/asal', 'simulasi.sihalal.onboarding.asal')->name('onboarding.asal');
            Route::view('/onboarding/nib', 'simulasi.sihalal.onboarding.nib')->name('onboarding.nib');
            Route::view('/onboarding/data', 'simulasi.sihalal.onboarding.data')->name('onboarding.data');
            Route::view('/dashboard', 'simulasi.sihalal.dashboard')->name('dashboard');
            Route::view('/pelaku-usaha', 'simulasi.sihalal.pelaku-usaha')->name('pelaku-usaha');
            Route::view('/pelaku-usaha-edit', 'simulasi.sihalal.pelaku-usaha-edit')->name('pelaku-usaha-edit');
            Route::view('/pengajuan-self-declare', 'simulasi.sihalal.self-declare')->name('self-declare');
            Route::view('/status-permohonan', 'simulasi.sihalal.status')->name('status');
        });

        Route::prefix('simulasi/nib')->name('simulasi.nib.')->group(function () {
            Route::view('/daftar', 'simulasi.nib.daftar')->name('daftar');
            Route::view('/aktivasi', 'simulasi.nib.aktivasi')->name('aktivasi');
            Route::view('/login', 'simulasi.nib.login')->name('login');
            Route::view('/dashboard', 'simulasi.nib.dashboard')->name('dashboard');
            Route::view('/formulir', 'simulasi.nib.formulir')->name('formulir');
            Route::view('/terbit', 'simulasi.nib.terbit')->name('terbit');
        });
    });

    Route::middleware(['verified', 'role:admin_pelatihan,super_admin,admin'])->group(function () {
        Route::get('/evaluasi', EvaluasiController::class)->name('evaluasi');
        Route::post('/evaluasi/{user}/percobaan-tambahan', [EvaluasiController::class, 'grantExtraAttempt'])->name('evaluasi.attempts.grant');

        Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
        Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
        Route::get('/edit-jadwal/{jadwal}', [JadwalController::class, 'edit'])->name('edit_jadwal');
        Route::put('/edit-jadwal/{jadwal}', [JadwalController::class, 'update'])->name('edit_jadwal.update');
        Route::delete('/hapus-jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('hapus_jadwal');

        Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian');
        Route::post('/update_tugas_status', [PenilaianController::class, 'update'])->name('update_tugas_status');

    });

    Route::middleware(['verified', 'role:admin_keuangan,super_admin,admin'])->group(function () {
        // Manajemen Keuangan Tagihan BPJPH
        Route::prefix('keuangan')->name('keuangan.')->group(function () {
            Route::get('/', [KeuanganController::class, 'index'])->name('index');
            Route::post('/', [KeuanganController::class, 'store'])->name('store');
            Route::post('/bulk-update', [KeuanganController::class, 'bulkUpdate'])->name('bulk_update');
            Route::get('/template', [KeuanganController::class, 'template'])->name('template');
            Route::put('/{tagihan}', [KeuanganController::class, 'update'])->name('update');
            Route::delete('/{tagihan}', [KeuanganController::class, 'destroy'])->name('destroy');
            Route::patch('/{tagihan}/status', [KeuanganController::class, 'updateStatus'])->name('update_status');
            Route::patch('/{tagihan}/fee-status', [KeuanganController::class, 'updateFeeStatus'])->name('update_fee_status');
            Route::post('/import', [KeuanganController::class, 'import'])->name('import');
            Route::get('/export', [KeuanganController::class, 'export'])->name('export');
            Route::post('/rekonsiliasi', [KeuanganController::class, 'rekonsiliasi'])->name('rekonsiliasi');
            Route::post('/rekonsiliasi/terapkan', [KeuanganController::class, 'terapkanRekonsiliasi'])->name('rekonsiliasi.terapkan');
        });
    });

    Route::middleware(['verified', 'role:super_admin'])->prefix('admin/pengguna')->name('admin.pengguna.')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('index');
        Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
        Route::post('/{user}/password-reset', [UserManagementController::class, 'sendPasswordResetLink'])
            ->middleware('throttle:5,1')
            ->name('password-reset');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });
});
