<?php

/**
 * This configuration file is used for flagging features across the API
 * and should be used in conjunction with the FeatureFlag middleware.
 */
return [
    'broker_bible' => [
        'enabled' => env('FEATURE_BROKER_BIBLE_ENABLED', false),
    ],
];
