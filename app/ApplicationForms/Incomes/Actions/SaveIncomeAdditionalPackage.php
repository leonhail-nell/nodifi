<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;

class SaveIncomeAdditionalPackage extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        return match (true) {
            ! $traveller->income->isPAYGEmployment() => $traveller,
            $traveller->income->isPrevious() => $this->resetAdditionalPackage($traveller),
            default => $this->saveAdditionalPackage($traveller),
        };
    }

    private function resetAdditionalPackage(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $traveller->income->update([
            'overtime_pay_monthly_net' => null,
            'bonus_monthly_net' => null,
            'commission_monthly_net' => null,
            'work_allowance_net_monthly' => null,
        ]);

        return $traveller;
    }

    private function saveAdditionalPackage(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $traveller->income->update([
            'overtime_pay_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->overtimePay?->toFloat(),
            'bonus_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->bonus?->toFloat(),
            'commission_monthly_net' => $traveller->data->individualIncomeAdditionalPackage->commission?->toFloat(),
            'work_allowance_net_monthly' => $traveller->data->individualIncomeAdditionalPackage->workAllowance?->toFloat(),
        ]);

        return $traveller;
    }
}
