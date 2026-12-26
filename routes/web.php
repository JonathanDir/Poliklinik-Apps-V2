
<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\AntrianController;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Pasien\PendaftaranController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::get('/forgot-password', [PasswordResetController::class, 'create'])
    ->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
    ->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
    ->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'update'])
    ->name('password.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', AdminDashboardController::class)->name('admin.dashboard');

        Route::get('/pasien', [PasienController::class, 'index'])->name('admin.pasien.index');
        Route::get('/exports/{dataset}/excel', [ExportController::class, 'excel'])->whereIn('dataset', ['dokter', 'pasien', 'obat'])->name('admin.exports.excel');
        Route::get('/exports/{dataset}/pdf', [ExportController::class, 'pdf'])->whereIn('dataset', ['dokter', 'pasien', 'obat'])->name('admin.exports.pdf');

        // CRUD Manajemen Obat
        Route::resource('obat', ObatController::class)->except(['show']);
        Route::resource('poli', PoliController::class)->except(['show']);
        Route::resource('dokter', DokterController::class)->except(['show']);
    });

// Dokter Routes
Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->group(function () {

        Route::get('/dashboard', DokterDashboardController::class)->name('dokter.dashboard');

        // CRUD Jadwal Periksa
        Route::resource(
            'jadwal-periksa',
            JadwalPeriksaController::class
        )->except(['show']);
        Route::get('/antrian', [AntrianController::class, 'index'])->name('dokter.antrian');
        Route::post('/antrian/{daftarPoli}/status', [AntrianController::class, 'status'])->name('dokter.antrian.status');
        Route::post('/antrian/{daftarPoli}/periksa', [AntrianController::class, 'periksa'])->name('dokter.antrian.periksa');
    });

// Pasien Routes
Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('pasien.dashboard');
        })->name('pasien.dashboard');
        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('/pendaftaran/{daftarPoli}/detail', [PendaftaranController::class, 'detail'])->name('pendaftaran.detail');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::delete('/pendaftaran/{daftarPoli}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    });
