<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ResourceController;
use App\Http\Controllers\Api\Admin\SystemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin JSON API for React admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['app_language', 'auth:sanctum'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::get('products', [ResourceController::class, 'products']);
    Route::get('products/{id}', [ResourceController::class, 'productShow']);
    Route::post('products/{id}/status', [ResourceController::class, 'productUpdateStatus']);

    Route::get('categories', [ResourceController::class, 'categories']);
    Route::get('brands', [ResourceController::class, 'brands']);

    Route::get('orders', [ResourceController::class, 'orders']);
    Route::get('orders/{id}', [ResourceController::class, 'orderShow']);
    Route::post('orders/{id}', [ResourceController::class, 'orderUpdate']);

    Route::get('customers', [ResourceController::class, 'customers']);
    Route::get('sellers', [ResourceController::class, 'sellers']);

    Route::get('marketing/coupons', [ResourceController::class, 'marketingCoupons']);
    Route::get('marketing/flash-deals', [ResourceController::class, 'marketingFlashDeals']);

    Route::get('staff', [ResourceController::class, 'staff']);
    Route::get('roles', [ResourceController::class, 'roles']);
    Route::get('reports', [ResourceController::class, 'reports']);

    Route::get('settings', [ResourceController::class, 'settings']);
    Route::post('settings', [ResourceController::class, 'settingsUpdate']);

    Route::get('system/server-status', [SystemController::class, 'serverStatus']);
    Route::get('system/sitemap', [SystemController::class, 'sitemapIndex']);
    Route::post('system/sitemap/generate', [SystemController::class, 'sitemapGenerate']);
    Route::post('system/sitemap/delete', [SystemController::class, 'sitemapDelete']);
    Route::get('system/sitemap/download', [SystemController::class, 'sitemapDownload']);
});
