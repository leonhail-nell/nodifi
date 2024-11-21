<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualCostTotal extends Data
{
    public function __construct(
        public Money $bankFunding,
        public Money $perUnit,
    ) {}

    public static function fromIndividualCost(IndividualCost $cost, int $propertiesTotal): self
    {
        return new static(
            bankFunding: Money::make($cost->totalCost->minus($cost->contributions)),
            perUnit: $propertiesTotal ? $cost->totalCost->dividedBy($propertiesTotal) : Money::make(0),
        );
    }
}
