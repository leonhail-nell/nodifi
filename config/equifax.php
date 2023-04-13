<?php

return [

    /*
     *
     * mode
     *
     * values:
     *
     * 'development' - uses hardcoded equifax safe test data instead of the actual data of the application/FAM resources (query service) or supplied payload (route service).
     * 'production'	- WARNING : uses the actual data of the application/FAM resources (query service) or supplied payload (route service).
     *
     * !!!! Make sure you know what you're doing if running in production. This service can affect real people's credit scores and also costs Nodifi per request.
     *
     */

    'mode' => env('EQUIFAX_MODE', 'development'),

    'score-seeker' => [

        'url' => env('EQUIFAX_API_ENDPOINT', 'https://ctaau.apiconnect.equifax.com.au/cta/sys2/soap11/score-seeker-v1-0'),

    ],

    'username' => env('EQUIFAX_USERNAME', 'PLSR3NvGbC'),

    'password' => env('EQUIFAX_PASSWORD', '7ynkElHQRs'),

];
