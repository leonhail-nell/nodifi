<?php

/**
 * This configuration file is used for flagging features across the API
 * and should be used in conjunction with the FeatureFlag middleware.
 */
return [
    'broker_bible' => [
        'enabled' => env('FEATURE_BROKER_BIBLE_ENABLED', false),
    ],

    'serviceability_calculator' => [
        'enabled' => env('FEATURE_SERVICEABILITY_CALCULATOR_ENABLED', false),
    ],

    'fill_application' => [
        'enabled' => env('FEATURE_FILL_APPLICATION_ENABLED', false),
    ],
];
