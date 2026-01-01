<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SetupController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OnboardingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ==============================================================================
// API Version 1
// ==============================================================================
// Route::prefix('v1')->group(function () {

// --------------------------------------------------------------------------
// 1. Onboarding Management (Public)
// --------------------------------------------------------------------------
// المسارات المتعلقة بتسجيل الملاك الجدد وإعداد المطعم لأول مرة
Route::prefix('onboarding')->group(function () {

    /**
     * Endpoint: POST /api/v1/onboarding/register
     * Description: Register a new Tenant (User + Restaurant + Trial Subscription).
     */
    Route::post('/register', [OnboardingController::class, 'register'])->name('onboarding.register');

});

// --------------------------------------------------------------------------
// 2. Auth Management (Future Implementation)
// --------------------------------------------------------------------------
// Route::post('/login', [AuthController::class, 'login']);

// --------------------------------------------------------------------------
// 3. Protected Routes (Requires Sanctum Token)
// --------------------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {

    // Onboarding Wizard Routes
    Route::prefix('setup')->group(function () {

        // Step 1: Restaurant Info
        Route::post('/profile', [SetupController::class, 'updateProfile']);

        // Step 2: Tables & Branches
        Route::post('/tables', [SetupController::class, 'setupTables']);
    });
    // a. Menu Management
     // Menu Management
    Route::prefix('menu')->group(function () {

        // Categories
        Route::get('/categories', [CategoryController::class, 'index']);
        Route::post('/categories', [CategoryController::class, 'store']);

        // Products (Future Implementation)
        Route::post('/products', [ProductController::class, 'store']);
    });

    // b. Order Management
    // Route::get('orders', [OrderController::class, 'index']);

    // c. Table Management
    // Route::post('tables/generate-qr', [TableController::class, 'generateQr']);

    // User Info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

// });

// --------------------------------------------------------------------------
// Health Check (Optional)
// --------------------------------------------------------------------------
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});
