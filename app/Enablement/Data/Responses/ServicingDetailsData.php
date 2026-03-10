<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Applications\ExpenseData;
use App\Data\Applications\TotalExpensesData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\Computed;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ServicingDetailsData extends Data
{
    #[Computed]
    public Money $surplus;

    #[Computed]
    public Money $totalMonthlyIncome;

    public function __construct(
        public ?Money $commitment,

        #[DataCollectionOf(MonthlyIncomeData::class)]
        public DataCollection $incomes,

        #[DataCollectionOf(ExpenseData::class)]
        public TotalExpensesData $totalExpenses,
    ) {
        $this->totalMonthlyIncome = Money::make(0)->add(...collect($incomes->all())->map->totalIncome);
        $this->surplus = $this->totalMonthlyIncome
            ->minus($totalExpenses->totalMonthlyExpense->value);
    }

    public static function fromApplication(Application $application): self
    {
        $people = PartTree::make($application)->people();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return new self(
            commitment: Money::makeWhen($application->loan?->actual_monthly_payments),
            incomes: MonthlyIncomeData::collect($people->values(), DataCollection::class),
            totalExpenses: TotalExpensesData::from($expenses)
        );
    }
}
