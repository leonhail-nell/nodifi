<?php

use App\Autograb\Gateways\Fake\AutograbMockHandler;
use App\Gateways\Salesforce\Fake\SalesforceMockHandler;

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
                SalesforceMockHandler::class,
            ],
        ],

        'autograb' => [
            'enabled' => env('AUTOGRAB_MOCK_GATEWAY_ENABLED', false),
            'log_requests' => env('AUTOGRAB_MOCK_GATEWAY_LOG_REQUESTS', false),
            'strict_mode' => env('AUTOGRAB_MOCK_GATEWAY_STRICT_MODE', false),
            'handlers' => [
                AutograbMockHandler::class,
            ],
        ],
    ],
];
