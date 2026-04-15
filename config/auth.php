<?php

use App\Models\User;

return [
    'guards' => [
        'api' => [
            'driver' => 'passport',
            'provider' => 'users',
        ],

        'mycrm' => [
            'driver' => 'mycrm',
            'provider' => 'users',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'nodifi',
            'model' => env('AUTH_MODEL', User::class),
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],

        'recently_invited_users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60 * 24,
            'throttle' => 60,
        ],
    ],

    'mycrm' => [
        'production' => [
            'jwks' => 'https://whitefamilybusinesses.okta.com/oauth2/aus410jy6cvXYv8j7357/v1/keys',
            'well-known' => 'https://whitefamilybusinesses.okta.com/oauth2/aus410jy6cvXYv8j7357/.well-known/oauth-authorization-server',
        ],
        'uat' => [
            'jwks' => 'https://whitefamilybusinesses.okta.com/oauth2/ausbryahz0vbxSN02357/v1/keys',
            'well-known' => 'https://whitefamilybusinesses.okta.com/oauth2/ausbryahz0vbxSN02357/.well-known/oauth-authorization-server',
        ],
        'sit' => [
            'jwks' => 'https://whitefamilybusinesses.oktapreview.com/oauth2/ausqi7jix7AazoUM90h7/v1/keys',
            'well-known' => 'https://whitefamilybusinesses.oktapreview.com/oauth2/ausqi7jix7AazoUM90h7/.well-known/oauth-authorization-server',
        ],
        'qa' => [
            'jwks' => 'https://whitefamilybusinesses.oktapreview.com/oauth2/aus114zm5j0eDRnX40h8/v1/keys',
            'well-known' => 'https://whitefamilybusinesses.oktapreview.com/oauth2/aus114zm5j0eDRnX40h8/.well-known/oauth-authorization-server',
        ],
    ],
];
