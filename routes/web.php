<?php

use Illuminate\Support\Facades\Route;

// ========== CONTROLLERS ==========
use App\Http\Controllers\LandingController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AdminSantriController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\InformasiController;
use App\Http\Controllers\PengumumanController;


// =====================================================
//                 🌿 PUBLIC / LANDING PAGE
// =====================================================

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/tentang-kami', [LandingController::class, 'tentang'])->name('tentang.kami');


// =====================================================
//           🔐 REDIRECT SETELAH LOGIN
// =====================================================

Route::middleware(['auth'])->get('/redirect', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.dashboard');
})->name('redirect');


// =====================================================
//               🧑‍🎓 USER ROUTES
// =====================================================

Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {

    Route::get('/dashboard', [SantriController::class, 'dashboard'])->name('dashboard');

    // FORM PENDAFTARAN
    Route::get('/form/step1', [SantriController::class, 'showStep1'])->name('form.step1');
    Route::post('/form/step1', [SantriController::class, 'storeStep1'])->name('form.step1.store');

    Route::get('/form/step2', [SantriController::class, 'showStep2'])->name('form.step2');
    Route::post('/form/step2', [SantriController::class, 'storeStep2'])->name('form.step2.store');

    Route::get('/form/step3', [SantriController::class, 'showStep3'])->name('form.step3');
    Route::post('/form/step3', [SantriController::class, 'storeStep3'])->name('form.step3.store');

    // HALAMAN LAIN
    Route::get('/overview/{id}', [SantriController::class, 'overviewdatasantri'])->name('overviewdatasantri');

    Route::get('/cetak-kartu', [SantriController::class, 'cetakKartu'])->name('cetak.kartu');

    Route::get('/alur-pendaftaran', [SantriController::class, 'alurPendaftaran'])->name('form.alur');
    Route::get('/status-pendaftaran', [SantriController::class, 'statusPendaftaran'])->name('form.status');

    // =====================================================
    //                  PEMBAYARAN (DIPERBAIKI)
    // =====================================================

    // Agar route('user.pembayaran') tidak error
    Route::get('/pembayaran', [SantriController::class, 'detail'])->name('pembayaran');

    // Route asli tetap dipertahankan
    Route::get('/pembayaran/{id}', [SantriController::class, 'detail'])->name('pembayaran.detail');


    // PENGUMUMAN
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::get('/pengumuman/{id}', [PengumumanController::class, 'detail'])->name('pengumuman.detail');
});


// =====================================================
//                     PROFILE
// =====================================================

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// =====================================================
//                    AUTH ADMIN
// =====================================================

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});


// =====================================================
//                     ADMIN ROUTES
// =====================================================

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // EXPORT EXCEL
    Route::get('/pendaftar/export', [AdminSantriController::class, 'exportExcel'])->name('pendaftar.export');
    Route::get('/pendaftar/export/{id}', [AdminSantriController::class, 'exportSingle'])->name('pendaftar.export.single');

    // LIST & VERIFIKASI
    Route::get('/pendaftar', [AdminSantriController::class, 'index'])->name('pendaftar');
    Route::get('/pendaftar/{id}', [AdminSantriController::class, 'show'])->name('pendaftar.show');
    Route::post('/pendaftar/{id}/verifikasi', [AdminSantriController::class, 'verifikasi'])->name('pendaftar.verifikasi');

    Route::get('/pendaftar/{id}/edit', [AdminSantriController::class, 'edit'])->name('pendaftar.edit');
    Route::put('/pendaftar/{id}', [AdminSantriController::class, 'update'])->name('pendaftar.update');

    // CRUD INFORMASI
    Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');
    Route::post('/informasi', [InformasiController::class, 'store'])->name('informasi.store');
    Route::put('/informasi/{id}', [InformasiController::class, 'update'])->name('informasi.update');
    Route::get('/informasi/{id}', [InformasiController::class, 'edit'])->name('informasi.edit');
    Route::delete('/informasi/{id}', [InformasiController::class, 'destroy'])->name('informasi.destroy');

    // VERIFIKASI LAMA
    Route::get('/verifikasi', [AdminController::class, 'indexverifikasi'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [AdminController::class, 'verifikasi'])->name('verifikasi.detail');

    // PEMBAYARAN
    Route::get('/santripembayar', [PembayaranController::class, 'santriPembayar'])->name('santri.pembayar');
});


// =====================================================
//                  INFORMASI KEGIATAN PUBLIC
// =====================================================

Route::get('/informasi-kegiatan', [LandingController::class, 'informasiKegiatan'])
    ->name('informasi.kegiatan');

Route::get('/informasi-kegiatan/detail/{id}', [LandingController::class, 'detailKegiatan'])
    ->name('informasi.kegiatan.detail');

Route::get('/informasi/{jenis}', [LandingController::class, 'informasiDetail'])
    ->name('informasi.jenis');


// =====================================================
//                      AUTH
// =====================================================

require __DIR__.'/auth.php';
