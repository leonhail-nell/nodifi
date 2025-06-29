<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Actions;

use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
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
            'payment_amount' => $expense->sumLivingExpenseTypes()->toFloat(),
            'living_food_and_clothing' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::GroceriesFoodAndAlcohol,
                LivingExpenseType::ClothingAndPersonalCare,
            ])->toFloat(),
            'living_transport' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::VehicleRunningCosts,
                LivingExpenseType::MotorVehicleRegistration,
                LivingExpenseType::MotorVehicleMaintenance,
                LivingExpenseType::MotorVehicleFuel,
                LivingExpenseType::OtherVehicleFuel,
                LivingExpenseType::OtherVehicleMaintenance,
                LivingExpenseType::OtherVehicleRegistration,
                LivingExpenseType::PublicTransportAndParking,
            ])->toFloat(),
            'living_utilities_and_rates' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::Gas,
                LivingExpenseType::Electricity,
                LivingExpenseType::Water,
                LivingExpenseType::OwnerOccupiedCouncilRates,
                LivingExpenseType::InvestmentPropertyCouncilRates,
                LivingExpenseType::BodyCorporateStrataLandTax,
            ])->toFloat(),
            'living_lifestyle' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::RecreationAndEntertainment,
                LivingExpenseType::HolidaysAndTravel,
                LivingExpenseType::Gambling,
                LivingExpenseType::PetCare,
            ])->toFloat(),
            'living_tv_and_communications' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PayTvAndStreamingServices,
                LivingExpenseType::PhoneAndInternet,
            ])->toFloat(),
            'living_child_care_fees' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::EarlyChildhoodEducation,
            ])->toFloat(),
            'living_family_maintenance' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::FamilyMaintenance,
            ])->toFloat(),
            'living_insurance' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::HomeAndContentsInsurance,
                LivingExpenseType::MotorVehicleInsurance,
                LivingExpenseType::OtherVehicleInsurance,
                LivingExpenseType::OtherInsurance,
                LivingExpenseType::HealthInsurance,
                LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
            ])->toFloat(),
            'living_education' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PublicSchooling,
                LivingExpenseType::PrivateSchooling,
                LivingExpenseType::HigherEducationAndCourses,
            ])->toFloat(),
            'living_other_living_expenses' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::OtherGeneralLiving,
            ])->toFloat(),
        ]);
    }
}
