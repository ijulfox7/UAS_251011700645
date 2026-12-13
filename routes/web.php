<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PemainController;
use App\Http\Controllers\JadwalController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('pemain', PemainController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::get('/pemain/pdf', [PemainController::class, 'pdf'])->name('pemain.pdf');
    Route::get('/jadwal/pdf', [JadwalController::class, 'pdf'])->name('jadwal.pdf');

});