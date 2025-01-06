<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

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

    public static function fromModel(Collection $expenses, Application $application)
    {
        return new static([
            'rentAmount' => static::sumRental($expenses, $application),
            'rentFrequency' => Frequency::monthly(),
            'livingExpenses' => static::sumLivingExpenses($expenses, $application),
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

    private static function sumLivingExpenses(Collection $expenses, Application $application): Money
    {
        $amount = Money::make(
            $expenses
                ->sum(fn ($expense) => collect($expense->toArray())
                    ->filter(fn ($value, $attribute) => Str::startsWith($attribute, 'living_') !== false && is_numeric($value))
                    ->sum()
                )
        );

        return $application->isNonBorrowingSpouse() ? Money::make($amount)->dividedBy(2) : Money::make($amount);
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
