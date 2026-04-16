<?php

use App\Logging\DataDogContextFormatter;
use App\Logging\HeaderContextFormatter;
use App\Logging\RequestTraceContextFormatter;
use App\Logging\TenantContextFormatter;
use Monolog\Handler\NullHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Processor\PsrLogMessageProcessor;

return [
    'channels' => [
        'stack' => [
            'driver' => 'stack',
            'channels' => ['daily'],
            'tap' => [
                DataDogContextFormatter::class,
                HeaderContextFormatter::class,
                TenantContextFormatter::class,
                RequestTraceContextFormatter::class,
            ],
            'ignore_exceptions' => false,
        ],

        'stderr' => [
            'driver' => 'monolog',
            'level' => env('LOG_LEVEL', 'debug'),
            'handler' => StreamHandler::class,
            'tap' => [
                DataDogContextFormatter::class,
                HeaderContextFormatter::class,
                TenantContextFormatter::class,
                RequestTraceContextFormatter::class,
            ],
            'formatter' => env('LOG_STDERR_FORMATTER'),
            'with' => [
                'stream' => 'php://stderr',
            ],
            'stream' => 'php://stderr',
            'processors' => [PsrLogMessageProcessor::class],
        ],

        'blackhole' => [
            'driver' => 'monolog',
            'handler' => NullHandler::class,
        ],
    ],

    'datadog' => [
        // Whether to use more modern DataDog methods to extract trace_id and span_id
        'modern' => env('LOG_DATADOG_MODERN', false),
    ],
];
