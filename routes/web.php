<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ServisController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/servis');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // resource = index, create, store, edit, update, destroy sekaligus
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('motor', MotorController::class)->except('show');
    Route::resource('pembayaran', PembayaranController::class)->except('show');

    // parameters(): Laravel mengubah "servis" menjadi "servi" (dianggap jamak bahasa Inggris),
    // sehingga route model binding gagal. Nama parameter dipaksa tetap "servis".
    Route::resource('servis', ServisController::class)->except('show')->parameters(['servis' => 'servis']);
});