<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\Data;

class ExistingServicingRatios extends Data
{
    public function __construct(
        public string $debtToEbitdao,
        public string $debtServiceCover,
        public string $interestCover,
    ) {
    }
}
