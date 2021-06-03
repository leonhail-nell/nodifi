<?php

return [

    'data' => [

        'welcome' => [
            'subject'  => 'Welcome!',
            'body'     => 'getWelcomeEmailBody', // function in EmailData trait
            'template' => 'emails/templates/users/welcome',
        ],
    ]
];