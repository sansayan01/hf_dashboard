<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Only the public donation API (api/donations/*) is exposed cross-origin,
    | so the static hforg.in website can create/verify Razorpay donations.
    | Allowed origins are controlled by RAZORPAY_CORS_ORIGINS in .env.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_filter(array_map('trim', explode(',', env('RAZORPAY_CORS_ORIGINS', 'https://hforg.in,https://www.hforg.in,http://localhost:4321,http://127.0.0.1:4321')))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Content-Type', 'X-Requested-With', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
