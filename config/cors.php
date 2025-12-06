<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration allows your frontend (React) to make requests to
    | your Laravel backend without being blocked by the browser.
    |
    */

    // Paths that should allow CORS (API routes)
    'paths' => ['api/*'],

    // HTTP methods allowed
    'allowed_methods' => ['*'],

    // Allowed origins (React app)
    'allowed_origins' => ['http://localhost:3000'],

    // Allowed origin patterns (optional)
    'allowed_origins_patterns' => [],

    // Allowed headers
    'allowed_headers' => ['*'],

    // Exposed headers to the browser
    'exposed_headers' => [],

    // How long the results of a preflight request can be cached
    'max_age' => 0,

    // Whether credentials (cookies, authorization headers) are supported
    'supports_credentials' => false,

];
