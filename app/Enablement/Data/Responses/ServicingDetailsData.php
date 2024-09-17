<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Applications\ExpenseData;
use App\Data\Applications\TotalExpensesData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ServicingDetailsData extends Data
{
    #[Computed]
    public Money $surplus;

    public function __construct(
        public ?Money $commitment,
        #[DataCollectionOf(MonthlyIncomeData::class)]
        public DataCollection $incomes,
        public Money $totalMonthlyIncome,
        #[DataCollectionOf(ExpenseData::class)]
        public TotalExpensesData $totalExpenses,
    ) {
        $this->surplus = $totalMonthlyIncome
            ->minus($totalExpenses->totalFinancialExpenses->value)
            ->minus($totalExpenses->totalHouseholdExpenses->value)
            ->minus($commitment ?: 0);
    }

    public static function fromApplication(Application $application): self
    {
        $people = $application->people->reject->isOrphan();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return new self(
            commitment: Money::makeWhen($application->loan?->actual_monthly_payments),
            incomes: $monthlyIncome = MonthlyIncomeData::collection($people),
            totalMonthlyIncome: Money::make(($monthlyIncome->toCollection())->sum('totalIncomesData.totalIncome.value')),
            totalExpenses: TotalExpensesData::from($expenses)
        );
    }
}
