<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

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

    public static function fromModel(Collection $expenses)
    {
        return new static([
            'rentAmount' => static::sumRental($expenses),
            'rentFrequency' => Frequency::monthly(),
            'livingExpenses' => static::sumLivingExpenses($expenses),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'rentAmount' => $this->rentAmount->toInteger(),
            'rentFrequency' => (string) $this->rentFrequency,
            'livingExpenses' => $this->livingExpenses->toInteger(),
        ]);
    }

    private static function sumRental(Collection $expenses): Money
    {
        return Money::make(
            $expenses
                ->filter->isRental()
                ->sum(fn ($expense) => NormalisePaymentFrequency::make(
                    Frequency::tryFrom($expense->payment_frequency),
                    $expense->payment_amount
                )->toMonthly())
        );
    }

    private static function sumLivingExpenses(Collection $expenses): Money
    {
        return Money::make(
            $expenses
                ->sum(fn ($expense) => collect($expense->toArray())
                    ->filter(fn ($value, $attribute) => Str::startsWith($attribute, 'living_') !== false && is_numeric($value))
                    ->sum()
                )
        );
    }
}
