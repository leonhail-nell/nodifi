<?php

use Illuminate\Support\Facades\Facade;

return [
    'processing_platform' => env('PROCESSING_PLATFORM', 'salesforce'),

    'requests_per_minute' => env('APP_REQUESTS_PER_MINUTE', 60),

    'api_requests_per_minute' => env('APP_API_REQUESTS_PER_MINUTE', 120),

    'web_url' => env('APP_WEB_URL', 'https://nodifi.1nodifi.cloud'),

    'nodifi_cloud_domain' => env('APP_NODIFI_CLOUD_DOMAIN', '1nodifi.cloud'),

    'nodifi_cloud_protocol' => env('APP_NODIFI_CLOUD_PROTOCOL', 'https'),

    'afx_domains' => array_merge(explode(',', env('AFX_DOMAINS') ?: ''), ['assetfinanceexchange.com.au', 'assetfinance.exchange']),

    'partner_portal_domains' => array_merge(explode(',', env('PARTNER_PORTAL_DOMAINS') ?: ''), ['partner-portal.test']),

    'aliases' => Facade::defaultAliases()->merge([
        'NodifiData' => App\Nodifi\Facades\NodifiData::class,
        'PDF' => Barryvdh\Snappy\Facades\SnappyPdf::class,
        'Redis' => Illuminate\Support\Facades\Redis::class,
        'Resources' => App\Http\Helpers\JsonApi\Resources::class,
        'Salesforce' => App\Nodifi\Salesforce\Salesforce::class,
    ])->toArray(),

    'bundle_config' => [
        'inertia' => [
            'auth_url' => env('APP_AUTH_URL', ''),
            'api_url' => env('APP_API_URL', ''),
            'app_name' => env('APP_PLATFORM_NAME', 'Nodifi'),
        ],
        'asset_finance_exchange' => [
            'auth_url' => env('APP_AUTH_URL_AFX', ''),
            'api_url' => env('APP_API_URL_AFX', ''),
            'app_name' => env('APP_PLATFORM_NAME_AFX', 'Asset Finance Exchange'),
        ],
        'introducer_portal' => [
            'auth_url' => env('APP_AUTH_URL_IP', ''),
            'api_url' => env('APP_API_URL_IP', ''),
            'app_name' => env('APP_PLATFORM_NAME_IP', 'Introducer Portal'),
        ],
        'nodifi' => [
            'auth_url' => env('APP_AUTH_URL_NODIFI', ''),
            'api_url' => env('APP_API_URL_NODIFI', ''),
            'app_name' => env('APP_PLATFORM_NAME_NODIFI', 'Nodifi'),
        ],
    ],
];
