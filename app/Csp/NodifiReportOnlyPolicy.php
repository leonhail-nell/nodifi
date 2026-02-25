<?php

declare(strict_types=1);

namespace App\Csp;

use Spatie\Csp\Policies\Basic;

class NodifiReportOnlyPolicy extends Basic
{
    public function configure()
    {
        parent::configure();

        $this->reportOnly();
    }
}
