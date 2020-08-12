<?php

return [
    'feature' => [
        'api' => [
            'filtering' => [
                'general' => [],
                'blacklist' => [
                    'users' => ['password'],
                ],
            ],
            'sorting' => [
                'blacklist' => [
                    'users' => ['password'],
                ],
            ],
        ],
    ],
    'required' => [
        'relationships' => [
            'references' => [
                'person' => 'people',
                'address' => 'addresses',
            ],
            'users' => [
                'groups' => 'groups',
            ],
        ],
    ],
];