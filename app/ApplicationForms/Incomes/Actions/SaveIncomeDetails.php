<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\IncomeAmounts\IncomeAmounts;

class SaveIncomeDetails extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        if ($this->doesntRequireIncomeDetails($traveller->income)) {
            return $traveller;
        }

        $traveller->income->update([
            'income_period' => $traveller->data->individualIncomeDetails->incomePeriod?->value,
            'no_income_reason' => $traveller->data->individualIncomeDetails->noIncomeReason?->value,
            'additional_notes' => $traveller->data->individualIncomeDetails->additionalComments,
            'other_benefit_description' => $traveller->data->individualIncomeDetails->otherBenefitDescription,
        ]);

        if (IncomeAmounts::make($traveller->income)->hasAmount()) {
            $traveller->income->update([
                IncomeAmounts::make($traveller->income)->column() => $traveller->data->individualIncomeDetails->incomeAmount?->toFloat(),
                'net_monthly_amount' => $traveller->data->individualIncomeDetails->incomeAmount?->normaliseFrequency(
                    $traveller->data->individualIncomeDetails->incomePeriod ?: Frequency::monthly(),
                    Frequency::monthly()
                )->toFloat(),
            ]);
        }

        return $traveller;
    }

    private function doesntRequireIncomeDetails(Income $income): bool
    {
        return ! in_array($income->kind_id, [
            (string) Kinds\Income::otherIncome(),
            (string) Kinds\Income::workersCompensation(),
            (string) Kinds\Income::incomeProtectionPayment(),
            (string) Kinds\Income::otherBenefits(),
            (string) Kinds\Income::otherInvestment(),
            (string) Kinds\Income::noIncome(),
            (string) Kinds\Income::rentalIncome(),
            (string) Kinds\Income::privatePension(),
            (string) Kinds\Income::superannuation(),
            (string) Kinds\Income::agePension(),
            (string) Kinds\Income::carerAllowance(),
            (string) Kinds\Income::childCareBenefit(),
            (string) Kinds\Income::defenceServicePension(),
            (string) Kinds\Income::familyAllowance(),
            (string) Kinds\Income::familyTaxBenefit(),
            (string) Kinds\Income::newstart(),
            (string) Kinds\Income::parentingPayments(),
            (string) Kinds\Income::widowsAllowance(),
            (string) Kinds\Income::youthAllowance(),
            (string) Kinds\Income::childSupport(),
            (string) Kinds\Income::dividends(),
            (string) Kinds\Income::disabilitySupportPension(),
            (string) Kinds\Income::rentalIncome(),
        ]);
    }
}
