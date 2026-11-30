<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SPA Frontend
    |--------------------------------------------------------------------------
    |
    | When enabled, Laravel serves the React SPA shell for the listed route
    | groups instead of Blade views. Payment callbacks, invoices, OAuth,
    | install/update, and feeds always remain server-rendered.
    |
    */
    'enabled' => env('SPA_FRONTEND', true),

    'modules' => [
        'storefront' => env('SPA_STOREFRONT', true),
        'customer' => env('SPA_CUSTOMER', true),
        'seller' => env('SPA_SELLER', true),
        'admin' => env('SPA_ADMIN', true),
        'auth' => env('SPA_AUTH', true),
        'addons' => env('SPA_ADDONS', true),
    ],
];
