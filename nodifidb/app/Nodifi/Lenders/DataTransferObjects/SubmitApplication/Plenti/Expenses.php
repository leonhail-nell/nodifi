<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Expense as ExpenseModel;
use App\Models\Application\Person;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Lenders\Enum\Plenti\Frequency;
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
            'netLivingExpenses' => data_get($livingExpense, 'payment_amount'),
            'netLivingExpensesFrequency' => 'Monthly',
            'forseeRepaymentAbilityChange' => boolval(data_get($person, 'lender_plenti_forsee_repayment')),
            'foodAndGroceries' => [
                'amount' => data_get($livingExpense, 'living_food_and_clothing'),
                'frequency' => 'Monthly',
            ],
            'utilities' => [
                'amount' => data_get($livingExpense, 'living_utilities_and_rates'),
                'frequency' => 'Monthly',
            ],
            'phoneAndInternet' => [
                'amount' => data_get($livingExpense, 'living_tv_and_communications'),
                'frequency' => 'Monthly',
            ],
            'transport' => [
                'amount' => data_get($livingExpense, 'living_transport'),
                'frequency' => 'Monthly',
            ],
            'others' => [
                'amount' => static::otherLivingExpenses($livingExpense),
                'frequency' => 'Monthly',
            ],
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'netLivingExpenses' => (string) $this->netLivingExpenses->toInteger(),
            'netLivingExpensesFrequency' => (string) $this->netLivingExpensesFrequency,
        ]);
    }

    private static function otherLivingExpenses(?ExpenseModel $livingExpense): int
    {
        if (! $livingExpense) {
            return 0;
        }

        return (int) array_sum($livingExpense->only([
            'living_lifestyle',
            'living_child_care_fees',
            'living_education',
            'living_family_maintenance',
            'living_insurance',
            'living_other_living_expenses',
        ]));
    }
}
