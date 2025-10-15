<?php

return [
    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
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

    'box' => [
        'enabled' => env('BOX_ENABLED', true),
    ],

    'okta' => [
        'client_id' => env('OKTA_CLIENT_ID'),
        'client_secret' => env('OKTA_CLIENT_SECRET'),
        'base_url' => env('OKTA_BASE_URL'),
    ],

    'salesforce' => [
        'default' => env('SALESFORCE_DEFAULT_INSTANCE', 'nodificrm'),

        'record_types' => [
            'scenario' => env('SALESFORCE_SCENARIO_RECORDTYPE', '0128w0000004HV2AAM'),
            'frontend_submission' => env('SALESFORCE_SUBMISSION_RECORDTYPE', '0126F000000vOIVQA2'),
        ],

        'organisations' => [
            'psp' => env('SALESFORCE_ORGANISATION_ID_PSP'),
        ],

        'owner_id' => env('SALESFORCE_OWNER_ID', '0056F000005zVKZQA2'),

        'instances' => [
            'nodificrm' => [
                'url' => env('SALESFORCE_NODIFICRM_URL', 'https://test.salesforce.com'),
                'username' => env('SALESFORCE_NODIFICRM_USERNAME') ?: 'sf_nodificrm_user',
                'password' => env('SALESFORCE_NODIFICRM_PASSWORD') ?: 'sf_nodificrm_pass',
                'client_id' => env('SALESFORCE_NODIFICRM_API_CLIENT_ID') ?: 'sf_nodificrm_client_id',
                'client_secret' => env('SALESFORCE_NODIFICRM_API_CLIENT_SECRET') ?: 'sf_nodificrm_client_secret',

                'redirect' => env('SALESFORCE_NODIFICRM_CALLBACK_URL'),
                'instance_url' => env('SALESFORCE_NODIFICRM_INSTANCE_URL', ''),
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

            'psp' => [
                'url' => env('SALESFORCE_PSP_URL', 'https://test.salesforce.com'),
                'username' => env('SALESFORCE_PSP_USERNAME') ?: 'sf_psp_user',
                'password' => env('SALESFORCE_PSP_PASSWORD') ?: 'sf_psp_pass',
                'client_id' => env('SALESFORCE_PSP_API_CLIENT_ID') ?: 'sf_psp_client_id',
                'client_secret' => env('SALESFORCE_PSP_API_CLIENT_SECRET') ?: 'sf_psp_client_secret',

                'redirect' => env('SALESFORCE_PSP_CALLBACK_URL'),
                'instance_url' => env('SALESFORCE_PSP_INSTANCE_URL', ''),
                'default_owner_id' => env('SALESFORCE_PSP_DEFAULT_OWNER_ID'),
            ],

            'legacy' => [
                'username' => env('SALESFORCE_USERNAME'),
                'password' => env('SALESFORCE_PASSWORD'),
                'api_disabled' => env('SALESFORCE_API_DISABLED', false),
                'api_url' => env('SALESFORCE_API_URL', 'https://positive-group.my.salesforce.com/services'),
                'client_id' => env('SALESFORCE_API_CLIENT_ID'),
                'client_secret' => env('SALESFORCE_API_CLIENT_SECRET'),
                'path' => env('SALESFORCE_API_LM_ENDPOINT'), // note: This path is for loan market only (as of time of coding). We'll need to update this as the need arise.
                'redirect' => env('SALESFORCE_REDIRECT_URL'),
            ],
        ],
    ],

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
        'country_scopes' => 'country:au',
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

    'bank_statements' => [
        'domain' => env('BANK_STATEMENTS_DOMAIN', 'app.nodifi.cloud'),
        'auth' => [
            'username' => env('BANK_STATEMENTS_AUTH_USERNAME', ''),
            'password' => env('BANK_STATEMENTS_AUTH_PASSWORD', ''),
        ],
        'centrelink' => [
            'iframe_url' => env('BANK_STATEMENTS_CENTRELINK_IFRAME_URL', ''),
            'referral_code' => env('BANK_STATEMENTS_CENTRELINK_REFERRAL_CODE', ''),
        ],
        'multibank' => [
            'iframe_url' => env('BANK_STATEMENTS_IFRAME_URL', ''),
            'referral_code_90_days' => env('BANK_STATEMENTS_REFERRAL_CODE_90_DAYS', ''),
            'referral_code_180_days' => env('BANK_STATEMENTS_REFERRAL_CODE_180_DAYS', ''),
            'referral_code_365_days' => env('BANK_STATEMENTS_REFERRAL_CODE_365_DAYS', ''),
        ],
    ],

    'insights' => [
        'bedrock' => [
            'credentials' => [
                'key' => env('INSIGHTS_BEDROCK_ACCESS_KEY_ID', ''),
                'secret' => env('INSIGHTS_BEDROCK_SECRET_ACCESS_KEY', ''),
            ],
            'knowledge_base' => [
                'lender_facets' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_LENDER_FACETS', ''),
            ],
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
            'deactivation_channel' => env('SLACK_BOT_USER_DEACTIVATION_CHANNEL') ?? env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
];
