<?php

declare(strict_types=1);

namespace App\Csp;

use Illuminate\Config\Repository;
use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class NodifiPolicy implements Preset
{
    public function __construct(private Repository $config) {}

    public function configure(Policy $policy): void
    {
        $policy->add(
            Directive::FRAME_ANCESTORS,
            implode(' ', $this->config->get('csp.frame_ancestors_sources'))
        );

        $policy->add(Directive::IMG, [
            Keyword::SELF,
            'data:',
            'blob:',
            'https://nodifi.cloud',
            'https://cdn01.boxcdn.net',
            'https://dl.boxcloud.com',
            // Autograb images
            'https://d2s8i866417m9.cloudfront.net',
            ...explode(',', config('csp.img_src')),
        ]);

        $policy->add(Directive::OBJECT, [
            'blob:',
            ...explode(',', config('csp.object_src')),
        ]);

        $policy
            ->add(Directive::SCRIPT, [
                Keyword::SELF,
                // Datadog Browser SDK and certain bundled dependencies require eval().
                Keyword::UNSAFE_EVAL,
                'https://cdn01.boxcdn.net',
                'https://www.bankstatements.com.au',
                ...explode(',', config('csp.script_src')),
            ])
            ->addNonce(Directive::SCRIPT);

        $policy->add(Directive::WORKER, [
            Keyword::SELF,
            'blob:',
            ...explode(',', config('csp.worker_src')),
        ]);

        $policy->add(Directive::CONNECT, [
            Keyword::SELF,
            'https://browser-intake-datadoghq.com',
            ...explode(',', config('csp.connect_src')),
        ]);

        if (app()->isLocal()) {
            $policy->add(Directive::CONNECT, [
                'wss://*.test:*',
            ]);
        }
    }
}
