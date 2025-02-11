<?php

return [
    'connections' => [
        'central' => [
            'driver' => 'database',
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
            'central' => true,
        ],
    ],
];
