<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mock Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Mock Gateway systems across various Saloon-backed
    | integrations. This allows for intercepting API requests in local
    | development and testing environments with predictable, dynamic responses.
    |
    */

    'integrations' => [
        'salesforce' => [
            'enabled' => env('SF_MOCK_GATEWAY_ENABLED', false),
            'log_requests' => env('SF_MOCK_GATEWAY_LOG_REQUESTS', false),
            'strict_mode' => env('SF_MOCK_GATEWAY_STRICT_MODE', false),
            'handlers' => [
                \App\Gateways\Salesforce\Fake\SalesforceMockHandler::class,
            ],
        ],

        // Example: Future integrations can be easily added
        // 'equifax' => [
        //     'enabled' => env('EQUIFAX_MOCK_GATEWAY_ENABLED', false),
        //     'log_requests' => env('EQUIFAX_MOCK_GATEWAY_LOG_REQUESTS', false),
        //     'strict_mode' => env('EQUIFAX_MOCK_GATEWAY_STRICT_MODE', false),
        //     'handlers' => [
        //         \App\Gateways\Equifax\Fake\EquifaxMockHandler::class,
        //     ],
        // ],
    ],
];
