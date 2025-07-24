<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Actions;

use App\Models\Application\Income;
use App\Nodifi\Lixi\Resources\Package\Content\Application\OtherIncome;
use App\Nodifi\Support\IncomeAmounts\IncomeAmounts;

class AssociateOtherIncome extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->otherIncome)
            ->reject(fn (OtherIncome $income) => blank($income->type?->incomeKind()))
            ->each(function (OtherIncome $otherIncome) {
                $model = Income::make()->forceFill($otherIncome->toNodifi());
                $model->fill([
                    IncomeAmounts::make($model)->column() => $model->income_amount,
                ]);

                $income = $this->traveler->getApplication()->incomes()->save($model);

                $otherIncome->ownership()->each(function (float $percentage, string $party) use ($income) {
                    if (is_null($entity = $this->getRelatedEntity($party))) {
                        return;
                    }

                    $owner = $this->ensureRelatedEntityExists($entity);

                    $owner->incomes()->attach($income);
                });
            });
    }
}
