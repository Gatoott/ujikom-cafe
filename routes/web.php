<?php

use App\Http\Controllers\KasirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [UserController::class, 'login_kasir'])->name('kasir.login');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout_kasir']);
    Route::post('/ganti-pw', [UserController::class, 'ganti_pw_kasir'])->name('kasir.ganti-pw');

    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
    Route::get('/pesanan', [KasirController::class, 'pesanan'])->name('kasir.pesanan');

    Route::get('/pesanan/refresh', function () {
        $pesanans = Pesanan::with('details.menu')->latest()->get();

        return view('kasir.daftar-pesanan', compact('pesanans'));
    })->name('kasir.refresh');
    
    Route::get('/reset-password', [KasirController::class, 'reset_pw']);

    Route::post('/kasir/pesanan', [PesananController::class, 'store']);

    Route::put('/update/pesanan/{pesanan}', [PesananController::class, 'update']);
    Route::put('/batal/pesanan/{pesanan}', [PesananController::class, 'batalkan']);

    Route::get('/struk/{kode}', [PesananController::class, 'struk'])->name('struk');

    Route::put('/reset-password/{user}', [UserController::class, 'reset_pw_pelanggan']);
});