<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class Expenses extends SocietyOneSubmitApplicationRequest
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

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>  $expenses
     */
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

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>  $expenses
     */
    private static function sumRental(Collection $expenses): Money
    {
        return Money::make(
            $expenses
                ->filter->isRental()
                ->sum(fn ($expense) => static::getMonthlyPayment(
                    $expense->payment_frequency,
                    $expense->payment_amount
                ))
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\Expense>  $expenses
     */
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

    private static function getMonthlyPayment($repaymentFrequency, $repaymentAmount): float
    {
        return (float) bcdiv(
            bcmul((string) $repaymentAmount, (string) Frequency::from($repaymentFrequency)->annualMultiplier(), 3),
            '12',
            2
        );
    }
}
