<?php

declare(strict_types=1);

namespace App\Csp;

use Spatie\Csp\Policies\Policy;

class NodifiReportOnlyPolicy extends Policy
{
    public function configure()
    {
        $this->reportOnly();
    }
}
