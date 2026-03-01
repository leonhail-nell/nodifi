<?php

declare(strict_types=1);

namespace App\Csp;

use Illuminate\Config\Repository;
use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policies\Policy;

class NodifiPolicy extends Policy
{
    public function __construct(private Repository $config) {}

    public function configure()
    {
        $this->addDirective(
            Directive::FRAME_ANCESTORS,
            implode(' ', $this->config->get('csp.frame_ancestors_sources'))
        );

        $this->addDirective(Directive::IMG, [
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

        $this->addDirective(Directive::OBJECT, [
            'blob:',
            ...explode(',', config('csp.object_src')),
        ]);

        $this->addDirective(Directive::SCRIPT, [
            Keyword::SELF,
            'https://cdn01.boxcdn.net',
            'https://www.bankstatements.com.au',
            ...explode(',', config('csp.script_src')),
        ])->addNonceForDirective(Directive::SCRIPT);

        $this->addDirective(Directive::WORKER, [
            Keyword::SELF,
            'blob:',
            ...explode(',', config('csp.worker_src')),
        ]);

        $this->addDirective(Directive::CONNECT, [
            Keyword::SELF,
            'https://browser-intake-datadoghq.com',
            ...explode(',', config('csp.connect_src')),
        ]);

        if (app()->isLocal()) {
            $this->addDirective(Directive::CONNECT, [
                'wss://*.test:*',
            ]);
        }
    }
}
