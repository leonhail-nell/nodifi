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
class OtherLivingExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    public function __construct(
        public Money $groceriesFoodAndAlcohol,
        public Money $clothingAndPersonalCare,
        public Money $medicalAndHealth,
        public Money $recreationAndEntertainment,
        public Money $holidaysAndTravel,
        public Money $gambling,
        public Money $publicTransportAndParking,
        public Money $petCare,
        public Money $familyMaintenance,
        public Money $otherGeneralLiving,
    ) {
        $this->totalExpenses = $groceriesFoodAndAlcohol
            ->add($clothingAndPersonalCare)
            ->add($medicalAndHealth)
            ->add($recreationAndEntertainment)
            ->add($holidaysAndTravel)
            ->add($gambling)
            ->add($publicTransportAndParking)
            ->add($petCare)
            ->add($familyMaintenance)
            ->add($otherGeneralLiving);
    }

    /**
     * @param  Collection<string, \App\Nodifi\Money\Money>  $livingExpenses
     */
    public static function fromLivingExpenses(?Collection $livingExpenses): self
    {
        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            groceriesFoodAndAlcohol: $getAmount(LivingExpenseType::GroceriesFoodAndAlcohol),
            clothingAndPersonalCare: $getAmount(LivingExpenseType::ClothingAndPersonalCare),
            medicalAndHealth: $getAmount(LivingExpenseType::MedicalAndHealth),
            recreationAndEntertainment: $getAmount(LivingExpenseType::RecreationAndEntertainment),
            holidaysAndTravel: $getAmount(LivingExpenseType::HolidaysAndTravel),
            gambling: $getAmount(LivingExpenseType::Gambling),
            publicTransportAndParking: $getAmount(LivingExpenseType::PublicTransportAndParking),
            petCare: $getAmount(LivingExpenseType::PetCare),
            familyMaintenance: $getAmount(LivingExpenseType::FamilyMaintenance),
            otherGeneralLiving: $getAmount(LivingExpenseType::OtherGeneralLiving),
        );
    }
}
