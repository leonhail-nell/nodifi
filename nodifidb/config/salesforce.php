<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Your Salesforce credentials
    |--------------------------------------------------------------------------
    |
    |
    */

    'username' => env('SALESFORCE_USERNAME'),
    'password' => env('SALESFORCE_PASSWORD'),
    'token' => env('SALESFORCE_TOKEN'),
    'wsdl' => ! blank(env('SALESFORCE_WSDL'))
        ? storage_path('app/'.env('SALESFORCE_WSDL'))
        : app_path('Http/Helpers/SalesforceApi/Wsdl/enterprise.wsdl.xml'),

    'url' => env('SALESFORCE_URL', 'https://positive-group.my.salesforce.com'), // note: this url is not used in the API. It's just used for creating links back to SF records in the email notifications

    // salesforce api

    'api_url'       => env('SALESFORCE_API_URL', 'https://positive-group.my.salesforce.com/services'),
    'client_id'     => env('SALESFORCE_API_CLIENT_ID'),
    'client_secret' => env('SALESFORCE_API_CLIENT_SECRET'),
    'path'          => env('SALESFORCE_API_LM_ENDPOINT'), // note: This path is for loan market only (as of time of coding). We'll need to update this as the need arise.
    'redirect'      => env('SALESFORCE_REDIRECT_URL'),

    'canvas' => [
        'consumer_secret' => env('SALESFORCE_CANVAS_SECRET'),
    ],

    // salesforce mapping data
    
    'recordtypes' => [
        'scenario' => env('SALESFORCE_SCENARIO_RECORDTYPE','0128w0000004HV2AAM'),
        'frontend_submission' => env('SALESFORCE_SUBMISSION_RECORDTYPE','0126F000000vOIVQA2'),
    ],
    'owner_id' => env('SALESFORCE_OWNER_ID','0056F000005zVKZQA2'),
];
