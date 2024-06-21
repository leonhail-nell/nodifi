<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;

class SaveIncomeAdditionalPackage extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireAdditionalPackage($traveller->income)) {
            return $traveller;
        }

        $traveller->income->update([
            'overtime_pay_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->overtimePay?->toFloat(),
            'bonus_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->bonus?->toFloat(),
            'commission_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->commission?->toFloat(),
            'work_allowance_net_monthly' => $traveller->data->individualIncomeAdditionalPackage->workAllowance?->toFloat(),
        ]);

        return $traveller;
    }

    private function doesntRequireAdditionalPackage(Income $income): bool
    {
        return $income->isPrevious() || ! $income->isPAYGEmployment();
    }
}
