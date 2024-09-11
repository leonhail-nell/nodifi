<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Applications\ExpenseData;
use App\Data\Applications\TotalExpensesData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ServicingDetailsData extends Data
{
    public function __construct(
        #[DataCollectionOf(MonthlyIncomeData::class)]
        public DataCollection $incomes,
        public Money $totalMonthlyIncome,
        #[DataCollectionOf(ExpenseData::class)]
        public DataCollection $expenses,
        public TotalExpensesData $totalExpenses,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $people = $application->people->reject->isOrphan();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return new self(
            incomes: $monthlyIncome = MonthlyIncomeData::collection($people),
            totalMonthlyIncome: Money::make(($monthlyIncome->toCollection())->sum('totalIncomesData.totalIncome.value')),
            expenses: ExpenseData::collection($expenses),
            totalExpenses: TotalExpensesData::from($expenses)
        );
    }
}
