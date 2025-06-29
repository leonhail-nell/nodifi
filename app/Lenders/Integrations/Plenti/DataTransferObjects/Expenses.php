<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use App\Enums\LivingExpenseType;
use App\Lenders\Integrations\Plenti\Enum\Frequency;
use App\Lenders\Integrations\Plenti\Requests\PlentiSubmitApplicationRequest;
use App\Models\Application\Expense as ExpenseModel;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Expenses extends PlentiSubmitApplicationRequest
{
    public Expense $foodAndGroceries;

    public bool $forseeRepaymentAbilityChange;

    public Money $netLivingExpenses;

    public Frequency $netLivingExpensesFrequency;

    public Expense $others;

    public Expense $phoneAndInternet;

    public Expense $transport;

    public Expense $utilities;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'netLivingExpenses' => Money::make(Arr::get($parameters, 'netLivingExpenses')),
            'netLivingExpensesFrequency' => Frequency::from(Arr::get($parameters, 'netLivingExpensesFrequency')),
        ]));
    }

    public static function fromModel(Person $person, ?ExpenseModel $livingExpense): self
    {
        return new static([
            'netLivingExpenses' => $livingExpense ? $livingExpense->sumLivingExpenseTypes() : 0.0,
            'netLivingExpensesFrequency' => 'Monthly',
            'forseeRepaymentAbilityChange' => (bool) (data_get($person, 'lender_plenti_forsee_repayment')),
            'foodAndGroceries' => [
                'amount' => self::safelySumLivingExpenseTypes($livingExpense, [
                    LivingExpenseType::GroceriesFoodAndAlcohol,
                ]),
                'frequency' => 'Monthly',
            ],
            'utilities' => [
                'amount' => self::safelySumLivingExpenseTypes($livingExpense, [
                    LivingExpenseType::Electricity,
                    LivingExpenseType::Gas,
                    LivingExpenseType::Water,
                    LivingExpenseType::PayTvAndStreamingServices,
                ]),
                'frequency' => 'Monthly',
            ],
            'phoneAndInternet' => [
                'amount' => self::safelySumLivingExpenseTypes($livingExpense, [
                    LivingExpenseType::PhoneAndInternet,
                ]),
                'frequency' => 'Monthly',
            ],
            'transport' => [
                'amount' => self::safelySumLivingExpenseTypes($livingExpense, [
                    ...LivingExpenseType::vehicleRunningCosts(),
                    LivingExpenseType::PublicTransportAndParking,
                ]),
                'frequency' => 'Monthly',
            ],
            'others' => [
                'amount' => self::safelySumLivingExpenseTypes($livingExpense, [
                    ...LivingExpenseType::propertyExpenses(),
                    ...LivingExpenseType::insurances(),
                    ...LivingExpenseType::education(),
                    LivingExpenseType::ClothingAndPersonalCare,
                    LivingExpenseType::MedicalAndHealth,
                    LivingExpenseType::RecreationAndEntertainment,
                    LivingExpenseType::HolidaysAndTravel,
                    LivingExpenseType::Gambling,
                    LivingExpenseType::PetCare,
                    LivingExpenseType::FamilyMaintenance,
                    LivingExpenseType::OtherGeneralLiving,
                ]),
                'frequency' => 'Monthly',
            ],
        ]);
    }

    private static function safelySumLivingExpenseTypes(?ExpenseModel $expenseModel, array $types): float
    {
        if (! $expenseModel) {
            return 0.0;
        }

        return $expenseModel->sumLivingExpenseTypes($types)->toFloat();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'netLivingExpenses' => (string) $this->netLivingExpenses->toInteger(),
            'netLivingExpensesFrequency' => (string) $this->netLivingExpensesFrequency,
        ]);
    }
}
