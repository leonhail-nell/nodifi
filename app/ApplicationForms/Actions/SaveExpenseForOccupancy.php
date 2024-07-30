<?php

declare(strict_types=1);

namespace App\ApplicationForms\Actions;

use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\Models\Application\Expense;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use App\Nodifi\Enum\Values\ResidentialSituation;

class SaveExpenseForOccupancy
{
    public function __invoke(Occupancy $occupancy, Person $person, UpdateExpenseData $data): ?Expense
    {
        $expense = Expense::forPersonAndAddress(
            $person,
            $occupancy->address
        )->first();

        if (! $this->requiresExpense($occupancy)) {
            return $this->removeExpenseFromOccupancyAndAsset($expense);
        }

        return is_null($expense)
            ? $this->createExpense($occupancy, $person, $data)
            : $this->updateExpense($expense, $data);
    }

    private function requiresExpense(Occupancy $occupancy): bool
    {
        return OccupancySituation::tryFrom($occupancy->occupancy_situation)?->isCurrent()
            && ! ResidentialSituation::tryFrom($occupancy->residential_situation)?->isOwnOutright();
    }

    private function removeExpenseFromOccupancyAndAsset(?Expense $expense): ?Expense
    {
        $expense?->address()->dissociate()->save();

        return $expense;
    }

    private function createExpense(
        Occupancy $occupancy,
        Person $person,
        UpdateExpenseData $data,
    ): Expense {
        return tap(Expense::create($data->toArray()), function ($expense) use ($occupancy, $person) {
            $person->application->expenses()->save($expense);
            $person->expenses()->save($expense);
            $occupancy->address->expenses()->save($expense);
        });
    }

    private function updateExpense(Expense $expense, UpdateExpenseData $data): Expense
    {
        return tap($expense)->update($data->toArray());
    }
}
