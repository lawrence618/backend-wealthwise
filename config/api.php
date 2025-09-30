<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the API endpoints and settings.
    |
    */

    'version' => env('API_VERSION', 'v1'),

    'rate_limit' => [
        'enabled' => env('API_RATE_LIMIT_ENABLED', true),
        'requests_per_minute' => env('API_RATE_LIMIT_REQUESTS', 60),
        'throttle_duration' => env('API_RATE_LIMIT_DURATION', 1), // minutes
    ],

    'pagination' => [
        'default_per_page' => env('API_DEFAULT_PER_PAGE', 15),
        'max_per_page' => env('API_MAX_PER_PAGE', 100),
    ],

    'cors' => [
        'allowed_origins' => explode(',', env('API_CORS_ALLOWED_ORIGINS', '*')),
        'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        'allowed_headers' => ['Content-Type', 'Authorization', 'X-Requested-With'],
        'exposed_headers' => [],
        'max_age' => 0,
        'supports_credentials' => false,
    ],

    'response' => [
        'default_format' => 'json',
        'include_meta' => true,
        'include_links' => true,
    ],

    'security' => [
        'require_https' => env('API_REQUIRE_HTTPS', true),
        'require_authentication' => env('API_REQUIRE_AUTH', true),
        'token_expiration' => env('API_TOKEN_EXPIRATION', 60), // minutes
    ],

    'documentation' => [
        'enabled' => env('API_DOCS_ENABLED', true),
        'path' => env('API_DOCS_PATH', 'api/docs'),
        'title' => env('API_DOCS_TITLE', 'WealthWise API Documentation'),
        'version' => env('API_DOCS_VERSION', '1.0.0'),
    ],
];
