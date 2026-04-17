<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/', function () {
    return redirect()->route('orders.index');
});

Route::middleware('auth')->group(function () {
    Route::resource('orders', App\Http\Controllers\OrderController::class)->only(['index', 'show', 'create', 'store']);
});
