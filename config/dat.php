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

    'anchor' => [
        'dat_api_url' => env('ND_ANCHOR_API_URL'),
        'dat_username' => env('ND_ANCHOR_API_USERNAME'),
        'dat_password' => env('ND_ANCHOR_API_PASSWORD'),
        'dat_client_id' => env('ND_ANCHOR_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_ANCHOR_API_CLIENT_SECRET'),
    ],
    'choice' => [
        'dat_api_url' => env('ND_CHOICE_API_URL'),
        'dat_username' => env('ND_CHOICE_API_USERNAME'),
        'dat_password' => env('ND_CHOICE_API_PASSWORD'),
        'dat_client_id' => env('ND_CHOICE_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_CHOICE_API_CLIENT_SECRET'),
    ],
    'fast' => [
        'dat_api_url' => env('ND_FAST_API_URL'),
        'dat_username' => env('ND_FAST_API_USERNAME'),
        'dat_password' => env('ND_FAST_API_PASSWORD'),
        'dat_client_id' => env('ND_FAST_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_FAST_API_CLIENT_SECRET'),
    ],
    'loanmarket' => [
        'dat_api_url' => env('ND_LOANMARKET_API_URL'),
        'dat_username' => env('ND_LOANMARKET_API_USERNAME'),
        'dat_password' => env('ND_LOANMARKET_API_PASSWORD'),
        'dat_client_id' => env('ND_LOANMARKET_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_LOANMARKET_API_CLIENT_SECRET'),
    ],
    'byob' => [
        'dat_api_url' => env('ND_BYOB_API_URL'),
        'dat_username' => env('ND_BYOB_API_USERNAME'),
        'dat_password' => env('ND_BYOB_API_PASSWORD'),
        'dat_client_id' => env('ND_BYOB_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_BYOB_API_CLIENT_SECRET'),
    ],
    'medezi' => [
        'dat_api_url' => env('ND_MEDEZI_API_URL'),
        'dat_username' => env('ND_MEDEZI_API_USERNAME'),
        'dat_password' => env('ND_MEDEZI_API_PASSWORD'),
        'dat_client_id' => env('ND_MEDEZI_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_MEDEZI_API_CLIENT_SECRET'),
    ],
    'nectar' => [
        'dat_api_url' => env('ND_NECTAR_API_URL'),
        'dat_username' => env('ND_NECTAR_API_USERNAME'),
        'dat_password' => env('ND_NECTAR_API_PASSWORD'),
        'dat_client_id' => env('ND_NECTAR_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_NECTAR_API_CLIENT_SECRET'),
    ],
    'nodifi' => [
        'dat_api_url' => env('ND_NODIFI_API_URL'),
        'dat_username' => env('ND_NODIFI_API_USERNAME'),
        'dat_password' => env('ND_NODIFI_API_PASSWORD'),
        'dat_client_id' => env('ND_NODIFI_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_NODIFI_API_CLIENT_SECRET'),
    ],
    'onlineloans' => [
        'dat_api_url' => env('ND_ONLINELOANS_API_URL'),
        'dat_username' => env('ND_ONLINELOANS_API_USERNAME'),
        'dat_password' => env('ND_ONLINELOANS_API_PASSWORD'),
        'dat_client_id' => env('ND_ONLINELOANS_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_ONLINELOANS_API_CLIENT_SECRET'),
    ],
    'plan' => [
        'dat_api_url' => env('ND_PLAN_API_URL'),
        'dat_username' => env('ND_PLAN_API_USERNAME'),
        'dat_password' => env('ND_PLAN_API_PASSWORD'),
        'dat_client_id' => env('ND_PLAN_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_PLAN_API_CLIENT_SECRET'),
    ],
    'demo' => [
        'dat_api_url' => env('ND_DEMO_API_URL'),
        'dat_username' => env('ND_DEMO_API_USERNAME'),
        'dat_password' => env('ND_DEMO_API_PASSWORD'),
        'dat_client_id' => env('ND_DEMO_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_DEMO_API_CLIENT_SECRET'),
    ],
    'app' => [
        'dat_api_url' => env('ND_APP_API_URL'),
        'dat_username' => env('ND_APP_API_USERNAME'),
        'dat_password' => env('ND_APP_API_PASSWORD'),
        'dat_client_id' => env('ND_APP_API_CLIENT_ID'),
        'dat_client_secret' => env('ND_APP_API_CLIENT_SECRET'),
    ],

];
