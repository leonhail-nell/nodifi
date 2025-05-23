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

    'commercialEnablement' => [
        'enabled' => env('FEATURE_COMMERCIAL_ENABLEMENT_ENABLED', false),
    ],

    'create_living_expense' => [
        'enabled' => env('FEATURE_CREATE_LIVING_EXPENSE_ENABLED', false),
    ],

    'quotes' => [
        'fetch_from_lightning' => env('FEATURE_QUOTES_FETCH_FROM_LIGHTNING', false),
    ],

    'new_submit_via_api' => [
        'enabled' => env('FEATURE_NEW_SUBMIT_VIA_API_ENABLED'),
    ],

    'bank_statements' => [
        'enabled' => env('FEATURE_BANK_STATEMENTS_ENABLED'),
    ],

    'equifax_application_forms' => [
        'enabled' => env('FEATURE_EQUIFAX_FOR_APPLICATION_ENABLED'),
    ],
];
