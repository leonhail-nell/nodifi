<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails\OtherCommitment;
use Illuminate\Support\Collection;

class AssociateOtherCommitments extends LixiAction
{
    public function execute(): void
    {
        $this->associateOtherExpenses();

        $this->associateAccommodationExpenses();
    }

    private function associateOtherExpenses(): void
    {
        $this->otherExpenses()->each(function (Collection $data, string $people) {
            $expense = $this->createExpenseResource(ExpenseKind::livingExpenses()->value);

            $data
                ->except(['kind_id', 'payment_frequency', 'payment_amount'])
                ->each(function ($amount, $field) use ($expense) {
                    $expense->{$field} = bcadd((string) $expense->{$field}, (string) $amount, 2);
                    $expense->payment_amount = bcadd((string) $expense->payment_amount, (string) $amount, 2);
                });

            collect(explode(',', $people))
                ->filter(fn ($owner) => $this->hasFamResource($owner))
                ->filter(fn ($owner) => $expense->doesntHavePerson($this->getFamResource($owner)))
                ->each(fn ($owner) => $expense->people()->attach($this->getFamResource($owner)));

            $expense->save();
        });
    }

    private function associateAccommodationExpenses(): void
    {
        $this->accommodationExpenses()->each(function (OtherCommitment $commitment) {
            $expense = $this->createExpenseResource($commitment->category->expenseKind());

            $expense->payment_amount = bcadd((string) $expense->payment_amount, (string) $commitment->toMonthly(), 2);

            $commitment
                ->ownership()
                ->filter(fn ($percent) => $percent > 0)
                ->keys()
                ->filter(fn ($owner) => $this->hasFamResource($owner))
                ->map(fn ($owner) => Person::make()->forceFill(['id' => $this->getFamResource($owner)]))
                ->each(fn (Person $person) => $expense->people()->attach($person));

            $expense->save();
        });
    }

    private function otherExpenses(): Collection
    {
        return collect($this->getPackage()->application()->household)
            ->pluck('expenseDetails')
            ->flatMap->otherMonthlyCommitments();
    }

    private function accommodationExpenses(): Collection
    {
        return collect($this->getPackage()->application()->household)
            ->pluck('expenseDetails')
            ->flatMap->accommodationExpenses();
    }

    private function createExpenseResource(string $kindId): Expense
    {
        return $this->getApplication()->expenses()->updateOrCreate([
            'kind_id' => $kindId,
        ], [
            'payment_frequency' => Frequency::monthly()->value,
        ]);
    }
}
