<?php

return [
    'enabled' => env('MAIL_ENABLED', 'true'),

    'mailers' => [
        'mailgun' => [
            'transport' => 'mailgun',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],
    ],

    'loanmarket' => [
        'mailers' => [
            'smtp' => [
                'driver' => env('MAIL_LOANMARKET_DRIVER', 'smtp'),
                'transport' => 'smtp',
                'host' => env('MAIL_LOANMARKET_HOST', 'smtp.mailgun.org'),
                'port' => env('MAIL_LOANMARKET_PORT', 587),
                'username' => env('MAIL_LOANMARKET_USERNAME'),
                'password' => env('MAIL_LOANMARKET_PASSWORD'),
                'encryption' => env('MAIL_LOANMARKET_ENCRYPTION', 'tls'),
                'from' => [
                    'address' => env('MAIL_LOANMARKET_FROM_ADDRESS', 'loanmarket@nodifi.com.au'),
                    'name' => env('MAIL_LOANMARKET_FROM_NAME', 'Loan Market'),
                ],
            ],
        ],
    ],

    'from' => [
        'afx' => [
            'address' => env('MAIL_FROM_AFX_ADDRESS', 'noreply@assetfinanceexchange.com.au'),
            'name' => env('MAIL_FROM_AFX_NAME', 'Asset Finance Exchange'),
        ],

        'nodifi' => [
            'address' => env('MAIL_FROM_ADDRESS', 'system@nodifi.com.au'),
            'name' => env('MAIL_FROM_NAME', 'Nodifi'),
        ],
        'introducer-portal' => [
            'address' => 'noreply@partner.broker',
        ],

        'customer-portal' => [
            'address' => 'noreply@portal.broker',
        ],

        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

    'to' => [
        'override' => [
            'on' => env('MAIL_TO_OVERRIDE_ON', false),
            'address' => env('MAIL_TO_OVERRIDE_ADDRESS', 'dev.positivegroup@gmail.com'),
        ],
        'platform_errors' => [
            'address' => explode(',', (string) env('MAIL_PLATFORM_ERRORS', 'platformsupport@nodifi.com.au')),
            'name' => 'Nodifi Platform Error',
        ],
        'equifax_reporting' => [
            'billing_to' => explode(',', env('REPORTING_EQUIFAX_DOCUMENT_RECIPIENTS') ?: ''),
            'billing_cc' => explode(',', env('REPORTING_EQUIFAX_DOCUMENT_RECIPIENTS_CC') ?: ''),
        ],
    ],
];
