<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;

class SaveIncomeBaseSalary extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireBaseSalary($traveller->income)) {
            return $traveller;
        }

        $amountColumn = $traveller->income->isPAYGEmployment()
            ? 'net_standard_pay'
            : 'revenue';

        $traveller->income->update([
            $amountColumn => $traveller->data->individualIncomeBaseSalary->netStandardPay?->toFloat(),
            'income_period' => $traveller->data->individualIncomeBaseSalary->incomePeriod?->value,
            'gross_annual_income' => $traveller->data->individualIncomeBaseSalary->grossAnnualIncome?->toFloat(),
            'net_monthly_amount' => $this->calculateNetMonthlyAmount($traveller->data),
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

    private function calculateNetMonthlyAmount(IncomeFormData $data): ?float
    {
        if (filled($amount = $data->individualIncomeBaseSalary->netMonthlyAmount?->toFloat())) {
            return $amount;
        }

        return $data->individualIncomeBaseSalary->netStandardPay?->normaliseFrequency(
            $data->individualIncomeBaseSalary->incomePeriod ?: Frequency::monthly(),
            Frequency::monthly()
        )->toFloat();
    }
}
