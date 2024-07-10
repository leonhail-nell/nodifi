<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Data\Forms\IncomeForm;

use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Income;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Http\Request;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LiabilityDetailsData extends Data
{
    public function __construct(
        public ?Kinds\Liability $kind,
        public ?Money $amountOwing,
        public ?Money $amountFinanced,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public ?bool $toBePaidOut,
        public ?Money $paymentAmount,
        public ?Frequency $paymentFrequency,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new static(
            kind: Kinds\Liability::tryFromNull($request->input('individualIncomeRentalAssetDetails.liabilityDetails.kind')),
            amountOwing: Money::make($request->input('individualIncomeRentalAssetDetails.liabilityDetails.amountOwing')),
            amountFinanced: Money::make($request->input('individualIncomeRentalAssetDetails.liabilityDetails.amountFinanced')),
            financialInstitution: FinancialInstitution::whenFilled($request->input('individualIncomeRentalAssetDetails.liabilityDetails.financialInstitution')),
            otherInstitution: $request->input('individualIncomeRentalAssetDetails.liabilityDetails.otherInstitution') ?: '',
            toBePaidOut: $request->boolean('individualIncomeRentalAssetDetails.liabilityDetails.toBePaidOut'),
            paymentAmount: Money::make($request->input('individualIncomeRentalAssetDetails.liabilityDetails.paymentAmount')),
            paymentFrequency: Frequency::tryFromNull($request->input('individualIncomeRentalAssetDetails.liabilityDetails.paymentFrequency'))
        );
    }

    public static function fromIncome(Income $income): self
    {
        $financialObject = FinancialObject::from($income);

        // This form only supports one liability.
        $liability = $financialObject->liabilities->first();
        $expense = $financialObject->expenses->first();

        return new static(
            kind: $liability?->liability_kind,
            amountOwing: Money::make($liability?->amount_owing),
            amountFinanced: Money::make($liability?->amount_financed),
            financialInstitution: FinancialInstitution::whenFilled($liability?->financial_institution),
            otherInstitution: $liability?->other_institution ?: '',
            toBePaidOut: YesNo::tryFromNull($liability?->to_be_paid_out)?->toBoolean(),
            paymentAmount: Money::make($expense?->payment_amount),
            paymentFrequency: Frequency::tryFromNull($expense?->payment_frequency),
        );
    }
}
