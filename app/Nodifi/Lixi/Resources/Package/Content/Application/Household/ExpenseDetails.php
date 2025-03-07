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
            ->map(fn (LivingExpense $livingExpense) => $livingExpense->ownership()->map(
                fn (float $percentage, string $owner) => [
                    'owner' => $owner,
                    'amount' => bcmul((string) $livingExpense->toMonthly(), bcdiv((string) $percentage, '100', 2), 2),
                    'category' => $livingExpense->category?->toNodifi() ?: '',
                ])
            )
            ->flatten(1)
            ->groupBy(fn (array $expense) => $expense['owner'])
            ->mapWithKeys(fn (Collection $expenses, string $owner) => [
                $owner => $expenses->groupBy('category')->transform(
                    fn (Collection $expenses) => $expenses->bcsum('amount')
                ),
            ])
            ->map(fn (Collection $expenses) => $expenses->merge([
                'kind_id' => Expense::livingExpenses()->value,
                'payment_frequency' => Frequency::monthly()->value,
                'payment_amount' => $expenses->sum(),
            ]));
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
