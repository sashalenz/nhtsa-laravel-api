<?php

declare(strict_types=1);

return [
    'base_url' => env('NHTSA_API_BASE_URL', 'https://vpic.nhtsa.dot.gov/api/'),

    'timeout' => 10.0,

    'format' => env('NHTSA_API_FORMAT', 'json'),

    'retry' => [
        'times' => 3,
        'sleep' => 150,
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Proxy
    |--------------------------------------------------------------------------
    |
    | Route all NHTSA API requests through an HTTP proxy. Accepts a proxy URL
    | string, a Closure that returns a proxy URL (resolved on each request),
    | or null to disable proxying.
    |
    */
    'proxy' => env('NHTSA_API_PROXY'),
];
