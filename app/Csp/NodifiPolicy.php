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
            'https://nodifi.cloud',
            'https://cdn01.boxcdn.net',
            'https://dl.boxcloud.com',
            ...explode(',', config('csp.img_src')),
        ]);
    }
}
