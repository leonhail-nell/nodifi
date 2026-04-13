<?php

use App\Csp\LaravelViteNonceGenerator;
use Spatie\Csp\Presets\Basic;

return [
    /*
    * Presets will determine which CSP headers will be set. A valid CSP preset is
    * any class that implements `Spatie\Csp\Preset`
    */
    'presets' => [
        Basic::class,
    ],

    /**
     * Register additional global CSP directives here.
     */
    'directives' => [
        // [Directive::SCRIPT, [Keyword::UNSAFE_EVAL, Keyword::UNSAFE_INLINE]],
    ],

    /*
    * These presets which will be put in a report-only policy. This is great for testing out
    * a new policy or changes to existing CSP policy without breaking anything.
    */
    'report_only_presets' => [
        //
    ],

    /**
     * Register additional global report-only CSP directives here.
     */
    'report_only_directives' => [
        // [Directive::SCRIPT, [Keyword::UNSAFE_EVAL, Keyword::UNSAFE_INLINE]],
    ],

    /*
     * All violations against the policy will be reported to this url.
     * A great service you could use for this is https://report-uri.com/
     *
     * You can override this setting by calling `reportTo` on your policy.
     */
    'report_uri' => env('CSP_REPORT_URI', ''),

    /*
     * Headers will only be added if this setting is set to true.
     */
    'enabled' => env('CSP_ENABLED', true),

    /**
     * Headers will be added when Vite is hot reloading.
     */
    'enabled_while_hot_reloading' => env('CSP_ENABLED_WHILE_HOT_RELOADING', false),

    /*
     * The class responsible for generating the nonces used in inline tags and headers.
     */
    'nonce_generator' => LaravelViteNonceGenerator::class,

    /**
     * URLs in this array will be allowed to be displayed in iframes when the
     * FrameAncestors policy is used. URLs should omit the protocol.
     */
    'frame_ancestors_sources' => array_merge([
        'https://positive-group.lightning.force.com',
        'https://positive-group.my.salesforce.com',
        'https://mycrm.finance',
        'https://qa.mycrm.finance',
    ], explode(',', env('CSP_FRAME_ANCESTORS_SOURCES', ''))),

    'object_src' => env('CSP_OBJECT_SOURCES', ''),

    'img_src' => env('CSP_IMAGE_SOURCES', ''),

    'script_src' => env('CSP_SCRIPT_SOURCES', ''),

    'worker_src' => env('CSP_WORKER_SOURCES', ''),

    'connect_src' => env('CSP_CONNECT_SOURCES', ''),
];
