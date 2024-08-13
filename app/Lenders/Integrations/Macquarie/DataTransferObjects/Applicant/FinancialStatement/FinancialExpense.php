<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Applicant\FinancialStatement;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\HouseholdReason;
use App\Models\Application\Expense as NodifiExpense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialExpense extends DataTransferObject
{
    public Money $monthlyRentBoard;

    public ?Money $generalLiving;

    public ?HouseholdReason $householdReason;

    public bool $allHouseholdExpensesDeclared;

    public ?Money $vehicleRunningCost;

    public bool $allVehicleCostDeclared;

    public ?Money $privateEducationChildcare;

    public ?Money $otherExpenses;

    public bool $spouseNoAdditionalExpenseFlag;

    public bool $allLiabilitiesDisclosed;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'monthlyRentBoard' => Money::make($parameters['monthlyRentBoard']),
            'generalLiving' => Money::make($parameters['generalLiving']),
            'vehicleRunningCost' => Money::make($parameters['vehicleRunningCost']),
            'privateEducationChildcare' => Money::make($parameters['privateEducationChildcare']),
            'otherExpenses' => Money::make($parameters['otherExpenses']),
        ]));
    }

    public static function fromPerson(Person $person): ?self
    {
        if ($person->expenses->isEmpty()) {
            return null;
        }

        $livingExpense = $person->expenses->filter->isLivingExpenses()->first();

        return new self([
            'monthlyRentBoard' => self::getMonthlyRent($person),
            'generalLiving' => ! is_null($livingExpense) ? self::sumLivingExpenses($livingExpense) : null,
            'householdReason' => $livingExpense?->lender?->macquarie->householdReason,
            'allHouseholdExpensesDeclared' => true,
            'vehicleRunningCost' => $livingExpense?->living_transport,
            'allVehicleCostDeclared' => true,
            'privateEducationChildcare' => $livingExpense?->living_child_care_fees,
            'otherExpenses' => $livingExpense?->living_other_living_expenses,
            'spouseNoAdditionalExpenseFlag' => ($person->application->isNonBorrowingSpouse() && $person->expenses->isNotEmpty()),
            'allLiabilitiesDisclosed' => true,
        ]);
    }

    private static function sumLivingExpenses(NodifiExpense $expense): float
    {
        return collect($expense->only([
            'living_food_and_clothing',
            'living_transport',
            'living_utilities_and_rates',
            'living_lifestyle',
            'living_tv_and_communications',
            'living_family_maintenance',
            'living_insurance',
            'living_education',
        ]))->sum();
    }

    private static function getMonthlyRent($person): float
    {
        return (! $person->occupancies->first->isCurrent()->isMortgageOwnOutright())
            ? $person->expenses->filter->isRental()->bcsum(
                fn (NodifiExpense $expense) => NormalisePaymentFrequency::make(
                    NodifiFrequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount ?: 0,
                )->toMonthly()
            )
            : 0;
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray(), except: [
            'monthlyRentBoard',
            'generalLiving',
            'allHouseholdExpensesDeclared',
            'vehicleRunningCost',
            'allVehicleCostDeclared',
            'privateEducationChildcare',
            'otherExpenses',
            'spouseNoAdditionalExpenseFlag',
            'allLiabilitiesDisclosed',
            'householdReason',
        ]), [
            'monthlyRentBoard' => $this->monthlyRentBoard->toDecimal(),
            'generalLiving' => $this->generalLiving->toDecimal(),
            'vehicleRunningCost' => $this->vehicleRunningCost->toDecimal(),
            'privateEducationChildcare' => $this->privateEducationChildcare->toDecimal(),
            'otherExpenses' => $this->otherExpenses->toDecimal(),
        ]), 'snake');
    }
}
