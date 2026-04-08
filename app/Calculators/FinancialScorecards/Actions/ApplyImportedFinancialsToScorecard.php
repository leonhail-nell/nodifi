<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Actions;

use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Enums\PeriodType;
use App\Concerns\FinancialYears;
use App\Models\Application\Calculator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;

final readonly class ApplyImportedFinancialsToScorecard
{
    use FinancialYears;

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Calculators\Data\FinancialScorecardImportData>  $data
     */
    public function __invoke(
        Calculator $financialScorecard,
        Collection $data,
    ): void {
        throw_unless(
            condition: $financialScorecard->isFinancialScorecard(),
            exception: 'Calculator must be a financial scorecard.',
        );

        /** @var \App\Calculators\FinancialScorecards\Data\Scorecard $existing */
        $existing = $financialScorecard->input;

        // The new data will be for a number of financial periods (i.e.
        // years), and have data up to a year. We will use these new
        // periods if they are more recent than the existing data.
        $newToYear = $data->reduce(fn ($acc, $curr) => (int) $curr->year > $acc ? (int) $curr->year : $acc, 0);
        $newNumberOfPeriods = min(4, $data->groupBy->year->count());
        $isExistingMoreRecent = (int) $existing->toYear > $newToYear || $existing->periods->toCollection()->isEmpty();

        // To merge the period data with the existing data, we need to collect
        // the existing periods, as well as the collected periods, apply the
        // merge, then merge them back into `periods` and `collectedPeriods`.
        $oldPeriods = collect($existing->periods->all())
            ->concat($existing->collectedPeriods?->all() ?: []);
        $newPeriods = $oldPeriods
            ->map(fn (Period $period) => $period
                ->withYearAndMonths($period->year, $this->numberOfMonthsForYear($period->year, $existing->periodType))
                ->applyImported($data))
            ->concat($data
                ->reject(fn ($item) => in_array($item->year, $oldPeriods->map->year->all()))
                ->groupBy->year
                ->map(fn ($items, $year) => Period::blank()
                    ->withYearAndMonths((string) $year, $this->numberOfMonthsForYear($year, $existing->periodType))
                    ->applyImported($items))
                ->values()
            );

        $numberOfPeriods = $isExistingMoreRecent
            ? $existing->numberOfPeriods
            : (string) $newNumberOfPeriods;
        $toYear = $isExistingMoreRecent
            ? $existing->toYear
            : (string) $newToYear;

        $isNewPeriod = fn (Period $period) => (int) $period->year <= (int) $toYear && (int) $period->year > (int) $toYear - (int) $numberOfPeriods;

        $newInput = new Scorecard(
            businessName: $existing->businessName,
            businessId: $existing->businessId,
            periodType: $existing->periodType,
            description: $existing->description,
            collectedIncomeExpenseAdjustments: $existing->collectedIncomeExpenseAdjustments,
            collectedOtherIncomeExpenseAdjustments: $existing->collectedOtherIncomeExpenseAdjustments,
            numberOfPeriods: $numberOfPeriods,
            toYear: $toYear,

            // We update both period collections as the broker may want to
            // manually update periods later on.
            periods: Period::collect(
                items: $newPeriods
                    ->filter($isNewPeriod(...))
                    ->values()
                    ->all(),
                into: DataCollection::class,
            ),
            collectedPeriods: Period::collect(
                items: $newPeriods
                    ->reject($isNewPeriod(...))
                    ->values()
                    ->all(),
                into: DataCollection::class,
            ),
        );

        $financialScorecard->update([
            'input' => $newInput,
        ]);
    }

    private function numberOfMonthsForYear(
        string|int $year,
        PeriodType $type,
    ): string {
        $now = Date::now()->toImmutable();
        $isCurrent = $now->format('Y') === (string) $year;
        $monthsSinceStartOfYear = (int) $now->diffInMonths($now->startOfYear());
        $monthsSinceStartOfFinancialYear = (int) self::startOfFinancialYear($now)->diffInMonths($now);

        // If the year is current, the number of months is the months that
        // have passed since the start of the year.
        return match ($type) {
            PeriodType::Financial => $isCurrent && $monthsSinceStartOfFinancialYear <= 12 ? $monthsSinceStartOfFinancialYear : 12,
            PeriodType::Calendar => $isCurrent && $monthsSinceStartOfYear <= 12 ? $monthsSinceStartOfYear : 12,
        }
        |> (fn ($months) => max(1, $months))
        |> strval(...);
    }
}
