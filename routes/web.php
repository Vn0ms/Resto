<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::post('/orders', [OrderController::class, 'store']);
Route::post('/orders/verify-proof', [OrderController::class, 'verifyProof']);
Route::get('/{table}', [OrderController::class, 'index'])->where('table', '[0-9]+');
