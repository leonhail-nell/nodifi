<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\IncomeSituation;

class DeleteIncomeController
{
    public function __invoke(
        Application $application,
        Person $person,
        Income $income,
    ) {
        $income->delete();

        if ($income->isCurrent()) {
            $person->incomes
                ->filter->isSecondary()
                ->sortBy('start_date')
                ->first()
                ?->update([
                    'income_situation' => IncomeSituation::current()->value,
                ]);
        }

        return response()->noContent();
    }
}
