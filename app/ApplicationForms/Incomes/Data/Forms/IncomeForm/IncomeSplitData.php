<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Data\Data;
use App\Models\Application\Income;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\IncomeSplit;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IncomeSplitData extends Data
{
    public function __construct(
        public ?bool $splitRentalIncome,
        public IncomeSplitApplicantData $primaryPerson,
        public IncomeSplitApplicantData $secondaryPerson,
    ) {
    }

    public static function fromRequest(SaveIncomeRequest $request): self
    {
        return new static(
            splitRentalIncome: $request->input('incomeSplit.splitRentalIncome'),
            primaryPerson: new IncomeSplitApplicantData(
                amount: Money::makeWhen($request->input('incomeSplit.primaryPerson.amount')),
                percentage: intval($request->input('incomeSplit.primaryPerson.percentage')),
            ),
            secondaryPerson: new IncomeSplitApplicantData(
                amount: Money::makeWhen($request->input('incomeSplit.secondaryPerson.amount')),
                percentage: intval($request->input('incomeSplit.secondaryPerson.percentage')),
            )
        );
    }

    public static function fromIncome(Income $income): self
    {
        $split = IncomeSplit::make($income);

        return new static(
            splitRentalIncome: $split->isSplit(),
            primaryPerson: new IncomeSplitApplicantData(
                amount: $split->primarySplitAmount(),
                percentage: $split->primarySplit(),
            ),
            secondaryPerson: new IncomeSplitApplicantData(
                amount: $split->secondarySplitAmount(),
                percentage: $split->secondarySplit(),
            )
        );
    }
}
