<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IncomeOverviewData extends Data
{
    private const REQUIRED_EMPLOYMENT_YEARS = 3;

    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $totalEmploymentHistory,
        public readonly bool $hasSufficientEmploymentHistory,
        public readonly Money $totalMonthlyIncome,
        /** @var \App\ApplicationForms\Incomes\Data\Responses\IncomeData[] $currentIncomes */
        public readonly array $currentIncomes,
        /** @var \App\ApplicationForms\Incomes\Data\Responses\IncomeData[] $previousIncomes */
        public readonly array $previousIncomes,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            name: $person->display_name,
            totalEmploymentHistory: $person->total_employment_history->forHumans([
                'parts' => 2,
                'join' => ', ',
                'minimumUnit' => 'month',
                'options' => CarbonInterface::ROUND,
            ]),
            hasSufficientEmploymentHistory: $person->total_employment_history->y >= self::REQUIRED_EMPLOYMENT_YEARS,
            totalMonthlyIncome: $person->total_monthly_income,
            currentIncomes: $person->incomes->filter->isCurrent()->values()->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person))->all(),
            previousIncomes: $person->incomes->filter->isPrevious()->values()->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person))->all(),
        );
    }
}
