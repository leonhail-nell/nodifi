<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\Expenses;

use App\Data\Data;
use App\Enums\LivingExpenseType;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PropertyExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $ownerOccupiedPropertyMaintenance,
        public Money $ownerOccupiedCouncilRates,
        public Money $investmentPropertyMaintenance,
        public Money $investmentPropertyCouncilRates,
        public Money $bodyCorporateStrataLandTax,
    ) {
        $this->totalExpenses = $ownerOccupiedPropertyMaintenance
            ->add($ownerOccupiedCouncilRates)
            ->add($investmentPropertyMaintenance)
            ->add($investmentPropertyCouncilRates)
            ->add($bodyCorporateStrataLandTax);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            ownerOccupiedPropertyMaintenance: $getAmount(LivingExpenseType::OwnerOccupiedPropertyMaintenance),
            ownerOccupiedCouncilRates: $getAmount(LivingExpenseType::OwnerOccupiedCouncilRates),
            investmentPropertyMaintenance: $getAmount(LivingExpenseType::InvestmentPropertyMaintenance),
            investmentPropertyCouncilRates: $getAmount(LivingExpenseType::InvestmentPropertyCouncilRates),
            bodyCorporateStrataLandTax: $getAmount(LivingExpenseType::BodyCorporateStrataLandTax),
        );
    }
}
