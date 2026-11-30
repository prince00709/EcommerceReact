<?php

use App\Http\Controllers\Api\Spa\AuthController;
use App\Http\Controllers\Api\Spa\BootstrapController;
use App\Http\Controllers\Api\Spa\StorefrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| SPA JSON API (cookie/session Sanctum for React)
|--------------------------------------------------------------------------
*/

Route::prefix('spa')->middleware('app_language')->group(function () {
    Route::get('csrf', [AuthController::class, 'csrf']);
    Route::get('bootstrap', BootstrapController::class);

    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/register', [AuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::post('auth/profile', [AuthController::class, 'updateProfile']);
    });

    // Storefront helpers that fill V2 gaps
    Route::get('home', [StorefrontController::class, 'home']);
    Route::get('header', [StorefrontController::class, 'header']);
    Route::get('footer', [StorefrontController::class, 'footer']);
    Route::get('pages/{slug}', [StorefrontController::class, 'page']);
    Route::post('contact', [StorefrontController::class, 'contact']);
    Route::post('subscribe', [StorefrontController::class, 'subscribe']);
    Route::get('track-order', [StorefrontController::class, 'trackOrder']);
    Route::get('compare', [StorefrontController::class, 'compare']);
    Route::post('compare/add', [StorefrontController::class, 'compareAdd']);
    Route::delete('compare/{id}', [StorefrontController::class, 'compareRemove']);
    Route::post('locale', [StorefrontController::class, 'setLocale']);
    Route::get('translations', [StorefrontController::class, 'translations']);
    Route::post('currency', [StorefrontController::class, 'setCurrency']);
});
