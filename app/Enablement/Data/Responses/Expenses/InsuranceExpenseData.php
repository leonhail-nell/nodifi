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
class InsuranceExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $homeAndContentsInsurance,
        public Money $motorVehicleInsurance,
        public Money $otherVehicleInsurance,
        public Money $healthInsurance,
        public Money $sicknessAccidentIncomeLifeInsurance,
        public Money $otherInsurance,
    ) {
        $this->totalExpenses = $homeAndContentsInsurance
            ->add($motorVehicleInsurance)
            ->add($otherVehicleInsurance)
            ->add($healthInsurance)
            ->add($sicknessAccidentIncomeLifeInsurance)
            ->add($otherInsurance);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            homeAndContentsInsurance: $getAmount(LivingExpenseType::HomeAndContentsInsurance),
            motorVehicleInsurance: $getAmount(LivingExpenseType::MotorVehicleInsurance),
            otherVehicleInsurance: $getAmount(LivingExpenseType::OtherVehicleInsurance),
            healthInsurance: $getAmount(LivingExpenseType::HealthInsurance),
            sicknessAccidentIncomeLifeInsurance: $getAmount(LivingExpenseType::SicknessAccidentIncomeLifeInsurance),
            otherInsurance: $getAmount(LivingExpenseType::OtherInsurance),
        );
    }
}
