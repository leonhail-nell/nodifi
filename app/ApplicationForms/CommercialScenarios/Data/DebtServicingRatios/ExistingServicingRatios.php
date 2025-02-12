<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\Data;

class ExistingServicingRatios extends Data
{
    public function __construct(
        public string $debtToEbitda,
        public string $interestCover,
        public string $debtServiceCover,
    ) {}
}
