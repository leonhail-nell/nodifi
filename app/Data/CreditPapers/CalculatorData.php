<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Calculator;

class CalculatorData extends Data
{
    public function __construct(
        public string $id,
        public bool $enabled = false,
    ) {
    }

    public function fromCalculator(Calculator $calculator): self
    {
        return new static(
            id: $calculator->id,
        );
    }
}
