<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualSubtotal extends Data
{
    public function __construct(
        public Money $totalCost,
        public Money $contributions,
        public Money $bankFunding,
        public Money $perUnit,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\PropertyDevelopmentFundingWorksheets\Data\IndividualCost>  $costs
     */
    public static function fromIndividualCost(Collection $costs, int $propertiesTotal): self
    {
        return new static(
            totalCost: $grossTotal = Money::make(0)->add(...$costs->map->totalCost),
            contributions: $grossContributions = Money::make(0)->add(...$costs->map->contributions),
            bankFunding: $grossTotal->minus($grossContributions),
            perUnit: $propertiesTotal ? $grossTotal->dividedBy($propertiesTotal) : Money::make(0),
        );
    }
}
