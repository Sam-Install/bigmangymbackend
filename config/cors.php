<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    // Which routes or paths should have CORS headers applied
    'paths' => ['*'],  // allow all routes (good for dev/test)

    // HTTP methods allowed
    'allowed_methods' => ['*'],  // allow GET, POST, PUT, DELETE, OPTIONS, etc.

    // Origins allowed to make requests
    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    'allowed_origins_patterns' => [],

    // Request headers allowed
    'allowed_headers' => ['*'],

    // Response headers exposed to browser
    'exposed_headers' => [],

    // How long preflight request can be cached (seconds)
    'max_age' => 0,

    // Whether to support credentials (cookies, auth headers)
    'supports_credentials' => false,
];
