<?php

declare(strict_types=1);

namespace App\Data\ServicingCalculator;

use App\Data\MoneyData;
use App\Nodifi\Serviceability\Calculator\Calculator;
use Spatie\LaravelData\Data;

class LenderData extends Data
{
    public function __construct(
        public string $lender,
        public string $logo,
        public bool $serviceable,
        public MoneyData $surplus,
    ) {
    }

    public static function fromServiceabilityResult(Calculator $result): self
    {
        return new self(
            $result->lender()->label,
            $result->lender()->logo(),
            $result->serviceabilityOutcome(),
            MoneyData::fromValue($result->surplus())
        );
    }
}
