<?php

return [
    /*
     * A policy will determine which CSP headers will be set. A valid CSP policy is
     * any class that extends `Spatie\Csp\Policies\Policy`
     */
    'policy' => Spatie\Csp\Policies\Basic::class,

    /*
     * This policy which will be put in report only mode. This is great for testing out
     * a new policy or changes to existing csp policy without breaking anything.
     */
    'report_only_policy' => '',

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

    /*
     * The class responsible for generating the nonces used in inline tags and headers.
     */
    'nonce_generator' => \App\Csp\LaravelViteNonceGenerator::class,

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
