<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],
    
    /**
     * 
     * Identity Providers
     * 
     */

    'okta' => [
        'client_id' => env('OKTA_CLIENT_ID'),
        'client_secret' => env('OKTA_CLIENT_SECRET'),
        'redirect' => env('OKTA_REDIRECT_URI'),
        'base_url' => env('OKTA_BASE_URL')
    ],
    
    /**
     * 
     * Lenders
     * 
     */
    
    'society-one' => [
        'mode' => env('SOCIETYONE_MODE', 'development'), 
        'rate-estimate' => [
            'url' => env('SOCIETYONE_API_ENDPOINT')
        ],
        'aggregator-id' => env('SOCIETYONE_AGGREGATOR_ID'),
        'broker-id' => env('SOCIETYONE_BROKER_ID'),
        'api-key' => env('SOCIETYONE_API_KEY'), 
    ],

    'plenti' => [
        'url' => env('PLENTI_URL'),
        'mode' => env('PLENTI_MODE', 'development'),
        'get-rate' => [
            'url' => env('PLENTI_GET_RATE_ENDPOINT')
        ],
        'full-app' => [
            'url' => env('PLENTI_API_FULLAPP_ENDPOINT')
        ],       
        'partner-personal-id' => env('PLENTI_PERSONAL_PARTNER_ID'),
        'partner-asset-id' => env('PLENTI_ASSET_PARTNER_ID'),
    ],
    
    'now-finance' => [
        'mode' => env('NOWFINANCE_MODE', 'development'),
        'api-url'  => env('NOWFINANCE_URL'),
        'get-customer-rate' => [
            'url' => env('NOWFINANCE_CUSTOMER_RATE_ENDPOINT')
        ],
        'access-seeker' => [
            'url' => env('NOWFINANCE_ACCESS_SEEKER_ENDPOINT')
        ],
        'submit-app' => [
            'url' => env('NOWFINANCE_SUBMIT_APP_PL_ENDPOINT')
        ],
        'token-key' => env('NOWFINANCE_TOKEN_KEY'),
    ]

];
