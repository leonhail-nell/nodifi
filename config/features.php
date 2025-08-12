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

    'login_with_mycrm' => [
        'enabled' => env('FEATURE_LOGIN_WITH_MYCRM_ENABLED', true),
    ],

    'login_with_mycrm_session_flag' => [
        'enabled' => env('FEATURE_LOGIN_WITH_MYCRM_SESSION_FLAG_ENABLED', false),
    ],

    'enforce_2fa' => [
        'enabled' => env('FEATURE_ENFORCE_2FA_ENABLED', false),
    ],

    'quotes' => [
        'fetch_from_lightning' => env('FEATURE_QUOTES_FETCH_FROM_LIGHTNING', false),
    ],

    'new_submit_via_api' => [
        'enabled' => env('FEATURE_NEW_SUBMIT_VIA_API_ENABLED'),
    ],

    'nodifi_portal' => [
        'enabled' => env('FEATURE_NODIFI_PORTAL_ENABLED', false),
        'chances' => env('FEATURE_NODIFI_PORTAL_LOTTERY_CHANCES', 1),
        'out_of' => env('FEATURE_NODIFI_PORTAL_LOTTERY_OUT_OF', 10),
    ],
];
