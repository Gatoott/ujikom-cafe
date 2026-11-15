<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', [UserController::class, 'login_kasir'])->name('kasir.login');

Route::middleware('auth')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/pesanan', [KasirController::class, 'pesanan'])->name('kasir.pesanan');
    Route::post('/kasir/pesanan', [PesananController::class, 'store']);
});