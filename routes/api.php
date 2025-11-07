<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController; 
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\BillingController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return response()->json(['message' => 'Welcome to the Laravel Admin API', 'status' => 'OK']);
});

// ----------------- PUBLIC/AUTH ROUTES -----------------
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

// ----------------- PROTECTED ADMIN ROUTES -----------------
Route::middleware('auth:sanctum')->group(function () {
    
    // MANAGEMENT RESOURCES (PRODUCTS & CATEGORIES)
    Route::apiResource('products', ProductController::class);
    Route::apiResource('categories', CategoryController::class);
    
    // TRANSACTION CREATION (Checkout)
    Route::post('/transactions', [TransactionController::class, 'store']);

    // ADMIN PROFILE & SESSION MANAGEMENT
    Route::get('/user', [ApiAuthController::class, 'profile']);
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    // ✅ BILLING MANAGEMENT (TAGIHAN BELUM DIBAYAR)
    // URL: GET /api/admin/billing/unpaid
    Route::get('/admin/billing/unpaid', [BillingController::class, 'index']); 
    // URL: POST /api/admin/billing/paid/{id}
    Route::post('/admin/billing/paid/{id}', [BillingController::class, 'markAsPaid']); 
    
    // ✅ REPORTING (RIWAYAT PENJUALAN)
    // URL: GET /api/admin/reports/sales
    Route::get('/admin/reports/sales', [ReportController::class, 'index']); 
});