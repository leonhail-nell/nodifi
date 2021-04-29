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

    'onlineloans' => [

            'dat_api_url'       =>  env('ND_NODIFI_API_URL','https://nodifi.dev-nodifidata.com'),
            'dat_username'      =>  env('ND_NODIFI_API_USERNAME','jitterbit.user1'),
            'dat_password'      =>  env('ND_NODIFI_API_PASSWORD', 'R84j%rg?O\ZG'),
            'dat_client_id'     =>  env('ND_NODIFI_API_CLIENT', 4),
            'dat_client_secret' =>  env('ND_NODIFI_API_CLIENT_SECRET', 'ntdSkKKMEsGn7eQAqNhKVWkJ48FftK2zCzCm1Uco'),
    ]

];
