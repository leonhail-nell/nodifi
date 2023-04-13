<?php

return [

    'lixi' => [
        'should_email_package_request' => env('SHOULD_EMAIL_LIXI_PACKAGE_REQUEST', false),

        'email_request_recipient' => explode(',', env('LIXI_EMAIL_REQUEST_RECIPIENT') ?: ''),
    ],
];
