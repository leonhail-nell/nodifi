<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MonthlyIncomeData extends Data
{
    #[Computed]
    public Money $totalIncome;

    public function __construct(
        public string $name,
        public Money $totalPrimaryIncome,
        public Money $totalSecondaryIncome,
    ) {
        $this->totalIncome = Money::make($totalPrimaryIncome->plus($totalSecondaryIncome));
    }

    public static function fromPerson(Person $person): self
    {
        $currentIncome = ! is_null($current = $person->incomes->shift())
        ? ServicingIncomeData::fromIncomeAndPerson($current, $person)
        : null;

        $secondaryIncomes = $person->incomes->filter->isCurrent()->values()->map(fn ($income) => ServicingIncomeData::fromIncomeAndPerson($income, $person));

        return new self(
            name: $person->display_name,
            totalPrimaryIncome: Money::make(0)->add($currentIncome?->monthlyAmount ?: Money::make(0)),
            totalSecondaryIncome: Money::make(0)->add(...$secondaryIncomes->map->monthlyAmount),
        );
    }
}
