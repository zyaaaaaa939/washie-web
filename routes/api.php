<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\OrderController;

/*
|--------------------------------------------------------------------------
| API Routes — Washie Laundry POS Ecosystem
|--------------------------------------------------------------------------
*/

// ─── PUBLIC ─────────────────────────────────────────────
Route::match(['get', 'post'], '/login', [AuthController::class, 'login']);

// ─── PROTECTED (Sanctum) ────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Status Laundry (sesuai soal: GET /api/status-laundry)
    Route::get('/status-laundry', [TransactionController::class, 'statusLaundry']);

    // Transactions
    Route::get('/transactions', [TransactionController::class, 'index']);
    Route::get('/transactions/active', [TransactionController::class, 'active']);
    Route::get('/transactions/{id}', [TransactionController::class, 'show']);

    // CRUD Services
    Route::get('/services', [ServiceController::class, 'index']);
    Route::post('/services', [ServiceController::class, 'store']);
    Route::get('/services/{id}', [ServiceController::class, 'show']);
    Route::put('/services/{id}', [ServiceController::class, 'update']);
    Route::delete('/services/{id}', [ServiceController::class, 'destroy']);

    // CRUD Customers
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{id}', [CustomerController::class, 'show']);
    Route::put('/customers/{id}', [CustomerController::class, 'update']);
    Route::delete('/customers/{id}', [CustomerController::class, 'destroy']);

    // Create Transaction (Admin)
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::put('/transactions/{id}/status', [TransactionController::class, 'updateStatus']);

    // Customer Order (Mobile App)
    Route::post('/orders', [OrderController::class, 'store']);

    // Reporting
    Route::get('/reports/revenue', [ReportController::class, 'revenue']);
    Route::get('/reports/statistics', [ReportController::class, 'statistics']);

});
