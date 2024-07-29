<?php

return [
    'enabled' => env('MAIL_ENABLED', 'true'),

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send any email
    | messages sent by your application. Alternative mailers may be setup
    | and used as needed; however, this mailer will be used by default.
    |
    */

    'default' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers to be used while
    | sending an e-mail. You will specify which one you are using for your
    | mailers below. You are free to add additional mailers as required.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses",
    |            "postmark", "log", "array", "failover"
    |
    */

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'smtp.mailgun.org'),
            'port' => env('MAIL_PORT', 587),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'mailgun' => [
            'transport' => 'mailgun',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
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

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all e-mails sent by your application to be sent from
    | the same address. Here, you may specify a name and address that is
    | used globally for all e-mails that are sent by your application.
    |
    */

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
    ],
    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based email rendering, you may configure your
    | theme and component paths here, allowing you to customize the design
    | of the emails. Or, you may simply stick with the Laravel defaults!
    |
    */

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],
];
