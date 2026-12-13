<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PemainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/home', '/');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/login/user', [AuthController::class, 'loginUser'])->middleware('throttle:5,1')->name('login.user');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', fn () => auth()->user()->can('admin')
        ? view('dashboard')
        : redirect()->route('home'))->name('dashboard');

    Route::middleware('can:admin')->group(function () {
        Route::get('/laporan/pemain', [PemainController::class, 'pdf'])->name('pemain.pdf');
        Route::get('/laporan/jadwal', [JadwalController::class, 'pdf'])->name('jadwal.pdf');
        Route::resource('pemain', PemainController::class);
        Route::resource('jadwal', JadwalController::class);
    });
});