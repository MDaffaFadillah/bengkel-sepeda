<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderServisController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('api.login');

Route::middleware('auth:sanctum')->name('api.')->group(function (): void {
    Route::get('user', [AuthController::class, 'user'])->name('user');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::apiResource('order-servis', OrderServisController::class)
        ->parameters(['order-servis' => 'orderServis'])->only(['index', 'show', 'store']);
});
