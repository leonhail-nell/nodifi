<?php

declare(strict_types=1);

use App\Enums\ClientApi\Scope;

return [
    'default' => [
        'title' => 'Nodifi API V2 Documentation',
        'description' => 'API documentation for internal use by the LMGAF engineering team.',
        'server' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/'),
        'route_regex' => '|^api/v2/(?!client).*|',
        'auth' => [
            'OAuth2' => [
                'type' => 'oauth2',
                'flows' => [
                    'password' => [
                        'tokenUrl' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/').'oauth/token',
                        'refreshUrl' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/').'oauth/token/refresh',
                        'scopes' => [],
                    ],
                ],
            ],
        ],
    ],

    'client' => [
        'title' => 'Nodifi API V2 Client Documentation',
        'description' => 'API documentation for public routes available in the Nodifi platform. These routes are accessible by obtaining a scoped client credentials token.',
        'server' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/'),
        'route_regex' => '|^api/v2/client\/.*|',
        'auth' => [
            'OAuth2' => [
                'type' => 'oauth2',
                'flows' => [
                    'clientCredentials' => [
                        'tokenUrl' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/').'oauth/token',
                        'refreshUrl' => env('OPENAPI_SERVER_URL', 'https://nodifi.3nodifidata.com/').'oauth/token/refresh',
                        'scopes' => [
                            Scope::ReadTeamMembers->value => 'Read team members for a broker group.',
                            Scope::SubmitLeads->value => 'Submit application leads for a broker.',
                        ],
                    ],
                ],
            ],
        ],
    ],
];
