<?php

use Illuminate\Support\Collection;

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => collect([
        '*.nodifi.cloud',
        '*.nodificloud.com',
        '*.nodifi.com.au',
        '*.positivelendingsolutions.com.au',
        '*.onlineloans.com.au',
        '*.4nodificloud.com',
    ])->unless(env('APP_ENV') === 'production', fn (Collection $origins) => $origins->merge([
        '*.localhost:3000',
        '*.dev-nodifi.cloud',
        '*.dev-nodificloud.com',
        '*.1nodifi.cloud',
        '*.2nodifi.cloud',
        '*.3nodifi.cloud',
        '*.1nodificloud.com',
        '*.2nodificloud.com',
        '*.3nodificloud.com',
        '*.dev-nodifi.com.au',
        'medezi.1nodificloud.com',
        'medezi.2nodificloud.com',
        'medezi.3nodificloud.com',
        'medezi.dev-nodifi.com.au',
        ...explode(',', (string) env('NC_ALLOWED_ORIGINS')) ?? [],
    ]))->filter()->toArray(),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

    /**
     * Routes that are excepted from CORS will be given a response header
     * Access-Control-Allow-Origin of the request's origin.
     */
    'excepted_routes' => [
        '/widget/nodificx.js',
        '/widget/nodificx-widget.js',
        '/widget/initialize',
        '/widget/run-quote',
        '/widget/submit',
        '/nodifi-react/remoteEntry.js',
    ],
];
