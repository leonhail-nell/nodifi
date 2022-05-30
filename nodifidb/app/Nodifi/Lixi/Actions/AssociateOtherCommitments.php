<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Collection;

class AssociateOtherCommitments extends LixiAction
{
    public function execute(): void
    {
        $this->expenses()->each(function (Collection $data, string $person) {
            $expense = $this->getApplication()->expenses()->updateOrCreate($data->only('kind_id')->toArray(), [
                'payment_frequency' => Frequency::monthly()->value,
            ]);

            foreach ($data->except(['kind_id', 'payment_amount', 'payment_frequency'])->reject(fn ($value, $key) => blank($key)) as $key => $value) {
                $expense->{$key} = bcadd($expense->{$key}, $value, 2);
                $expense->payment_amount = bcadd($expense->payment_amount, $value, 2);
            }

            $expense->save();

            if ($person = $this->getFamResource($person)) {
                Resources::getModel('people')->forceFill(['id' => $person])->expenses()->attach($expense);
            }
        });
    }

    private function expenses(): Collection
    {
        return collect($this->getPackage()->application()->household)
            ->pluck('expenseDetails')
            ->map->otherMonthlyCommitments()
            ->flatMap(fn (Collection $expenses) => $expenses);
    }
}
