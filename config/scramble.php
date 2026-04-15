<?php

use App\Http\Middleware\AddWebhooksToOpenApiResponse;
use App\Http\Middleware\ResolvePlatformContext;
use App\Scramble\ExternalApiErrorResponseExtension;
use App\Scramble\HiddenFromPublicDocsOperationExtension;
use App\Scramble\LaravelPassportOperationExtension;
use App\Scramble\SecurityOperationExtension;
use App\Scramble\SpatieEnumToSchemaExtension;

return [
    /*
     * Your API path. By default, all routes starting with this path will be added to the docs.
     * If you need to change this behavior, you can add your custom routes resolver using `Scramble::routes()`.
     */
    'api_path' => '',

    /*
     * Your API domain. By default, app domain is used. This is also a part of the default API routes
     * matcher, so when implementing your own, make sure you use this config if needed.
     */
    'api_domain' => null,

    /*
     * The path where your OpenAPI specification will be exported.
     */
    'export_path' => 'api.json',

    'info' => [
        /*
         * API version.
         */
        'version' => env('API_VERSION', '1.0.0'),

        /*
         * Description rendered on the home page of the API documentation (`/docs/api`).
         */
        'description' => '',
    ],

    /*
     * Customize Stoplight Elements UI
     */
    'ui' => [
        /*
         * Define the title of the documentation's website. App name is used when this config is `null`.
         */
        'title' => '',

        /*
         * Define the theme of the documentation. Available options are `light` and `dark`.
         */
        'theme' => 'system',

        /*
         * Hide the `Try It` feature. Enabled by default.
         */
        'hide_try_it' => false,

        /*
         * URL to an image that displays as a small square logo next to the title, above the table of contents.
         */
        'logo' => null,

        /*
         * Use to fetch the credential policy for the Try It feature. Options are: omit, include (default), and same-origin
         */
        'try_it_credentials_policy' => 'include',
    ],

    /*
     * The list of servers of the API. By default, when `null`, server URL will be created from
     * `scramble.api_path` and `scramble.api_domain` config variables. When providing an array, you
     * will need to specify the local server URL manually (if needed).
     *
     * Example of non-default config (final URLs are generated using Laravel `url` helper):
     *
     * ```php
     * 'servers' => [
     *     'Live' => 'api',
     *     'Prod' => 'https://scramble.dedoc.co/api',
     * ],
     * ```
     */
    'servers' => null,

    'middleware' => [
        ResolvePlatformContext::class,
        'web',
        AddWebhooksToOpenApiResponse::class,
    ],

    'extensions' => [
        SecurityOperationExtension::class,
        LaravelPassportOperationExtension::class,
        ExternalApiErrorResponseExtension::class,
        SpatieEnumToSchemaExtension::class,
        HiddenFromPublicDocsOperationExtension::class,
    ],

    /*
     * Directories to scan for hidden documentation endpoints.
     *
     * These paths are searched for controllers with the HiddenFromPublicDocs attribute.
     * Used by the DiscoverHiddenDocumentationGroups action to find available
     * documentation groups for access key scoping.
     */
    'hidden_docs' => [
        'paths' => [
            'app/Http/Controllers',
            'app/ExternalApi/Http/Controllers',
        ],
    ],
];
