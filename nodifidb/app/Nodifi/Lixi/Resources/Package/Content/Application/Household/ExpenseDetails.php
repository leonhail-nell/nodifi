<?php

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
        $expenses = $this
            ->monthlyLivingExpenses()
            ->merge($this->monthlyOtherCommitments());

        return collect([
            'kind_id' => Expense::livingExpenses()->value,
            'payment_amount' => $expenses->bcsum(),
            'payment_frequency' => Frequency::monthly()->value,
        ])->merge($expenses->sortKeys())->toArray();
    }

    public function monthlyLivingExpenses(): Collection
    {
        return collect($this->livingExpense)
            ->groupBy(fn (LivingExpense $expense) => $expense->category->toNodifi())
            ->transform(fn (Collection $expenses) => $expenses->bcsum(fn (LivingExpense $expense) => $expense->toMonthly()));
    }

    public function monthlyOtherCommitments(): Collection
    {
        return collect($this->otherCommitment)
            ->groupBy(fn (OtherCommitment $commitment) => $commitment->category->toNodifi())
            ->transform(fn (Collection $commitments) => $commitments->bcsum(fn (OtherCommitment $commitment) => $commitment->toMonthly()));
    }
}
