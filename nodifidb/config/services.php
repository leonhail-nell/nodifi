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
            'url' => env('SOCIETYONE_API_ENDPOINT', 'https://uat-partner-api.societyone.com.au/get-rate-estimate')
        ],
        'aggregator-id' => env('SOCIETYONE_AGGREGATOR_ID', '924b1756-7850-45ff-b22f-32f279f0fbcf'),
        'broker-id' => env('SOCIETYONE_BROKER_ID', '5224e4b1-40de-4b7e-b72e-a6217b5d8bba'),
        'api-key' => env('SOCIETYONE_API_KEY', '6054056f-136d-4826-a913-1b25787cbca5'), 
    ],

    'plenti' => [
        'mode' => env('PLENTI_MODE', 'development'),
        'get-rate' => [
            'url' => env('PLENTI_API_ENDPOINT', 'https://api.plenti.com.au/FinanceQuote/application/quote')
        ],
        'partner-id' => env('PLENTI_PARTNER_ID', '7654f00e-27eb-4a11-afbb-f41a8f61b16c'),
    ]

];
