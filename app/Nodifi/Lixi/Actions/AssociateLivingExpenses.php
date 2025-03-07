<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\ApplicationForms\Expenses\Actions\UpdateLivingExpenses;
use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

class AssociateLivingExpenses extends LixiAction
{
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

                $this->getApplication()->expenses()->save($expense);

                app(UpdateLivingExpenses::class)->__invoke(
                    $expense,
                    ...collect($expense->only($expense->livingExpenseFields()))->map(
                        fn ($_, $field) => LivingExpense::fromExpense($expense, $field)
                    )
                );
            });
    }

    private function associateExpensesForIndividualLoan(): void
    {
        $this
            ->expenses()
            ->each(function (Collection $data, string $people) {
                $expense = $this->createExpenseResource($data);

                foreach ($data->except(['kind_id', 'payment_amount', 'payment_frequency'])->reject(fn ($value, $key) => blank($key)) as $key => $value) {
                    $expense->{$key} = bcadd((string) $expense->{$key}, (string) $value, 2);
                    $expense->payment_amount = bcadd((string) $expense->payment_amount, (string) $value, 2);
                }

                $expense->save();

                collect(explode(',', $people))
                    ->filter(fn ($owner) => $this->hasFamResource($owner))
                    ->filter(fn ($owner) => $expense->doesntHavePerson($this->getFamResource($owner)))
                    ->each(fn ($owner) => $expense->people()->attach($this->getFamResource($owner)));
            });
    }
}
