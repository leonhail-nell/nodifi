<?php

declare(strict_types=1);

namespace App\Data\ServicingCalculator;

use App\Data\MoneyData;
use App\Nodifi\Serviceability\Calculator\Calculator;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LenderData extends Data
{
    public function __construct(
        public string $lender,
        public string $logo,
        public bool $serviceable,
        public MoneyData $surplus,
    ) {}

    public static function fromServiceabilityResult(Calculator $result): self
    {
        return new self(
            $result->lender()->label,
            $result->lender()->logo(),
            is_string($outcome = $result->serviceabilityOutcome()) ? false : $outcome,
            MoneyData::fromValue($result->surplus())
        );
    }
}
