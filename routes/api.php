<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Mini E-Commerce (UAS WSA)
|--------------------------------------------------------------------------
*/

// ─── Public Routes (no auth) ───────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// ─── Protected Routes (require Sanctum token) ─────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me',      [AuthController::class, 'me']);
    });

    // Categories (CRUD)
    Route::apiResource('categories', CategoryController::class);

    // Products (CRUD + search + pagination + file upload)
    Route::apiResource('products', ProductController::class);

    // Transactions (nilai plus)
    Route::get('/transactions',       [TransactionController::class, 'index']);
    Route::post('/transactions',      [TransactionController::class, 'store']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);
});
