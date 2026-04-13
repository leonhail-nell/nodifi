<?php

use App\Autograb\Data\FacetItemData;
use App\Data\GlassGuide\AutoDetailsData;
use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Data\GlassGuide\KilometersAdjustmentData;
use App\Data\GlassGuide\ManufacturerData;
use App\Data\GlassGuide\ModelData;
use App\Data\GlassGuide\VariantData;
use App\Equifax\OrganisationIdentification\Data\AsicReport;
use App\Equifax\OrganisationIdentification\Data\AustralianBusinessRegisterReport;
use App\Equifax\OrganisationIdentification\Data\OrganisationResult;
use App\Equifax\OrganisationIdentification\SaloonResponses\OrganisationIdentificationResponse;
use App\Google\Data\AddressComponent;
use App\Google\Data\Place;
use App\Google\Data\SimpleAddress;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Spatie\LaravelData\DataCollection;

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache store that will be used by the
    | framework. This connection is utilised if another isn't explicitly
    | specified when running a cache operation inside the application.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the cache "stores" for your application as
    | well as their drivers. You may even define multiple stores for the
    | same cache driver to group types of items stored in your caches.
    |
    | Supported drivers: "array", "database", "file", "memcached",
    |                    "redis", "dynamodb", "octane",
    |                    "failover", "null"
    |
    */

    'stores' => [
        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'session' => [
            'driver' => 'session',
            'key' => env('SESSION_CACHE_KEY', '_cache'),
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | When utilising the APC, database, memcached, Redis, and DynamoDB cache
    | stores, there might be other applications using the same cache. For
    | that reason, you may prefix every cache key to avoid collisions.
    |
    | Always set CACHE_PREFIX explicitly in your .env — do not rely on the
    | APP_NAME-derived fallback, which changed format in Laravel 13.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

    /*
    |--------------------------------------------------------------------------
    | Serialisable Classes
    |--------------------------------------------------------------------------
    |
    | Laravel 13 introduced a PHP deserialisation safeguard for cache drivers
    | that use PHP's native serialise/unserialise (database, Redis, file, etc.).
    | Only classes listed here may be deserialised from the cache. Set to false
    | to block all PHP object deserialisation, or true to allow all (not
    | recommended).
    |
    | The classes listed below were identified by auditing all cache write
    | operations in the codebase. Every concrete class that may appear in a
    | serialised object graph is listed explicitly — PHP's native
    | unserialise() allowed_classes check does exact name matching and does
    | not recognise parent classes. All other cache operations in the app
    | store scalars or plain arrays.
    |
    */

    'serializable_classes' => [
        // Autograb
        FacetItemData::class,

        // GlassGuide
        ManufacturerData::class,
        ModelData::class,
        VariantData::class,
        AutoDetailsData::class,
        AutoDetailsSpecificationData::class,
        KilometersAdjustmentData::class,

        // Google Places
        Place::class,
        AddressComponent::class,
        SimpleAddress::class,

        // Equifax Organisation Identification
        OrganisationIdentificationResponse::class,
        OrganisationResult::class,
        AustralianBusinessRegisterReport::class,
        AsicReport::class,

        // Container types used by the above
        DataCollection::class,
        Collection::class,
    ],
];
