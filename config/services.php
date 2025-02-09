<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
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

    'mycrm' => [
        'base_url' => env('MYCRM_BASE_URL') ?: 'https://mycrm.test',
        'auth' => [
            'url' => env('MYCRM_AUTH_URL') ?: 'https://auth.mycrm.test',
        ],
        'nodifi' => [
            'url' => env('MYCRM_NODIFI_URL') ?: 'https://api.mycrm.test',
            'client_id' => env('MYCRM_NODIFI_CLIENT_ID') ?: 'nodifi-client-id',
            'client_secret' => env('MYCRM_NODIFI_CLIENT_SECRET') ?: 'nodifi-client-secret',
        ],
        'marketplace' => [
            'url' => env('MYCRM_MARKETPLACE_URL') ?: 'https://mycrm.finance/nodifi/asset-finance-exchange',
        ],
        'links' => [
            'contact_person' => '/nodifi/contact-person-redirect/{personId}',
            'contact_entity' => '/nodifi/contact-entity-redirect/{entityId}',
        ],
    ],

    'simplekyc' => [
        'ocp_apim_subscription_key' => env('SIMPLEKYC_OCP_APIM_SUBSCRIPTION_KEY'),
        'polling_attempts' => env('SIMPLEKYC_POLLING_ATTEMPTS', 6),
        'polling_interval' => env('SIMPLEKYC_POLLING_INTERVAL', 20 * 1000), // In milliseconds

        'api' => [
            'base_url' => env('SIMPLEKYC_API_BASE_URL'),
            'username' => env('SIMPLEKYC_API_USERNAME'),
            'password' => env('SIMPLEKYC_API_PASSWORD'),
            'token' => env('SIMPLEKYC_API_TOKEN'),
            'token_timeout' => env('SIMPLEKYC_TOKEN_TIMEOUT', 11 * 60 * 60), // 11 hours in seconds
        ],

        'verify_api' => [
            'base_url' => env('SIMPLEKYC_VERIFY_API_BASE_URL'),
            'username' => env('SIMPLEKYC_VERIFY_API_USERNAME'),
            'password' => env('SIMPLEKYC_VERIFY_API_PASSWORD'),
            'token_timeout' => env('SIMPLEKYC_VERIFY_API_TOKEN_TIMEOUT', 11 * 60 * 60),
            'subscription_key' => env('SIMPLEKYC_VERIFY_API_SUBSCRIPTION_KEY'),
        ],
    ],

    'abr' => [
        'base_url' => env('ABR_API_BASE_URL'),
        'auth_guid' => env('ABR_API_AUTH_GUID'),
    ],

    /**
     * Box
     *
     * Box has its own config at config/boxapi.php, but it can be
     * enabled/disabled globally via the service setting here.
     */
    'box' => [
        'enabled' => env('BOX_ENABLED', true),
    ],

    /**
     * Identity Providers
     */
    'okta' => [
        'client_id' => env('OKTA_CLIENT_ID'),
        'client_secret' => env('OKTA_CLIENT_SECRET'),
        'base_url' => env('OKTA_BASE_URL'),
    ],
    'salesforce' => [
        'client_id' => env('SALESFORCE_NODIFICRM_API_CLIENT_ID'),
        'client_secret' => env('SALESFORCE_NODIFICRM_API_CLIENT_SECRET'),
        'redirect' => env('SALESFORCE_NODIFICRM_CALLBACK_URL'),
    ],

    /**
     * Lenders
     */
    'society-one' => [
        'url' => env('SOCIETYONE_URL'),
        'mode' => env('SOCIETYONE_MODE', 'development'),
        'aggregator-id' => env('SOCIETYONE_AGGREGATOR_ID'),
        'broker-id' => env('SOCIETYONE_BROKER_ID'),
        'api-key' => env('SOCIETYONE_API_KEY'),
    ],

    'plenti' => [
        'url' => env('PLENTI_URL'),
        'mode' => env('PLENTI_MODE', 'development'),
        'partner-personal-id' => env('PLENTI_PERSONAL_PARTNER_ID'),
        'partner-asset-id' => env('PLENTI_ASSET_PARTNER_ID'),
        'email' => env('PLENTI_EMAIL'),
    ],

    'now-finance' => [
        'mode' => env('NOWFINANCE_MODE', 'development'),
        'url' => env('NOWFINANCE_URL'),
        'token-key' => env('NOWFINANCE_TOKEN_KEY'),
    ],

    'pepper' => [
        'url' => env('PEPPER_BASE_URL'),
        'client-id' => env('PEPPER_CLIENT_ID'),
        'client-secret' => env('PEPPER_CLIENT_SECRET'),
        'loan-writer' => env('PEPPER_LOAN_WRITER', 'joe@nodifi.com.au'),
        'merchant' => env('PEPPER_MERCHANT', 1234),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'refresh_token' => env('GOOGLE_REFRESH_TOKEN'),
    ],

    'morris' => [
        'morris-submission-email' => explode(',', (string) env('MORRIS_SUBMISSION_EMAIL')) ?? [],
    ],

    'wisr' => [
        'url' => env('WISR_URL'),
        'subscription-key' => env('WISR_SUBSCRIPTION_KEY'),
        'partner-company-id' => env('WISR_PARTNER_COMPANY_ID'),
        'partner-company-ids' => array_values(array_unique(array_filter(array_merge(explode(',', (string) env('WISR_PARTNER_COMPANY_IDS')), [env('WISR_PARTNER_COMPANY_ID')])))),
        'partner-id' => env('WISR_PARTNER_ID'),
        'settings' => [
            'request_rate_estimate' => [
                'sleep' => 5, // seconds
            ],
            'check_rate_estimate' => [
                'sleep' => 0.5, // seconds
                'timeout' => 60, // seconds
            ],
            'submit_loan' => [
                'sleep' => 10, // seconds
            ],
            'check_loan_application' => [
                'sleep' => 1, // seconds
                'timeout' => 60, // seconds
            ],
        ],
    ],

    'money-3' => [
        'url' => env('MONEY3_URL'),
        'broker-id' => env('MONEY3_BROKER_ID'),
        'broker-firstname' => env('MONEY3_BROKER_FIRST_NAME'),
        'broker-lastname' => env('MONEY3_BROKER_LAST_NAME'),
        'company-id' => env('MONEY3_COMPANY_ID'),
        'company-name' => env('MONEY3_COMPANY_NAME'),
        'secret' => env('MONEY3_SECRET'),
    ],

    'money-place' => [
        'url' => env('MONEY_PLACE_URL'),
        'api-key' => env('MONEY_PLACE_API_KEY'),
        'partner-code' => env('MONEY_PLACE_PARTNER_CODE'),
        'broker-code' => env('MONEY_PLACE_BROKER_CODE'),
    ],

    'finance-one' => [
        'url' => env('FINANCE_ONE_URL'),
        'nodifi' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_NODIFI'),
        ],
        'lmg' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_LMG'),
        ],
        'plan' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_PLAN'),
        ],
        'fast' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_FAST'),
        ],
        'choice' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_CHOICE'),
        ],
        'byob' => [
            'x-api-key' => env('FINANCE_ONE_API_KEY_BYOB'),
        ],
        'broker-id' => env('FINANCE_ONE_BROKER_ID'),
    ],

    'westpac' => [
        'url' => env('WESTPAC_API_URL'),
        'api_key' => env('WESTPAC_API_KEY'),
        'api_secret' => env('WESTPAC_API_SECRET'),
        // base, not storage, path as this is for all tenants
        'api_cert' => env('WESTPAC_API_CERT') ?: base_path('storage/westpac_api_cert.pem'),
        // Default client credentials
        'client_id' => env('WESTPAC_API_CLIENT_ID'),
        'client_password' => env('WESTPAC_API_CLIENT_PASSWORD'),
        'user_id' => env('WESTPAC_API_USER_ID'),
    ],

    'capital' => [
        'url' => env('WESTPAC_API_URL'),
        'api_key' => env('WESTPAC_API_KEY'),
        'api_secret' => env('WESTPAC_API_SECRET'),
        // base, not storage, path as this is for all tenants
        'api_cert' => env('WESTPAC_API_CERT') ?: base_path('storage/westpac_api_cert.pem'),
        // Default client credentials
        'client_id' => env('CAPITAL_API_CLIENT_ID'),
        'client_password' => env('CAPITAL_API_CLIENT_PASSWORD'),
        'user_id' => env('CAPITAL_API_USER_ID'),
    ],

    'glassguide' => [
        'base_url' => env('GLASS_GUIDE_API_URL'),
        'username' => env('GLASS_GUIDE_API_USERNAME'),
        'password' => env('GLASS_GUIDE_API_PASSWORD'),
        'data_ttl' => env('GLASS_GUIDE_DATA_TTL', 86400), // seconds
    ],

    'google-places' => [
        // https://developers.google.com/maps/documentation/places/web-service/
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
        'autocomplete_url' => env('GOOGLE_PLACES_AUTOCOMPLETE_BASE_URL', 'https://maps.googleapis.com/maps/api/place'),
        'country_scopes' => 'country:au|country:nz',
        'data_ttl' => env('GOOGLE_PLACES_DATA_TTL', 86400), // seconds
        'field_scopes' => 'id,addressComponents,formattedAddress',
        'places_url' => env('GOOGLE_PLACES_BASE_URL', 'https://places.googleapis.com/v1/places'),
    ],

    'macquarie' => [
        'url' => env('MACQUARIE_URL'),
        'access-token' => env('MACQUARIE_ACCESS_TOKEN'),
        'api-key' => env('MACQUARIE_API_KEY'),
        'api-secret' => env('MACQUARIE_API_SECRET'),
    ],

    'salesforce_nodificrm' => [
        'base_url' => env('SALESFORCE_NODIFICRM_BASE_URL') ?: 'https://nodificrm.test',

        'canvas_secret' => env('SALESFORCE_NODIFICRM_CANVAS_SECRET'),

        'record_types' => [
            'finance_opportunity' => env('SALESFORCE_NODIFICRM_RECORD_TYPE_OPPORTUNITY', '01292000000HGhzAAG'),
            'account' => [
                'individual' => env('SALESFORCE_NODIFICRM_RECORD_TYPE_ACCOUNT_INDIVIDUAL', '01292000000HGhtAAG'),
                'organisation' => env('SALESFORCE_NODIFICRM_RECORD_TYPE_ACCOUNT_ORGANISATION', '01292000000HGhuAAG'),
            ],
            'contact' => env('SALESFORCE_NODIFICRM_RECORD_TYPE_CONTACT', '01292000000HGhvAAG'),
        ],

        'links' => [
            'contact_person' => '/lightning/r/Contact/{contactId}/view',
            'contact_account' => '/lightning/r/Account/{accountId}/view',
        ],
    ],

    'smsmagic' => [
        'polling_attempts' => env('SMSMAGIC_POLLING_ATTEMPTS', 5),
        'polling_interval' => env('SMSMAGIC_POLLING_INTERVAL', 1000), // milliseconds
    ],
];
