<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class CalculatorData extends Data
{
    public function __construct(
        public string $calculatorId,
    ) {
    }
}
