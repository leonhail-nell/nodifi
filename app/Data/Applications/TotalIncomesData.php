<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\MoneyData;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Income;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TotalIncomesData extends Data
{
    public function __construct(
        public ?MoneyData $totalPrimaryIncome,
        public ?MoneyData $totalSecondaryIncome,
        public MoneyData $totalIncome,
    ) {
    }

    public static function fromPerson(
        Person $person,
    ): TotalIncomesData {
        $incomes = $person->incomes;

        $primaryIncome = $incomes->first(fn ($income) => $income->isCurrent())?->net_monthly_amount;

        $secondaryIncome = $incomes->filter(fn ($income) => $income->isSecondary())
            ->sum(fn ($income) => Income::rentalIncome()->value === $income->kind->id && $income->primary_income_split
                ? Money::make($income->net_monthly_amount)->multipliedBy(
                    ($person->isPrimaryApplicant()
                        ? ($income->primary_income_split)
                        : (100 - $income->primary_income_split)) * 0.01
                )->toFloat()
                : $income->net_monthly_amount
            );

        return new self(
            MoneyData::fromValue($primaryIncome),
            MoneyData::fromValue($secondaryIncome),
            MoneyData::fromValue(Money::make($primaryIncome)->plus($secondaryIncome))
        );
    }
}
