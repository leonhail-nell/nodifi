<?php

return [
    'enabled' => env('BOX_ENABLED', 1),

    'au_client_id' => env('BOX_AU_CLIENT_ID') ?: 'au_client_id',
    'au_client_secret' => env('BOX_AU_CLIENT_SECRET'),
    'app_user_id' => env('BOX_APP_USER_ID') ?: 'app_user_id',

    'expiration' => 60,
    'folder_id' => env('BOX_FOLDER_ID'),
    'temp_folder_id' => ENV('BOX_TEMP_FOLDER_ID'),

    'public_key_id' => env('BOX_PUBLIC_KEY_ID'),
    'private_key_file' => env('BOX_PRIVATE_KEY') ?: base_path().'/box_private_key.pem',
    'passphrase' => env('BOX_PASSPHRASE'),

    'url' => env('BOX_API_URL', 'https://api.box.com/2.0'),
    'auth_url' => env('BOX_API_AUTH_URL', 'https://www.box.com/api/oauth2/token'),
    'upload_url' => env('BOX_API_UPLOAD_URL', 'https://upload.box.com/api/2.0'),
];
