<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ServicingExerciseData extends Data
{
    const NET_PROFIT_BEFORE_TAX = 'Net Profit Before Tax';

    const DEPRECIATION = 'Depreciation';

    const AMORTISATION = 'Amortisation';

    const INTEREST = 'Interest';

    const TOTAL_INCOME_EXPENSE_ADJUSTMENTS = 'Total Income/Expense Adjustments';

    const OWNERS_SALARY_ADJUSTMENTS = 'Owner\'s Salary Adjustment';

    public function __construct(
        public string $label,
        #[DataCollectionOf(ServicingExerciseValue::class)]
        public DataCollection $values,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Nodifi\Money\Money>  $values
     * @param  string[]  $years
     */
    public static function fromMoneyCollection(Collection $values, array $years, string $label): self
    {
        return new static(
            label: $label,
            values: ServicingExerciseValue::collect(
                $values->map(fn (Money $value, int $index) => new ServicingExerciseValue(year: $years[$index], data: $value)),
                DataCollection::class
            ),
        );
    }
}
