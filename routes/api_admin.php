<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ResourceController;
use App\Http\Controllers\Api\Admin\MediaApiController;
use App\Http\Controllers\Api\Admin\SetupApiController;
use App\Http\Controllers\Api\Admin\WebsiteApiController;
use App\Http\Controllers\Api\Admin\SetupShippingApiController;
use App\Http\Controllers\Api\Admin\StaffApiController;
use App\Http\Controllers\Api\Admin\SystemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin JSON API for React admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['app_language', 'auth:sanctum'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);

    Route::post('media', [MediaApiController::class, 'upload']);
    Route::get('media/resolve', [MediaApiController::class, 'resolve']);

    Route::get('website/appearance', [WebsiteApiController::class, 'appearanceShow']);
    Route::post('website/appearance', [WebsiteApiController::class, 'appearanceUpdate']);

    Route::get('website/homepage', [WebsiteApiController::class, 'homepageShow']);
    Route::post('website/homepage', [WebsiteApiController::class, 'homepageUpdate']);
    Route::get('website/auth-layout', [WebsiteApiController::class, 'authLayoutShow']);
    Route::post('website/auth-layout', [WebsiteApiController::class, 'authLayoutUpdate']);
    Route::get('website/header', [WebsiteApiController::class, 'headerShow']);
    Route::post('website/header', [WebsiteApiController::class, 'headerUpdate']);
    Route::get('website/footer', [WebsiteApiController::class, 'footerShow']);
    Route::post('website/footer', [WebsiteApiController::class, 'footerUpdate']);

    Route::get('website/pages', [WebsiteApiController::class, 'pagesIndex']);
    Route::post('website/pages', [WebsiteApiController::class, 'pageStore']);
    Route::get('website/pages/{id}', [WebsiteApiController::class, 'pageShow']);
    Route::put('website/pages/{id}', [WebsiteApiController::class, 'pageUpdate']);
    Route::delete('website/pages/{id}', [WebsiteApiController::class, 'pageDestroy']);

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

    Route::get('staff', [StaffApiController::class, 'staffIndex']);
    Route::post('staff', [StaffApiController::class, 'staffStore']);
    Route::put('staff/{id}', [StaffApiController::class, 'staffUpdate']);
    Route::delete('staff/{id}', [StaffApiController::class, 'staffDestroy']);

    Route::get('roles', [StaffApiController::class, 'rolesIndex']);
    Route::get('roles/{id}', [StaffApiController::class, 'roleShow']);
    Route::post('roles', [StaffApiController::class, 'roleStore']);
    Route::put('roles/{id}', [StaffApiController::class, 'roleUpdate']);
    Route::delete('roles/{id}', [StaffApiController::class, 'roleDestroy']);
    Route::get('permissions/grouped', [StaffApiController::class, 'permissionsGrouped']);

    Route::get('reports', [ResourceController::class, 'reports']);

    Route::get('settings', [ResourceController::class, 'settings']);
    Route::post('settings', [ResourceController::class, 'settingsUpdate']);

    Route::get('system/server-status', [SystemController::class, 'serverStatus']);
    Route::get('system/sitemap', [SystemController::class, 'sitemapIndex']);
    Route::post('system/sitemap/generate', [SystemController::class, 'sitemapGenerate']);
    Route::post('system/sitemap/delete', [SystemController::class, 'sitemapDelete']);
    Route::get('system/sitemap/download', [SystemController::class, 'sitemapDownload']);

    Route::prefix('setup')->group(function () {
        Route::get('languages', [SetupApiController::class, 'languagesIndex']);
        Route::post('languages', [SetupApiController::class, 'languageStore']);
        Route::post('languages/default', [SetupApiController::class, 'setDefaultLanguage']);
        Route::put('languages/{id}', [SetupApiController::class, 'languageUpdate']);
        Route::delete('languages/{id}', [SetupApiController::class, 'languageDestroy']);
        Route::post('languages/{id}/status', [SetupApiController::class, 'languageStatus']);
        Route::post('languages/{id}/rtl', [SetupApiController::class, 'languageRtl']);
        Route::get('languages/{id}/translations', [SetupApiController::class, 'languageTranslationsIndex']);
        Route::post('languages/{id}/translations', [SetupApiController::class, 'languageTranslationsStore']);
        Route::post('languages/{id}/translations/google', [SetupApiController::class, 'languageTranslationsGoogle']);
        Route::post('languages/{id}/translations/sync', [SetupApiController::class, 'languageTranslationsSync']);
        Route::get('languages/{id}/translations/export-arb', [SetupApiController::class, 'languageTranslationsExportArb']);

        Route::get('currencies', [SetupApiController::class, 'currenciesIndex']);
        Route::post('currencies', [SetupApiController::class, 'currencyStore']);
        Route::put('currencies/{id}', [SetupApiController::class, 'currencyUpdate']);
        Route::post('currencies/{id}/status', [SetupApiController::class, 'currencyStatus']);
        Route::post('currencies/settings', [SetupApiController::class, 'currencySettingsUpdate']);

        Route::get('taxes', [SetupApiController::class, 'taxesIndex']);
        Route::post('taxes', [SetupApiController::class, 'taxStore']);
        Route::put('taxes/{id}', [SetupApiController::class, 'taxUpdate']);
        Route::delete('taxes/{id}', [SetupApiController::class, 'taxDestroy']);
        Route::post('taxes/{id}/status', [SetupApiController::class, 'taxStatus']);

        Route::get('pickup-points', [SetupApiController::class, 'pickupIndex']);
        Route::post('pickup-points', [SetupApiController::class, 'pickupStore']);
        Route::put('pickup-points/{id}', [SetupApiController::class, 'pickupUpdate']);
        Route::delete('pickup-points/{id}', [SetupApiController::class, 'pickupDestroy']);

        Route::get('smtp', [SetupApiController::class, 'smtpShow']);
        Route::post('smtp', [SetupApiController::class, 'smtpUpdate']);
        Route::post('smtp/test', [SetupApiController::class, 'smtpTest']);

        Route::get('order-config', [SetupApiController::class, 'orderShow']);
        Route::post('order-config', [SetupApiController::class, 'orderUpdate']);

        Route::get('filesystem', [SetupApiController::class, 'filesystemShow']);
        Route::post('filesystem', [SetupApiController::class, 'filesystemUpdate']);

        Route::get('social-login', [SetupApiController::class, 'socialLoginShow']);
        Route::post('social-login', [SetupApiController::class, 'socialLoginUpdate']);

        Route::get('facebook-chat', [SetupApiController::class, 'facebookChatShow']);
        Route::post('facebook-chat', [SetupApiController::class, 'facebookChatUpdate']);

        Route::get('whatsapp', [SetupApiController::class, 'whatsappShow']);
        Route::post('whatsapp', [SetupApiController::class, 'whatsappUpdate']);

        Route::get('facebook-comment', [SetupApiController::class, 'facebookCommentShow']);
        Route::post('facebook-comment', [SetupApiController::class, 'facebookCommentUpdate']);

        Route::get('google-analytics', [SetupApiController::class, 'googleAnalyticsShow']);
        Route::post('google-analytics', [SetupApiController::class, 'googleAnalyticsUpdate']);

        Route::get('google-recaptcha', [SetupApiController::class, 'googleRecaptchaShow']);
        Route::post('google-recaptcha', [SetupApiController::class, 'googleRecaptchaUpdate']);

        Route::get('google-map', [SetupApiController::class, 'googleMapShow']);
        Route::post('google-map', [SetupApiController::class, 'googleMapUpdate']);

        Route::get('google-firebase', [SetupApiController::class, 'googleFirebaseShow']);
        Route::post('google-firebase', [SetupApiController::class, 'googleFirebaseUpdate']);

        Route::get('shipping-method', [SetupApiController::class, 'shippingMethodShow']);
        Route::post('shipping-method', [SetupApiController::class, 'shippingMethodUpdate']);

        Route::get('shipping-config', [SetupApiController::class, 'shippingConfigShow']);
        Route::post('shipping-config', [SetupApiController::class, 'shippingConfigUpdate']);

        Route::get('countries', [SetupShippingApiController::class, 'countriesIndex']);
        Route::post('countries/bulk-status', [SetupShippingApiController::class, 'countriesBulkStatus']);
        Route::post('countries/{id}/status', [SetupShippingApiController::class, 'countryStatus']);

        Route::get('states', [SetupShippingApiController::class, 'statesIndex']);
        Route::post('states', [SetupShippingApiController::class, 'stateStore']);
        Route::put('states/{id}', [SetupShippingApiController::class, 'stateUpdate']);
        Route::delete('states/{id}', [SetupShippingApiController::class, 'stateDestroy']);
        Route::post('states/bulk-status', [SetupShippingApiController::class, 'statesBulkStatus']);
        Route::post('states/{id}/status', [SetupShippingApiController::class, 'stateStatus']);

        Route::get('cities', [SetupShippingApiController::class, 'citiesIndex']);
        Route::post('cities', [SetupShippingApiController::class, 'cityStore']);
        Route::put('cities/{id}', [SetupShippingApiController::class, 'cityUpdate']);
        Route::delete('cities/{id}', [SetupShippingApiController::class, 'cityDestroy']);
        Route::post('cities/bulk-status', [SetupShippingApiController::class, 'citiesBulkStatus']);
        Route::post('cities/bulk-cost', [SetupShippingApiController::class, 'citiesBulkCost']);
        Route::post('cities/{id}/status', [SetupShippingApiController::class, 'cityStatus']);

        Route::get('areas', [SetupShippingApiController::class, 'areasIndex']);
        Route::post('areas', [SetupShippingApiController::class, 'areaStore']);
        Route::put('areas/{id}', [SetupShippingApiController::class, 'areaUpdate']);
        Route::delete('areas/{id}', [SetupShippingApiController::class, 'areaDestroy']);
        Route::post('areas/bulk-status', [SetupShippingApiController::class, 'areasBulkStatus']);
        Route::post('areas/bulk-cost', [SetupShippingApiController::class, 'areasBulkCost']);
        Route::post('areas/{id}/status', [SetupShippingApiController::class, 'areaStatus']);

        Route::get('divisions', [SetupShippingApiController::class, 'divisionsIndex']);
        Route::post('divisions', [SetupShippingApiController::class, 'divisionStore']);
        Route::put('divisions/{id}', [SetupShippingApiController::class, 'divisionUpdate']);
        Route::delete('divisions/{id}', [SetupShippingApiController::class, 'divisionDestroy']);
        Route::post('divisions/{id}/status', [SetupShippingApiController::class, 'divisionStatus']);

        Route::get('districts', [SetupShippingApiController::class, 'districtsIndex']);
        Route::post('districts', [SetupShippingApiController::class, 'districtStore']);
        Route::put('districts/{id}', [SetupShippingApiController::class, 'districtUpdate']);
        Route::delete('districts/{id}', [SetupShippingApiController::class, 'districtDestroy']);

        Route::get('zones', [SetupShippingApiController::class, 'zonesIndex']);
        Route::post('zones', [SetupShippingApiController::class, 'zoneStore']);
        Route::put('zones/{id}', [SetupShippingApiController::class, 'zoneUpdate']);
        Route::delete('zones/{id}', [SetupShippingApiController::class, 'zoneDestroy']);
        Route::post('zones/{id}/status', [SetupShippingApiController::class, 'zoneStatus']);

        Route::get('carriers', [SetupShippingApiController::class, 'carriersIndex']);
        Route::post('carriers', [SetupShippingApiController::class, 'carrierStore']);
        Route::put('carriers/{id}', [SetupShippingApiController::class, 'carrierUpdate']);
        Route::delete('carriers/{id}', [SetupShippingApiController::class, 'carrierDestroy']);
        Route::post('carriers/bulk-status', [SetupShippingApiController::class, 'carriersBulkStatus']);
        Route::post('carriers/{id}/status', [SetupShippingApiController::class, 'carrierStatus']);
    });
});
