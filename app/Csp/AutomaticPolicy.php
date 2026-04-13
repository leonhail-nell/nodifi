<?php

declare(strict_types=1);

namespace App\Csp;

use Illuminate\Config\Repository;
use Spatie\Csp\Directive;
use Spatie\Csp\Policy;
use Spatie\Csp\Preset;

class AutomaticPolicy implements Preset
{
    public function __construct(private Repository $config) {}

    public function configure(Policy $policy): void
    {
        $request = request();

        if ($request->has('cxhost')) {
            $policy->add(
                Directive::FRAME_ANCESTORS,
                array_map(fn ($scheme) => "{$scheme}://{$request->input('cxhost')}", ['http', 'https'])
            );
        }
    }
}
