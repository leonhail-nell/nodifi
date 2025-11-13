<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Responses;

use App\Concerns\FormatsIntervals;
use App\Data\Data;
use App\Data\DateTuple;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Money\Money;
use App\Values\DateWindows;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IncomeOverviewData extends Data
{
    use FormatsIntervals;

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
            totalEmploymentHistory: self::toYearsMonths($person->total_employment_history),
            hasSufficientEmploymentHistory: $person->total_employment_history->y >= self::REQUIRED_EMPLOYMENT_YEARS,
            totalMonthlyIncome: $person->total_monthly_income,
            currentIncomes: self::currentIncomeData($person),
            previousIncomes: self::previousIncomeData($person),
        );
    }

    /**
     * @return \App\ApplicationForms\Incomes\Data\Responses\IncomeData[]
     */
    private static function currentIncomeData(Person $person): array
    {
        $currentIncomes = $person->incomes
            ->filter(fn ($income) => $income->isCurrent() || $income->isSecondary())
            ->sortBy('start_date')
            ->values();

        if ($currentIncomes->isEmpty() && $person->incomes->isNotEmpty()) {
            $latestWithinRange = DateWindows::collect(
                $person->incomes
                    ->filter->isPrevious()
                    ->filter->start_date
                    ->filter->end_date
                    ->map(DateTuple::fromIncome(...))
            )
                ->between(
                    start: now()->subYears(self::REQUIRED_EMPLOYMENT_YEARS),
                    end: now(),
                )
                ->overlap()
                ->latest();

            $missingPeriod = filled($latestWithinRange)
                ? DateTuple::fromDates(
                    startDate: $latestWithinRange->endDate->copy()->addDay(),
                    endDate: now(),
                ) : DateTuple::fromDates(
                    startDate: now()->subYears(self::REQUIRED_EMPLOYMENT_YEARS),
                    endDate: now(),
                );

            return [
                IncomeData::fromDateTupleAndSituation($missingPeriod, IncomeSituation::secondary()),
            ];
        }

        return $currentIncomes
            ->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person))
            ->sortBy('startDate')
            ->all();
    }

    /**
     * @return \App\ApplicationForms\Incomes\Data\Responses\IncomeData[]
     */
    private static function previousIncomeData(Person $person): array
    {
        $previousIncomeData = $person->incomes
            ->filter->isPrevious()
            ->map(fn ($income) => IncomeData::fromIncomeAndPerson($income, $person));

        $missingTuples = DateWindows::collect(
            $person->incomes
                ->filter->start_date
                ->filter(fn (Income $income) => filled($income->end_date) || ($income->isCurrent() || $income->isSecondary()))
                ->map(DateTuple::fromIncome(...))
        )
            ->between(
                start: now()->subYears(self::REQUIRED_EMPLOYMENT_YEARS),
                end: now(),
            )
            ->missing()
            ->reject(fn ($dateTuple) => $dateTuple->endDate->isToday())
            ->map(fn ($dateTuple) => IncomeData::fromDateTupleAndSituation($dateTuple, IncomeSituation::previous()));

        return $previousIncomeData
            ->concat($missingTuples)
            ->sortByDesc('startDate')
            ->values()
            ->all();
    }
}
