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
];