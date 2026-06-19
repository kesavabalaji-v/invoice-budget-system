<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'exchange_rate' => [
        'base'      => env('EXCHANGE_RATE_BASE', 'INR'),
        'url'       => env('EXCHANGE_RATE_URL', 'https://open.er-api.com/v6/latest'),
        'cache_ttl' => (int) env('EXCHANGE_RATE_CACHE_TTL', 3600),
    ],

];
