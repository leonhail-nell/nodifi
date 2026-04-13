<?php

return [
    'disks' => [
        'schemas' => [
            'driver' => 'local',
            'root' => base_path('schemas'),
            'throw' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'visibility' => 'private',
            'report' => false,
        ],

        'assets' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET_ASSETS', 'nodifi-data-prod-assets-origin'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => true,
            'visibility' => 'public',
        ],

        'insights_knowledge_bases' => [
            'driver' => 's3',
            'key' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_ACCESS_KEY_ID'),
            'secret' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_SECRET_ACCESS_KEY'),
            'region' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_DEFAULT_REGION'),
            'bucket' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_BUCKET'),
            'url' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_URL'),
            'endpoint' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('INSIGHTS_BEDROCK_KNOWLEDGE_BASE_DOCUMENT_AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => true,
            'visibility' => 'private',
        ],

        'quotesettings' => [
            'driver' => 'local',
            'root' => storage_path('tenant/_tmp'),
        ],

        'shared' => [
            'driver' => 'local',
            'root' => storage_path('shared'),
        ],
    ],
];
