<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class Expenses extends SubmitApplicationRequest
{
    public Money $livingExpenses;

    public Money $rentAmount;

    public Frequency $rentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'livingExpenses' => Money::make(Arr::get($parameters, 'livingExpenses')),
            'rentAmount' => Money::make(Arr::get($parameters, 'rentAmount')),
            'rentFrequency' => Frequency::from(Arr::get($parameters, 'rentFrequency')),
        ]));
    }

    public static function fromModel(Application $application)
    {
        return new static([
            'rentAmount' => static::sumRental($application->expenses, $application),
            'rentFrequency' => Frequency::monthly(),
            'livingExpenses' => static::sumLivingExpenses($application),
        ]);
    }

    private static function sumRental(Collection $expenses, Application $application): Money
    {
        $amount = $expenses
            ->filter->isRental()
            ->sum(fn ($expense) => NormalisePaymentFrequency::make(
                Frequency::tryFrom($expense->payment_frequency),
                $expense->payment_amount
            )->toMonthly());

        return $application->isNonBorrowingSpouse() ? Money::make($amount)->dividedBy(2) : Money::make($amount);
    }

    private static function sumLivingExpenses(Application $application): Money
    {
        $livingExpenses = $application
            ->expenses
            ->first(fn (Expense $expense) => $expense->isLivingExpense());

        if (is_null($livingExpenses)) {
            return Money::make(0);
        }

        return $application->isNonBorrowingSpouse()
            ? $livingExpenses->sumLivingExpenseTypes()->dividedBy(2)
            : $livingExpenses->sumLivingExpenseTypes();
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'rentAmount' => $this->rentAmount->toInteger(),
            'rentFrequency' => (string) $this->rentFrequency,
            'livingExpenses' => $this->livingExpenses->toInteger(),
        ]);
    }
}
