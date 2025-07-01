<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Concerns\UpdatesLivingExpenses;
use Illuminate\Support\Collection;

class AssociateLivingExpenses extends LixiAction
{
    use UpdatesLivingExpenses;

    public function execute(): void
    {
        match (true) {
            $this->getApplication()->loan?->isCommercial() => $this->associateExpensesForCommercialLoan(),
            default => $this->associateExpensesForIndividualLoan(),
        };
    }

    private function expenses(): Collection
    {
        return collect($this->getPackage()->application()->household)
            ->pluck('expenseDetails')
            ->map->monthlyLivingExpenses()
            ->flatMap(fn (Collection $expenses) => $expenses);
    }

    private function createExpenseResource(Collection $data): Expense
    {
        return $this->getApplication()->expenses()->updateOrCreate($data->only('kind_id')->toArray(), [
            'payment_frequency' => Frequency::monthly()->value,
        ]);
    }

    private function associateExpensesForCommercialLoan(): void
    {
        $this
            ->expenses()
            ->filter(fn (Collection $expenses, string $owner) => $this->hasFamResource($owner))
            ->each(function (Collection $expenses, string $owner) {
                /** @var \App\Models\Application\Person $person */
                $person = Person::find($this->getFamResource($owner));

                /** @var \App\Models\Application\Expense $expense */
                $expense = $person->expenses()->create($expenses->toArray());

                $this->updateLivingExpenses($expense, $expenses);

                $this->getApplication()->expenses()->save($expense);
            });
    }

    private function associateExpensesForIndividualLoan(): void
    {
        $this
            ->expenses()
            ->each(function (Collection $data, string $people) {
                $expense = $this->createExpenseResource($data);

                $this->updateLivingExpenses($expense, $data);

                collect(explode(',', $people))
                    ->filter(fn ($owner) => $this->hasFamResource($owner))
                    ->filter(fn ($owner) => $expense->doesntHavePerson($this->getFamResource($owner)))
                    ->each(fn ($owner) => $expense->people()->attach($this->getFamResource($owner)));
            });
    }
}
