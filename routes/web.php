<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::post('/orders/{order}/payment', [OrderController::class, 'payment'])
    ->name('orders.payment');
