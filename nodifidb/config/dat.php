<?php

return [
    'admin_email' => env('ADMIN_EMAIL', ''),
    'admin_password' => env('ADMIN_PASSWORD', ''),
    'admin_passport_id' => env('ADMIN_PASSPORT_ID', ''),
    'admin_passport_token' => env('ADMIN_PASSPORT_TOKEN', ''),

    'tenant_database_prefix' => env('TENANT_DATABASE_PREFIX', 'dat_'),

    'nodifi_api_url' => env('NODIFI_API_URL', ''),
    'nodifi_jwt_token' => env('NODIFI_JWT_URL', ''),
    'nodifi_username' => env('NODIFI_USERNAME', ''),
    'nodifi_password' => env('NODIFI_PASSWORD', ''),
];
