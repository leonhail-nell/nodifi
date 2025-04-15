<?php

declare(strict_types=1);

return [
    'observers' => [
        'financial_log' => [
            'delay' => env('WEBHOOK_OBSERVERS_FINANCIAL_LOG_DELAY', 10),
        ],
    ],
];
