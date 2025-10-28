<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

// Test endpoint
Route::get('test', function () {
    return response()->json([
        'message' => 'API is working!',
        'timestamp' => now(),
        'app_key_exists' => !empty(config('app.key'))
    ]);
});

// Auth Routes
Route::prefix('auth')->group(function () {
    // Public routes (no authentication required)
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('resend-otp', [AuthController::class, 'resendOtp']);

    // Protected routes (authentication required)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('logout-all', [AuthController::class, 'logoutAll']);
    });
});

// Protected API routes with role-based access
Route::middleware('auth:sanctum')->group(function () {

    // Routes for superadmin only
    Route::middleware('role:superadmin')->prefix('admin')->group(function () {
        // Add admin-only routes here
        // Example: Route::get('users', [AdminController::class, 'getAllUsers']);
    });

    // Routes for both superadmin and peserta
    Route::middleware('role:superadmin,peserta')->group(function () {
        // Add general user routes here
        // Example: Route::get('events', [EventController::class, 'index']);
    });

    // Default authenticated user route
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
