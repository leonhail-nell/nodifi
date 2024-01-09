<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nectar Referral Hub Salesforce credentials
    |--------------------------------------------------------------------------
    */

    'nectar-referral-hub' => [
        'url' => env('SALESFORCE_NECTAR_URL'),
        'username' => env('SALESFORCE_NECTAR_USERNAME'),
        'password' => env('SALESFORCE_NECTAR_PASSWORD'),
        'recordtypes' => [
            'opportunity' => env('SALESFORCE_NECTAR_OPP_RECORDTYPE'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Nodifi Referral Hub Salesforce credentials
    |--------------------------------------------------------------------------
    */

    'nodifi-referral-hub' => [
        'url' => env('SALESFORCE_URL', 'https://positive-group.my.salesforce.com'),
        'username' => env('SALESFORCE_USERNAME'),
        'password' => env('SALESFORCE_PASSWORD'),
        'token' => env('SALESFORCE_TOKEN'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Salesforce credentials
    |--------------------------------------------------------------------------
    */

    'username' => env('SALESFORCE_USERNAME'),
    'password' => env('SALESFORCE_PASSWORD'),
    'api_disabled' => env('SALESFORCE_API_DISABLED', false),
    'api_url' => env('SALESFORCE_API_URL', 'https://positive-group.my.salesforce.com/services'),
    'client_id' => env('SALESFORCE_API_CLIENT_ID'),
    'client_secret' => env('SALESFORCE_API_CLIENT_SECRET'),
    'path' => env('SALESFORCE_API_LM_ENDPOINT'), // note: This path is for loan market only (as of time of coding). We'll need to update this as the need arise.
    'redirect' => env('SALESFORCE_REDIRECT_URL'),
    'canvas' => [
        'consumer_secret' => env('SALESFORCE_CANVAS_SECRET'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Salesforce Mapping Values
    |--------------------------------------------------------------------------
    */

    'recordtypes' => [
        'scenario' => env('SALESFORCE_SCENARIO_RECORDTYPE', '0128w0000004HV2AAM'),
        'frontend_submission' => env('SALESFORCE_SUBMISSION_RECORDTYPE', '0126F000000vOIVQA2'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Salesforce organisations
    |--------------------------------------------------------------------------
    */
    'organisations' => [
        'levin' => env('SALESFORCE_ORGANISATION_ID_LEVIN'),
        'psp' => env('SALESFORCE_ORGANISATION_ID_PSP'),
    ],
    'owner_id' => env('SALESFORCE_OWNER_ID', '0056F000005zVKZQA2'),
];
