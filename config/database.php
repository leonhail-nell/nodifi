<?php

use Illuminate\Support\Str;
use Pdo\Mysql;

return [
    'connections' => [
        'central' => [
            'driver' => 'mysql',
            'url' => env('CENTRAL_DB_URL'),
            'host' => env('CENTRAL_DB_HOST', '127.0.0.1'),
            'port' => env('CENTRAL_DB_PORT', '3306'),
            'database' => env('CENTRAL_DB_DATABASE', 'forge'),
            'username' => env('CENTRAL_DB_USERNAME', 'forge'),
            'password' => env('CENTRAL_DB_PASSWORD', ''),
            'unix_socket' => env('CENTRAL_DB_SOCKET', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_general_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'knowledge' => [
            'driver' => 'mysql',
            'url' => env('KNOWLEDGE_DATABASE_URL'),
            'host' => env('KNOWLEDGE_DB_HOST', '127.0.0.1'),
            'port' => env('KNOWLEDGE_DB_PORT', '3306'),
            'database' => env('KNOWLEDGE_DB_DATABASE', 'forge'),
            'username' => env('KNOWLEDGE_DB_USERNAME', 'forge'),
            'password' => env('KNOWLEDGE_DB_PASSWORD', ''),
            'unix_socket' => env('KNOWLEDGE_DB_SOCKET', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_general_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'quotes' => [
            'driver' => 'mysql',
            'url' => env('QUOTES_DATABASE_URL'),
            'host' => env('QUOTES_DB_HOST', '127.0.0.1'),
            'port' => env('QUOTES_DB_PORT', '3306'),
            'database' => env('QUOTES_DB_DATABASE', 'forge'),
            'username' => env('QUOTES_DB_USERNAME', 'forge'),
            'password' => env('QUOTES_DB_PASSWORD', ''),
            'unix_socket' => env('QUOTES_DB_SOCKET', ''),
            'charset' => 'utf8',
            'collation' => 'utf8_general_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                Mysql::ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'soql' => [
            'driver' => 'soql',
            'database' => null,
            'consumerKey' => env('SALESFORCE_API_CLIENT_ID'),
            'consumerSecret' => env('SALESFORCE_API_CLIENT_SECRET'),
            'loginURL' => env('SALESFORCE_URL'),
            // Only required for UserPassword authentication:
            'username' => env('SALESFORCE_USERNAME'),
            // Security token might need to be amended to password unless IP Address is whitelisted
            'password' => env('SALESFORCE_PASSWORD'),
        ],
    ],

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => false, // disable to preserve original behavior for existing applications
    ],

    'redis' => [
        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'session' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_SESSION_DB', '2'),
        ],
    ],
];
