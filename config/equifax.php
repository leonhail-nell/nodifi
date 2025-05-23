<?php

return [
    'score-seeker' => [
        'url' => env('EQUIFAX_API_ENDPOINT') ?: 'https://ctaau.apiconnect.equifax.com.au/cta/sys2/soap11/score-seeker-v1-0',
    ],

    'base_url' => env('EQUIFAX_BASE_URL') ?: 'https://ctaau.apiconnect.equifax.com.au/cta/sys2',

    'data_ttl' => env('EQUIFAX_DATA_TTL', 120), // seconds

    'cache_ttl' => env('EQUIFAX_CACHE_TTL', 86400),

    'credentials' => [
        'internal' => [
            'username' => env('EQUIFAX_INTERNAL_USERNAME') ?: 'equifaxInternalUsername',
            'password' => env('EQUIFAX_INTERNAL_PASSWORD') ?: 'equifaxInternalPassword',
            'client_code' => env('EQUIFAX_INTERNAL_CLIENT_CODE') ?: 'equifaxInternalClientCode',
            'business_unit_code' => env('EQUIFAX_INTERNAL_BUSINESS_UNIT_CODE') ?: 'equifaxInternalClientCode',
            'security_code' => env('EQUIFAX_INTERNAL_SECURITY_CODE') ?: 'equifaxInternalSecurityCode',
        ],

        'default' => [
            'username' => env('EQUIFAX_USERNAME') ?: 'equifaxUsername',
            'password' => env('EQUIFAX_PASSWORD') ?: 'equifaxPassword',
            'client_code' => env('EQUIFAX_CLIENT_CODE') ?: 'equifaxClientCode',
            'business_unit_code' => env('EQUIFAX_BUSINESS_UNIT_CODE') ?: 'equifaxBusinessCode',
            'security_code' => env('EQUIFAX_SECURITY_CODE') ?: 'equifaxSecurityCode',
        ],
    ],
];
