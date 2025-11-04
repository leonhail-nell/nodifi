<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;

class SaveIncomeSplit extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireIncomeSplit($traveller)) {
            return $traveller;
        }

        $default = $traveller->person?->isSecondaryPerson() ? 0 : 100;

        IncomeSplit::make($traveller->income)
            ->split($traveller->data->incomeSplit->splitRentalIncome
                ? $traveller->data->incomeSplit->primaryPerson->percentage
                : $default
            );

        return $traveller;
    }

    private function doesntRequireIncomeSplit(IncomeFormTraveller $traveller): bool
    {
        return $traveller->income->kind_id !== (string) Kinds\Income::rentalIncome()->value;
    }
}
