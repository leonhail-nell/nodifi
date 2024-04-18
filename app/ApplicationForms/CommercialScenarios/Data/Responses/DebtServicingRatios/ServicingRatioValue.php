<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\Data\Data;

class ServicingRatioValue extends Data
{
    public function __construct(
        public string $year,
        public string $data,
    ) {
    }
}
