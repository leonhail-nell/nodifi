<?php

declare(strict_types=1);

namespace App\Csp;

use Illuminate\Config\Repository;
use Spatie\Csp\Directive;
use Spatie\Csp\Policies\Policy;

class NodifiPolicy extends Policy
{
    public function __construct(private Repository $config)
    {
    }

    public function configure()
    {
        $this->addDirective(
            Directive::FRAME_ANCESTORS,
            implode(' ', $this->config->get('csp.frame_ancestors_sources'))
        );
    }
}
