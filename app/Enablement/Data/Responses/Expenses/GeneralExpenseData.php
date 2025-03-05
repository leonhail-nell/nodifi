<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses\Expenses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GeneralExpenseData extends Data
{
    #[Computed]
    public Money $totalExpenses;

    #[Computed]
    public Money $totalExpensesExcludingAccommodation;

    public function __construct(
        public AccommodationExpenseData $accommodationExpenses,
        public PropertyExpenseData $propertyExpenses,
        public UtilityExpenseData $utilityExpenses,
        public InsuranceExpenseData $insuranceExpenses,
        public EducationExpenseData $educationExpenses,
        public VehicleExpenseData $vehicleExpenses,
        public OtherLivingExpenseData $otherLivingExpenses,
    ) {
        $this->totalExpenses = $accommodationExpenses->totalExpenses
            ->add($propertyExpenses->totalExpenses)
            ->add($utilityExpenses->totalExpenses)
            ->add($insuranceExpenses->totalExpenses)
            ->add($educationExpenses->totalExpenses)
            ->add($vehicleExpenses->totalExpenses)
            ->add($otherLivingExpenses->totalExpenses);

        $this->totalExpensesExcludingAccommodation = $propertyExpenses->totalExpenses
            ->add($propertyExpenses->totalExpenses)
            ->add($utilityExpenses->totalExpenses)
            ->add($insuranceExpenses->totalExpenses)
            ->add($educationExpenses->totalExpenses)
            ->add($vehicleExpenses->totalExpenses)
            ->add($otherLivingExpenses->totalExpenses);
    }

    public static function fromPerson(Person $person): self
    {
        $livingExpense = $person->expenses->first->isLivingExpenses();
        $accommodationExpenses = $person->expenses->filter(fn ($expense) => $expense->isAccommodationExpense());

        /**
         * @var Collection<string, \App\Nodifi\Money\Money> $livingExpenses
         */
        $livingExpenses = $livingExpense?->livingExpenses
            ->keyBy('type.value')
            ->map->monthly_amount;

        return new self(
            accommodationExpenses: AccommodationExpenseData::fromAccommodationExpenses($accommodationExpenses),
            propertyExpenses: PropertyExpenseData::fromLivingExpenses($livingExpenses),
            utilityExpenses: UtilityExpenseData::fromLivingExpenses($livingExpenses),
            insuranceExpenses: InsuranceExpenseData::fromLivingExpenses($livingExpenses),
            educationExpenses: EducationExpenseData::fromLivingExpenses($livingExpenses),
            vehicleExpenses: VehicleExpenseData::fromLivingExpenses($livingExpenses),
            otherLivingExpenses: OtherLivingExpenseData::fromLivingExpenses($livingExpenses),
        );
    }

    public static function fromApplication(Application $application): self
    {
        $livingExpense = $application->expenses->first->isLivingExpense();
        $accommodationExpenses = $application->expenses->filter(fn ($expense) => $expense->isAccommodationExpense());

        /**
         * @var Collection<string, \App\Nodifi\Money\Money> $livingExpenses
         */
        $livingExpenses = $livingExpense?->livingExpenses
            ->keyBy('type.value')
            ->map->monthly_amount;

        return new self(
            accommodationExpenses: AccommodationExpenseData::fromAccommodationExpenses($accommodationExpenses),
            propertyExpenses: PropertyExpenseData::fromLivingExpenses($livingExpenses),
            utilityExpenses: UtilityExpenseData::fromLivingExpenses($livingExpenses),
            insuranceExpenses: InsuranceExpenseData::fromLivingExpenses($livingExpenses),
            educationExpenses: EducationExpenseData::fromLivingExpenses($livingExpenses),
            vehicleExpenses: VehicleExpenseData::fromLivingExpenses($livingExpenses),
            otherLivingExpenses: OtherLivingExpenseData::fromLivingExpenses($livingExpenses),
        );
    }
}
