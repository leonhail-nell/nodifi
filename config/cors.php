<?php

use Illuminate\Support\Collection;

return [
    'paths' => ['*'],

    'allowed_origins' => collect([
        '*.nodifi.cloud',
        '*.nodificloud.com',
        '*.nodifi.com.au',
        '*.positivelendingsolutions.com.au',
        '*.onlineloans.com.au',
        '*.mycrm.finance',
        '*.assetfinanceexchange.com.au',
        '*.assetfinance.exchange',
        ...explode(',', (string) env('NC_ALLOWED_ORIGINS')) ?? [],
    ])->unless(env('APP_ENV') === 'production', fn (Collection $origins) => $origins->merge([
        '*.localhost:3000',
        '*.asset-finance-exchange.test',
        '*.introducer-portal.test',
    ]))->filter()->toArray(),

    'excepted_routes' => [
        '/widget/nodificx.js',
        '/widget/nodificx-widget.js',
        '/widget/initialize',
        '/widget/run-quote',
        '/widget/submit',
        '/nodifi-react/remoteEntry.js',
    ],

    'supports_credentials' => true,
];
