<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\HomeAdmController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\TeknisiController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

/* -------------------- Public / Landing -------------------- */
Route::get('/', fn() => view('landing'));

/* -------------------- Dashboard -------------------- */
Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/* -------------------- Admin Routes -------------------- */
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/homeadm', [HomeAdmController::class, 'index'])->name('homeadm');

    // Layanan
    Route::resource('layanan', LayananController::class);
    Route::patch('layanan/{layanan}/toggle', [LayananController::class, 'toggle'])->name('layanan.toggle');

    // Booking
   
Route::prefix('manajemen-booking')->name('booking.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::delete('/{id}', [BookingController::class, 'destroy'])->name('destroy');
    Route::post('/update-status/{id}', [BookingController::class, 'updateStatus'])->name('updateStatus');
    Route::post('/delete-selected', [BookingController::class, 'deleteSelected'])->name('deleteSelected'); // <--- ubah ini
    Route::get('/{id}/struk', [BookingController::class, 'struk'])->name('struk');
});


    // Teknisi
    Route::resource('teknisi', TeknisiController::class);
    Route::patch('teknisi/{teknisi}/toggle', [TeknisiController::class, 'toggle'])->name('teknisi.toggle');

    // Ulasan
    Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan');

    // Pengaturan Admin
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan');
});

/* -------------------- User Routes -------------------- */
Route::middleware(['auth'])->group(function () {
    // Static pages
    Route::view('/homeusr', 'homeusr')->name('homeusr');
    Route::view('/aboutusr', 'aboutusr')->name('aboutusr');
    Route::view('/getko', 'getko')->name('getko');

    // Kontak & Service
    Route::get('/kontakusr', [ServiceController::class, 'kontakUser'])->name('kontakusr');
    Route::get('/serviceusr', [ServiceController::class, 'serviceUser'])->name('serviceusr');

    // Pesanan
   Route::prefix('pesanan')->name('pesanan.')->group(function () {
    Route::get('/', [PesananController::class, 'index'])->name('index');
    Route::post('/', [PesananController::class, 'store'])->name('store');
    Route::patch('/{id}/selesai', [PesananController::class, 'selesai'])->name('selesai');
    Route::get('/{id}/struk', [PesananController::class, 'showStruk'])->name('struk');
    Route::get('/cek-jadwal', [PesananController::class, 'cekJadwal'])->name('cekJadwal');

    // 🔥 cukup begini
    Route::get('/{id}/rating', [PesananController::class, 'showRating'])->name('rating');
});


    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // User Settings
    Route::prefix('pengaturan')->group(function () {
        Route::post('/password', [SettingController::class, 'updatePassword'])->name('user.updatePassword');
        Route::post('/username-email', [SettingController::class, 'updateUsernameEmail'])->name('user.updateUsernameEmail');
        Route::post('/role', [SettingController::class, 'updateRole'])->name('user.updateRole');
        Route::post('/profile-pic', [SettingController::class, 'updateProfilePic'])->name('user.updateProfilePic');

        // System Settings
        Route::post('/logo', [SettingController::class, 'updateLogo'])->name('system.updateLogo');
    });
});

/* -------------------- Rating Routes -------------------- */
Route::prefix('rating')->name('rating.')->group(function () {
    Route::get('/{id}/create', [RatingController::class, 'create'])->name('create');
    Route::post('/{id}', [RatingController::class, 'store'])->name('store');
    Route::get('/{id}', [RatingController::class, 'show'])->name('show');
});

/* -------------------- Auth -------------------- */
require __DIR__.'/auth.php';
