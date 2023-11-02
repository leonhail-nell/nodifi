<?php

declare(strict_types=1);

namespace App\Csp;

use Illuminate\Config\Repository;
use Spatie\Csp\Directive;
use Spatie\Csp\Policies\Policy;

class AutomaticPolicy extends Policy
{
    public function __construct(private Repository $config)
    {
    }

    public function configure()
    {
        $request = request();

        $this->addDirective(
            Directive::FRAME_ANCESTORS,
            array_map(fn ($scheme) => "{$scheme}://{$request->get('cxhost')}", ['http', 'https'])
        );
    }
}
