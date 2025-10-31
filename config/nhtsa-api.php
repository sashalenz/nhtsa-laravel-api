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
];
