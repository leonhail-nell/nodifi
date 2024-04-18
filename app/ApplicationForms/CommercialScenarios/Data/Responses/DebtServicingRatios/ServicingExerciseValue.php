<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\Data\Data;
use App\Nodifi\Money\Money;

class ServicingExerciseValue extends Data
{
    public function __construct(
        public string $year,
        public Money $data,
    ) {
    }
}
