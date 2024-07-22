<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Actions;

use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use RuntimeException;

class UpdateLivingExpenses
{
    const ERROR_NOT_A_LIVING_EXPENSE = 1;

    public function __invoke(Expense $expense, LivingExpense ...$livingExpenses): Expense
    {
        throw_if(
            $expense->kind_id !== Kinds\Expense::livingExpenses()->value,
            new RuntimeException(
                code: self::ERROR_NOT_A_LIVING_EXPENSE,
                message: 'Living expenses can only be updated for an expense of kind `livingExpense`.'
            )
        );

        if (is_null($expense->id)) {
            $expense->save();
        }

        collect($livingExpenses)->each(
            fn ($livingExpense) => $expense->livingExpenses()->updateOrCreate(
                attributes: [
                    'type' => $livingExpense->type,
                ],
                values: [
                    'type' => $livingExpense->type,
                    'amount' => $livingExpense->amount,
                    'frequency' => $livingExpense->frequency,
                ]
            )
        );

        return $this->updateTotals($expense);
    }

    private function updateTotals(Expense $expense): Expense
    {
        return tap($expense->refresh())->update([
            'payment_frequency' => Frequency::monthly()->value,
            'payment_amount' => $this->sumExpenses($expense),
            'living_food_and_clothing' => $this->sumExpenses($expense, [
                LivingExpenseType::GroceriesFoodAndAlcohol,
                LivingExpenseType::ClothingAndPersonalCare,
            ]),
            'living_transport' => $this->sumExpenses($expense, [
                LivingExpenseType::VehicleRunningCosts,
                LivingExpenseType::MotorVehicleRegistration,
                LivingExpenseType::MotorVehicleMaintenance,
                LivingExpenseType::MotorVehicleFuel,
                LivingExpenseType::OtherVehicleFuel,
                LivingExpenseType::OtherVehicleMaintenance,
                LivingExpenseType::OtherVehicleRegistration,
                LivingExpenseType::PublicTransportAndParking,
            ]),
            'living_utilities_and_rates' => $this->sumExpenses($expense, [
                LivingExpenseType::Gas,
                LivingExpenseType::Electricity,
                LivingExpenseType::Water,
                LivingExpenseType::OwnerOccupiedCouncilRates,
                LivingExpenseType::InvestmentPropertyCouncilRates,
                LivingExpenseType::BodyCorporateStrataLandTax,
            ]),
            'living_lifestyle' => $this->sumExpenses($expense, [
                LivingExpenseType::RecreationAndEntertainment,
                LivingExpenseType::HolidaysAndTravel,
                LivingExpenseType::Gambling,
                LivingExpenseType::PetCare,
            ]),
            'living_tv_and_communications' => $this->sumExpenses($expense, [
                LivingExpenseType::PayTvAndStreamingServices,
                LivingExpenseType::PhoneAndInternet,
            ]),
            'living_child_care_fees' => $this->sumExpenses($expense, [
                LivingExpenseType::EarlyChildhoodEducation,
            ]),
            'living_family_maintenance' => $this->sumExpenses($expense, [
                LivingExpenseType::FamilyMaintenance,
            ]),
            'living_insurance' => $this->sumExpenses($expense, [
                LivingExpenseType::HomeAndContentsInsurance,
                LivingExpenseType::MotorVehicleInsurance,
                LivingExpenseType::OtherVehicleInsurance,
                LivingExpenseType::OtherInsurance,
                LivingExpenseType::HealthInsurance,
                LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
            ]),
            'living_education' => $this->sumExpenses($expense, [
                LivingExpenseType::PublicSchooling,
                LivingExpenseType::PrivateSchooling,
                LivingExpenseType::HigherEducationAndCourses,
            ]),
            'living_other_living_expenses' => $this->sumExpenses($expense, [
                LivingExpenseType::OtherGeneralLiving,
            ]),
        ]);
    }

    private function sumExpenses(Expense $expense, ?array $types = null): float
    {
        $filter = blank($types)
            ? fn () => true
            : fn ($livingExpense) => in_array($livingExpense->type, $types);

        return Money::make(0)
            ->add(...$expense->livingExpenses
                ->filter($filter)
                ->map->monthly_amount
            )
            ->toFloat();
    }
}
