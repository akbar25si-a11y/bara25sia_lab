<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pcr', function () {
    return 'Selamat Datang di Website Kampus PCR!';
});
Route::get('/mahasiswa', function () {
    return 'Halo Mahasiswa';
})->name('mahasiswa.show');
Route::get('/nama/{param1}', function ($param1) {
    return 'Nama saya: ' . $param1;
});
Route::get('/nim/{param1?}', function ($param1 = '') {
    return 'NIM saya: ' . $param1;
});
Route::get('/about', function () {
    return view('halaman-about');
});
Route::get('/detail', function () {
    return view('detail-mahasiswa');
});
Route::get('/profil', function () {
    return view('profil-mahasiswa');
});

Route::get('/', function () {
    return view('welcome');
});


route::get('/mahasiswa/{param1}', [MahasiswaController::class, 'show']);
route::get('/home', [HomeController::class, 'index']);

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('question', [QuestionController::class, 'index'])
    ->name('question.index');

// ---------- Authentication ----------
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ---------- Halaman yang wajib login ----------
// Catatan: pakai 'auth' ATAU 'checkislogin' (jangan keduanya). Keduanya fungsinya sama.
Route::middleware(['auth'])->group(function () {

    // Semua user yang login boleh melihat dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // Hanya Super Admin yang boleh mengelola data user
    Route::middleware(['checkrole:Super Admin'])->group(function () {
        Route::resource('user', UserController::class);
    });

    // Super Admin dan Mitra boleh mengelola data pelanggan
    Route::middleware(['checkrole:Super Admin,Mitra'])->group(function () {
        Route::resource('pelanggan', PelangganController::class);
    });
});

Route::get(
    '/auth/redirect-google',
    [AuthController::class, 'redirectToGoogle']
)->name('redirect.google');

Route::get(
    '/google/callback',
    [AuthController::class, 'handleGoogleCallback']
)->name('google.callback');
