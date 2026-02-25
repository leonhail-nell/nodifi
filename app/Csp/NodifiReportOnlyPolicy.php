<?php

declare(strict_types=1);

namespace App\Csp;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;

class NodifiReportOnlyPolicy extends NodifiPolicy
{
    public function configure()
    {
        parent::configure();

        $this->addDirective(Directive::OBJECT, [
            'blob:',
            ...explode(',', config('csp.object_src')),
        ]);

        $this->addDirective(Directive::SCRIPT, [
            Keyword::SELF,
            ...explode(',', config('csp.script_src')),
        ]);

        $this->reportOnly();
    }
}
