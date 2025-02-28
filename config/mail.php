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

        'anchor' => [
            'address' => env('MAIL_FROM_ADDRESS', 'anchor@nodifi.com.au'),
            'name' => env('MAIL_FROM_NAME', 'Anchor Nodifi'),
        ],

        'choice' => [
            'address' => env('MAIL_FROM_CHOICE_ADDRESS', 'choice@nodifi.com.au'),
            'name' => env('MAIL_FROM_CHOICE_NAME', 'Choice'),
        ],

        'fast' => [
            'address' => env('MAIL_FROM_FAST_ADDRESS', 'fast@nodifi.com.au'),
            'name' => env('MAIL_FROM_FAST_NAME', 'Fast'),
        ],

        'iselect1' => [
            'address' => env('MAIL_FROM_IS1_ADDRESS', 'iselect1@nodifi.com.au'),
            'name' => env('MAIL_FROM_IS1_NAME', 'iSelect1'),
        ],

        'loanmarket' => [
            'address' => env('MAIL_FROM_LM_ADDRESS', 'loanmarket@nodifi.com.au'),
            'name' => env('MAIL_FROM_LM_NAME', 'Loan Market'),
        ],

        'byob' => [
            'address' => env('MAIL_FROM_BYOB_ADDRESS', 'byob@nodifi.com.au'),
            'name' => env('MAIL_FROM_BYOB_NAME', 'BYOB'),
        ],

        'loanmarket1' => [
            'address' => env('MAIL_FROM_LM1_ADDRESS', 'loanmarket@nodifi.com.au'),
            'name' => env('MAIL_FROM_LM1_NAME', 'Loan Market'),
        ],

        'nodifi' => [
            'address' => env('MAIL_FROM_ADDRESS', 'nodifi@nodifi.com.au'),
            'name' => env('MAIL_FROM_NAME', 'Nodifi'),
        ],

        'onlineloans' => [
            'address' => env('MAIL_FROM_OL_ADDRESS', 'onlineloans@nodifi.com.au'),
            'name' => env('MAIL_FROM_OL_NAME', 'Online Loans'),
        ],

        'plan' => [
            'address' => env('MAIL_FROM_PLAN_ADDRESS', 'plan@nodifi.com.au'),
            'name' => env('MAIL_FROM_PLAN_NAME', 'Plan'),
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
