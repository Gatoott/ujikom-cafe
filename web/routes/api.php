<?php

use App\Http\Controllers\MenuContoller;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserApiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserApiController::class, 'login']);
Route::post('/register', [UserApiController::class, 'register']);
Route::post('/logout', [UserApiController::class, 'logour']);
Route::get('/menu', [MenuContoller::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout_pelanggan']);
    Route::post('/ganti-pw', [UserApiController::class, 'update']);

    Route::post('/pesanan', [PesananController::class, 'store']);
    Route::get('/riwayat', [PesananController::class, 'riwayat']);
    Route::get('/struk/{kode}', [PesananController::class, 'struk']);
});