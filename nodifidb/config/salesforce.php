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

    // production
    
    'wsdl' => storage_path('app/' . env('SALESFORCE_WSDL', 'wsdl/enterprise_new.wsdl.xml')),
    // 'wsdl' => "storage/app/wsdl/enterprise_uat_17nov.xml",

    'url' => env('SALESFORCE_URL', 'https://positive-group.my.salesforce.com') // note: this url is not used in the API. It's just used for creating links back to SF records in the email notifications

];
