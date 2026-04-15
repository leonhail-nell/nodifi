<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Facades\NodifiData;
use Barryvdh\Snappy\Facades\SnappyPdf;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Redis;

return [
    'timezone' => env('APP_TIMEZONE', 'Australia/Adelaide'),

    'tenant_key' => env('APP_TENANT_KEY'),

    'tenant_domain' => env('APP_TENANT_DOMAIN', 'nodifi.cloud'),

    'tenant_subdomain' => env('APP_TENANT_SUBDOMAIN', 'app.nodifi.cloud'),

    'processing_platform' => env('PROCESSING_PLATFORM', 'salesforce'),

    'requests_per_minute' => env('APP_REQUESTS_PER_MINUTE', 60),

    'api_requests_per_minute' => env('APP_API_REQUESTS_PER_MINUTE', 120),

    'web_url' => env('APP_WEB_URL', 'https://nodifi.1nodifi.cloud'),

    'nodifi_cloud_domain' => env('APP_NODIFI_CLOUD_DOMAIN', 'nodifi.cloud'),

    'nodifi_cloud_protocol' => env('APP_NODIFI_CLOUD_PROTOCOL', 'https'),

    'afx_domains' => array_merge(array_filter(explode(',', env('AFX_DOMAINS') ?: '')), ['assetfinanceexchange.com.au', 'assetfinance.exchange', 'asset-finance-exchange.test']),

    'nodifi_domains' => array_merge(array_filter(explode(',', env('NODIFI_DOMAINS') ?: '')), ['nodifi-portal', 'nodifi-portal.test']),

    'introducer_portal_domains' => array_merge(array_filter(explode(',', env('INTRODUCER_PORTAL_DOMAINS') ?: '')), ['introducer.test']),

    'customer_portal_domains' => array_merge(array_filter(explode(',', env('CUSTOMER_PORTAL_DOMAINS') ?: '')), ['customer.test']),

    'external_api_domain' => env('EXTERNAL_API_DOMAIN', 'nodifi.test'),

    'aliases' => Facade::defaultAliases()->merge([
        'NodifiData' => NodifiData::class,
        'PDF' => SnappyPdf::class,
        'Redis' => Redis::class,
        'Resources' => Resources::class,
    ])->toArray(),
];
