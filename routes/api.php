<?php


use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransferController;
use Illuminate\Support\Facades\Route;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/user', [AuthController::class, 'user']);

    // Transfer endpoint
    Route::post('transfers', [TransferController::class, 'store']);

    Route::get('wallets/{wallet}/entries', [WalletController::class, 'entries']);

});
