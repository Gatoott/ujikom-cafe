<?php

use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserController::class, 'login_pelanggan']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/pesan', [PesananController::class, 'store']);
});