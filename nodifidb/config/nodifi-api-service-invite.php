<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Templates
    |--------------------------------------------------------------------------
    |
    | List of templates used for app invite service.
    |
    */
    'templates' => [
        [
            'type' => 'email',
            'slug' => 'tenant-default',
            'path' => 'emails.templates.users.applicant.invite-to-edit',
        ],
        [
            'type' => 'sms',
            'slug' => 'tenant-default',
            'path' => 'sms.templates.tenant-default',
        ],
    ],
];
