<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Collection;

class AssociateLivingExpenses extends LixiAction
{
    public function execute(): void
    {
        $this->expenses()->each(function (Collection $data, string $person) {
            $expense = $this->getApplication()->expenses()->firstOrCreate($data->only('kind_id')->toArray());

            foreach ($data->except(['kind_id', 'payment_amount', 'payment_frequency']) as $key => $value) {
                $expense->increment($key, $value);
                $expense->increment('payment_amount', $value);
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
            ->map->monthlyLivingExpenses()
            ->flatMap(fn (Collection $expenses) => $expenses);
    }
}
