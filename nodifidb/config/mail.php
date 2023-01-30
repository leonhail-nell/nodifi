<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mail Enabled
    |--------------------------------------------------------------------------
    | Toggle to trigger the email or not.
    |
    */

    'enabled' => env('MAIL_ENABLED', 'true'),

    /*
    |--------------------------------------------------------------------------
    | Mail Driver
    |--------------------------------------------------------------------------
    |
    | Laravel supports both SMTP and PHP's "mail" function as drivers for the
    | sending of e-mail. You may specify which one you're using throughout
    | your application here. By default, Laravel is setup for SMTP mail.
    |
    | Supported: "smtp", "sendmail", "mailgun", "mandrill", "ses",
    |            "sparkpost", "postmark", "log", "array"
    |
    */

    'driver' => env('MAIL_DRIVER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | SMTP Host Address
    |--------------------------------------------------------------------------
    |
    | Here you may provide the host address of the SMTP server used by your
    | applications. A default option is provided that is compatible with
    | the Mailgun mail service which will provide reliable deliveries.
    |
    */

    'host' => env('MAIL_HOST', 'smtp.mailgun.org'),

    /*
    |--------------------------------------------------------------------------
    | SMTP Host Port
    |--------------------------------------------------------------------------
    |
    | This is the SMTP port used by your application to deliver e-mails to
    | users of the application. Like the host we have set this value to
    | stay compatible with the Mailgun e-mail application by default.
    |
    */

    'port' => env('MAIL_PORT', 587),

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

    'test' => [
        'address' => env('MAIL_TEST_ADDRESS', 'dev.positivegroup@gmail.com'),
    ],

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
            'address' => env('MAIL_FROM_IS_ADDRESS', 'iselect1@nodifi.com'),
            'name' => env('MAIL_FROM_IS_NAME', 'iSelect'),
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
    | E-Mail Encryption Protocol
    |--------------------------------------------------------------------------
    |
    | Here you may specify the encryption protocol that should be used when
    | the application send e-mail messages. A sensible default using the
    | transport layer security protocol should provide great security.
    |
    */

    'encryption' => env('MAIL_ENCRYPTION', 'tls'),

    /*
    |--------------------------------------------------------------------------
    | SMTP Server Username
    |--------------------------------------------------------------------------
    |
    | If your SMTP server requires a username for authentication, you should
    | set it here. This will get used to authenticate with your server on
    | connection. You may also set the "password" value below this one.
    |
    */

    'username' => env('MAIL_USERNAME'),

    'password' => env('MAIL_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Sendmail System Path
    |--------------------------------------------------------------------------
    |
    | When using the "sendmail" driver to send e-mails, we will need to know
    | the path to where Sendmail lives on this server. A default path has
    | been provided here, which will work well on most of your systems.
    |
    */

    'sendmail' => '/usr/sbin/sendmail -bs',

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

    /*
    |--------------------------------------------------------------------------
    | Log Channel
    |--------------------------------------------------------------------------
    |
    | If you are using the "log" driver, you may specify the logging channel
    | if you prefer to keep mail messages separate from other log entries
    | for simpler reading. Otherwise, the default channel will be used.
    |
    */

    'log_channel' => env('MAIL_LOG_CHANNEL'),

];
