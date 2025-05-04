<?php

use Illuminate\Support\Facades\Facade;

return [
    'vite_bundle' => env('VITE_BUNDLE', 'nodifi-inertia'),

    'processing_platform' => env('PROCESSING_PLATFORM', 'salesforce'),

    'requests_per_minute' => env('APP_REQUESTS_PER_MINUTE', 60),

    'api_requests_per_minute' => env('APP_API_REQUESTS_PER_MINUTE', 120),

    'web_url' => env('APP_WEB_URL', 'https://nodifi.1nodifi.cloud'),

    'nodifi_cloud_domain' => env('APP_NODIFI_CLOUD_DOMAIN', '1nodifi.cloud'),

    'nodifi_cloud_protocol' => env('APP_NODIFI_CLOUD_PROTOCOL', 'https'),

    'afx_domains' => array_merge(explode(',', env('AFX_DOMAINS') ?: ''), ['assetfinanceexchange.com.au', 'assetfinance.exchange']),

    'aliases' => Facade::defaultAliases()->merge([
        'NodifiData' => App\Nodifi\Facades\NodifiData::class,
        'PDF' => Barryvdh\Snappy\Facades\SnappyPdf::class,
        'Redis' => Illuminate\Support\Facades\Redis::class,
        'Resources' => App\Http\Helpers\JsonApi\Resources::class,
        'Salesforce' => App\Nodifi\Salesforce\Salesforce::class,
    ])->toArray(),

    'bundle_config' => [
        'oauth_domain' => env('APP_OAUTH_DOMAIN', ''),
        'oauth_client_id' => env('APP_OAUTH_CLIENT_ID', ''),
        'api_url' => env('APP_API_URL', ''),
    ],
];
