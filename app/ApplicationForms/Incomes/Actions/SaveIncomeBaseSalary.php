<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\IncomeAmounts\IncomeAmounts;

class SaveIncomeBaseSalary extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireBaseSalary($traveller->income)) {
            return $traveller;
        }

        $traveller->income->update([
            IncomeAmounts::make($traveller->income)->column() => $traveller->data->individualIncomeBaseSalary->resolveAmount()?->toFloat(),
            'income_period' => $traveller->data->individualIncomeBaseSalary->resolvePeriod(),
            'gross_annual_income' => $traveller->data->individualIncomeBaseSalary->grossAnnualIncome?->toFloat(),
            'net_monthly_amount' => $this->calculateNetMonthlyAmount($traveller->income, $traveller->data),
        ]);

        return $traveller;
    }

    private function doesntRequireBaseSalary(Income $income): bool
    {
        return $income->isPrevious() || ! in_array($income->kind_id, [
            (string) Kinds\Income::PAYGEmployment(),
            (string) Kinds\Income::selfEmployed(),
        ]);
    }

    private function calculateNetMonthlyAmount(Income $income, IncomeFormData $data): ?float
    {
        if ($income->isPAYGEmployment()) {
            return $data->individualIncomeBaseSalary->netStandardPay?->normaliseFrequency(
                $data->individualIncomeBaseSalary->incomePeriod ?: Frequency::monthly(),
                Frequency::monthly()
            )->toFloat();
        }

        return $data->individualIncomeBaseSalary->netMonthlyAmount?->toFloat();
    }
}
