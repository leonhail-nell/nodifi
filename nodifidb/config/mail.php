<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | Trigger to globally toggle whether or not mail should be sent.
    |
     */
    'enabled' => env('MAIL_ENABLED', 'true'),

    'test' => [
        'address' => env('MAIL_TEST_ADDRESS', 'dev.positivegroup@gmail.com'),
    ],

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
    |            "postmark", "log", "array"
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
            'auth_mode' => null,
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'mailgun' => [
            'transport' => 'mailgun',
        ],

        'postmark' => [
            'transport' => 'postmark',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => '/usr/sbin/sendmail -bs',
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Configs
    |--------------------------------------------------------------------------
    |
    | Support per-tenant mail configurations. Each tenant may have their own
    | configuration array, keyed by the tenant subdomain, which may later
    | be referenced when required for email sent on a per-tenant basis.
    */

    'loanmarket' => [
        'driver' => env('MAIL_LOANMARKET_DRIVER', 'smtp'),
        'host' => env('MAIL_LOANMARKET_HOST', 'smtp.mailgun.org'),
        'port' => env('MAIL_LOANMARKET_PORT', 587),
        'username' => env('MAIL_LOANMARKET_USERNAME'),
        'password' => env('MAIL_LOANMARKET_PASSWORD'),
        'encryption' => env('MAIL_LOANMARKET_ENCRYPTION', 'tls'),
        'from' => [
            'address' => env('MAIL_LOANMARKET_FROM_ADDRESS', 'loanmarket@nodifi.com'),
            'name' => env('MAIL_LOANMARKET_FROM_NAME', 'Loan Market'),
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
        'anchor' => [
            'address' => env('MAIL_FROM_ADDRESS', 'anchor@nodifi.com'),
            'name' => env('MAIL_FROM_NAME', 'Anchor Nodifi'),
        ],

        'choice' => [
            'address' => env('MAIL_FROM_CHOICE_ADDRESS', 'choice@nodifi.com'),
            'name' => env('MAIL_FROM_CHOICE_NAME', 'Choice'),
        ],

        'fast' => [
            'address' => env('MAIL_FROM_FAST_ADDRESS', 'fast@nodifi.com'),
            'name' => env('MAIL_FROM_FAST_NAME', 'Fast'),
        ],

        'iselect1' => [
            'address' => env('MAIL_FROM_IS1_ADDRESS', 'iselect1@nodifi.com'),
            'name' => env('MAIL_FROM_IS1_NAME', 'iSelect1'),
        ],

        'loanmarket' => [
            'address' => env('MAIL_FROM_LM_ADDRESS', 'loanmarket@nodifi.com'),
            'name' => env('MAIL_FROM_LM_NAME', 'Loan Market'),
        ],

        'byob' => [
            'address' => env('MAIL_FROM_BYOB_ADDRESS', 'byob@nodifi.com'),
            'name' => env('MAIL_FROM_BYOB_NAME', 'BYOB'),
        ],

        'loanmarket1' => [
            'address' => env('MAIL_FROM_LM1_ADDRESS', 'loanmarket@nodifi.com'),
            'name' => env('MAIL_FROM_LM1_NAME', 'Loan Market'),
        ],

        'medezi' => [
            'address' => env('MAIL_FROM_ADDRESS', 'medezi@nodifi.com'),
            'name' => env('MAIL_FROM_NAME', 'Medezi'),
        ],

        'money3' => [
            'address' => env('MAIL_FROM_M3_ADDRESS', 'money3@nodifi.com'),
            'name' => env('MAIL_FROM_M3_NAME', 'Money3'),
        ],

        'nectar' => [
            'address' => env('MAIL_FROM_ADDRESS', 'nectar@nodifi.com'),
            'name' => env('MAIL_FROM_NAME', 'Nectar'),
        ],

        'nodifi' => [
            'address' => env('MAIL_FROM_ADDRESS', 'nodifi@nodifi.com'),
            'name' => env('MAIL_FROM_NAME', 'Nodifi'),
        ],

        'onlineloans' => [
            'address' => env('MAIL_FROM_OL_ADDRESS', 'onlineloans@nodifi.com'),
            'name' => env('MAIL_FROM_OL_NAME', 'Online Loans'),
        ],

        'plan' => [
            'address' => env('MAIL_FROM_PLAN_ADDRESS', 'plan@nodifi.com'),
            'name' => env('MAIL_FROM_PLAN_NAME', 'Plan'),
        ],

        'pls' => [
            'address' => env('MAIL_FROM_ADDRESS', 'positivelendingsolutions@nodifi.com'),
            'name' => env('MAIL_FROM_NAME', 'Positive Lending Solutions'),
        ],

        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

    'to' => [

        /*
         * override
         *
         * Can be used during testing to override all 'to' addresses (I haven't added the override to all implementations yet, but we will do this as we go)
         * SHOULD ALWAYS BE false on production, so mails go to where they are configured to go
         *
         */

        'override' => [
            'on' => env('MAIL_TO_OVERRIDE_ON', false),
            'address' => env('MAIL_TO_OVERRIDE_ADDRESS', 'dev.positivegroup@gmail.com'),
        ],

        //

        'admin' => [
            [
                'address' => 'dave.longbottom+test.admin@positive.group.com.au',
                'name' => 'Test Admin',
            ],
        ],
        'sales_support' => [
            'address' => explode(',', env('MAIL_SALES_SUPPORT_ADDRESS')),
            'name' => 'Sales Support',
        ],
        'web_support' => [
            [
                'address' => 'dave.longbottom+test.web@positive.group.com.au',
                'name' => 'Test Web',
            ],
            /*
            [
                'address' => 'mary.tapar@positivelendingsolutions.com.au',
                'name' => 'Joy',
            ],
            [
                'address' => 'vianca.aquino@positivegroup.com.au',
                'name' => 'Vianca',
            ],
*/
        ],
        'salesforce_support' => [
            [
                'address' => 'dave.longbottom+test.salesforce@positive.group.com.au',
                'name' => 'Test Salesforce',
            ],
            /*
            [
                'address' => 'jesfer.baculod@positive.group.com.au',
                'name' => 'Jesfer',
            ],
            [
                'address' => 'rex.david@positive.group.com.au',
                'name' => 'Rex',
            ],
*/
        ],

        'web_dev_support' => [
            'address' => env('MAIL_TO_WEB_DEV_SUPPORT_ADDRESS', [
                'dave.longbottom@nodifi.com.au',
                'vianca.aquino@positivegroup.com.au',
                'joy.tapar@nodifi.com.au',
                'felix.notarte@nodifi.com.au',
                'chris.sims@positivegroup.com.au',
            ]),
            'name' => 'Devs',
        ],

        'product_owner' => [
            'address' => explode(',', env('MAIL_PRODUCT_OWNER_ADDRESS')),
            'name' => 'Product Owner',
        ],
    ],

    'bcc' => [
        'web_support' => [
            'address' => ['vianca.aquino@positivegroup.com.au', 'mary.tapar@positivelendingsolutions.com.au'],
            'name' => 'Devs',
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
