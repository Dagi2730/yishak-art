<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArtworkController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentProofController;
use App\Http\Controllers\Api\PriceRequestController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\UserAuthController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\MonolithicRequestController;

// Monolithic Church Requests API
Route::get('/monolithic-requests', [MonolithicRequestController::class, 'index']);
Route::post('/monolithic-requests', [MonolithicRequestController::class, 'store']);

// Public routes with session middleware (excluding CSRF)
Route::middleware(['web'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    // Admin auth
    Route::post('/register', [AuthController::class, 'register'])->name('api.register');
    Route::post('/login', [AuthController::class, 'login'])->name('api.login');

    // User auth
    Route::post('/user/register', [UserAuthController::class, 'register'])->name('api.user.register');
    Route::post('/user/login', [UserAuthController::class, 'login'])->name('api.user.login');

    // OTP
    Route::post('/otp/request', [OtpController::class, 'requestCode'])->name('api.otp.request');
    Route::post('/otp/verify', [OtpController::class, 'verifyCode'])->name('api.otp.verify');
    Route::post('/otp/reset-password', [OtpController::class, 'resetPassword'])->name('api.otp.reset');
});

// Public artwork routes
Route::get('/artworks', [ArtworkController::class, 'index'])->name('api.artworks.index');
Route::get('/artworks/{id}', [ArtworkController::class, 'show'])->name('api.artworks.show');

// Admin artwork routes
Route::middleware(['web', 'auth:admin'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::get('/admin/artworks', [ArtworkController::class, 'adminIndex'])->name('api.artworks.admin.index');
    Route::post('/artworks', [ArtworkController::class, 'store'])->name('api.artworks.store');
    Route::put('/artworks/{id}', [ArtworkController::class, 'update'])->name('api.artworks.update');
    Route::delete('/artworks/{id}', [ArtworkController::class, 'destroy'])->name('api.artworks.destroy');
});

// Order routes
Route::post('/orders', [OrderController::class, 'store'])->name('api.orders.store');
// Upload payment proof (public, session-based optional)
Route::post('/payment-proofs', [PaymentProofController::class, 'store'])->name('api.payment_proofs.store');
// Admin convert price-request to order
Route::middleware(['web', 'auth:admin'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::post('/price-requests/{id}/convert', [PriceRequestController::class, 'convertToOrder'])->name('api.price_requests.convert');
});

// Admin order & user management routes
Route::middleware(['web', 'auth:admin'])->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('api.orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('api.orders.show');
    Route::put('/orders/{id}', [OrderController::class, 'update'])->name('api.orders.update');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('api.orders.destroy');

    // Payment proofs management
    Route::get('/payment-proofs', [PaymentProofController::class, 'index'])->name('api.payment_proofs.index');
    Route::put('/payment-proofs/{id}', [PaymentProofController::class, 'update'])->name('api.payment_proofs.update');

    Route::get('/users', [UsersController::class, 'index'])->name('api.users.index');
    Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('api.users.destroy');
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('api.profile');
});
