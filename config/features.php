<?php

/**
 * This configuration file is used for flagging features across the API
 * and should be used in conjunction with the FeatureFlag middleware.
 */
return [
    'broker_bible' => [
        'enabled' => env('FEATURE_BROKER_BIBLE_ENABLED', true),
    ],

    'serviceability_calculator' => [
        'enabled' => env('FEATURE_SERVICEABILITY_CALCULATOR_ENABLED', false),
    ],

    'fill_application' => [
        'enabled' => env('FEATURE_FILL_APPLICATION_ENABLED', false),
    ],

    'login_with_mycrm' => [
        'enabled' => env('FEATURE_LOGIN_WITH_MYCRM_ENABLED', true),
    ],

    'login_with_mycrm_session_flag' => [
        'enabled' => env('FEATURE_LOGIN_WITH_MYCRM_SESSION_FLAG_ENABLED', false),
    ],

    'create_engagement' => [
        'entity' => [
            'enabled' => env('FEATURE_CREATE_ENGAGEMENT_FOR_ENTITY_ENABLED', false),
        ],
    ],

    'enforce_2fa' => [
        'enabled' => env('FEATURE_ENFORCE_2FA_ENABLED', false),
    ],

    'provision_users_via_nodifi' => [
        'enabled' => env('FEATURE_PROVISION_USERS_VIA_NODIFI', false),
    ],

    'document_data_via_mycrm' => [
        'enabled' => env('FEATURE_DOCUMENT_DATA_VIA_MYCRM', false),
    ],

    'enablementV2' => [
        'enabled' => env('FEATURE_ENABLEMENT_V2_ENABLED', false),
    ],

    'gotenberg' => [
        'enabled' => env('FEATURE_GOTENBERG_ENABLED', false),
    ],

    'commercial_scenarios_2025' => [
        'enabled' => env('FEATURE_COMMERCIAL_SCENARIOS_2025_ENABLED'),
    ],

    'commercialEnablement' => [
        'enabled' => env('FEATURE_COMMERCIAL_ENABLEMENT_ENABLED', false),
    ],

    'submitToLender' => [
        'enabled' => env('FEATURE_SUBMIT_TO_LENDER_ENABLED', false),
    ],
];
