<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Enums\Applications\NoIncomeReason;
use App\Models\Application\Income;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndividualIncomeDetailsData extends Data
{
    public function __construct(
        public ?Money $incomeAmount,
        public ?Frequency $incomePeriod,
        public ?NoIncomeReason $noIncomeReason,
        public string $additionalComments,
        public string $otherBenefitDescription,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            incomeAmount: Money::makeWhen($request->input('individualIncomeDetails.incomeAmount')),
            incomePeriod: Frequency::tryFromNull($request->input('individualIncomeDetails.incomePeriod')),
            noIncomeReason: NoIncomeReason::tryFromNull($request->input('individualIncomeDetails.noIncomeReason')),
            additionalComments: $request->input('individualIncomeDetails.additionalComments') ?: '',
            otherBenefitDescription: $request->input('individualIncomeDetails.otherBenefitDescription') ?: '',
        );
    }

    public static function fromIncome(Income $income): self
    {
        return new static(
            incomeAmount: Money::makeWhen($income->net_standard_pay),
            incomePeriod: Frequency::tryFromNull($income->income_period),
            noIncomeReason: NoIncomeReason::tryFromNull($income->no_income_reason),
            additionalComments: $income->income_additional_comments ?: '',
            otherBenefitDescription: $income->other_benefit_description ?: '',
        );
    }
}
