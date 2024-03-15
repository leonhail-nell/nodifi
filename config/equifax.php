<?php

return [
    'score-seeker' => [
        'url' => env('EQUIFAX_API_ENDPOINT') ?: 'https://ctaau.apiconnect.equifax.com.au/cta/sys2/soap11/score-seeker-v1-0',
    ],

    'username' => env('EQUIFAX_USERNAME') ?: 'equifaxUsername',

    'password' => env('EQUIFAX_PASSWORD') ?: 'equifaxPassword',

    'base_url' => env('EQUIFAX_BASE_URL') ?: 'https://equifax.test/equifax',
];
