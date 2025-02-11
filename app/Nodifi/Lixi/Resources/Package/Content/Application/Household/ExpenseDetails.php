<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Household;

use App\Nodifi\Enum\Kinds\Expense;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalSystemCalculatedLivingExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\TotalUserStatedLivingExpenses;
use Illuminate\Support\Collection;

class ExpenseDetails extends LixiDataTransferObject
{
    public ?YesNo $brokerVerifiedExpense;

    public ?string $brokerVerifiedExpenseDetails;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\LivingExpense[]|null */
    public ?array $livingExpense;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment[]|null */
    public ?array $otherCommitment;

    public ?string $statedLessThanCalculatedLivingExpensesDetails;

    public ?TotalSystemCalculatedLivingExpenses $totalSystemCalculatedLivingExpenses;

    public ?TotalUserStatedLivingExpenses $totalUserStatedLivingExpenses;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'brokerVerifiedExpense' => YesNo::tryFrom(data_get($parameters, 'brokerVerifiedExpense')),
        ]));
    }

    public function toNodifi(): array
    {
        return [
            'living_expenses' => $this->monthlyLivingExpenses()->toArray(),
            'other_commitments' => $this->otherMonthlyCommitments()->toArray(),
            'accommodation_expenses' => $this->accommodationExpenses()->toArray(),
        ];
    }

    /**
     * Monthly living expenses are always associated with all listed owners.
     */
    public function monthlyLivingExpenses(): Collection
    {
        return collect($this->livingExpense)
            ->groupBy(fn (LivingExpense $expense) => $expense->ownership()->keys()->implode(','))
            ->map(fn (Collection $expenses) => $expenses
                ->groupBy(fn (LivingExpense $expense) => $expense->category?->toNodifi() ?: '')
                ->map->bcsum(fn (LivingExpense $expense) => $expense->toMonthly())
                ->merge([
                    'kind_id' => Expense::livingExpenses()->value,
                    'payment_frequency' => Frequency::monthly()->value,
                    'payment_amount' => $expenses->bcsum(fn (LivingExpense $expense) => $expense->toMonthly()),
                ])
            );
    }

    /**
     * Other, non-accommodation monthly commitments should be associated only with all listed owners.
     */
    public function otherMonthlyCommitments(): Collection
    {
        return collect($this->otherCommitment)
            ->reject->isAccommodation()
            ->groupBy(fn (OtherCommitment $commitment) => $commitment->ownership()->keys()->implode(',') ?: '')
            ->map(fn (Collection $expenses) => $expenses
                ->groupBy(fn (OtherCommitment $expense) => $expense->category?->toNodifi() ?: '')
                ->map->bcsum(fn (OtherCommitment $expense) => $expense->toMonthly())
                ->merge([
                    'kind_id' => Expense::livingExpenses()->value,
                    'payment_frequency' => Frequency::monthly()->value,
                    'payment_amount' => $expenses->bcsum(fn (OtherCommitment $expense) => $expense->toMonthly()),
                ])
            );
    }

    public function accommodationExpenses(): Collection
    {
        return collect($this->otherCommitment)->filter->isAccommodation();
    }
}
