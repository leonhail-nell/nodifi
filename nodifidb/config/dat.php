<?php

return [
    'admin_email' => env('ADMIN_EMAIL', ''),
    'admin_password' => env('ADMIN_PASSWORD', ''),
    'admin_passport_id' => env('ADMIN_PASSPORT_ID', ''),
    'admin_passport_token' => env('ADMIN_PASSPORT_TOKEN', ''),

    'nodifi_api_url' => env('NODIFI_API_URL', ''),
    'nodifi_jwt_token' => env('NODIFI_JWT_URL', ''),
    'nodifi_username' => env('NODIFI_USERNAME', ''),
    'nodifi_password' => env('NODIFI_PASSWORD', ''),

    /*
    * Authenticate Nodifi tenant
    */

    'nodifi' => [

            'dat_api_url'       =>  env('ND_NODIFI_API_URL','https://nodifi.dev-nodifidata.com'),
            'dat_username'      =>  env('ND_NODIFI_API_USERNAME','salesforce.user1'),
            'dat_password'      =>  env('ND_NODIFI_API_PASSWORD', '7~zT@t*_ImAK'),
            'dat_client_id'     =>  env('ND_NODIFI_API_CLIENT', 5),
            'dat_client_secret' =>  env('ND_NODIFI_API_CLIENT_SECRET', 'KmJK5FA9vgF4yjmTr7n9q4qJmVCwa895OjzxZCC5'),
    ],

    /*
    * Authenticate Onlineloans tenant
    */

    'onlineloans' => [

            'dat_api_url'       =>  env('ND_OL_API_URL', 'https://onlineloans.dev-nodifidata.com'),
            'dat_username'      =>  env('ND_OL_API_USERNAME', 'salesforce.user1'),
            'dat_password'      =>  env('ND_OL_API_PASSWORD', 'r5J$=a<gGq0r'),
            'dat_client_id'     =>  env('ND_OL_API_CLIENT', 6),
            'dat_client_secret' =>  env('ND_OL_API_CLIENT_SECRET', 'PcqFWOslZtFSfyu3LO09Jw4NYJZ3d1gBR60loq9d'),
    ]

];
